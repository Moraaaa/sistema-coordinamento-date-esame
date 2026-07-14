<?php

namespace App\Http\Controllers;

use App\Models\Appello;
use App\Models\DocenteInsegnamento;
use App\Models\Insegnamento;
use App\Models\Utente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminAssociazioneController extends Controller
{
    public function index(): View
    {
        $docenti = Utente::query()
            ->where('ruolo', 'docente')
            ->where('attivo', true)
            ->orderBy('cognome')
            ->orderBy('nome')
            ->get();

        $insegnamentiAttivi = Insegnamento::query()
            ->where('insegnamenti.attivo', true)
            ->whereHas('corso', fn ($query) => $query->where(
                'attivo',
                true
            ))
            ->with('corso')
            ->join(
                'corsi_studio',
                'insegnamenti.id_corso',
                '=',
                'corsi_studio.id_corso'
            )
            ->select('insegnamenti.*')
            ->orderBy('corsi_studio.nome')
            ->orderBy('insegnamenti.anno')
            ->orderBy('insegnamenti.semestre')
            ->orderBy('insegnamenti.nome')
            ->get();

        $associazioni = DocenteInsegnamento::query()
            ->with([
                'docente',
                'insegnamento.corso',
            ])
            ->join(
                'utenti',
                'docente_insegnamento.id_docente',
                '=',
                'utenti.id_utente'
            )
            ->join(
                'insegnamenti',
                'docente_insegnamento.id_insegnamento',
                '=',
                'insegnamenti.id_insegnamento'
            )
            ->join(
                'corsi_studio',
                'insegnamenti.id_corso',
                '=',
                'corsi_studio.id_corso'
            )
            ->select('docente_insegnamento.*')
            ->orderBy('utenti.cognome')
            ->orderBy('utenti.nome')
            ->orderBy('corsi_studio.nome')
            ->orderBy('insegnamenti.anno')
            ->orderBy('insegnamenti.nome')
            ->get();

        return view(
            'admin.associazioni.index',
            compact(
                'docenti',
                'insegnamentiAttivi',
                'associazioni'
            )
        );
    }

    public function store(Request $request): RedirectResponse
    {
        $dati = $request->validate(
            [
                'id_docente' => [
                    'required',
                    'integer',
                    Rule::exists('utenti', 'id_utente')
                        ->where(fn ($query) => $query
                            ->where('ruolo', 'docente')
                            ->where('attivo', true)),
                ],
                'id_insegnamento' => [
                    'required',
                    'integer',
                    Rule::exists(
                        'insegnamenti',
                        'id_insegnamento'
                    )->where(fn ($query) => $query->where(
                        'attivo',
                        true
                    )),
                ],
            ],
            [
                'id_docente.required' => 'Seleziona un docente.',
                'id_docente.exists' =>
                    'Il docente selezionato non è valido o non è attivo.',
                'id_insegnamento.required' =>
                    'Seleziona un insegnamento.',
                'id_insegnamento.exists' =>
                    'L’insegnamento selezionato non è valido o non è attivo.',
            ]
        );

        $insegnamento = Insegnamento::query()
            ->with('corso')
            ->findOrFail((int) $dati['id_insegnamento']);

        if (! $insegnamento->corso || ! $insegnamento->corso->attivo) {
            return back()
                ->withErrors([
                    'id_insegnamento' =>
                        'Il corso dell’insegnamento non è attivo.',
                ])
                ->withInput();
        }

        $esiste = DocenteInsegnamento::query()
            ->where('id_docente', (int) $dati['id_docente'])
            ->where(
                'id_insegnamento',
                (int) $dati['id_insegnamento']
            )
            ->exists();

        if ($esiste) {
            return back()
                ->withErrors([
                    'id_insegnamento' =>
                        'Questo docente è già associato '
                        . 'a questo insegnamento.',
                ])
                ->withInput();
        }

        DocenteInsegnamento::create([
            'id_docente' => (int) $dati['id_docente'],
            'id_insegnamento' => (int) $dati['id_insegnamento'],
        ]);

        return redirect()
            ->route('admin.associazioni.index')
            ->with('success', 'Associazione creata correttamente.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $associazione = DocenteInsegnamento::query()
            ->with([
                'docente',
                'insegnamento',
            ])
            ->findOrFail($id);

        $appelliCollegati = Appello::query()
            ->where(
                'id_docente',
                $associazione->id_docente
            )
            ->where(
                'id_insegnamento',
                $associazione->id_insegnamento
            )
            ->exists();

        if ($appelliCollegati) {
            return back()->withErrors([
                'associazione' =>
                    'Non puoi eliminare l’associazione tra '
                    . $associazione->docente->nome_completo
                    . ' e '
                    . $associazione->insegnamento->nome
                    . ' perché esistono appelli collegati.',
            ]);
        }

        $associazione->delete();

        return redirect()
            ->route('admin.associazioni.index')
            ->with('success', 'Associazione eliminata correttamente.');
    }
}

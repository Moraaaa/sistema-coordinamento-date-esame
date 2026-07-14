<?php

namespace App\Http\Controllers;

use App\Models\Appello;
use App\Models\CorsoStudio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminCorsoController extends Controller
{
    public function index(): View
    {
        $corsi = CorsoStudio::query()
            ->withCount('insegnamenti')
            ->orderBy('nome')
            ->get();

        return view('admin.corsi.index', compact('corsi'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'nome' => trim((string) $request->input('nome')),
        ]);

        $dati = $request->validate(
            [
                'nome' => [
                    'required',
                    'string',
                    'max:150',
                    Rule::unique('corsi_studio', 'nome'),
                ],
                'descrizione' => ['nullable', 'string', 'max:500'],
            ],
            [
                'nome.required' => 'Il nome del corso è obbligatorio.',
                'nome.unique' =>
                    'Esiste già un corso di studio con questo nome.',
                'descrizione.max' =>
                    'La descrizione non può superare 500 caratteri.',
            ]
        );

        CorsoStudio::create([
            'nome' => trim($dati['nome']),
            'descrizione' => $this->testoNullable(
                $dati['descrizione'] ?? null
            ),
            'attivo' => true,
        ]);

        return redirect()
            ->route('admin.corsi.index')
            ->with(
                'success',
                'Corso di studio inserito correttamente.'
            );
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $corso = CorsoStudio::findOrFail($id);

        $request->merge([
            'nome' => trim((string) $request->input('nome')),
        ]);

        $dati = $request->validate(
            [
                'nome' => [
                    'required',
                    'string',
                    'max:150',
                    Rule::unique('corsi_studio', 'nome')
                        ->ignore($corso->id_corso, 'id_corso'),
                ],
                'descrizione' => ['nullable', 'string', 'max:500'],
                'attivo' => ['nullable', 'boolean'],
            ],
            [
                'nome.required' => 'Il nome del corso è obbligatorio.',
                'nome.unique' =>
                    'Esiste già un altro corso di studio con questo nome.',
                'descrizione.max' =>
                    'La descrizione non può superare 500 caratteri.',
            ]
        );

        $attivoRichiesto = $request->boolean('attivo');

        if (
            $corso->attivo
            && ! $attivoRichiesto
            && $this->haAppelliFuturi($corso->id_corso)
        ) {
            return back()
                ->withErrors([
                    'attivo' =>
                        'Non puoi disattivare il corso perché '
                        . 'contiene insegnamenti con appelli futuri.',
                ])
                ->withInput();
        }

        $corso->update([
            'nome' => trim($dati['nome']),
            'descrizione' => $this->testoNullable(
                $dati['descrizione'] ?? null
            ),
            'attivo' => $attivoRichiesto,
        ]);

        return redirect()
            ->route('admin.corsi.index')
            ->with(
                'success',
                'Corso di studio modificato correttamente.'
            );
    }

    public function toggle(int $id): RedirectResponse
    {
        $corso = CorsoStudio::findOrFail($id);
        $nuovoStato = ! $corso->attivo;

        if (
            ! $nuovoStato
            && $this->haAppelliFuturi($corso->id_corso)
        ) {
            return back()->withErrors([
                'attivo' =>
                    'Non puoi disattivare il corso perché '
                    . 'contiene insegnamenti con appelli futuri.',
            ]);
        }

        $corso->update([
            'attivo' => $nuovoStato,
        ]);

        return redirect()
            ->route('admin.corsi.index')
            ->with(
                'success',
                $nuovoStato
                    ? 'Corso di studio riattivato correttamente.'
                    : 'Corso di studio disattivato correttamente.'
            );
    }

    private function haAppelliFuturi(int $idCorso): bool
    {
        return Appello::query()
            ->whereDate('data_appello', '>=', today())
            ->whereHas(
                'insegnamento',
                fn ($query) => $query->where(
                    'id_corso',
                    $idCorso
                )
            )
            ->exists();
    }

    private function testoNullable(?string $testo): ?string
    {
        if ($testo === null) {
            return null;
        }

        $testo = trim($testo);

        return $testo === '' ? null : $testo;
    }
}

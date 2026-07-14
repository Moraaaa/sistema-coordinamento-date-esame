<?php

namespace App\Http\Controllers;

use App\Models\Appello;
use App\Models\Utente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminDocenteController extends Controller
{
    public function index(): View
    {
        $docenti = Utente::query()
            ->where('ruolo', 'docente')
            ->orderBy('cognome')
            ->orderBy('nome')
            ->get();

        return view('admin.docenti.index', compact('docenti'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->normalizzaDatiAnagrafici($request);

        $dati = $request->validate(
            [
                'nome' => ['required', 'string', 'max:100'],
                'cognome' => ['required', 'string', 'max:100'],
                'email' => [
                    'required',
                    'email',
                    'max:150',
                    Rule::unique('utenti', 'email'),
                ],
                'password' => ['required', 'string', 'min:6', 'max:255'],
            ],
            [
                'nome.required' => 'Il nome è obbligatorio.',
                'cognome.required' => 'Il cognome è obbligatorio.',
                'email.required' => 'L’email è obbligatoria.',
                'email.email' => 'Inserisci un indirizzo email valido.',
                'email.unique' => 'Esiste già un utente con questa email.',
                'password.required' => 'La password iniziale è obbligatoria.',
                'password.min' =>
                    'La password deve contenere almeno 6 caratteri.',
            ]
        );

        Utente::create([
            'nome' => trim($dati['nome']),
            'cognome' => trim($dati['cognome']),
            'email' => trim($dati['email']),
            'password_hash' => Hash::make($dati['password']),
            'ruolo' => 'docente',
            'attivo' => true,
        ]);

        return redirect()
            ->route('admin.docenti.index')
            ->with('success', 'Docente inserito correttamente.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $docente = $this->trovaDocente($id);
        $this->normalizzaDatiAnagrafici($request);

        $dati = $request->validate(
            [
                'nome' => ['required', 'string', 'max:100'],
                'cognome' => ['required', 'string', 'max:100'],
                'email' => [
                    'required',
                    'email',
                    'max:150',
                    Rule::unique('utenti', 'email')
                        ->ignore($docente->id_utente, 'id_utente'),
                ],
                'nuova_password' => [
                    'nullable',
                    'string',
                    'min:6',
                    'max:255',
                ],
                'attivo' => ['nullable', 'boolean'],
            ],
            [
                'nome.required' => 'Il nome è obbligatorio.',
                'cognome.required' => 'Il cognome è obbligatorio.',
                'email.required' => 'L’email è obbligatoria.',
                'email.email' => 'Inserisci un indirizzo email valido.',
                'email.unique' =>
                    'Esiste già un altro utente con questa email.',
                'nuova_password.min' =>
                    'La nuova password deve contenere almeno 6 caratteri.',
            ]
        );

        $attivoRichiesto = $request->boolean('attivo');

        if (
            $docente->attivo
            && ! $attivoRichiesto
            && $this->haAppelliFuturi($docente->id_utente)
        ) {
            return back()
                ->withErrors([
                    'attivo' =>
                        'Non puoi disattivare il docente perché '
                        . 'ha appelli previsti da oggi in avanti.',
                ])
                ->withInput();
        }

        $valori = [
            'nome' => trim($dati['nome']),
            'cognome' => trim($dati['cognome']),
            'email' => trim($dati['email']),
            'attivo' => $attivoRichiesto,
        ];

        if (! empty($dati['nuova_password'])) {
            $valori['password_hash'] = Hash::make(
                $dati['nuova_password']
            );
        }

        $docente->update($valori);

        return redirect()
            ->route('admin.docenti.index')
            ->with('success', 'Docente modificato correttamente.');
    }

    public function toggle(int $id): RedirectResponse
    {
        $docente = $this->trovaDocente($id);
        $nuovoStato = ! $docente->attivo;

        if (
            ! $nuovoStato
            && $this->haAppelliFuturi($docente->id_utente)
        ) {
            return back()->withErrors([
                'attivo' =>
                    'Non puoi disattivare il docente perché '
                    . 'ha appelli previsti da oggi in avanti.',
            ]);
        }

        $docente->update([
            'attivo' => $nuovoStato,
        ]);

        return redirect()
            ->route('admin.docenti.index')
            ->with(
                'success',
                $nuovoStato
                    ? 'Docente riattivato correttamente.'
                    : 'Docente disattivato correttamente.'
            );
    }

    private function normalizzaDatiAnagrafici(Request $request): void
    {
        $request->merge([
            'nome' => trim((string) $request->input('nome')),
            'cognome' => trim((string) $request->input('cognome')),
            'email' => strtolower(
                trim((string) $request->input('email'))
            ),
        ]);
    }

    private function trovaDocente(int $id): Utente
    {
        return Utente::query()
            ->where('ruolo', 'docente')
            ->findOrFail($id);
    }

    private function haAppelliFuturi(int $idDocente): bool
    {
        return Appello::query()
            ->where('id_docente', $idDocente)
            ->whereDate('data_appello', '>=', today())
            ->exists();
    }
}

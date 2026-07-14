<?php

namespace App\Http\Controllers;

use App\Models\Appello;
use App\Models\Aula;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminAulaController extends Controller
{
    public function index(): View
    {
        $aule = Aula::query()
            ->withCount('appelli')
            ->orderBy('edificio')
            ->orderBy('nome')
            ->get();

        return view('admin.aule.index', compact('aule'));
    }

    public function store(Request $request): RedirectResponse
    {
        $dati = $request->validate(
            [
                'nome' => ['required', 'string', 'max:100'],
                'edificio' => ['nullable', 'string', 'max:100'],
                'capienza' => ['required', 'integer', 'min:1'],
                'note' => ['nullable', 'string', 'max:300'],
            ],
            $this->messaggiValidazione()
        );

        $nome = trim($dati['nome']);
        $edificio = $this->testoNullable(
            $dati['edificio'] ?? null
        );

        $this->controllaDuplicato($nome, $edificio);

        Aula::create([
            'nome' => $nome,
            'edificio' => $edificio,
            'capienza' => (int) $dati['capienza'],
            'note' => $this->testoNullable($dati['note'] ?? null),
            'attiva' => true,
        ]);

        return redirect()
            ->route('admin.aule.index')
            ->with('success', 'Aula inserita correttamente.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $aula = Aula::findOrFail($id);

        $dati = $request->validate(
            [
                'nome' => ['required', 'string', 'max:100'],
                'edificio' => ['nullable', 'string', 'max:100'],
                'capienza' => ['required', 'integer', 'min:1'],
                'note' => ['nullable', 'string', 'max:300'],
                'attiva' => ['nullable', 'boolean'],
            ],
            $this->messaggiValidazione()
        );

        $nome = trim($dati['nome']);
        $edificio = $this->testoNullable(
            $dati['edificio'] ?? null
        );
        $attivaRichiesta = $request->boolean('attiva');

        $this->controllaDuplicato(
            $nome,
            $edificio,
            $aula->id_aula
        );

        if (
            $aula->attiva
            && ! $attivaRichiesta
            && $this->haAppelliFuturi($aula->id_aula)
        ) {
            return back()
                ->withErrors([
                    'attiva' =>
                        'Non puoi disattivare l’aula perché '
                        . 'è assegnata ad appelli futuri.',
                ])
                ->withInput();
        }

        $aula->update([
            'nome' => $nome,
            'edificio' => $edificio,
            'capienza' => (int) $dati['capienza'],
            'note' => $this->testoNullable($dati['note'] ?? null),
            'attiva' => $attivaRichiesta,
        ]);

        return redirect()
            ->route('admin.aule.index')
            ->with('success', 'Aula modificata correttamente.');
    }

    public function toggle(int $id): RedirectResponse
    {
        $aula = Aula::findOrFail($id);
        $nuovoStato = ! $aula->attiva;

        if (
            ! $nuovoStato
            && $this->haAppelliFuturi($aula->id_aula)
        ) {
            return back()->withErrors([
                'attiva' =>
                    'Non puoi disattivare l’aula perché '
                    . 'è assegnata ad appelli futuri.',
            ]);
        }

        $aula->update([
            'attiva' => $nuovoStato,
        ]);

        return redirect()
            ->route('admin.aule.index')
            ->with(
                'success',
                $nuovoStato
                    ? 'Aula riattivata correttamente.'
                    : 'Aula disattivata correttamente.'
            );
    }

    private function haAppelliFuturi(int $idAula): bool
    {
        return Appello::query()
            ->where('id_aula', $idAula)
            ->whereDate('data_appello', '>=', today())
            ->exists();
    }

    private function controllaDuplicato(
        string $nome,
        ?string $edificio,
        ?int $idDaEscludere = null
    ): void {
        $query = Aula::query()->where('nome', $nome);

        if ($edificio === null) {
            $query->whereNull('edificio');
        } else {
            $query->where('edificio', $edificio);
        }

        if ($idDaEscludere !== null) {
            $query->where('id_aula', '<>', $idDaEscludere);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'nome' => $idDaEscludere === null
                    ? 'Esiste già un’aula con questo nome '
                        . 'nello stesso edificio.'
                    : 'Esiste già un’altra aula con questo nome '
                        . 'nello stesso edificio.',
            ]);
        }
    }

    private function testoNullable(?string $testo): ?string
    {
        if ($testo === null) {
            return null;
        }

        $testo = trim($testo);

        return $testo === '' ? null : $testo;
    }

    private function messaggiValidazione(): array
    {
        return [
            'nome.required' => 'Il nome dell’aula è obbligatorio.',
            'capienza.required' => 'La capienza è obbligatoria.',
            'capienza.integer' =>
                'La capienza deve essere un numero intero.',
            'capienza.min' =>
                'La capienza deve essere maggiore di zero.',
            'note.max' =>
                'Le note non possono superare 300 caratteri.',
        ];
    }
}

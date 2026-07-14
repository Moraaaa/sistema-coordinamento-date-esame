<?php

namespace App\Http\Controllers;

use App\Models\SessioneEsame;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminSessioneController extends Controller
{
    public function index(): View
    {
        $sessioni = SessioneEsame::query()
            ->withCount('appelli')
            ->orderByDesc('data_inizio')
            ->get();

        return view('admin.sessioni.index', compact('sessioni'));
    }

    public function store(Request $request): RedirectResponse
    {
        $dati = $this->validaSessione($request);

        SessioneEsame::create([
            'nome' => trim($dati['nome']),
            'data_inizio' => $dati['data_inizio'],
            'data_fine' => $dati['data_fine'],
            'inizio_inserimento' => $dati['inizio_inserimento'],
            'fine_inserimento' => $dati['fine_inserimento'],
            'stato' => $dati['stato'],
            'min_appelli_per_insegnamento' =>
                (int) $dati['min_appelli_per_insegnamento'],
            'blocca_conflitto_anno' =>
                $request->boolean('blocca_conflitto_anno'),
            'blocca_conflitto_docente' =>
                $request->boolean('blocca_conflitto_docente'),
            'blocca_conflitto_aula' =>
                $request->boolean('blocca_conflitto_aula'),
        ]);

        return redirect()
            ->route('admin.sessioni.index')
            ->with(
                'success',
                'Sessione d’esame inserita correttamente.'
            );
    }

    public function update(
        Request $request,
        int $id
    ): RedirectResponse {
        $sessione = SessioneEsame::findOrFail($id);
        $dati = $this->validaSessione(
            $request,
            $sessione->id_sessione
        );

        $this->controllaAppelliNelNuovoPeriodo(
            $sessione,
            $dati['data_inizio'],
            $dati['data_fine']
        );

        $sessione->update([
            'nome' => trim($dati['nome']),
            'data_inizio' => $dati['data_inizio'],
            'data_fine' => $dati['data_fine'],
            'inizio_inserimento' => $dati['inizio_inserimento'],
            'fine_inserimento' => $dati['fine_inserimento'],
            'stato' => $dati['stato'],
            'min_appelli_per_insegnamento' =>
                (int) $dati['min_appelli_per_insegnamento'],
            'blocca_conflitto_anno' =>
                $request->boolean('blocca_conflitto_anno'),
            'blocca_conflitto_docente' =>
                $request->boolean('blocca_conflitto_docente'),
            'blocca_conflitto_aula' =>
                $request->boolean('blocca_conflitto_aula'),
        ]);

        return redirect()
            ->route('admin.sessioni.index')
            ->with(
                'success',
                'Sessione d’esame modificata correttamente.'
            );
    }

    public function changeStatus(
        Request $request,
        int $id
    ): RedirectResponse {
        $sessione = SessioneEsame::findOrFail($id);

        $dati = $request->validate(
            [
                'nuovo_stato' => [
                    'required',
                    Rule::in([
                        'programmata',
                        'attiva',
                        'chiusa',
                    ]),
                ],
            ],
            [
                'nuovo_stato.required' =>
                    'Seleziona il nuovo stato.',
                'nuovo_stato.in' =>
                    'Lo stato selezionato non è valido.',
            ]
        );

        $sessione->update([
            'stato' => $dati['nuovo_stato'],
        ]);

        return redirect()
            ->route('admin.sessioni.index')
            ->with(
                'success',
                'Stato della sessione aggiornato correttamente.'
            );
    }

    private function validaSessione(
        Request $request,
        ?int $idDaIgnorare = null
    ): array {
        $request->merge([
            'nome' => trim((string) $request->input('nome')),
        ]);

        $regolaNome = Rule::unique(
            'sessioni_esame',
            'nome'
        );

        if ($idDaIgnorare !== null) {
            $regolaNome->ignore(
                $idDaIgnorare,
                'id_sessione'
            );
        }

        return $request->validate(
            [
                'nome' => [
                    'required',
                    'string',
                    'max:150',
                    $regolaNome,
                ],
                'stato' => [
                    'required',
                    Rule::in([
                        'programmata',
                        'attiva',
                        'chiusa',
                    ]),
                ],
                'min_appelli_per_insegnamento' => [
                    'required',
                    'integer',
                    'between:1,5',
                ],
                'data_inizio' => [
                    'required',
                    'date',
                ],
                'data_fine' => [
                    'required',
                    'date',
                    'after_or_equal:data_inizio',
                ],
                'inizio_inserimento' => [
                    'required',
                    'date',
                ],
                'fine_inserimento' => [
                    'required',
                    'date',
                    'after_or_equal:inizio_inserimento',
                    'before:data_inizio',
                ],
                'blocca_conflitto_anno' => [
                    'nullable',
                    'boolean',
                ],
                'blocca_conflitto_docente' => [
                    'nullable',
                    'boolean',
                ],
                'blocca_conflitto_aula' => [
                    'nullable',
                    'boolean',
                ],
            ],
            [
                'nome.required' =>
                    'Il nome della sessione è obbligatorio.',
                'nome.unique' =>
                    $idDaIgnorare === null
                        ? 'Esiste già una sessione con questo nome.'
                        : 'Esiste già un’altra sessione con questo nome.',
                'stato.required' =>
                    'Seleziona lo stato della sessione.',
                'stato.in' =>
                    'Lo stato selezionato non è valido.',
                'min_appelli_per_insegnamento.required' =>
                    'Inserisci il numero minimo di appelli.',
                'min_appelli_per_insegnamento.between' =>
                    'Il numero minimo di appelli deve essere '
                    . 'compreso tra 1 e 5.',
                'data_inizio.required' =>
                    'La data di inizio sessione è obbligatoria.',
                'data_fine.required' =>
                    'La data di fine sessione è obbligatoria.',
                'data_fine.after_or_equal' =>
                    'La data di fine sessione non può essere '
                    . 'precedente alla data di inizio.',
                'inizio_inserimento.required' =>
                    'L’inizio del periodo di inserimento '
                    . 'è obbligatorio.',
                'fine_inserimento.required' =>
                    'La fine del periodo di inserimento '
                    . 'è obbligatoria.',
                'fine_inserimento.after_or_equal' =>
                    'La fine del periodo di inserimento non può '
                    . 'essere precedente al suo inizio.',
                'fine_inserimento.before' =>
                    'Il periodo di inserimento deve terminare '
                    . 'prima dell’inizio degli esami.',
            ]
        );
    }

    private function controllaAppelliNelNuovoPeriodo(
        SessioneEsame $sessione,
        string $nuovoInizio,
        string $nuovaFine
    ): void {
        $appelloFuoriPeriodo = $sessione->appelli()
            ->with('insegnamento')
            ->where(function ($query) use (
                $nuovoInizio,
                $nuovaFine
            ) {
                $query
                    ->whereDate(
                        'data_appello',
                        '<',
                        $nuovoInizio
                    )
                    ->orWhereDate(
                        'data_appello',
                        '>',
                        $nuovaFine
                    );
            })
            ->orderBy('data_appello')
            ->first();

        if (! $appelloFuoriPeriodo) {
            return;
        }

        throw ValidationException::withMessages([
            'data_inizio' =>
                'Non puoi restringere il periodo: l’appello di '
                . $appelloFuoriPeriodo->insegnamento->nome
                . ' del '
                . $appelloFuoriPeriodo->data_appello->format('d/m/Y')
                . ' finirebbe fuori dalla sessione.',
        ]);
    }
}

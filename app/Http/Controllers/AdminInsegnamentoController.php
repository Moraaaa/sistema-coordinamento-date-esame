<?php

namespace App\Http\Controllers;

use App\Models\Appello;
use App\Models\CorsoStudio;
use App\Models\Insegnamento;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminInsegnamentoController extends Controller
{
    public function index(): View
    {
        $corsi = CorsoStudio::query()
            ->orderBy('nome')
            ->get();

        $insegnamenti = Insegnamento::query()
            ->with('corso')
            ->withCount('docenti')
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

        return view(
            'admin.insegnamenti.index',
            compact('corsi', 'insegnamenti')
        );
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
                    $this->regolaUnicita($request),
                ],
                'id_corso' => [
                    'required',
                    'integer',
                    Rule::exists('corsi_studio', 'id_corso')
                        ->where(fn ($query) => $query->where(
                            'attivo',
                            true
                        )),
                ],
                'anno' => ['required', 'integer', 'between:1,5'],
                'semestre' => ['required', 'integer', 'in:1,2'],
                'cfu' => ['required', 'integer', 'between:1,30'],
            ],
            $this->messaggiValidazione(false)
        );

        Insegnamento::create([
            'id_corso' => (int) $dati['id_corso'],
            'nome' => trim($dati['nome']),
            'anno' => (int) $dati['anno'],
            'semestre' => (int) $dati['semestre'],
            'cfu' => (int) $dati['cfu'],
            'attivo' => true,
        ]);

        return redirect()
            ->route('admin.insegnamenti.index')
            ->with('success', 'Insegnamento inserito correttamente.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $insegnamento = Insegnamento::findOrFail($id);

        $request->merge([
            'nome' => trim((string) $request->input('nome')),
        ]);

        $dati = $request->validate(
            [
                'nome' => [
                    'required',
                    'string',
                    'max:150',
                    $this->regolaUnicita(
                        $request,
                        $insegnamento->id_insegnamento
                    ),
                ],
                'id_corso' => [
                    'required',
                    'integer',
                    Rule::exists('corsi_studio', 'id_corso')
                        ->where(fn ($query) => $query->where(
                            'attivo',
                            true
                        )),
                ],
                'anno' => ['required', 'integer', 'between:1,5'],
                'semestre' => ['required', 'integer', 'in:1,2'],
                'cfu' => ['required', 'integer', 'between:1,30'],
                'attivo' => ['nullable', 'boolean'],
            ],
            $this->messaggiValidazione(true)
        );

        $attivoRichiesto = $request->boolean('attivo');

        $identitaAccademicaCambiata =
            (int) $dati['id_corso'] !== (int) $insegnamento->id_corso
            || (int) $dati['anno'] !== (int) $insegnamento->anno;

        if (
            $identitaAccademicaCambiata
            && $this->haAppelli($insegnamento->id_insegnamento)
        ) {
            return back()
                ->withErrors([
                    'id_corso' =>
                        'Non puoi cambiare corso o anno di un '
                        . 'insegnamento che possiede già appelli.',
                ])
                ->withInput();
        }

        if (
            $insegnamento->attivo
            && ! $attivoRichiesto
            && $this->haAppelliFuturi(
                $insegnamento->id_insegnamento
            )
        ) {
            return back()
                ->withErrors([
                    'attivo' =>
                        'Non puoi disattivare l’insegnamento perché '
                        . 'ha appelli previsti da oggi in avanti.',
                ])
                ->withInput();
        }

        $insegnamento->update([
            'id_corso' => (int) $dati['id_corso'],
            'nome' => trim($dati['nome']),
            'anno' => (int) $dati['anno'],
            'semestre' => (int) $dati['semestre'],
            'cfu' => (int) $dati['cfu'],
            'attivo' => $attivoRichiesto,
        ]);

        return redirect()
            ->route('admin.insegnamenti.index')
            ->with('success', 'Insegnamento modificato correttamente.');
    }

    public function toggle(int $id): RedirectResponse
    {
        $insegnamento = Insegnamento::findOrFail($id);
        $nuovoStato = ! $insegnamento->attivo;

        if (
            ! $nuovoStato
            && $this->haAppelliFuturi(
                $insegnamento->id_insegnamento
            )
        ) {
            return back()->withErrors([
                'attivo' =>
                    'Non puoi disattivare l’insegnamento perché '
                    . 'ha appelli previsti da oggi in avanti.',
            ]);
        }

        $insegnamento->update([
            'attivo' => $nuovoStato,
        ]);

        return redirect()
            ->route('admin.insegnamenti.index')
            ->with(
                'success',
                $nuovoStato
                    ? 'Insegnamento riattivato correttamente.'
                    : 'Insegnamento disattivato correttamente.'
            );
    }

    private function haAppelli(int $idInsegnamento): bool
    {
        return Appello::query()
            ->where('id_insegnamento', $idInsegnamento)
            ->exists();
    }

    private function haAppelliFuturi(
        int $idInsegnamento
    ): bool {
        return Appello::query()
            ->where(
                'id_insegnamento',
                $idInsegnamento
            )
            ->whereDate('data_appello', '>=', today())
            ->exists();
    }

    private function regolaUnicita(
        Request $request,
        ?int $idDaIgnorare = null
    ): Rule {
        $regola = Rule::unique('insegnamenti', 'nome')
            ->where(function ($query) use ($request) {
                return $query
                    ->where('id_corso', $request->input('id_corso'))
                    ->where('anno', $request->input('anno'));
            });

        if ($idDaIgnorare !== null) {
            $regola->ignore($idDaIgnorare, 'id_insegnamento');
        }

        return $regola;
    }

    private function messaggiValidazione(bool $modifica): array
    {
        return [
            'nome.required' => 'Il nome dell’insegnamento è obbligatorio.',
            'nome.unique' => $modifica
                ? 'Esiste già un altro insegnamento con questo nome '
                    . 'nello stesso corso e anno.'
                : 'Esiste già un insegnamento con questo nome '
                    . 'nello stesso corso e anno.',
            'id_corso.required' =>
                'Seleziona un corso di studio.',
            'id_corso.exists' =>
                'Il corso di studio selezionato non esiste o non è attivo.',
            'anno.required' => 'Seleziona l’anno.',
            'anno.between' =>
                'L’anno deve essere compreso tra 1 e 5.',
            'semestre.required' => 'Seleziona il semestre.',
            'semestre.in' => 'Il semestre deve essere 1 oppure 2.',
            'cfu.required' => 'Inserisci i CFU.',
            'cfu.between' =>
                'I CFU devono essere compresi tra 1 e 30.',
        ];
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Appello;
use App\Models\Aula;
use App\Models\SessioneEsame;
use App\Services\AppelloService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocenteAppelloController extends Controller
{
    public function index(
        Request $request,
        AppelloService $service
    ): View {
        $utente = $request->user();

        $sessioni = SessioneEsame::query()
            ->where('stato', 'attiva')
            ->orderByDesc('data_inizio')
            ->get();

        $insegnamenti = $utente->insegnamenti()
            ->where('insegnamenti.attivo', true)
            ->whereHas(
                'corso',
                fn ($query) => $query->where('attivo', true)
            )
            ->with('corso')
            ->orderBy('insegnamenti.nome')
            ->get();

        $aule = Aula::query()
            ->where('attiva', true)
            ->orderBy('edificio')
            ->orderBy('nome')
            ->get();

        $appelli = Appello::query()
            ->where('id_docente', $utente->id_utente)
            ->with([
                'sessione',
                'insegnamento.corso',
                'aula',
            ])
            ->orderBy('data_appello')
            ->orderBy('ora_inizio')
            ->get();

        $operabilita = [];

        foreach ($appelli as $appello) {
            $operabilita[$appello->id_appello] =
                $service->docentePuoOperare(
                    $appello->sessione
                );
        }

        $sessioniOperabili = [];

        foreach ($sessioni as $sessione) {
            $sessioniOperabili[$sessione->id_sessione] =
                $service->docentePuoOperare($sessione);
        }

        return view('docente.appelli.index', [
            'sessioni' => $sessioni,
            'insegnamenti' => $insegnamenti,
            'aule' => $aule,
            'appelli' => $appelli,
            'operabilita' => $operabilita,
            'sessioniOperabili' => $sessioniOperabili,
            'tipologie' => AppelloService::TIPOLOGIE,
            'timeSlots' => $service->timeSlots(),
        ]);
    }

    public function store(
        Request $request,
        AppelloService $service
    ): RedirectResponse {
        $dati = $service->preparaDati(
            $request,
            $request->user()
        );

        $conflitti = $service->verificaConflitti($dati);

        if ($service->haConflittiBloccanti($conflitti)) {
            return back()
                ->withErrors([
                    'conflitti' =>
                        'Impossibile inserire l’appello: '
                        . 'sono presenti conflitti bloccanti.',
                ])
                ->withInput()
                ->with('conflict_warnings', $conflitti);
        }

        Appello::create($dati['attributi']);

        $messaggio = 'Appello inserito correttamente.';

        if ($conflitti !== []) {
            $messaggio .= ' Sono presenti conflitti non '
                . 'bloccanti segnalati dal sistema.';
        }

        return redirect()
            ->route('docente.appelli.index')
            ->with('success', $messaggio)
            ->with('conflict_warnings', $conflitti);
    }

    public function update(
        Request $request,
        int $id,
        AppelloService $service
    ): RedirectResponse {
        $utente = $request->user();

        $appello = Appello::query()
            ->where('id_docente', $utente->id_utente)
            ->with('sessione')
            ->findOrFail($id);

        if (! $service->docentePuoOperare($appello->sessione)) {
            return back()->withErrors([
                'id_sessione' =>
                    'Non puoi modificare questo appello perché '
                    . 'il periodo di inserimento della sessione '
                    . 'originale è chiuso.',
            ]);
        }

        $dati = $service->preparaDati(
            $request,
            $utente
        );

        $conflitti = $service->verificaConflitti(
            $dati,
            $appello->id_appello
        );

        if ($service->haConflittiBloccanti($conflitti)) {
            return back()
                ->withErrors([
                    'conflitti' =>
                        'Impossibile modificare l’appello: '
                        . 'sono presenti conflitti bloccanti.',
                ])
                ->withInput()
                ->with('conflict_warnings', $conflitti);
        }

        $appello->update($dati['attributi']);

        $messaggio = 'Appello modificato correttamente.';

        if ($conflitti !== []) {
            $messaggio .= ' Sono presenti conflitti non '
                . 'bloccanti segnalati dal sistema.';
        }

        return redirect()
            ->route('docente.appelli.index')
            ->with('success', $messaggio)
            ->with('conflict_warnings', $conflitti);
    }

    public function destroy(
        Request $request,
        int $id,
        AppelloService $service
    ): RedirectResponse {
        $appello = Appello::query()
            ->where(
                'id_docente',
                $request->user()->id_utente
            )
            ->with('sessione')
            ->findOrFail($id);

        if (! $service->docentePuoOperare(
            $appello->sessione
        )) {
            return back()->withErrors([
                'id_sessione' =>
                    $service->messaggioPeriodoDocente(
                        $appello->sessione
                    ),
            ]);
        }

        $appello->delete();

        return redirect()
            ->route('docente.appelli.index')
            ->with(
                'success',
                'Appello eliminato correttamente.'
            );
    }
}

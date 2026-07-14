<?php

namespace App\Http\Controllers;

use App\Models\Appello;
use App\Models\Aula;
use App\Models\DocenteInsegnamento;
use App\Models\Insegnamento;
use App\Models\SessioneEsame;
use App\Models\Utente;
use App\Services\AppelloService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAppelloController extends Controller
{
    public function index(
        Request $request,
        AppelloService $service
    ): View {
        $sessioni = SessioneEsame::query()
            ->orderByDesc('data_inizio')
            ->get();

        $docenti = Utente::query()
            ->where('ruolo', 'docente')
            ->where('attivo', true)
            ->orderBy('cognome')
            ->orderBy('nome')
            ->get();

        $insegnamenti = Insegnamento::query()
            ->where('insegnamenti.attivo', true)
            ->whereHas(
                'corso',
                fn ($query) => $query->where('attivo', true)
            )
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

        $aule = Aula::query()
            ->where('attiva', true)
            ->orderBy('edificio')
            ->orderBy('nome')
            ->get();

        $associazioni = DocenteInsegnamento::query()
            ->get(['id_docente', 'id_insegnamento'])
            ->map(fn ($riga) => [
                'id_docente' => (int) $riga->id_docente,
                'id_insegnamento' => (int) $riga->id_insegnamento,
            ])
            ->values();

        $filtroSessione = max(
            0,
            $request->integer('filtro_sessione')
        );
        $filtroDocente = max(
            0,
            $request->integer('filtro_docente')
        );
        $filtroInsegnamento = max(
            0,
            $request->integer('filtro_insegnamento')
        );

        $filtroTipologiaRichiesto = $request
            ->string('filtro_tipologia')
            ->toString();

        $filtroTipologia = in_array(
            $filtroTipologiaRichiesto,
            AppelloService::TIPOLOGIE,
            true
        ) ? $filtroTipologiaRichiesto : '';

        $filtroData = $request
            ->string('filtro_data')
            ->toString();

        if (
            $filtroData !== ''
            && ! preg_match(
                '/^\d{4}-\d{2}-\d{2}$/',
                $filtroData
            )
        ) {
            $filtroData = '';
        }

        $appelli = Appello::query()
            ->with([
                'sessione',
                'insegnamento.corso',
                'docente',
                'aula',
            ])
            ->when(
                $filtroSessione > 0,
                fn ($query) => $query->where(
                    'id_sessione',
                    $filtroSessione
                )
            )
            ->when(
                $filtroDocente > 0,
                fn ($query) => $query->where(
                    'id_docente',
                    $filtroDocente
                )
            )
            ->when(
                $filtroInsegnamento > 0,
                fn ($query) => $query->where(
                    'id_insegnamento',
                    $filtroInsegnamento
                )
            )
            ->when(
                $filtroTipologia !== '',
                fn ($query) => $query->where(
                    'tipologia',
                    $filtroTipologia
                )
            )
            ->when(
                $filtroData !== '',
                fn ($query) => $query->whereDate(
                    'data_appello',
                    $filtroData
                )
            )
            ->orderBy('data_appello')
            ->orderBy('ora_inizio')
            ->get();

        $filtriAttivi =
            $filtroSessione > 0
            || $filtroDocente > 0
            || $filtroInsegnamento > 0
            || $filtroTipologia !== ''
            || $filtroData !== '';

        return view('admin.appelli.index', [
            'sessioni' => $sessioni,
            'docenti' => $docenti,
            'insegnamenti' => $insegnamenti,
            'aule' => $aule,
            'associazioni' => $associazioni,
            'appelli' => $appelli,
            'tipologie' => AppelloService::TIPOLOGIE,
            'timeSlots' => $service->timeSlots(),
            'filtroSessione' => $filtroSessione,
            'filtroDocente' => $filtroDocente,
            'filtroInsegnamento' => $filtroInsegnamento,
            'filtroTipologia' => $filtroTipologia,
            'filtroData' => $filtroData,
            'filtriAttivi' => $filtriAttivi,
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
            ->route('admin.appelli.index')
            ->with('success', $messaggio)
            ->with('conflict_warnings', $conflitti);
    }

    public function update(
        Request $request,
        int $id,
        AppelloService $service
    ): RedirectResponse {
        $appello = Appello::findOrFail($id);

        $dati = $service->preparaDati(
            $request,
            $request->user()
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
            ->route('admin.appelli.index')
            ->with('success', $messaggio)
            ->with('conflict_warnings', $conflitti);
    }

    public function destroy(int $id): RedirectResponse
    {
        $appello = Appello::findOrFail($id);
        $appello->delete();

        return redirect()
            ->route('admin.appelli.index')
            ->with(
                'success',
                'Appello eliminato correttamente.'
            );
    }
}

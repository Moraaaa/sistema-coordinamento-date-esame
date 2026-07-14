<?php

namespace App\Http\Controllers;

use App\Models\Appello;
use App\Models\SessioneEsame;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocenteDashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $utente = $request->user();
        $oggi = Carbon::today();

        $insegnamenti = $utente->insegnamenti()
            ->where('insegnamenti.attivo', true)
            ->whereHas(
                'corso',
                fn ($query) => $query->where('attivo', true)
            )
            ->with('corso')
            ->orderBy('insegnamenti.nome')
            ->get();

        $totInsegnamenti = $insegnamenti->count();
        $totAppelli = $utente->appelli()->count();
        $totSessioniAttive = SessioneEsame::query()
            ->where('stato', 'attiva')
            ->count();

        $sessioniDaControllare = SessioneEsame::query()
            ->where('stato', 'attiva')
            ->whereDate('inizio_inserimento', '<=', $oggi)
            ->orderBy('fine_inserimento')
            ->get();

        $conteggiAppelli = [];

        if (
            $sessioniDaControllare->isNotEmpty()
            && $insegnamenti->isNotEmpty()
        ) {
            $righeConteggio = Appello::query()
                ->selectRaw(
                    'id_sessione, id_insegnamento, COUNT(*) AS totale'
                )
                ->where('id_docente', $utente->id_utente)
                ->whereIn(
                    'id_sessione',
                    $sessioniDaControllare->pluck('id_sessione')
                )
                ->whereIn(
                    'id_insegnamento',
                    $insegnamenti->pluck('id_insegnamento')
                )
                ->groupBy('id_sessione', 'id_insegnamento')
                ->get();

            foreach ($righeConteggio as $riga) {
                $conteggiAppelli[$riga->id_sessione]
                    [$riga->id_insegnamento] = (int) $riga->totale;
            }
        }

        $avvisiAppelli = [];

        foreach ($sessioniDaControllare as $sessione) {
            foreach ($insegnamenti as $insegnamento) {
                $appelliInseriti = $conteggiAppelli[$sessione->id_sessione]
                    [$insegnamento->id_insegnamento] ?? 0;

                $appelliRichiesti
                    = (int) $sessione->min_appelli_per_insegnamento;

                if ($appelliInseriti >= $appelliRichiesti) {
                    continue;
                }

                $statoPeriodo = $oggi->betweenIncluded(
                    $sessione->inizio_inserimento,
                    $sessione->fine_inserimento
                )
                    ? 'aperto'
                    : 'scaduto';

                $avvisiAppelli[] = [
                    'nome_sessione' => $sessione->nome,
                    'inizio_inserimento' =>
                        $sessione->inizio_inserimento,
                    'fine_inserimento' => $sessione->fine_inserimento,
                    'nome_insegnamento' => $insegnamento->nome,
                    'anno' => (int) $insegnamento->anno,
                    'semestre' => (int) $insegnamento->semestre,
                    'nome_corso' => $insegnamento->corso->nome,
                    'appelli_inseriti' => $appelliInseriti,
                    'appelli_richiesti' => $appelliRichiesti,
                    'appelli_mancanti' => max(
                        0,
                        $appelliRichiesti - $appelliInseriti
                    ),
                    'stato_periodo' => $statoPeriodo,
                ];
            }
        }

        usort(
            $avvisiAppelli,
            function (array $a, array $b): int {
                $priorita = [
                    'scaduto' => 1,
                    'aperto' => 2,
                ];

                return [
                    $priorita[$a['stato_periodo']] ?? 3,
                    $a['fine_inserimento']->format('Y-m-d'),
                    $a['nome_sessione'],
                    $a['nome_insegnamento'],
                ] <=> [
                    $priorita[$b['stato_periodo']] ?? 3,
                    $b['fine_inserimento']->format('Y-m-d'),
                    $b['nome_sessione'],
                    $b['nome_insegnamento'],
                ];
            }
        );

        $totAvvisi = count($avvisiAppelli);
        $totAvvisiScaduti = collect($avvisiAppelli)
            ->where('stato_periodo', 'scaduto')
            ->count();

        return view('docente.dashboard', compact(
            'totInsegnamenti',
            'totAppelli',
            'totSessioniAttive',
            'avvisiAppelli',
            'totAvvisi',
            'totAvvisiScaduti'
        ));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Appello;
use App\Models\Aula;
use App\Models\CorsoStudio;
use App\Models\Insegnamento;
use App\Models\SessioneEsame;
use App\Models\Utente;
use Carbon\Carbon;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        $totDocenti = Utente::docenti()->attivi()->count();
        $totCorsi = CorsoStudio::attivi()->count();
        $totInsegnamenti = Insegnamento::attivi()->count();
        $totAule = Aula::attive()->count();
        $totSessioni = SessioneEsame::count();
        $totAppelli = Appello::count();

        $sessioniAttive = SessioneEsame::query()
            ->where('stato', 'attiva')
            ->orderByDesc('data_inizio')
            ->get();

        $insegnamenti = Insegnamento::query()
            ->attivi()
            ->whereHas('corso', function ($query) {
                $query->where('attivo', true);
            })
            ->with([
                'corso',
                'docenti' => function ($query) {
                    $query
                        ->where('utenti.attivo', true)
                        ->where('utenti.ruolo', 'docente')
                        ->orderBy('cognome')
                        ->orderBy('nome');
                },
            ])
            ->orderBy('id_corso')
            ->orderBy('anno')
            ->orderBy('semestre')
            ->orderBy('nome')
            ->get();

        $conteggiAppelli = [];

        if ($sessioniAttive->isNotEmpty()) {
            $righeConteggio = Appello::query()
                ->selectRaw(
                    'id_sessione, id_insegnamento, COUNT(*) AS numero_appelli'
                )
                ->whereIn(
                    'id_sessione',
                    $sessioniAttive->pluck('id_sessione')
                )
                ->groupBy('id_sessione', 'id_insegnamento')
                ->get();

            foreach ($righeConteggio as $riga) {
                $conteggiAppelli[$riga->id_sessione][$riga->id_insegnamento]
                    = (int) $riga->numero_appelli;
            }
        }

        $completamentoSessioni = [];

        foreach ($sessioniAttive as $sessione) {
            $completi = [];
            $incompleti = [];
            $totaleAppelli = 0;
            $minimo = (int) $sessione->min_appelli_per_insegnamento;

            foreach ($insegnamenti as $insegnamento) {
                $numeroAppelli = $conteggiAppelli[$sessione->id_sessione]
                    [$insegnamento->id_insegnamento] ?? 0;

                $totaleAppelli += $numeroAppelli;

                $dettaglio = [
                    'nome_insegnamento' => $insegnamento->nome,
                    'nome_corso' => $insegnamento->corso->nome,
                    'anno' => (int) $insegnamento->anno,
                    'semestre' => (int) $insegnamento->semestre,
                    'numero_appelli' => $numeroAppelli,
                    'min_appelli' => $minimo,
                    'appelli_mancanti' => max(
                        0,
                        $minimo - $numeroAppelli
                    ),
                    'docenti_associati' => $insegnamento->docenti
                        ->map(
                            fn ($docente) =>
                                $docente->cognome . ' ' . $docente->nome
                        )
                        ->implode(', '),
                ];

                if ($numeroAppelli >= $minimo) {
                    $completi[] = $dettaglio;
                } else {
                    $incompleti[] = $dettaglio;
                }
            }

            $totaleInsegnamenti = $insegnamenti->count();
            $numeroCompleti = count($completi);
            $percentuale = $totaleInsegnamenti > 0
                ? (int) round(
                    ($numeroCompleti / $totaleInsegnamenti) * 100
                )
                : 0;

            $statoOperativo = $this->statoOperativoSessione($sessione);

            $completamentoSessioni[] = [
                'sessione' => $sessione,
                'stato_operativo' => $statoOperativo,
                'classe_criticita' => $this->classeCriticita(
                    $statoOperativo
                ),
                'totale_insegnamenti' => $totaleInsegnamenti,
                'insegnamenti_completi' => $numeroCompleti,
                'insegnamenti_incompleti' => count($incompleti),
                'totale_appelli' => $totaleAppelli,
                'percentuale' => $percentuale,
                'completi' => $completi,
                'incompleti' => $incompleti,
            ];
        }

        $sessioniDaCompletare = collect($completamentoSessioni)
            ->where('insegnamenti_incompleti', '>', 0)
            ->count();

        $statiSessioni = [];

        foreach ($sessioniAttive as $sessione) {
            $statiSessioni[$sessione->id_sessione]
                = $this->statoOperativoSessione($sessione);
        }

        return view('admin.dashboard', compact(
            'totDocenti',
            'totCorsi',
            'totInsegnamenti',
            'totAule',
            'totSessioni',
            'totAppelli',
            'sessioniAttive',
            'sessioniDaCompletare',
            'statiSessioni',
            'completamentoSessioni'
        ));
    }

    private function statoOperativoSessione(
        SessioneEsame $sessione
    ): array {
        $oggi = Carbon::today();

        if ($sessione->stato !== 'attiva') {
            return [
                'label' => 'Non visibile',
                'class' => 'muted',
                'descrizione' => 'La sessione non è attiva nel sistema.',
            ];
        }

        if ($oggi->betweenIncluded(
            $sessione->data_inizio,
            $sessione->data_fine
        )) {
            return [
                'label' => 'Sessione in corso',
                'class' => 'success',
                'descrizione' =>
                    'Il periodo degli esami è attualmente in corso.',
            ];
        }

        if ($oggi->greaterThan($sessione->data_fine)) {
            return [
                'label' => 'Sessione conclusa',
                'class' => 'muted',
                'descrizione' => 'Il periodo degli esami è terminato.',
            ];
        }

        if ($oggi->lessThan($sessione->inizio_inserimento)) {
            return [
                'label' => 'Inserimento non aperto',
                'class' => 'muted',
                'descrizione' =>
                    'La sessione è visibile, ma il periodo di '
                    . 'inserimento non è ancora iniziato.',
            ];
        }

        if ($oggi->lessThanOrEqualTo($sessione->fine_inserimento)) {
            return [
                'label' => 'Inserimento aperto',
                'class' => 'warning',
                'descrizione' =>
                    'I docenti possono ancora inserire o modificare '
                    . 'gli appelli.',
            ];
        }

        return [
            'label' => 'Inserimento chiuso',
            'class' => 'info',
            'descrizione' =>
                'Il periodo di inserimento è terminato, ma la '
                . 'sessione d’esame non è ancora iniziata.',
        ];
    }

    private function classeCriticita(array $statoOperativo): string
    {
        return match ($statoOperativo['class']) {
            'muted' => 'muted',
            'warning' => 'warning',
            default => 'danger',
        };
    }
}

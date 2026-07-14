<?php

namespace App\Http\Controllers;

use App\Models\Appello;
use App\Models\SessioneEsame;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CalendarioController extends Controller
{
    public function adminIndex(): View
    {
        return view('admin.calendario.index', [
            'sessioni' => $this->sessioni(),
        ]);
    }

    public function docenteIndex(): View
    {
        return view('docente.calendario.index', [
            'sessioni' => $this->sessioni(),
        ]);
    }

    public function adminData(Request $request): JsonResponse
    {
        $idSessione = $this->validaFiltroSessione($request);

        $appelli = $this->queryCalendario($idSessione)
            ->get()
            ->map(function (Appello $appello): array {
                return [
                    'id_appello' => $appello->id_appello,
                    'data_appello' =>
                        $appello->data_appello->format('Y-m-d'),
                    'ora_inizio' =>
                        substr($appello->ora_inizio, 0, 5),
                    'ora_fine' =>
                        substr($appello->ora_fine, 0, 5),
                    'tipologia' => $appello->tipologia,
                    'note' => $appello->note,

                    'id_sessione' =>
                        $appello->sessione->id_sessione,
                    'nome_sessione' =>
                        $appello->sessione->nome,
                    'stato_sessione' =>
                        $appello->sessione->stato,

                    'nome_insegnamento' =>
                        $appello->insegnamento->nome,
                    'anno' => (int) $appello->insegnamento->anno,
                    'semestre' =>
                        (int) $appello->insegnamento->semestre,
                    'cfu' => (int) $appello->insegnamento->cfu,
                    'nome_corso' =>
                        $appello->insegnamento->corso->nome,

                    'nome_docente' =>
                        $appello->docente->nome,
                    'cognome_docente' =>
                        $appello->docente->cognome,
                    'email_docente' =>
                        $appello->docente->email,

                    'nome_aula' => $appello->aula->nome,
                    'edificio_aula' =>
                        $appello->aula->edificio,
                    'capienza_aula' =>
                        (int) $appello->aula->capienza,
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'appelli' => $appelli,
        ]);
    }

    public function docenteData(Request $request): JsonResponse
    {
        $idSessione = $this->validaFiltroSessione($request);
        $idDocente = $request->user()->id_utente;

        $appelli = $this->queryCalendario($idSessione)
            ->get()
            ->map(function (Appello $appello) use ($idDocente): array {
                $proprio =
                    (int) $appello->id_docente === (int) $idDocente;

                /*
                 * Per gli appelli degli altri docenti il JSON espone
                 * esclusivamente data e fascia oraria occupata.
                 */
                if (! $proprio) {
                    return [
                        'proprio' => false,
                        'data_appello' =>
                            $appello->data_appello->format('Y-m-d'),
                        'ora_inizio' =>
                            substr($appello->ora_inizio, 0, 5),
                        'ora_fine' =>
                            substr($appello->ora_fine, 0, 5),
                        'stato' => 'Occupato',
                    ];
                }

                return [
                    'id_appello' => $appello->id_appello,
                    'proprio' => true,
                    'data_appello' =>
                        $appello->data_appello->format('Y-m-d'),
                    'ora_inizio' =>
                        substr($appello->ora_inizio, 0, 5),
                    'ora_fine' =>
                        substr($appello->ora_fine, 0, 5),
                    'nome_sessione' =>
                        $appello->sessione->nome,
                    'stato_sessione' =>
                        $appello->sessione->stato,
                    'tipologia' => $appello->tipologia,
                    'note' => $appello->note,
                    'nome_insegnamento' =>
                        $appello->insegnamento->nome,
                    'anno' => (int) $appello->insegnamento->anno,
                    'semestre' =>
                        (int) $appello->insegnamento->semestre,
                    'cfu' => (int) $appello->insegnamento->cfu,
                    'nome_corso' =>
                        $appello->insegnamento->corso->nome,
                    'nome_aula' => $appello->aula->nome,
                    'edificio_aula' =>
                        $appello->aula->edificio,
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'appelli' => $appelli,
        ]);
    }

    private function sessioni()
    {
        return SessioneEsame::query()
            ->orderByDesc('data_inizio')
            ->get();
    }

    private function validaFiltroSessione(Request $request): int
    {
        $dati = $request->validate([
            'id_sessione' => [
                'nullable',
                'integer',
                Rule::exists('sessioni_esame', 'id_sessione'),
            ],
        ], [
            'id_sessione.integer' =>
                'Il filtro sessione non è valido.',
            'id_sessione.exists' =>
                'La sessione selezionata non esiste.',
        ]);

        return isset($dati['id_sessione'])
            ? (int) $dati['id_sessione']
            : 0;
    }

    private function queryCalendario(int $idSessione)
    {
        return Appello::query()
            ->with([
                'sessione',
                'insegnamento.corso',
                'docente',
                'aula',
            ])
            ->when(
                $idSessione > 0,
                fn ($query) => $query->where(
                    'id_sessione',
                    $idSessione
                )
            )
            ->orderBy('data_appello')
            ->orderBy('ora_inizio')
            ->orderBy('id_appello');
    }
}

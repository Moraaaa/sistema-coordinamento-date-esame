<?php

namespace App\Http\Controllers;

use App\Models\Appello;
use App\Services\AppelloService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AppelloConflictController extends Controller
{
    public function __invoke(
        Request $request,
        AppelloService $service
    ): JsonResponse {
        $utente = $request->user();

        $request->validate([
            'id_appello' => [
                'nullable',
                'integer',
            ],
        ]);

        $idAppello = $request->filled('id_appello')
            ? (int) $request->input('id_appello')
            : null;

        if ($idAppello !== null) {
            $query = Appello::query()
                ->where('id_appello', $idAppello);

            if ($utente->isDocente()) {
                $query->where(
                    'id_docente',
                    $utente->id_utente
                );
            }

            if (! $query->exists()) {
                abort(403, 'Appello non autorizzato.');
            }
        }

        $dati = $service->preparaDati(
            $request,
            $utente,
            false
        );

        $conflitti = $service->verificaConflitti(
            $dati,
            $idAppello
        );

        return response()->json([
            'success' => true,
            'ha_conflitti' => $conflitti !== [],
            'ha_conflitti_bloccanti' =>
                $service->haConflittiBloccanti($conflitti),
            'conflitti' => $conflitti,
            'messaggio' => $conflitti !== []
                ? 'Sono stati rilevati conflitti.'
                : 'Nessun conflitto rilevato.',
        ]);
    }
}

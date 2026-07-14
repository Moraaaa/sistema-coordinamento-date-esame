<?php

namespace App\Http\Controllers;

use App\Models\Insegnamento;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocenteInsegnamentoController extends Controller
{
    public function index(Request $request): View
    {
        $idDocente = $request->user()->id_utente;

        $insegnamenti = Insegnamento::query()
            ->whereHas(
                'docenti',
                fn ($query) => $query->where(
                    'utenti.id_utente',
                    $idDocente
                )
            )
            ->with('corso')
            ->withCount([
                'appelli as numero_appelli' =>
                    fn ($query) => $query->where(
                        'id_docente',
                        $idDocente
                    ),
            ])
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
            'docente.insegnamenti.index',
            compact('insegnamenti')
        );
    }
}

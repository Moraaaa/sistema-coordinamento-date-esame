<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $utente = $request->user();

        if ($utente->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($utente->isDocente()) {
            return redirect()->route('docente.dashboard');
        }

        abort(403, 'Ruolo utente non riconosciuto.');
    }
}

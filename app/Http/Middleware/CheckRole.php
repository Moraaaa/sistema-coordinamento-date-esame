<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$ruoli
    ): Response|RedirectResponse {
        $utente = $request->user();

        if (! $utente) {
            return redirect()->route('login');
        }

        if (! $utente->attivo) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->with(
                    'error',
                    'Il tuo account è stato disattivato.'
                );
        }

        if (! in_array($utente->ruolo, $ruoli, true)) {
            return redirect()
                ->route('home')
                ->with(
                    'error',
                    'Non sei autorizzato ad accedere a questa sezione.'
                );
        }

        return $next($request);
    }
}

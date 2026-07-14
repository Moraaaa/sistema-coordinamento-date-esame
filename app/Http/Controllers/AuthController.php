<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => strtolower(
                trim((string) $request->input('email'))
            ),
        ]);

        $credenziali = $request->validate(
            [
                'email' => ['required', 'email'],
                'password' => ['required', 'string'],
            ],
            [
                'email.required' => 'Inserisci l’indirizzo email.',
                'email.email' => 'Inserisci un indirizzo email valido.',
                'password.required' => 'Inserisci la password.',
            ]
        );

        $autenticato = Auth::attempt([
            'email' => $credenziali['email'],
            'password' => $credenziali['password'],
            'attivo' => true,
        ]);

        if (! $autenticato) {
            return back()
                ->withErrors([
                    'email' => 'Credenziali non valide.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Logout effettuato correttamente.');
    }
}

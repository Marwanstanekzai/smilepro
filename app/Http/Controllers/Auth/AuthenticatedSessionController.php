<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Toon de inlogpagina.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Verwerk een inlogpoging en stuur de gebruiker door naar de eigen rolomgeving.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (! Auth::attempt([...$credentials, 'is_active' => true], $remember)) {
            return back()
                ->withErrors([
                    'email' => 'Deze inloggegevens zijn onjuist. Controleer uw e-mailadres en wachtwoord.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = $request->user();
        $user->loadMissing('role');

        return redirect()->route($user->dashboardRouteName());
    }

    /**
     * Log de huidige gebruiker veilig uit en vernieuw sessie & CSRF-token.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('status', 'U bent veilig uitgelogd.');
    }
}

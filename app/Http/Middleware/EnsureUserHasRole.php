<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Controleer server-side of de ingelogde gebruiker een van de toegestane rollen heeft.
     *
     * @param  string  ...$roles  Toegestane rol-slugs (bijv. patient, dentist, assistant, admin)
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        $userRole = $user->role?->slug ?? ($user->role ?? null);

        if (! is_string($userRole) || ! in_array($userRole, $roles, true)) {
            abort(403, 'Je hebt geen toegang tot deze pagina.');
        }

        return $next($request);
    }
}

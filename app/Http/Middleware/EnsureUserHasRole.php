<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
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
            if ($request->expectsJson()) {
                abort(401, 'Niet geauthenticeerd.');
            }

            if (Route::has('login')) {
                return redirect()->guest(route('login'));
            }

            abort(403, 'Je moet ingelogd zijn om deze pagina te bekijken.');
        }

        $roleAttribute = $user->role ?? null;
        $userRole = is_object($roleAttribute) ? ($roleAttribute->slug ?? null) : $roleAttribute;

        if (! is_string($userRole) || ! in_array($userRole, $roles, true)) {
            abort(403, 'Je hebt geen toegang tot deze pagina.');
        }

        return $next($request);
    }
}

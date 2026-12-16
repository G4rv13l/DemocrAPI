<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Protège les routes qui modifient la base (ajout, modification, suppression).
// La clé est cherchée dans l'en-tête X-API-Key (appels à l'API)
// ou dans le champ "api_key" (formulaires du site).
class CheckApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $expected = (string) config('services.democrapi.api_key');
        $given = (string) ($request->header('X-API-Key') ?? $request->input('api_key', ''));

        // Si aucune clé n'est configurée dans le .env, on refuse tout :
        // mieux vaut bloquer que laisser la base ouverte par erreur.
        // hash_equals compare les deux textes en temps constant (bonne pratique de sécurité).
        if ($expected === '' || ! hash_equals($expected, $given)) {
            if ($request->is('api/*')) {
                return response()->json(['message' => 'Invalid or missing API key.'], 401);
            }

            return back()
                ->withErrors(['api_key' => 'Invalid or missing API key.'])
                ->withInput($request->except('api_key'));
        }

        return $next($request);
    }
}

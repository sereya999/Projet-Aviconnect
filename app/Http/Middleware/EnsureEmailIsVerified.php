<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureEmailIsVerified
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Si l'utilisateur n'est pas connecté
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Si l'email n'est pas vérifié
        if (!Auth::user()->hasVerifiedEmail()) {
            // Si c'est une requête AJAX ou API → réponse JSON
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Votre email doit être vérifié.'], 403);
            }

            // Sinon, redirige vers la page de vérification
            return redirect()->route('verification.notice')
                ->with('status', 'Veuillez vérifier votre adresse email avant de continuer.');
        }

        return $next($request);
    }
}
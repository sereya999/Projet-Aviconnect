<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Admin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifie si l'utilisateur est connecté
        if (!auth()->check()) {
            return redirect('/login')->with('error', 'Vous devez être connecté.');
        }

        $user = auth()->user();

        // Autorise l'accès si l'utilisateur est admin OU superadmin
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            return $next($request);
        }

        // Sinon : accès refusé
        return redirect('/dashboard')->with('error', 'Accès réservé aux administrateurs.');
    }
}
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserOrSuperAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
//    public function handle(Request $request, Closure $next)
//     {
//         $user = auth()->user();

//         if(!$user) {
//             abort(403);
//         }
//         if ($user && ($user->role === 'user' || $user->role === 'super_admin')) {
//             return $next($request);
//         }

//         abort(403, 'Accès non autorisé.');
//     }
// app/Http/Middleware/UserOrSuperadmin.php

public function handle(Request $request, Closure $next)
{
    $user = auth()->user();

    if (in_array($user->role, ['user', 'admin', 'super_admin'])) {
        return $next($request);
    }

    abort(403, 'Accès non autorisé.');
}

}

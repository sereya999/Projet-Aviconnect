<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/admin/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('guest')->except('logout');
        // $this->middleware('auth')->only('logout');
    }


protected function authenticated(Request $request, $user)
{
    // Si l'utilisateur n'a pas vérifié son email → redirige vers /email/verify
    if (!$user->hasVerifiedEmail()) {
        auth()->logout(); // Déconnexion pour sécurité
        return redirect('/email/verify')
            ->with('status', 'Veuillez vérifier votre adresse email avant de vous connecter.');
    }

    // 1. On regarde d'abord s'il y a une URL "intended" (page précédente)
        if ($request->session()->has('url.intended')) {
            $intended = $request->session()->pull('url.intended');

            // Sécurité : on vérifie que c'est une URL interne
            if (filter_var($intended, FILTER_VALIDATE_URL) &&
                parse_url($intended, PHP_URL_HOST) === parse_url(url('/'), PHP_URL_HOST)) {
                return redirect($intended);
            }
        }

    // Si tout est bon → redirection selon le rôle
    if ($user->isSuperAdmin() || $user->isAdmin()) {
        return redirect()->route('dashboard'); // ou 'admin.dashboard' si tu as un nom différent
    }

    // Utilisateur normal → même dashboard ou page publique
    return redirect()->route('dashboard');
}

// Ou dans la méthode showLoginForm
public function showLoginForm(Request $request)
{
    // Stocker l'URL de redirection si présente dans l'URL
    if ($request->has('redirect')) {
        session(['redirect_after_login' => urldecode($request->redirect)]);
    } else if ($request->session()->has('url.intended')) {
        session(['redirect_after_login' => $request->session()->get('url.intended')]);
    }
    
    return view('auth.login');
}
}

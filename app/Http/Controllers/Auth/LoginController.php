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
    protected $redirectTo = '/dashboard';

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
    // Rediriger vers la page stockée ou dashboard par défaut
    if ($request->session()->has('redirect_after_login')) {
        $redirectUrl = $request->session()->get('redirect_after_login');
        $request->session()->forget('redirect_after_login');
        return redirect($redirectUrl);
    }
    
    return redirect()->intended($this->redirectPath());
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

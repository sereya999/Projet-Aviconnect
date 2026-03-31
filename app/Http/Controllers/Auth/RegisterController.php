<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = '/email/verify';

    public function __construct()
    {
        // $this->middleware('guest');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'terms' => ['required', 'accepted'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    protected function create(array $data)
    {
        return User::create([
            
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'user',
            'is_active' => true,
        ]);
    }

    // IMPORTANT : Ne PAS déconnecter l'utilisateur ici
    protected function registered(Request $request, $user)
    {
        // L'utilisateur reste connecté, mais on l'envoie directement sur la page de vérification
        $user->sendEmailVerificationNotification();

        // Récupération de l'URL de retour
    $returnUrl = $request->query('return_url');

    if ($returnUrl && filter_var($returnUrl, FILTER_VALIDATE_URL)) {
        return redirect($returnUrl)
            ->with('status', 'Inscription réussie ! Vérifiez votre email pour activer votre compte.');
    }

    // sinon, redirection vers la page de vérification
        return redirect('/email/verify')
            ->with('status', 'Inscription réussie ! Veuillez vérifier votre adresse email pour continuer.');
    }
}
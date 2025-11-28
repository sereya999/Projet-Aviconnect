<?php

namespace App\Http\Controllers\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SocialLoginController extends Controller
{
    public function redirect($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    public function callback($provider)
    {
        try{
            $socialUser = Socialite::driver($provider)->user();
            
            // Chercher un utilisateur par email
            $user = User::where('email', $socialUser->getEmail())->first();

            //Si l'utilisateur n'existe pas, le créer
            if(!$user){
                //créer un nouvel utilisateur
                $user = User::create([
                    'name' => $socialUser->getName() ?? $socialUser->getNickname(),
                    'email'=> $socialUser->getEmail(),
                    'password'=> Hash::make(Str::random(24)), // mot de passe aléatoire
                    'role' => 'user',
                    'is_active'=> true,
                    'email_verified_at'=> now(), //Email vérifié via OAuth
                    'provider'=> $provider,
                    'provider_id'=> $socialUser->getId(),

                ]);
            }else{
                // Mettre à jour les informations du provider
                $user->update([
                    'provider' => $provider,
                    'provider_id' => $socialUser->getId(),
                ]);
            }
            // Connecter l'utilisateur
            Auth::login($user);

             // Redirection selon le rôle
            if ($user->isSuperAdmin() || $user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('dashboard');
            
            } catch (\Exception $e) {
                \Log::error('Social login error: ' . $e->getMessage());
                return redirect()->route('login')
                    ->with('error', 'Une erreur est survenue lors de la connexion via ' . ucfirst($provider) . '. Veuillez réessayer.');
        }
    }

}

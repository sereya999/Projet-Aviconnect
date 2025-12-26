<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str; // Ajoute cette ligne

class SocialController extends Controller
{
    public function redirect($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    public function callback($provider)
    {
        try {
            // Ajoute ->stateless() ici
            $socialUser = Socialite::driver($provider)->stateless()->user();
        } catch (\Exception $e) {
            // Optionnel : pour déboguer, tu peux logger l'erreur
            // \Log::error($e->getMessage());
            return redirect('/login')->with('error', 'Erreur lors de la connexion avec ' . ucfirst($provider) . '. Détails : ' . $e->getMessage());
        }

        // Le reste reste identique
        $user = User::where('email', $socialUser->getEmail())->first();

        if (!$user) {
            $user = User::create([
                'name' => $socialUser->getName() ?? $socialUser->getNickname() ?? 'Utilisateur ' . ucfirst($provider),
                'email' => $socialUser->getEmail(),
                'password' => Hash::make(Str::random(16)), // Remplace str_random par Str::random
                $provider . '_id' => $socialUser->getId(),
                'role' => 'user',
                'is_active' => true,
                'email_verified_at' => now(),
            ]);
        } else {
            if (!$user->{$provider . '_id'}) {
                $user->update([$provider . '_id' => $socialUser->getId()]);
            }
        }

        Auth::login($user, true);

        return redirect('/admin/dashboard');
    }
}
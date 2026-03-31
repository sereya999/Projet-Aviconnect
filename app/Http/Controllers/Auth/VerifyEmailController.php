<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Verified;
use App\Models\User;

class VerifyEmailController extends Controller
{
    public function __invoke(Request $request)
    {
        // Récupère id et hash depuis l'URL : /email/verify/{id}/{hash}
        $user = User::findOrFail($request->route('id'));

        // Vérifie que le hash correspond (sécurité Laravel)
        if (! hash_equals((string) $request->route('hash'), sha1($user->getEmailForVerification()))) {
            return redirect()->route('login')->with('error', 'Lien de vérification invalide.');
        }

        // Si déjà vérifié
        if ($user->hasVerifiedEmail()) {
            return redirect()->route('login')->with('verified', true);
        }

        // Marque comme vérifié
        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        // Déconnecte l'utilisateur (important pour forcer la connexion manuelle)
        auth()->logout();

        // Redirection vers login avec message de succès
        return redirect()
            ->route('login')
            ->with('verified', 'Votre email a été vérifié avec succès ! Vous pouvez maintenant vous connecter.');
    }
}
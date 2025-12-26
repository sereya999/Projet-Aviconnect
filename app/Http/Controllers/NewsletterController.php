<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NewsletterController extends Controller
{
    public function __invoke(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $email = $request->email;

        // Si l'utilisateur est connecté, on associe à son compte
        $userId = Auth::id();

        // On évite les doublons
        $exists = NewsletterSubscriber::where('email', $email)->exists();

        if (!$exists) {
            NewsletterSubscriber::create([
                'email' => $email,
                'user_id' => $userId,
            ]);

            $message = 'Merci ! Vous êtes maintenant inscrit à notre newsletter 🎉';
        } else {
            $message = 'Cet email est déjà inscrit à la newsletter.';
        }

        return back()->with('newsletter_success', $message);
    }
}
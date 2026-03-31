<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword as ResetPasswordBase;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends ResetPasswordBase
{
    public function toMail($notifiable)
    {
        // Génère l'URL de réinitialisation
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        // Durée d'expiration (par défaut 60 minutes)
        $minutes = config('auth.passwords.' . config('auth.defaults.passwords') . '.expire', 60);

        return (new MailMessage)
            ->subject('Réinitialisation de votre mot de passe - AvisConnect')
            ->markdown('vendor.notifications.password-reset.email', [
                'actionUrl' => $url,
                'notifiable' => $notifiable,
                'minutes' => $minutes,
            ]);
    }
}
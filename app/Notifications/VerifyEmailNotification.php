<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Auth\Notifications\VerifyEmail as VerifyEmailBase;

class VerifyEmailNotification extends VerifyEmailBase
{
    // Optionnel : si tu veux pouvoir envoyer la notification en file d'attente
    // use Queueable;

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        $verificationUrl = $this->verificationUrl($notifiable);

        // Durée d'expiration (par défaut 60 minutes)
        $expirationMinutes = config('auth.verification.expire', 60);

        return (new MailMessage)
            ->subject('Vérifiez votre adresse email - AvisConnect')
            ->markdown('vendor.notifications.verification.email', [
                'url' => $verificationUrl,           // ← Important : on passe bien la variable
                'user' => $notifiable,
                'expirationMinutes' => $expirationMinutes,
            ]);
    }
};
<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Company;

class CompanyApprovedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $company;

    public function __construct(Company $company)
    {
        $this->company = $company;
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail']; // database + mail (optionnel)
    }

    public function toArray(object $notifiable): array
    {
        return [
            'company_id'   => $this->company->id,
            'company_name' => $this->company->name,
            'message'      => "Félicitations ! Votre entreprise « {$this->company->name} » a été approuvée.",
            'type'         => 'company_approved',
            'url'          => route('dashboard'), // ou dashboard admin si tu veux
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Votre entreprise a été approuvée sur AvisConnect')
            ->greeting('Bonjour ' . $notifiable->name . ' !')
            ->line("Votre demande pour l'entreprise **{$this->company->name}** a été validée par l'équipe AvisConnect.")
            ->line('Vous avez maintenant accès au tableau de bord administrateur.')
            ->action('Accéder au tableau de bord', route('dashboard'))
            ->line('Merci de participer à la communauté AvisConnect !')
            ->salutation('L\'équipe AvisConnect');
    }
}
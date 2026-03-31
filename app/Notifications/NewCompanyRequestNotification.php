<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Company;

class NewCompanyRequestNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $company;

    public function __construct(Company $company)
    {
        $this->company = $company;
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail']; // ou seulement 'database' si tu préfères
    }

    public function toArray(object $notifiable): array
    {
        return [
            'company_id'   => $this->company->id,
            'company_name' => $this->company->name,
            'user_name'    => $this->company->user->name,
            'user_email'   => $this->company->user->email,
            'message'      => "Nouvelle demande d'entreprise : {$this->company->name} par {$this->company->user->name}",
            'type'         => 'new_company_request',
            'url'          => route('superadmin.companies.pending'), // lien direct vers la liste
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Nouvelle demande d\'entreprise sur AvisConnect')
            ->greeting('Bonjour,')
            ->line("Une nouvelle demande d'entreprise vient d'être soumise :")
            ->line("**Entreprise** : {$this->company->name}")
            ->line("**Utilisateur** : {$this->company->user->name} ({$this->company->user->email})")
            ->line("**Type d'activité** : {$this->company->activity_type}")
            ->action('Voir les demandes en attente', route('superadmin.companies.pending'))
            ->line('Veuillez examiner cette demande dès que possible.')
            ->salutation('L\'équipe AvisConnect');
    }
}
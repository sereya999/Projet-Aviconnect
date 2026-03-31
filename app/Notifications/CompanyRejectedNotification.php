<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Company;

class CompanyRejectedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $company;

    public function __construct(Company $company)
    {
        $this->company = $company;
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toArray(object $notifiable): array
    {
        $reason = $this->company->rejection_reason ?? 'Aucune raison précisée';

        return [
            'company_id'   => $this->company->id,
            'company_name' => $this->company->name,
            'message'      => "Votre demande pour « {$this->company->name} » a été refusée.",
            'reason'       => $reason,
            'type'         => 'company_rejected',
            'url'          => route('company.request.create'), // pour refaire la demande
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $reason = $this->company->rejection_reason 
            ? "Motif : " . $this->company->rejection_reason 
            : "Aucune raison précisée.";

        return (new MailMessage)
            ->subject('Votre demande d\'entreprise a été refusée')
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line("Nous avons examiné votre demande pour l'entreprise **{$this->company->name}**.")
            ->line($reason)
            ->line('Vous pouvez soumettre une nouvelle demande après correction.')
            ->action('Faire une nouvelle demande', route('company.request.create'))
            ->line('N’hésitez pas à nous contacter si vous avez des questions.')
            ->salutation('L\'équipe AvisConnect');
    }
}
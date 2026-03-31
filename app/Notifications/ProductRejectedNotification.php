<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Product;

class ProductRejectedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $product;

    public function __construct(Product $product)
    {
        $this->product = $product;
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toArray(object $notifiable): array
    {
        $reason = $this->product->rejection_reason ?? 'Aucune raison précisée';

        return [
            'product_id'    => $this->product->id,
            'product_title' => $this->product->title,
            'message'       => "Votre produit « {$this->product->title} » a été refusé.",
            'reason'        => $reason,
            'type'          => 'product_rejected',
            'url'           => route('admin.products.edit', $this->product), // lien pour modifier
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $reason = $this->product->rejection_reason 
            ? "Motif : " . $this->product->rejection_reason 
            : "Aucune raison précisée.";

        return (new MailMessage)
            ->subject('Votre produit a été refusé')
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line("Nous avons examiné votre produit **{$this->product->title}**.")
            ->line($reason)
            ->line('Vous pouvez le modifier et le soumettre à nouveau.')
            ->action('Modifier le produit', route('admin.products.edit', $this->product))
            ->line('N’hésitez pas à nous contacter pour toute question.')
            ->salutation('L’équipe AvisConnect');
    }
}

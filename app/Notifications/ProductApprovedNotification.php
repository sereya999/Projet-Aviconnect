<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Product;

class ProductApprovedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $product;

    public function __construct(Product $product)
    {
        $this->product = $product;
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail']; // database + email
    }

    public function toArray(object $notifiable): array
    {
        return [
            'product_id'    => $this->product->id,
            'product_title' => $this->product->title,
            'message'       => "Félicitations ! Votre produit « {$this->product->title} » a été approuvé.",
            'type'          => 'product_approved',
            'url'           => route('products.show', $this->product), // lien vers la page publique
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Votre produit a été approuvé sur AvisConnect')
            ->greeting('Bonjour ' . $notifiable->name . ' !')
            ->line("Votre produit **{$this->product->title}** vient d’être validé par l’équipe AvisConnect.")
            ->line('Il est maintenant visible publiquement pour tous les utilisateurs.')
            ->action('Voir le produit', route('products.show', $this->product))
            ->line('Merci pour votre contribution à la plateforme !')
            ->salutation('L’équipe AvisConnect');
    }
}




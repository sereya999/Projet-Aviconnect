<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Support\Str; // ← AJOUTE ÇA !
class NewProductNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $product;

    public function __construct($product)
    {
        $this->product = $product;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'new_product',
            'product_id' => $this->product->id,
            'product_title' => $this->product->title,
            'product_image' => $this->product->media->first()?->file_path ?? null,
            'message' => "Nouveau produit ajouté : {$this->product->title}",
            'url' => route('user.show', $this->product),
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }
}
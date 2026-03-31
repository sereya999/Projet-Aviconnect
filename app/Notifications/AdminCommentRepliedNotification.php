<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Support\Str; // ← AJOUTE ÇA !

class AdminCommentRepliedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $reply;
    public $replier;


    /**
     * Create a new notification instance.
     */
    public function __construct($reply, $replier)
    {
        $this->reply = $reply;
        $this->replier = $replier;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via($notifiable)
    {
                return ['database', 'broadcast'];

    }

    /**
     * Get the mail representation of the notification.
     */
    public function toArray($notifiable)
    {
        return [
            'message'      => "{$this->replier->name} a répondu à votre commentaire",
            'replier_id'   => $this->replier->id,
            'review_id'    => $this->reply->id,           // la réponse
            'parent_id'    => $this->reply->parent_id,    // le commentaire admin
            'product_id'   => $this->reply->product_id,
            'product_title'=> $this->reply->product?->title ?? 'Produit',
            'product_slug' => $this->reply->product?->slug ?? '',
        ];
    }
}

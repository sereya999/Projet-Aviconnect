<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminCommentVotedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public bool $isLike,
        public $voter,
        public $comment
    ) {
    }

    public function via($notifiable)
    {
        return ['database']; // ou ['database', 'broadcast'] si tu veux du real-time
    }

    public function toArray($notifiable)
    {
        $action = $this->isLike ? 'aimé' : 'n\'a pas aimé';

        return [
            'message'       => "{$this->voter->name} a {$action} votre commentaire",
            'voter_id'      => $this->voter->id,
            'review_id'     => $this->comment->id,
            'product_id'    => $this->comment->product_id,
            'product_title' => $this->comment->product?->title ?? 'Produit inconnu',
            'is_like'       => $this->isLike,
        ];
    }
}
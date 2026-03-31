<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Support\Str; // ← AJOUTE ÇA !
class CommentRepliedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $reply;
    public $parentReview;
    public $product;

    public function __construct($reply, $parentReview, $product)
    {
        $this->reply = $reply;
        $this->parentReview = $parentReview;
        $this->product = $product;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast']; // Stockée en DB + en temps réel
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'comment_reply',
            'replier_id' => $this->reply->user_id,
            'replier_name' => $this->reply->user->name,
            'replier_avatar' => $this->reply->user->avatar_url,
            'parent_comment' => Str::limit($this->parentReview->comment, 50),
            'product_id' => $this->product->id,
            'product_title' => $this->product->title,
            'review_id' => $this->reply->id,
            'message' => "{$this->reply->user->name} a répondu à votre commentaire",
            'url' => route('user.show', $this->product) . '#review-' . $this->reply->id,
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }
}
<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Support\Str; // ← AJOUTE ÇA !
class CommentLikedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $review;
    public $voter;
    public $isLike;

    public function __construct($review, $voter, $isLike = true)
    {
        $this->review = $review;
        $this->voter = $voter;
        $this->isLike = $isLike;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toArray($notifiable)
    {
        $action = $this->isLike ? 'a aimé' : 'n\'a pas aimé';
        return [
            'type' => 'comment_vote',
            'voter_id' => $this->voter->id,
            'voter_name' => $this->voter->name,
            'voter_avatar' => $this->voter->avatar_url,
            'is_like' => $this->isLike, // ← AJOUTE ÇA OBLIGATOIREMENT
            'action' => $action,
            'comment_excerpt' => Str::limit($this->review->comment, 50),
            'product_id' => $this->review->product_id,
            'product_title' => $this->review->product->title,
            'review_id' => $this->review->id,
            'message' => "{$this->voter->name} {$action} votre commentaire",
            'url' => route('user.show', $this->review->product) . '#review-' . $this->review->id,
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }
}

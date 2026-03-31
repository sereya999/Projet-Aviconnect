<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class NewCommentReportNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $report;
    public $reporter;
    public $review;
    public $product;

    public function __construct($report)
    {
        $this->report = $report;
        $this->reporter = $report->reporter;
        $this->review = $report->review;
        $this->product = $this->review->product;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'new_comment_report',
            'reporter_id' => $this->reporter->id,
            'reporter_name' => $this->reporter->name,
            'reporter_avatar' => $this->reporter->avatar_url ?? asset('images/default-avatar.png'),
            'comment_excerpt' => Str::limit($this->review->comment, 60),
            'product_title' => $this->product->title,
            'product_id' => $this->product->id,
            'review_id' => $this->review->id,
            'message' => "{$this->reporter->name} a signalé un commentaire",
            'url' => route('admin.comment_reports.index'),
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }
}
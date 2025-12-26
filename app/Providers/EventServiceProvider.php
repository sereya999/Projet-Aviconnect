<?php

namespace App\Providers;

use App\Events\NewProductPublished;
use App\Listeners\SendNewProductNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        NewProductPublished::class => [
            SendNewProductNotification::class,
        ],
        // ... autres événements
        \App\Events\CommentReplied::class => [
        \App\Listeners\NotifyCommentReply::class,
    ],
    \App\Events\CommentVoted::class => [
        \App\Listeners\NotifyCommentVote::class,
    ],
    ];

    // ... reste du fichier
}
<?php

namespace App\Providers;

use App\Events\PostCreated;
use App\Events\UserConnected;
use App\Listeners\AwardXpForConnection;
use App\Listeners\AwardXpForPost;
use App\Listeners\CheckForNewBadges;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        PostCreated::class => [
            AwardXpForPost::class,
            CheckForNewBadges::class,
        ],
        UserConnected::class => [
            AwardXpForConnection::class,
            CheckForNewBadges::class,
        ],
    ];

    // ... (rest of the file)
}

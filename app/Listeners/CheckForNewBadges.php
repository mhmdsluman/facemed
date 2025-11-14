<?php

namespace App\Listeners;

use App\Events\PostCreated;
use App\Events\UserConnected;
use App\Models\Badge;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class CheckForNewBadges
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        $user = null;

        // Determine the user from the type of event
        if ($event instanceof PostCreated) {
            $user = $event->post->user;
        } elseif ($event instanceof UserConnected) {
            $user = $event->user;
        }

        // If we couldn't determine a user, stop.
        if (!$user) {
            return;
        }

        $user->loadCount(['posts', 'connections']);

        // Example: Check for 'First Post' badge
        $firstPostBadge = Badge::where('name', 'First Post')->first();
        if ($firstPostBadge && $user->posts_count === 1) {
            $user->badges()->syncWithoutDetaching($firstPostBadge->id);
        }

        // Example: Check for 'Connected' badge
        $connectedBadge = Badge::where('name', 'Connected')->first();
        if ($connectedBadge && $user->connections_count === 10) {
            $user->badges()->syncWithoutDetaching($connectedBadge->id);
        }
    }
}

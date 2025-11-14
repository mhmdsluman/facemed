<?php
namespace App\Listeners;
use App\Events\UserConnected;
class AwardXpForConnection {
    public function handle(UserConnected $event): void {
        $event->user->increment('xp_points', 25); // Award 25 XP for a new connection
    }
}

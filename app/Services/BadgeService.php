<?php

namespace App\Services;

use App\Models\User;
use App\Models\Badge;

class BadgeService
{
    public function awardBadge(User $user, string $badgeName): void
    {
        $badge = Badge::where('name', $badgeName)->first();

        if ($badge && !$user->badges->contains($badge)) {
            $user->badges()->attach($badge);
        }
    }
}

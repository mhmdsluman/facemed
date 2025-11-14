<?php

namespace App\Http\Controllers;

use App\Models\Connection;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class UserProfileController extends Controller
{
    public function show(User $user)
    {
        // eager load relations used in the profile
        $user->load([
            'specialty',
            'jobRole',
            'educations',
            'workExperiences',
            'certifications',
            'skills',
            'badges',
        ]);

        // published posts with useful relations and counts
        $posts = $user->posts()
            ->where('status', 'published')
            ->with('user.specialty', 'user.jobRole', 'comments.user')
            ->withCount(['likes', 'comments'])
            ->get();

        // Count the number of accepted connections
        $connectionsCount = $user->connections()->where('status', 'accepted')->count();

        // Get a small preview of connections for sidebar (limit 6)
        $connections = $user->connections()
            ->with('requester', 'addressee')
            ->limit(6)
            ->get()
            ->map(function ($conn) use ($user) {
                return $conn->requester_id === $user->id ? $conn->addressee : $conn->requester;
            });

        $groups = $user->groups()->limit(6)->get();

        // Determine connection status between logged-in user and profile user
        $connectionStatus = 'none';
        $loggedInUser = Auth::user();

        if ($loggedInUser) {
            if ($loggedInUser->id === $user->id) {
                $connectionStatus = 'self';
            } else {
                // find any connection record between the two users
                $connection = Connection::where(function ($query) use ($loggedInUser, $user) {
                        $query->where('requester_id', $loggedInUser->id)
                              ->where('addressee_id', $user->id);
                    })
                    ->orWhere(function ($query) use ($loggedInUser, $user) {
                        $query->where('requester_id', $user->id)
                              ->where('addressee_id', $loggedInUser->id);
                    })
                    ->first();

                if ($connection) {
                    if ($connection->status === 'accepted') {
                        $connectionStatus = 'friends';
                    } elseif ($connection->status === 'pending') {
                        $connectionStatus = $connection->requester_id === $loggedInUser->id
                            ? 'pending_sent'
                            : 'pending_received';
                    }
                }
            }
        }

        return Inertia::render('Profile/Show', [
            'profileUser' => $user,
            'posts' => $posts,
            'connectionStatus' => $connectionStatus,
            'connections' => $connections,
            'connectionsCount' => $connectionsCount,
            'groups' => $groups,
            'gamification' => $this->getGamificationData($user),
        ]);
    }

    /**
     * Calculate gamification/XP progress for the user.
     *
     * @param  \App\Models\User  $user
     * @return array
     */
    private function getGamificationData(User $user)
    {
        // XP thresholds per level (example thresholds — adjust as needed)
        $levels = [
            1 => 0,
            2 => 100,
            3 => 300,
            4 => 600,
            5 => 1000,
        ];

        // default values
        $currentLevel = 1;
        $xpOfCurrentLevel = $levels[1];
        $xpForNextLevel = $levels[2] ?? $levels[1];

        // find current level and next-level threshold
        foreach ($levels as $level => $xpThreshold) {
            if ($user->xp_points >= $xpThreshold) {
                $currentLevel = $level;
                $xpOfCurrentLevel = $xpThreshold;
                $xpForNextLevel = $levels[$level + 1] ?? $xpThreshold;
            } else {
                break;
            }
        }

        $xpIntoLevel = max(0, $user->xp_points - $xpOfCurrentLevel);
        $xpNeededForLevel = max(0, $xpForNextLevel - $xpOfCurrentLevel);
        $xpProgressPercent = $xpNeededForLevel > 0 ? ($xpIntoLevel / $xpNeededForLevel) * 100 : 100;

        return [
            'level' => $currentLevel,
            'xp_progress_percent' => $xpProgressPercent,
            'points_to_next_level' => max(0, $xpForNextLevel - $user->xp_points),
        ];
    }
}

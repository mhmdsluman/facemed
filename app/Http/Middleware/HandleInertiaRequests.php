<?php

namespace App\Http\Middleware;

use App\Models\Connection;
use App\Models\Group;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array
     */
    public function share(Request $request): array
    {
        // start with parent shares so we don't lose default Inertia props
        $shared = parent::share($request);

        $user = Auth::user();
        $pendingRequests = collect();
        $pendingRequestsCount = 0;
        $connectionsCount = 0;
        $suggestedUsers = collect();

        if ($user) {
            // eager load useful relations for the user
            $user->load('roles', 'jobRole');

            // --- Pending requests: fetch latest few with requester info ---
            $pendingRequests = Connection::where('addressee_id', $user->id)
                ->where('status', 'pending')
                ->with('requester:id,name,profile_image,profile_image_url')
                ->latest()
                ->limit(5)
                ->get();

            $pendingRequestsCount = Connection::where('addressee_id', $user->id)
                ->where('status', 'pending')
                ->count();

            // --- Accepted connections: collect unique connected user IDs (excluding self) ---
            $acceptedConnections = Connection::where(function ($q) use ($user) {
                    $q->where('requester_id', $user->id)
                      ->orWhere('addressee_id', $user->id);
                })
                ->where('status', 'accepted')
                ->get();

            $connectionUserIds = $acceptedConnections
                ->flatMap(function ($c) {
                    return [$c->requester_id, $c->addressee_id];
                })
                ->unique()
                ->filter(function ($id) use ($user) {
                    return $id && $id !== $user->id;
                })
                ->values();

            $connectionsCount = $connectionUserIds->count();

            // --- Friend-of-friend suggestions ---
            if ($connectionUserIds->isNotEmpty()) {
                $friendConnections = Connection::where(function ($q) use ($connectionUserIds) {
                        $q->whereIn('requester_id', $connectionUserIds)
                          ->orWhereIn('addressee_id', $connectionUserIds);
                    })
                    ->where('status', 'accepted')
                    ->get();

                $friendOfFriendIds = $friendConnections
                    ->flatMap(function ($c) {
                        return [$c->requester_id, $c->addressee_id];
                    })
                    ->unique()
                    // remove direct connections and the current user
                    ->diff($connectionUserIds)
                    ->filter(function ($id) use ($user) {
                        return $id && $id !== $user->id;
                    })
                    ->values();

                if ($friendOfFriendIds->isNotEmpty()) {
                    $suggestedUsers = User::whereIn('id', $friendOfFriendIds)
                        ->with('jobRole:id,name')
                        ->inRandomOrder()
                        ->limit(5)
                        ->get(['id', 'name', 'profile_image', 'profile_image_url', 'job_role_id']);
                }
            }
        }

        // trending groups (available regardless of auth)
        $trendingGroups = Group::withCount('members')
            ->orderByDesc('members_count')
            ->limit(5)
            ->get();

        // merge everything into Inertia shared props
        return array_merge($shared, [
            'auth' => [
                'user' => $user,
            ],
            'notifications' => [
                'pending_requests' => $pendingRequests,
                'pending_requests_count' => $pendingRequestsCount,
            ],
            'shared' => [
                'connections_count' => $connectionsCount,
                'suggested_connections' => $suggestedUsers,
                'trending_groups' => $trendingGroups,
            ],
        ]);
    }
}
use Inertia\Inertia;

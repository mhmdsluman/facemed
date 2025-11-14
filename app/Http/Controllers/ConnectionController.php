<?php

namespace App\Http\Controllers;

use App\Models\Connection;
use App\Models\User;
use App\Services\BadgeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Database\Eloquent\Builder;
use App\Events\UserConnected;

class ConnectionController extends Controller
{
    protected $badgeService;

    public function __construct(BadgeService $badgeService)
    {
        $this->badgeService = $badgeService;
    }

    public function index()
    {
        $user = Auth::user();

        // Get pending requests
        $pendingRequests = Connection::where('addressee_id', $user->id)
                                    ->where('status', 'pending')
                                    ->with('requester')
                                    ->get();

        // Get accepted connections (friends)
        $acceptedConnections = Connection::where('status', 'accepted')
            ->where(function (Builder $query) use ($user) {
                $query->where('requester_id', $user->id)
                      ->orWhere('addressee_id', $user->id);
            })
            ->with(['requester:id,name,profile_image', 'addressee:id,name,profile_image'])
            ->get();

        $connections = $acceptedConnections->map(function ($conn) use ($user) {
            return $conn->requester_id === $user->id ? $conn->addressee : $conn->requester;
        });

        return Inertia::render('Connections/Index', [
            'pendingRequests' => $pendingRequests,
            'connections'     => $connections,
        ]);
    }

    public function store(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot connect with yourself.');
        }

        $existingConnection = Connection::where(function ($query) use ($user) {
            $query->where('requester_id', Auth::id())
                  ->where('addressee_id', $user->id);
        })->orWhere(function ($query) use ($user) {
            $query->where('requester_id', $user->id)
                  ->where('addressee_id', Auth::id());
        })->first();

        if ($existingConnection) {
            return back()->with('error', 'A connection request already exists or you are already connected.');
        }

        Connection::create([
            'requester_id' => Auth::id(),
            'addressee_id' => $user->id,
            'status'       => 'pending',
        ]);

        return back()->with('success', 'Connection request sent.');
    }

    /**
     * Accept a connection request.
     */
    public function update(Connection $connection)
    {
        // Ensure the logged-in user is the one who received the request
        if ($connection->addressee_id !== Auth::id()) {
            abort(403);
        }

        $connection->status = 'accepted';
        $connection->save();

        $requester = $connection->requester;
        $addressee = $connection->addressee;

        $this->checkAndAwardConnectionBadges($requester);
        $this->checkAndAwardConnectionBadges($addressee);

        // Fire the event for both users when a connection is accepted
        event(new UserConnected($requester));
        event(new UserConnected($addressee));

        return back()->with('success', 'Connection accepted.');
    }

    /**
     * Decline or remove a connection.
     */
    public function destroy(Connection $connection)
    {
        // Ensure the logged-in user is part of this connection
        if ($connection->requester_id !== Auth::id() && $connection->addressee_id !== Auth::id()) {
            abort(403);
        }

        $connection->delete();

        return back()->with('success', 'Connection declined.');
    }

    private function checkAndAwardConnectionBadges(User $user)
    {
        $connectionCount = $user->connections()->where('status', 'accepted')->count();

        if ($connectionCount === 1) {
            $this->badgeService->awardBadge($user, 'First Connection');
        } elseif ($connectionCount === 10) {
            $this->badgeService->awardBadge($user, 'Connected');
        } elseif ($connectionCount === 50) {
            $this->badgeService->awardBadge($user, 'Networker');
        }
    }
}

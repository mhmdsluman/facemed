<?php

namespace App\Http\Controllers;

use App\Models\Connection;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q');
        $loggedInUser = Auth::user();

        $users = User::query()
            ->where('verification_status', 'verified')
            ->where('id', '!=', $loggedInUser->id)
            ->when($query, function ($q, $query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('workplace', 'like', "%{$query}%");
            })
            ->with('jobRole')
            ->paginate(10);

        // Get all connection statuses between the logged-in user and the search results in one go
        $userIds = $users->pluck('id');
        $connections = Connection::where(function ($q) use ($loggedInUser, $userIds) {
            $q->where('requester_id', $loggedInUser->id)->whereIn('addressee_id', $userIds);
        })->orWhere(function ($q) use ($loggedInUser, $userIds) {
            $q->whereIn('requester_id', $userIds)->where('addressee_id', $loggedInUser->id);
        })->get();

        // Add the connection status to each user object
        $users->getCollection()->transform(function ($user) use ($loggedInUser, $connections) {
            $connection = $connections->first(function ($c) use ($user) {
                return ($c->requester_id === $user->id || $c->addressee_id === $user->id);
            });

            if (!$connection) {
                $user->connectionStatus = 'none';
            } elseif ($connection->status === 'accepted') {
                $user->connectionStatus = 'friends';
            } elseif ($connection->requester_id === $loggedInUser->id) {
                $user->connectionStatus = 'pending_sent';
            } else {
                $user->connectionStatus = 'pending_received';
            }

            return $user;
        });

        return Inertia::render('Search/Index', [
            'query' => $query,
            'users' => $users,
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Connection;
use App\Models\Group;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // --- A simpler, corrected way to get connection IDs ---
        $connections = $user->connections()->where('status', 'accepted')->get();

        $connectionIds = $connections->pluck('requester_id')
            ->merge($connections->pluck('addressee_id'))
            ->unique()
            ->except($user->id);

        // Add the logged-in user's own ID to the list to include their posts
        $feedUserIds = $connectionIds->push($user->id);

        // --- Fetch posts for the feed ---
        $posts = Post::whereIn('user_id', $feedUserIds)
                    ->where('status', 'published')
                    ->with('user.specialty', 'user.jobRole', 'comments.user')
                    ->withCount(['likes', 'comments'])
                    ->orderByRaw('created_at DESC')
                    ->get();

        // If the user's feed is empty, show posts from their specialty
        if ($posts->isEmpty()) {
            $posts = Post::where('user_id', '!=', $user->id)
                ->whereHas('user', function ($query) use ($user) {
                    $query->where('specialty_id', $user->specialty_id);
                })
                ->where('status', 'published')
                ->with('user.specialty', 'user.jobRole', 'comments.user')
                ->withCount(['likes', 'comments'])
                ->latest()
                ->take(10)
                ->get();
        }

        return Inertia::render('Dashboard', [
            'posts' => $posts,
        ]);
    }
}

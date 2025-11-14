<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class GroupController extends Controller
{
    /**
     * Display a listing of groups with member counts.
     */
    public function index()
    {
        return Inertia::render('Groups/Index', [
            'groups' => Group::withCount('members')->get(),
        ]);
    }

    /**
     * Show the form for creating a new group.
     */
    public function create()
    {
        return Inertia::render('Groups/Create');
    }

    /**
     * Store a newly created group in storage and make the creator an admin.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
        ]);

        $group = Group::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'created_by_user_id' => Auth::id(),
        ]);

        // Automatically make the creator an admin of the group
        $group->members()->attach(Auth::id(), ['role' => 'admin']);

        return redirect()->route('groups.show', $group)->with('success', 'Group created successfully.');
    }

    /**
     * Display the specified group including published posts and related data.
     * Also pass whether the current user is a member of the group.
     */
    public function show(Group $group)
{
    $group->load([
        'members:id,name,profile_image',
        'posts' => function ($query) {
            $query->where('status', 'published')
                  ->with(['user.specialty', 'user.jobRole', 'comments.user'])
                  ->withCount(['likes', 'comments'])
                  ->orderBy('created_at', 'desc'); // keep newest first
        },
    ]);

    // Safe membership check (handles unauthenticated users and missing relation)
    $isMember = false;
    if (Auth::check()) {
        $user = Auth::user();
        if (method_exists($user, 'groups')) {
            $isMember = $user->groups()->where('group_id', $group->id)->exists();
        }
    }

    return Inertia::render('Groups/Show', [
        'group'    => $group,
        'isMember' => $isMember,
    ]);
}

    public function join(Group $group)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Attach the user to the group if they are not already a member
        $group->members()->syncWithoutDetaching(Auth::id());

        return back()->with('success', 'You have joined the group.');
    }

    /**
     * Leave the group (detach user).
     */
    public function leave(Group $group)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Detach the user from the group
        $group->members()->detach(Auth::id());

        return back()->with('success', 'You have left the group.');
    }
}

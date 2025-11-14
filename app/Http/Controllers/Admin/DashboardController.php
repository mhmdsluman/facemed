<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Post; // Add this
use App\Models\Comment; // Add this
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Dashboard', [
            'pendingUsers' => User::where('verification_status', 'pending')->orderBy('created_at', 'asc')->get(),
            'reportedPosts' => Post::where('status', 'reported')->with('user')->latest()->get(),
            'reportedComments' => Comment::where('status', 'reported')->with(['user', 'post'])->latest()->get(),
        ]);
    }

    public function approve(User $user)
    {
        $user->verification_status = 'verified';
        $user->save();
        return redirect()->route('admin.dashboard')->with('success', 'User has been approved.');
    }

    public function reject(User $user)
    {
        $user->verification_status = 'rejected';
        $user->save();
        return redirect()->route('admin.dashboard')->with('success', 'User has been rejected.');
    }

    // Add the new methods below

    public function approvePost(Post $post)
    {
        $post->status = 'published';
        $post->save();
        return back()->with('success', 'Post has been approved.');
    }

    public function deletePost(Post $post)
    {
        $post->delete();
        return back()->with('success', 'Post has been deleted.');
    }

    public function approveComment(Comment $comment)
    {
        $comment->status = 'published';
        $comment->save();
        return back()->with('success', 'Comment has been approved.');
    }

    public function deleteComment(Comment $comment)
    {
        $comment->delete();
        return back()->with('success', 'Comment has been deleted.');
    }
}

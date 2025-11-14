<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class MessageController extends Controller
{
    /**
     * Show a list of the user's conversations, optionally with an active one.
     */
    public function index(Conversation $conversation = null)
    {
        $user = Auth::user();

        $conversations = $user->conversations()
                            ->with(['participants' => function ($query) use ($user) {
                                $query->where('user_id', '!=', $user->id);
                            }, 'latestMessage.user'])
                            ->get()
                            ->sortByDesc('latestMessage.created_at');

        $activeConversation = null;
        if ($conversation && $conversation->exists) {
            // Authorize: Ensure the current user is part of this conversation
            if (!$conversation->participants->contains(Auth::user())) {
                abort(403);
            }
            $activeConversation = $conversation->load('participants', 'messages.user');
        }

        return Inertia::render('Messages/Index', [
            'conversations' => $conversations->values(),
            'activeConversation' => $activeConversation,
        ]);
    }

    /**
     * Store a new message in a conversation.
     */
    public function store(Request $request, Conversation $conversation)
    {
        if (!$conversation->participants->contains(Auth::user())) {
            abort(403);
        }

        $request->validate(['content' => 'required|string']);

        $conversation->messages()->create([
            'user_id' => Auth::id(),
            'content' => $request->input('content'),
        ]);

        return back();
    }

    /**
     * Start a new one-on-one conversation with a user.
     */
    public function startConversation(Request $request, User $user)
    {
        $loggedInUser = Auth::user();

        $conversation = $loggedInUser->conversations()
            ->whereHas('participants', fn ($query) => $query->where('user_id', $user->id), '=', 1)
            ->whereHas('participants', null, '=', 2)
            ->first();

        if ($conversation) {
            return redirect()->route('messages.show', $conversation);
        }

        $newConversation = Conversation::create();
        $newConversation->participants()->attach([$loggedInUser->id, $user->id]);

        return redirect()->route('messages.show', $newConversation);
    }

    /**
     * Fetch a single conversation's data as JSON.
     */
    public function fetch(Conversation $conversation)
    {
        if (!$conversation->participants->contains(Auth::user())) {
            abort(403);
        }
        return response()->json($conversation->load('messages.user'));
    }
}

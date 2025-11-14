<?php

namespace App\Http\Controllers;

use App\Events\PostCreated;
use App\Models\Comment;
use App\Models\Group;
use App\Models\Like;
use App\Models\Post;
use App\Services\BadgeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Mews\Purifier\Facades\Purifier;

class PostController extends Controller
{
    protected $badgeService;

    public function __construct(BadgeService $badgeService)
    {
        $this->badgeService = $badgeService;
    }

    private function containsBannedWords(string $content): bool
    {
        $content = trim(strip_tags($content)); // Strip HTML for checking
        if ($content === '') {
            return false;
        }
        $bannedWords = DB::table('banned_words')->pluck('word');
        foreach ($bannedWords as $word) {
            if ($word === '') continue;
            if (stripos($content, $word) !== false) return true;
        }
        return false;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'group_id' => ['nullable', Rule::exists('groups', 'id')],
            'takeaway_title' => 'nullable|string|max:255',
            'takeaway_content' => 'nullable|string',
        ]);

        if (empty($validated['content']) && !$request->hasFile('image')) {
            return back()->withErrors(['content' => 'A post must have either text content or an image.']);
        }

        if (!empty($validated['group_id'])) {
            $group = Group::find($validated['group_id']);
            if (!$group || !$group->members->contains(Auth::user())) {
                return back()->withErrors(['error' => 'You are not a member of this group.']);
            }
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        $sanitizedContent = $validated['content'] ? Purifier::clean($validated['content']) : null;
        $status = $this->containsBannedWords($sanitizedContent ?? '') ? 'reported' : 'published';

        $post = Post::create([
            'user_id'   => Auth::id(),
            'title'     => $validated['title'] ?? null,
            'content'   => $sanitizedContent,
            'image_url' => $imagePath,
            'group_id'  => $validated['group_id'] ?? null,
            'status'    => $status,
            'takeaway_title' => $validated['takeaway_title'] ?? null,
            'takeaway_content' => $validated['takeaway_content'] ?? null,
        ]);

        $user = Auth::user();
        $postCount = $user->posts()->count();

        if ($postCount === 1) {
            $this->badgeService->awardBadge($user, 'First Post');
        } elseif ($postCount === 10) {
            $this->badgeService->awardBadge($user, 'Contributor');
        } elseif ($postCount === 50) {
            $this->badgeService->awardBadge($user, 'Author');
        }

        event(new PostCreated($post));
        return back()->with('success', 'Post created successfully.');
    }

    public function edit(Post $post)
    {
        if (Auth::id() !== $post->user_id) {
            abort(403);
        }
        return Inertia::render('Posts/Edit', ['post' => $post]);
    }

    public function update(Request $request, Post $post)
    {
        if (Auth::id() !== $post->user_id) {
            abort(403);
        }

        $validated = $request->validate([
            'content' => 'nullable|string',
            'title' => 'nullable|string|max:255'
        ]);

        if (empty($validated['content']) && !$post->image_url) {
            return back()->withErrors(['content' => 'A post must have text content if it does not have an image.']);
        }

        if (isset($validated['content'])) {
            $validated['content'] = Purifier::clean($validated['content']);
        }

        $post->update($validated);
        return redirect()->back()->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post)
    {
        $user = Auth::user();
        if ($user->id !== $post->user_id && !$user->hasRole('admin')) {
            return back()->withErrors(['error' => 'You do not have permission to delete this post.']);
        }

        if (!empty($post->image_url) && Storage::disk('public')->exists($post->image_url)) {
            Storage::disk('public')->delete($post->image_url);
        }

        $post->delete();
        return back()->with('success', 'Post deleted successfully.');
    }

    public function like(Post $post)
    {
        $post->likes()->firstOrCreate(['user_id' => Auth::id()]);
        return back();
    }

    public function unlike(Post $post)
    {
        $post->likes()->where('user_id', Auth::id())->delete();
        return back();
    }

    public function storeComment(Request $request, Post $post)
    {
        $validated = $request->validate(['content' => 'required|string|max:1000']);
        $sanitizedContent = Purifier::clean($validated['content']);
        $status = $this->containsBannedWords($sanitizedContent) ? 'reported' : 'published';

        $post->comments()->create([
            'user_id' => Auth::id(),
            'content' => $sanitizedContent,
            'status'  => $status,
        ]);

        return back()->with('success', 'Comment added successfully.');
    }

    public function destroyComment(Comment $comment)
    {
        $user = Auth::user();
        if ($user->id !== $comment->user_id && !$user->hasRole('admin')) {
            return back()->withErrors(['error' => 'You do not have permission to delete this comment.']);
        }
        $comment->delete();
        return back()->with('success', 'Comment deleted successfully.');
    }
}

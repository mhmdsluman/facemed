<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use App\Models\ResourceCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Support\Str;

class ResourceController extends Controller
{
    public function index(Request $request)
    {
        $query = Resource::query()->with('category', 'uploader:id,name');

        // Apply category filter if present in the request
        if ($request->has('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->input('category'));
            });
        }

        return Inertia::render('Resources/Index', [
            'resources' => $query->latest()->paginate(10),
            'categories' => ResourceCategory::all(),
            'currentCategory' => $request->input('category'),
        ]);
    }

    public function create()
    {
        return Inertia::render('Resources/Create', [
            'categories' => ResourceCategory::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'resource_category_id' => 'required|exists:resource_categories,id',
            'url' => 'nullable|url',
            'file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx|max:10240', // 10MB Max
        ]);

        if (empty($validated['url']) && empty($validated['file'])) {
            return back()->withErrors(['file' => 'You must provide either a file or a URL.']);
        }

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('resources', 'public');
        }

        Resource::create([
            'user_id' => Auth::id(),
            'resource_category_id' => $validated['resource_category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'url' => $validated['url'] ?? null,
            'file_path' => $filePath,
        ]);

        return redirect()->route('resources.index')->with('success', 'Resource uploaded successfully.');
    }
}

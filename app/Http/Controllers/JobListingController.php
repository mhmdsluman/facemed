<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class JobListingController extends Controller
{
    public function index()
    {
        return Inertia::render('Jobs/Index', [
            'jobListings' => JobListing::where('status', 'active')->latest()->paginate(10),
        ]);
    }

    public function show(JobListing $job)
    {
        $hasApplied = Auth::user()->jobApplications()->where('job_listing_id', $job->id)->exists();

        return Inertia::render('Jobs/Show', [
            'jobListing' => $job->load('user:id,name,workplace'),
            'hasApplied' => $hasApplied,
        ]);
    }

    public function create()
    {
        return Inertia::render('Jobs/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'employment_type' => 'required|in:full-time,part-time,contract,internship',
            'description' => 'required|string',
        ]);

        $job = Auth::user()->jobListings()->create($validated);

        return redirect()->route('jobs.show', $job)->with('success', 'Job listing created successfully.');
    }
}

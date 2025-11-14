<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobApplicationController extends Controller
{
    public function store(Request $request, JobListing $job_listing)
    {
        Auth::user()->jobApplications()->create([
            'job_listing_id' => $job_listing->id,
        ]);

        return back()->with('success', 'You have successfully applied for this job.');
    }
}

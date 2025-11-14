<?php

namespace App\Http\Controllers;

use App\Models\Specialty;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LeaderboardController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()
            ->where('verification_status', 'verified')
            ->with(['specialty:id,name', 'jobRole:id,name'])
            ->orderByDesc('xp_points');

        // Apply specialty filter if present
        if ($request->has('specialty')) {
            $query->where('specialty_id', $request->input('specialty'));
        }

        // Apply country filter if present
        if ($request->has('country')) {
            $query->where('country', $request->input('country'));
        }

        // Get a distinct list of countries from the users table for the filter dropdown
        $countries = User::select('country')->whereNotNull('country')->distinct()->orderBy('country')->pluck('country');

        return Inertia::render('Leaderboard/Index', [
            'users' => $query->paginate(15),
            'specialties' => Specialty::all(['id', 'name']),
            'countries' => $countries,
            'filters' => $request->only(['specialty', 'country']),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Specialty;
use App\Models\JobRole;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;
use PragmaRX\Countries\Package\Countries; // ## MAKE SURE THIS LINE EXISTS ##

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): Response
    {
        // Create an instance of the Countries package
        $countries = new Countries();

        return Inertia::render('Auth/Register', [
            'specialties' => Specialty::orderBy('name')->get(),
            'jobRoles' => JobRole::orderBy('name')->get(),
            // ## MAKE SURE THIS LINE IS PASSING THE COUNTRIES PROP ##
            'countries' => $countries->all()->pluck('name.common')->sort(),
        ]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'workplace' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'specialty_id' => ['required', 'exists:specialties,id'],
            'job_role_id' => ['required', 'exists:job_roles,id'],
            'verification_document' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $path = null;
        if ($request->hasFile('verification_document')) {
            $path = $request->file('verification_document')->store('verification_documents', 'public');
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'workplace' => $request->workplace,
            'country' => $request->country,
            'specialty_id' => $request->specialty_id,
            'job_role_id' => $request->job_role_id,
            'verification_document_path' => $path,
            'verification_status' => 'pending',
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('dashboard');
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Patient;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Providers\RouteServiceProvider;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'         => ['required', 'string', 'max:255'],
            'email'        => ['required', 'string', 'email', 'max:255', 'unique:' . User::class],
            'phone_number' => ['required', 'string', 'max:20'],
            'address'      => ['nullable', 'string', 'max:255'],
            'birthdate'    => ['nullable', 'date'],
            'sex'          => ['nullable', 'string', 'max:10'],
            'password'     => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Compute priority
        $age = $request->birthdate ? \Carbon\Carbon::parse($request->birthdate)->age : null;

        $priorityLevel = 5;
        $priorityLabel = "Regular";

        if ($request->is_pwd) {
            $priorityLevel = 4;
            $priorityLabel = "PWD";
        }

        if ($request->is_pregnant && $request->sex === 'female') {
            $priorityLevel = 3;
            $priorityLabel = "Pregnant";
        }

        if ($age !== null && $age >= 60) {
            $priorityLevel = 2;
            $priorityLabel = "Senior Citizen";
        }

        // Create user
        $user = User::create([
            'name'         => $request->name,
            'email'        => $request->email,
            'phone_number' => $request->phone_number,
            'role'         => 'patient',
            'password'     => Hash::make($request->password),
        ]);

        // Create patient record
        Patient::create([
            'user_id'        => $user->id,
            'address'        => $request->address,
            'birthdate'      => $request->birthdate,
            'sex'            => $request->sex,
            'priority_level' => $priorityLevel,
            'priority_label' => $priorityLabel,
        ]);

        event(new Registered($user));

        // ❗ STOP auto-login — remove this:
        // Auth::login($user);

        // Redirect user to login page instead
        return redirect()
            ->route('login')
            ->with('success', 'Registration successful! Please log in.');
    }
}

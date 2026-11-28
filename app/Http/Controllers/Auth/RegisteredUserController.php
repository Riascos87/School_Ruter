<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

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
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:60'],
        'last_name' => ['required', 'string', 'max:60'],
        'document_type' => ['required', 'in:cc,ti,ce,pasaporte,rc'],
        'document' => ['required', 'digits_between:6,10', 'unique:users,document'],
        'role' => ['required', 'in:guardian,driver,monitor,administrator'],
        'address' => ['required', 'string', 'max:250'],
        'age' => ['required', 'integer', 'between:18,75'],
        'phone' => ['required', 'digits:10'],
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'last_name' => $validated['last_name'],
        'document_type' => $validated['document_type'],
        'document' => $validated['document'],
        'role' => $validated['role'],
        'status' => $validated['role'] === 'administrator'
            ? 'pending'
            : 'active',
        'address' => $validated['address'],
        'age' => $validated['age'],
        'phone' => $validated['phone'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
    ]);

    event(new Registered($user));

    Auth::login($user);

    return redirect(route('dashboard', absolute: false));
}
}

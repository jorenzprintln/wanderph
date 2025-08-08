<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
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
        return view('welcome'); // Changed from 'auth.register' to 'welcome'
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        try {
            $request->validate([
                'first_name' => ['required', 'string', 'max:255'],
                'last_name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
                'terms' => ['required', 'accepted'], // Add terms validation
            ], [
                // Custom error messages
                'first_name.required' => 'First name is required.',
                'first_name.string' => 'First name must be a valid string.',
                'first_name.max' => 'First name must not exceed 255 characters.',
                'last_name.required' => 'Last name is required.',
                'last_name.string' => 'Last name must be a valid string.',
                'last_name.max' => 'Last name must not exceed 255 characters.',
                'email.required' => 'Email address is required.',
                'email.email' => 'Please provide a valid email address.',
                'email.unique' => 'This email address is already registered.',
                'password.required' => 'Password is required.',
                'password.confirmed' => 'Password confirmation does not match.',
                'terms.required' => 'You must agree to the Terms of Service and Privacy Policy.',
                'terms.accepted' => 'You must agree to the Terms of Service and Privacy Policy.',
            ]);

            $user = User::create([
                'name' => $request->first_name . ' ' . $request->last_name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            event(new Registered($user));
            Auth::login($user);

            // Handle AJAX requests
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Registration successful! Welcome to WanderPH.',
                    'redirect' => route('dashboard')
                ]);
            }

            return redirect()->route('dashboard');
            
        } catch (ValidationException $e) {
            // Handle AJAX requests for validation errors
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please fix the errors below.',
                    'errors' => $e->errors()
                ], 422);
            }
            
            // For non-AJAX requests, throw the exception to let Laravel handle it
            throw $e;
            
        } catch (\Exception $e) {
            // Handle other exceptions
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'An error occurred during registration. Please try again.'
                ], 500);
            }
            
            return back()->withErrors(['general' => 'An error occurred during registration.'])->withInput();
        }
    }
}
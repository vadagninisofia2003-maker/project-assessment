<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Display the registration form.
     */
    public function showRegister()
    {
        return view('auth.register');
    }


    /**
     * Register a new user.
     */
    public function register(Request $request)
    {
        // Validate the registration details on the server.
        $validated = $request->validate([
            'username' => 'required|string|max:30|unique:users,username',
            'email' => 'required|email|max:100|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Create the user and securely hash the password.
        $user = User::create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Send the user to the login page after successful registration.
        return redirect('/login')->with(
            'success',
            'Registration successful. You can now log in.'
        );
    }


    /**
     * Display the login form.
     */
    public function showLogin()
    {
        return view('auth.login');
    }


    /**
     * Authenticate an existing user.
     */
    public function login(Request $request)
    {
        // Validate the login details.
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Check the supplied credentials against the database.
        if (auth()->attempt($credentials)) {

            // Generate a new session ID after login.
            // This helps protect against session fixation attacks.
            $request->session()->regenerate();

            // Send the authenticated user to the projects page.
            return redirect('/projects');
        }

        // Return an error without revealing whether
        // the email or password was incorrect.
        return back()->withErrors([
            'email' => 'The provided email or password is incorrect.',
        ])->onlyInput('email');
    }


    /**
     * Log the current user out.
     */
    public function logout(Request $request)
    {
        // End the authenticated session.
        auth()->logout();

        // Invalidate the old session and create a new CSRF token.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Return to the public projects page.
        return redirect('/projects');
    }
}
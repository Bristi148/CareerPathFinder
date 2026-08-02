<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Creates the account AND the profile (with career goal) in one step,
    // then logs the user in and sends them to the edit form to fill in
    // the rest (education, skills, experience).
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'career_goal' => 'nullable|string|max:255',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'], // hashed automatically by the model's cast
            'role' => 'user',
        ]);

        Profile::create([
            'user_id' => $user->id,
            'career_goal' => $validated['career_goal'] ?? null,
        ]);

        Auth::login($user);

        return redirect()->route('profile.edit')
            ->with('status', 'Welcome, ' . $user->name . '! Fill in the rest of your profile below.');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Returning users land on the Dashboard, not the edit form
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        return back()
            ->withErrors(['email' => 'Those credentials do not match our records.'])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

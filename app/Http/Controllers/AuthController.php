<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\User;

class AuthController extends Controller
{
    //Show login page
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect('/'); // If already logged in, go home
        }

        return view('webpages.login');
    }

    //Handle login request
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $this->checkTooManyAttempts($request);

        $loginType = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $loginType => $request->login,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            RateLimiter::clear($this->throttleKey($request));
            $request->session()->regenerate();
            return redirect('/')->with('success', 'Welcome back!');
        }

        RateLimiter::hit($this->throttleKey($request), 60);

        return back()->withErrors([
            'login' => "Invalid $loginType or password.",
        ]);
    }

    private function throttleKey(Request $request)
    {
        return Str::lower($request->login).'|'.$request->ip();
    }

    private function checkTooManyAttempts(Request $request)
    {
        if (RateLimiter::tooManyAttempts($this->throttleKey($request), 5)) {
            abort(429, 'Too many login attempts. Try again later.');
        }
    }

    //Show signup page
    public function showSignup()
    {
        if (Auth::check()) {
            return redirect('/'); // If already logged in, go home
        }
            
        return view('webpages.signup');
    }

    //Handle registration request
    public function register(Request $request)
    {
        $request->validate([
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'fname' => $request->fname,
            'lname' => $request->lname,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        RateLimiter::hit('register:'.$request->ip(), 300);
        Auth::login($user);

        return redirect('/')->with('success', 'Account created successfully!');
    }

    //Show password recovery page
    public function showRecovery()
    {
        return view('webpages.recovery');
    }

    //Send password reset link (simplified)
    public function sendRecoveryLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with(['status' => __($status)])
            : back()->withErrors(['email' => __($status)]);
    }

    //Logout
    public function logout(Request $request)
    {
        // Delete current session from DB
        DB::table('sessions')->where('id', session()->getId())->delete();

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Logged out successfully.');
    }
}

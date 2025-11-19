<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\History;
use Illuminate\Support\Facades\Validator;

class SettingsController extends Controller
{
    //Views
    public function profile()
    {
        return view('settings.profile');
    }
    public function records()
    {
        return view('settings.records');
    }
    public function privacy()
    {
        return view('settings.privacy');
    }

    //Update profile info (fname, lname, username, email)
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->update([
            'fname' => $request->fname,
            'lname' => $request->lname,
            'username' => $request->username,
            'email' => $request->email,
        ]);

        return back()->with('success', 'Profile updated successfully.');
    }

    //Update user password
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        // Check if current password is correct
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return back()->with('success', 'Password updated successfully.');
    }

    /**
     * Clear all user history
     */
    public function clearHistory()
    {
        History::where('user_id', Auth::id())->delete();

        return back()->with('success', 'Your history has been cleared.');
    }

    //Export user data (JSON)

    public function export()
    {
        $user = Auth::user();
        $history = History::where('user_id', $user->id)->get();

        $data = [
            'user' => [
                'first_name' => $user->fname,
                'last_name' => $user->lname,
                'username' => $user->username,
                'email' => $user->email,
                'registered_at' => $user->created_at,
                'last_login' => $user->last_login ?? null,
            ],
            'history' => $history,
        ];

        $filename = 'scribblerspen-export-' . $user->username . '.json';

        return response()->streamDownload(function () use ($data) {
            echo json_encode($data, JSON_PRETTY_PRINT);
        }, $filename);
    }

    //Delete account permanently
    public function deleteAccount(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'password' => 'required'
        ]);

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'password' => 'Password is incorrect.'
            ]);
        }

        // Save ID before deleting user (important!)
        $userId = $user->id;

        // DELETE ALL USER SESSIONS
        DB::table('sessions')->where('user_id', $user->id)->delete();

        // Delete user history FIRST
        History::where('user_id', $userId)->delete();

        // Delete user safely using the ID (avoids Laravel auto-logout mid-request)
        \App\Models\User::where('id', $userId)->delete();

        // Now kill session
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/signup')->with('success', 'Your account has been permanently deleted.');
    }

}

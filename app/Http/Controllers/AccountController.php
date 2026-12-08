<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required'
        ]);

        $accounts = Account::where('email', $request->login)
            ->orWhere('username', $request->login)
            ->get();

        $matchedAccount = null;

        foreach ($accounts as $account) {
            if (Hash::check($request->password, $account->password)) {

                if ($matchedAccount != null) {
                    return back()->withErrors([
                        'login' => 'Please log in using your email.'
                    ]);
                }

                $matchedAccount = $account;
            }
        }

        if ($matchedAccount == null) {
            return back()->withErrors([
                'login' => 'Invalid credentials.'
            ]);
        }

        Auth::login($matchedAccount);

        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'full_name' => 'required',
            'email' => 'required|email|unique:accounts,email',
            'password' => 'required|min:8',
            'address' => 'required'
        ]);

        Account::create($validated);

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function showProfile()
    {
        $account = Auth::user();

        return view('profile', compact('account'));
    }

    public function updateProfile(Request $request)
    {
        $account = Auth::user();

        $request->validate([
            'username' => 'required',
            'full_name' => 'required',
            'email' => 'required|email|unique:accounts,email,' . $account->id,
            'address' => 'required'
        ]);

        $account->username = $request->username;
        $account->full_name = $request->full_name;
        $account->email = $request->email;
        $account->address = $request->address;

        $account->save();

        return back()->with('success', 'Profile updated successfully.');
    }
}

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
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $accounts = Account::where('email', $request->login)
            ->orWhere('username', $request->login)
            ->get()
            ->filter(function ($account) use ($request) {
                return Hash::check(
                    $request->password,
                    $account->password
                );
            });

        if ($accounts->count() !== 1) {
            return back()->withErrors([
                'login' => 'Invalid or ambiguous credentials. Try using your email.',
            ]);
        }

        Auth::login($accounts->first());

        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string',
            'full_name' => 'required|string',
            'email' => 'required|email|unique:accounts,email',
            'password' => 'required|string|min:8',
            'address' => 'required|string',
        ]);

        $validated['id'] = $this->generateId(Account::class, 'AC');
        $validated['password'] = Hash::make($validated['password']);
        $validated['role'] = 'Member';

        Account::create($validated);

        return redirect()->route('home')
            ->with('success', 'Registration successful.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

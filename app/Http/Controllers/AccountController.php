<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Support\StoreId;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'login' => 'required|string|max:255',
            'password' => 'required|string',
        ]);

        $field = filter_var($validated['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $accounts = Account::where($field, $validated['login'])->get();
        $matches = $accounts->filter(fn ($account) => Hash::check($validated['password'], $account->password));

        if ($matches->count() !== 1) {
            return back()->withErrors(['login' => 'Email/username or password is incorrect.'])
                ->withInput($request->only('login'));
        }

        Auth::login($matches->first());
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
            'username' => 'required|string|max:100|regex:/^[A-Za-z0-9_.-]+$/|unique:accounts,username',
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:accounts,email',
            'password' => 'required|string|min:8|max:255',
            'address' => 'required|string|max:2000',
        ]);

        $account = DB::transaction(function () use ($validated) {
            return Account::create([
                ...$validated,
                'id' => StoreId::next(Account::class, 'AC'),
                'role' => 'Member',
            ]);
        }, 3);

        Auth::login($account);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Welcome to TokAPedia. Your account is ready.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function showProfile(Request $request)
    {
        return view('profile', ['account' => $request->user()]);
    }

    public function updateProfile(Request $request)
    {
        $account = $request->user();
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z0-9_.-]+$/', Rule::unique('accounts')->ignore($account->id)],
            'full_name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('accounts')->ignore($account->id)],
            'address' => 'required|string|max:2000',
        ]);
        $account->update($validated);

        return redirect()->route('profile')->with('success', 'Profile updated successfully.');
    }
}

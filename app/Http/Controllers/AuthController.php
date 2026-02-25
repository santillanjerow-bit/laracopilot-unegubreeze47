<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('auth_logged_in')) {
            return $this->redirectByRole(session('auth_role'));
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            session([
                'auth_logged_in' => true,
                'auth_user_id' => $user->id,
                'auth_name' => $user->name,
                'auth_email' => $user->email,
                'auth_role' => $user->role
            ]);
            return $this->redirectByRole($user->role);
        }

        return back()->withErrors(['email' => 'Invalid email or password.'])->withInput();
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:user,manager'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role
        ]);

        session([
            'auth_logged_in' => true,
            'auth_user_id' => $user->id,
            'auth_name' => $user->name,
            'auth_email' => $user->email,
            'auth_role' => $user->role
        ]);

        return $this->redirectByRole($user->role);
    }

    public function logout()
    {
        session()->forget(['auth_logged_in', 'auth_user_id', 'auth_name', 'auth_email', 'auth_role']);
        return redirect()->route('login')->with('success', 'You have been logged out successfully.');
    }

    private function redirectByRole($role)
    {
        return match($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'manager' => redirect()->route('manager.dashboard'),
            default => redirect()->route('user.dashboard')
        };
    }
}
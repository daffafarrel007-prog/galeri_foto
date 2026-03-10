<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegister(Request $request)
    {
        $isAdmin = $request->route()->getName() === 'admin.register.form';
        return view('auth.register', ['is_admin' => $isAdmin]);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|max:255|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'nama_lengkap' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'is_admin' => 'sometimes|boolean',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'username' => $data['username'] ?? null,
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'nama_lengkap' => $data['nama_lengkap'] ?? null,
            'alamat' => $data['alamat'] ?? null,
            'is_admin' => ($data['is_admin'] ?? false) ? true : false,
        ]);

        Auth::login($user);

        if ($user->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        return redirect('/');
    }

    public function showLogin(Request $request)
    {
        $isAdmin = $request->route()->getName() === 'admin.login.form';
        return view('auth.login', ['is_admin' => $isAdmin]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'is_admin' => 'sometimes|boolean',
        ]);

        $attempt = Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ]);

        if (!$attempt) {
            return back()->withErrors(['email' => 'Credentials not match'])->withInput();
        }

        $user = Auth::user();

        if (($request->input('is_admin') ?? false) && !$user->is_admin) {
            Auth::logout();
            return back()->withErrors(['email' => 'Not authorized as admin']);
        }

        if ($user->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        return redirect('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}


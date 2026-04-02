<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('index');
    }

    public function login(Request $request)
    {
        $role = $request->role;
        
        if ($role === 'admin') {
            $credentials = $request->validate([
                'email' => 'required|email',
                'password' => 'required',
                'role' => 'required'
            ]);
            
            if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password'], 'role' => $credentials['role']])) {
                $request->session()->regenerate();
                return redirect()->route('admin.dashboard');
            }
        } elseif ($role === 'panitia') {
            $credentials = $request->validate([
                'email' => 'required|email',
                'password' => 'required',
                'role' => 'required'
            ]);
            
            if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password'], 'role' => 'panitia'])) {
                $request->session()->regenerate();
                return redirect()->route('panitia.dashboard');
            }
        } elseif ($role === 'penguji') {
            $credentials = $request->validate([
                'email' => 'required|email',
                'password' => 'required',
                'role' => 'required'
            ]);
            
            if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password'], 'role' => 'penguji'])) {
                $request->session()->regenerate();
                return redirect()->route('dosen.dashboard');
            }
        } else {
            $credentials = $request->validate([
                'nim' => 'required',
                'password' => 'required',
                'role' => 'required'
            ]);
            
            if (Auth::attempt(['nim' => $credentials['nim'], 'password' => $credentials['password'], 'role' => 'mahasiswa'])) {
                $request->session()->regenerate();
                return redirect()->route('mahasiswa.dashboard');
            }
        }

        return back()->withErrors([
            'login' => 'Login gagal. Periksa kredensial dan role Anda.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function signup(Request $request)
    {
        $request->validate([
            'nim'      => 'required|string|unique:users,nim',
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'prodi'    => 'required|in:IF,SI',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'nim'            => $request->nim,
            'name'           => $request->name,
            'email'          => $request->email,
            'prodi'          => $request->prodi,
            'password'       => Hash::make($request->password),
            'plain_password' => $request->password,
            'role'           => 'mahasiswa',
        ]);

        return redirect('/')->with('signup_success', 'Akun berhasil dibuat! Silakan login.');
    }
}
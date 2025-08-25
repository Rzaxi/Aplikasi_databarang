<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }
    
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        
        $user = User::where('email', $request->email)->first();
        
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'email' => 'Email atau password salah',
            ])->withInput($request->except('password'));
        }
        
        // Simpan user sebagai array di session agar middleware bisa akses field role
        Session::put('user', $user->toArray());
        
        // Redirect ke dashboard
        return redirect('/dashboard');
    }
    
    public function logout(Request $request)
    {
        // Hapus semua data session
        Session::flush();
        
        // Logout user jika menggunakan Auth
        if (Auth::check()) {
            Auth::logout();
        }
        
        // Invalidate session dan regenerate CSRF token
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        // Redirect ke halaman login dengan pesan sukses
        return redirect('/login')->with('success', 'Anda berhasil logout');
    }
}

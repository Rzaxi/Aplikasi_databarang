<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthCheck
{
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah user sudah login (ada di session)
        $user = Session::get('user');
        
        // Jika tidak ada user di session, redirect ke login
        if (!$user) {
            return redirect('/login');
        }
        
        // Jika ada user, lanjutkan request
        return $next($request);
    }
}

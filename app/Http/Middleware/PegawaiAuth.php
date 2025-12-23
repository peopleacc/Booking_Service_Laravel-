<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PegawaiAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!Session::get('login') || Session::get('user_type') !== 'pegawai') {
            return redirect()->route('login')->withErrors(['auth' => 'Silakan login sebagai admin!']);
        }

        return $next($request);
    }
}

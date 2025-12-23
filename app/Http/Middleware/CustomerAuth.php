<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CustomerAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!Session::get('login') || Session::get('user_type') !== 'customer') {
            return redirect()->route('login')->withErrors(['auth' => 'Silakan login sebagai customer!']);
        }

        return $next($request);
    }
}

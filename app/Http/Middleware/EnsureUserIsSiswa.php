<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureUserIsSiswa
{
    public function handle(Request $request, Closure $next)
    {
        if (! Auth::guard('siswa')->check()) {
            return redirect()->route('login')->withErrors(['email' => 'Silakan login sebagai siswa.']);
        }

        return $next($request);
    }
}

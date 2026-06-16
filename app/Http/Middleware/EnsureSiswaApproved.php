<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureSiswaApproved
{
    public function handle(Request $request, Closure $next)
    {
        $siswa = Auth::guard('siswa')->user();

        if (! $siswa || ! $siswa->pendaftaran || $siswa->pendaftaran->status_verifikasi !== 'approved') {
            return redirect()->route('siswa.dashboard')
                ->with('info', 'Akun Anda belum diverifikasi. Silakan tunggu persetujuan admin.');
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class OrganizerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman admin.');
        }

        $user = Auth::user();

        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        if ($user->isOrganizer()) {
            $org = $user->organization;

            if (!$org) {
                Auth::logout();
                return redirect()->route('admin.register-organizer')
                    ->with('error', 'Akun organizer Anda tidak terdaftar pada organisasi mana pun. Silakan daftarkan organisasi baru.');
            }

            if (!$org->is_active) {
                Auth::logout();
                return redirect()->route('login')
                    ->with('error', 'Akun organisasi Anda belum diaktifkan oleh SuperAdmin. Silakan tunggu konfirmasi.');
            }

            return $next($request);
        }

        Auth::logout();
        return redirect()->route('home')
            ->with('error', 'Akses admin hanya untuk SuperAdmin dan Organizer. Anda telah logout.');
    }
}

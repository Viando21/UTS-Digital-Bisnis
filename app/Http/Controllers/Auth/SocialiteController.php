<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
    public function redirectToGoogle()
    {
        session()->put('socialite_intended', url()->previous());
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            $message = 'Gagal login dengan Google. Silakan coba lagi.';

            if (str_contains($e->getMessage(), 'state')) {
                $message = 'Sesi tidak valid. Pastikan session tersimpan dengan benar. Coba lagi.';
            } elseif (str_contains($e->getMessage(), 'client_id')) {
                $message = 'Konfigurasi Google OAuth tidak lengkap. Hubungi admin.';
            }

            if (config('app.debug')) {
                $message .= ' (Error: ' . $e->getMessage() . ')';
            }

            return redirect()->route('home')->with('error', $message);
        }

        $user = User::where('auth_provider', 'google')
            ->where('auth_provider_id', $googleUser->getId())
            ->first();

        if (!$user) {
            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                $user->update([
                    'auth_provider' => 'google',
                    'auth_provider_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                ]);
            } else {
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'password' => bcrypt(\Illuminate\Support\Str::random(32)),
                    'role' => 'user',
                    'auth_provider' => 'google',
                    'auth_provider_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                ]);
            }
        }

        Auth::login($user, true);

        if ($user->isAdminOrOrganizer()) {
            return redirect()->route('admin.dashboard')->with('success', 'Berhasil login sebagai ' . ($user->isSuperAdmin() ? 'SuperAdmin' : 'Organizer') . '!');
        }

        $intended = session()->pull('socialite_intended', route('home'));

        if (str_contains($intended, '/login') || str_contains($intended, '/auth/google') || str_contains($intended, '/admin')) {
            $intended = route('home');
        }

        return redirect($intended)->with('success', 'Berhasil login dengan Google!');
    }
}

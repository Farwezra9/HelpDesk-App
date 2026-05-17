<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
{
    try {
        $googleUser = Socialite::driver('google')->stateless()->user();
    } catch (\Exception $e) {
        Log::error('Google Login Error: ' . $e->getMessage());
        return redirect()->route('login')->with('error', 'Login Google gagal.');
    }

    // 1. Cari user berdasarkan google_id ATAU email
    $user = User::where('google_id', $googleUser->getId())
                ->orWhere('email', $googleUser->getEmail())
                ->first();

    if ($user) {
        // 2. Jika user ditemukan, pastikan google_id-nya terisi (untuk menghubungkan akun lama)
        $user->update([
            'google_id' => $googleUser->getId(),
            // Avatar juga diupdate kalau mau selalu fresh dari Google
            'avatar' => $googleUser->getAvatar(), 
        ]);
    } else {
        // 3. Jika benar-benar tidak ada, baru buat user baru
        $user = User::create([
            'name'      => $googleUser->getName(),
            'email'     => $googleUser->getEmail(),
            'google_id' => $googleUser->getId(),
            'avatar'    => $googleUser->getAvatar(),
            'password'  => bcrypt(Str::random(16)),
            'role'      => 'user', // Sesuaikan role default untuk helpdesk
        ]);
    }

    Auth::login($user, true);
    request()->session()->regenerate();
if (is_null($user->department_id) || is_null($user->job_title_id)) {
    return redirect()->route('setup.index');
}
   $targetRoute = match ($user->role) {
        'admin' => 'admin.dashboard',
        'user'  => 'user.dashboard',
        default => 'dashboard',
    };

    // Return redirect ke route yang ditentukan
    return redirect()->route($targetRoute);
}
}
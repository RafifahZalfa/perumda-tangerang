<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    // Arahkan user ke halaman login Google
    public function redirectToGoogle()
    {
        return Socialite::driver('google')
        ->with(['prompt' => 'select_account'])
        ->redirect();

        return Socialite::driver('google')->stateless()->redirect();

    }

    // Callback dari Google setelah login berhasil
    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->stateless()->user();

         $user = \App\Models\User::firstOrCreate([
        'email' => $googleUser->getEmail(),
    ], [
        'name' => $googleUser->getName(),
        'email_verified_at' => now(),
        'password' => bcrypt('default-password'), // bisa diganti
    ]);

    auth()->login($user);

        return redirect()->route('public.products.index'); // Ganti dengan route tujuan setelah login
    }
}

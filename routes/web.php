<?php

use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;

Route::get('/auth/google/redirect', function () {
    return Socialite::driver('google')->redirect();
});

Route::get('/auth/google/callback', function () {
    $googleUser = Socialite::driver('google')->user();

    // Cari atau buat pengguna di database
    $user = \App\Models\User::updateOrCreate([
        'email' => $googleUser->getEmail(),
    ], [
        'name' => $googleUser->getName(),
        'email' => $googleUser->getEmail(),
        'google_id' => $googleUser->getId(),
        'password' => \Hash::make(\Str::random(24)), // Buat password random
    ]);

    // Login pengguna
    \Auth::login($user);

    return redirect()->intended('/admin');
});

// Route::get('/', function () {
//     return view('welcome');
// });

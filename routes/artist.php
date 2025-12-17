<?php

use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Socialite;
use App\Models\Artist;
use Illuminate\Support\Facades\Auth;

Route::middleware('guest:artist')->group(function(){
    Route::livewire('/artist/login/back', 'pages::auth.artist_login')->name('login'); 
});

Route::middleware('auth:artist')->group(function(){
    Route::livewire('/artist/dashboard/{id}', 'pages::artist.dashboard');
    Route::livewire('/artist/upload_music/{id}', 'pages::artist.upload_music');
    Route::livewire('/artist/my_music/{id}', 'pages::artist.my_music');
    Route::livewire('/artist/earnings/{id}', 'pages::artist.earnings');
    Route::livewire('/artist/fans/{id}', 'pages::artist.fans');
    Route::livewire('/artist/profile/{id}', 'pages::artist.profile');
});

Route::get(uri: '/auth/redirect', action: function(){
        return Socialite::driver('google')->redirect();
    });

    Route::get('/auth/callback', function(){
        $googleUser = Socialite::driver('google')->user();
        
        $user = Artist::firstOrCreate([
            'google_id' => $googleUser->id,
        ],[
            'google_id' => $googleUser->id,
            'name' => $googleUser->name,
            'email' => $googleUser->email,
            'avatar' => $googleUser->avatar,
            'google_token' => $googleUser->token,
            'google_refresh_token' => $googleUser->refreshToken
        ]);

        Auth::guard('artist')->loginUsingId($user->id);
        return redirect('/artist/dashboard/' . $user->id);
    });



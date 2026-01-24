<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use \App\Mail\SignUp;


Route::livewire('/', 'pages::welcome');
Route::livewire('/artist/{artist}', 'pages::artist.artist');
Route::get('/mail', function () {
    Mail::to('ben@gmail.com')->send(new SignUp('Benson'));
    return redirect('/artist/login/back');
});

require __DIR__.'/auth.php';
require __DIR__.'/artist.php';
require __DIR__.'/fan.php';

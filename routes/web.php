<?php

use Illuminate\Support\Facades\Route;


Route::livewire('/', 'pages::welcome');
Route::livewire('/artist/{id}', 'pages::artist.artist');

require __DIR__.'/auth.php';
require __DIR__.'/artist.php';
require __DIR__.'/fan.php';
<?php

    use Illuminate\Support\Facades\Route;

    Route::middleware('guest:fan')->group(function(){
        Route::livewire('/fan/login', 'pages::auth.fan_login')->name('login'); 
    });

    Route::middleware('auth:fan')->group(function(){
        Route::livewire('/fan/dashboard/{id}', 'pages::fan.home');
    });
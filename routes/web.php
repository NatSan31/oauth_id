<?php

use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/auth/discord/redirect', function () {
    return Socialite::driver('discord')->redirect();
});

Route::get('/auth/discord/callback', function () {
    $user = Socialite::driver('discord')->stateless()->user();
    dd($user);
});


Route::get('/auth/spotify/redirect', function () {
    return Socialite::driver('spotify')->redirect();
});

Route::get('/auth/spotify/callback', function () {
    $user = Socialite::driver('spotify')->stateless()->user();
    dd($user);
});
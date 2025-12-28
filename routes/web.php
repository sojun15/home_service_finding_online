<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Login');
})->name('login');

Route::get('/signup', function(){
    return view('Signup');
})->name('signup');

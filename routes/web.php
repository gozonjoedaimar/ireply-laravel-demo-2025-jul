<?php

use Illuminate\Support\Facades\Route;

Route::get('/', 'App\Http\Controllers\WelcomeController@index');

Route::middleware('auth')->group(function () {
    Route::resource('posts', 'App\Http\Controllers\PostController');
});

Route::get('/login', function () {
    return 'login page';
})->name('login');

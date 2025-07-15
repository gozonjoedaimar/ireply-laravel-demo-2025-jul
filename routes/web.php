<?php

use Illuminate\Support\Facades\Route;

Route::get('/', 'App\Http\Controllers\WelcomeController@index');
Route::resource('posts', 'App\Http\Controllers\PostController');

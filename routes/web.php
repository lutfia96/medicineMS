<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/welcome', function () {
    return view('welcome');
});
Route::get('/contact', function () {
    return view('contact');
});
Route::get('/', function () {
    return view('register');
});

Route::get('/login', function () {
    return view('login');
});
// Authentication routes

Route::post('/register', [UserController::class, 'register']
);
Route::post('/logout', [UserController::class, 'logout']
);
Route::post('/login', [UserController::class, 'login']
);
Route::post('/error', [UserController::class, 'showError']
);


// Post creation route
use App\Http\Controllers\PostController;
Route::get('/login', function () {
    return view('login');
});

Route::post('/login', [PostController::class, 'createPost']);
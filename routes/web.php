<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthentikasiController;
Route::get('/', function () {
    return view('home');
});

// Route::get('/login', function () {
//     return view('login');
// });

// Route::get('/register', function () {
//     return view('register');
// });



Route::get('/login',[AuthentikasiController::class,'showLogin']);
Route::post('/login',[AuthentikasiController::class,'login']);

Route::get('/register',[AuthentikasiController::class,'showRegister']);
Route::post('/register',[AuthentikasiController::class,'register']);

Route::get('/dashboard',[AuthentikasiController::class,'dashboard']);

Route::get('/logout',[AuthentikasiController::class,'logout']);
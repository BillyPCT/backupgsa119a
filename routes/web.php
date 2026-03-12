<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthentikasiController;
use App\Http\Controllers\BeritaController;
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


Route::get('/pageberita',[BeritaController::class,'pageberita']);
Route::get('/detailberita/{id}',[BeritaController::class,'detail']);

Route::get('/dashboard/berita',[BeritaController::class,'index']);
Route::get('/dashboard/berita/create',[BeritaController::class,'create']);
Route::post('/dashboard/berita/store',[BeritaController::class,'store']);
Route::get('/dashboard/berita/edit/{id}',[BeritaController::class,'edit']);
Route::post('/dashboard/berita/update/{id}',[BeritaController::class,'update']);
Route::get('/dashboard/berita/delete/{id}',[BeritaController::class,'destroy']);
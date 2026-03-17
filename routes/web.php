<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthentikasiController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\Dashboard\KategoriController;
use App\Http\Controllers\Dashboard\JenisController;
use App\Http\Controllers\Dashboard\ProdukController;
use App\Http\Controllers\Dashboard\StokController;

/*
|--------------------------------------------------------------------------
| PUBLIC PAGE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
});

Route::get('/pageberita',[BeritaController::class,'pageberita']);
Route::get('/detailberita/{id}',[BeritaController::class,'detail']);


/*
|--------------------------------------------------------------------------
| AUTHENTIKASI
|--------------------------------------------------------------------------
*/

Route::controller(AuthentikasiController::class)->group(function(){

    Route::get('/login','showLogin');
    Route::post('/login','login');

    Route::get('/register','showRegister');
    Route::post('/register','register');

    Route::get('/dashboard','dashboard');
    Route::get('/logout','logout');

});


/*
|--------------------------------------------------------------------------
| DASHBOARD BERITA
|--------------------------------------------------------------------------
*/

Route::prefix('dashboard/berita')->controller(BeritaController::class)->group(function(){

    Route::get('/','index');
    Route::get('/create','create');
    Route::post('/store','store');
    Route::get('/edit/{id}','edit');
    Route::post('/update/{id}','update');
    Route::get('/delete/{id}','destroy');

});


/*
|--------------------------------------------------------------------------
| KATEGORI PRODUK
|--------------------------------------------------------------------------
*/

Route::prefix('dashboard/kategori')->controller(KategoriController::class)->group(function(){

    Route::get('/','index');
    Route::get('/create','create');
    Route::post('/store','store');
    Route::get('/edit/{id}','edit');
    Route::post('/update/{id}','update');
    Route::get('/delete/{id}','destroy');

});


/*
|--------------------------------------------------------------------------
| JENIS PRODUK
|--------------------------------------------------------------------------
*/

Route::prefix('dashboard/jenis')->controller(JenisController::class)->group(function(){

    Route::get('/','index');
    Route::get('/create','create');
    Route::post('/store','store');
    Route::get('/edit/{id}','edit');
    Route::post('/update/{id}','update');
    Route::get('/delete/{id}','destroy');

    // AJAX
    Route::get('/by-kategori/{id}','getByKategori');

});


/*
|--------------------------------------------------------------------------
| PRODUK
|--------------------------------------------------------------------------
*/

Route::prefix('dashboard/produk')->controller(ProdukController::class)->group(function(){

    Route::get('/','index');
    Route::get('/create','create');
    Route::post('/store','store');
    Route::get('/{id}','show');
    Route::get('/edit/{id}','edit');
    Route::post('/update/{id}','update');
    Route::get('/delete/{id}','destroy');

});


/*
|--------------------------------------------------------------------------
| STOK
|--------------------------------------------------------------------------
*/

Route::prefix('dashboard/stok')->controller(StokController::class)->group(function(){

    // STOK MASUK
    Route::get('/masuk','masukIndex');
    Route::get('/masuk/create','masukCreate');
    Route::post('/masuk/store','masukStore');

    // STOK KELUAR
    Route::get('/keluar','keluarIndex');
    Route::get('/keluar/create','keluarCreate');
    Route::post('/keluar/store','keluarStore');

    // AJAX ambil stok produk
    Route::get('/produk/{id}','getStokProduk');

});
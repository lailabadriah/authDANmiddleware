<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\PenjualLoginController;

/*
|--------------------------------------------------------------------------
| HALAMAN AWAL
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});


/*
|--------------------------------------------------------------------------
| LOGIN PEMBELI (WEB USER)
|--------------------------------------------------------------------------
*/

Route::get('/login', fn() => view('auth.login'))->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| LOGIN ADMIN
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])
    ->name('admin.login.form');

Route::post('/admin/login', [AdminLoginController::class, 'login'])
    ->name('admin.login');


/*
|--------------------------------------------------------------------------
| LOGIN PENJUAL
|--------------------------------------------------------------------------
*/

Route::get('/penjual/login', [PenjualLoginController::class, 'showLoginForm'])
    ->name('penjual.login.form');

Route::post('/penjual/login', [PenjualLoginController::class, 'login'])
    ->name('penjual.login');


/*
|--------------------------------------------------------------------------
| ROUTE AKSES ADMIN
|--------------------------------------------------------------------------
| Admin dapat:
| - Menghapus produk
| - Mengedit produk
|--------------------------------------------------------------------------
*/

Route::middleware(['admin'])->group(function () {

    Route::get('/admin/produk', [ProdukController::class, 'indexAdmin'])
        ->name('admin.produk');

    Route::get('/admin/produk/edit/{id}', [ProdukController::class, 'edit'])
        ->name('admin.produk.edit');

    Route::put('/admin/produk/update/{id}', [ProdukController::class, 'update'])
        ->name('admin.produk.update');

    Route::delete('/admin/produk/delete/{id}', [ProdukController::class, 'destroy'])
        ->name('admin.produk.delete');
});


/*
|--------------------------------------------------------------------------
| ROUTE AKSES PENJUAL
|--------------------------------------------------------------------------
| Penjual dapat:
| - Menambah produk
| - Mengedit produk sendiri
|--------------------------------------------------------------------------
*/

Route::middleware(['penjual'])->group(function () {

    Route::get('/penjual/produk', [ProdukController::class, 'indexPenjual'])
        ->name('penjual.produk');

    Route::get('/penjual/produk/tambah', [ProdukController::class, 'create'])
        ->name('penjual.produk.tambah');

    Route::post('/penjual/produk/store', [ProdukController::class, 'store'])
        ->name('penjual.produk.store');

    Route::get('/penjual/produk/edit/{id}', [ProdukController::class, 'edit'])
        ->name('penjual.produk.edit');

    Route::put('/penjual/produk/update/{id}', [ProdukController::class, 'update'])
        ->name('penjual.produk.update');
});


/*
|--------------------------------------------------------------------------
| ROUTE AKSES PEMBELI
|--------------------------------------------------------------------------
| Pembeli dapat:
| - Melihat produk
| - Memasukkan ke keranjang
|--------------------------------------------------------------------------
*/

Route::middleware(['pembeli'])->group(function () {

    Route::get('/produk', [ProdukController::class, 'index'])
        ->name('produk.index');

    Route::get('/produk/{id}', [ProdukController::class, 'show'])
        ->name('produk.show');

    Route::post('/keranjang/tambah', [ProdukController::class, 'addToCart'])
        ->name('keranjang.tambah');
});

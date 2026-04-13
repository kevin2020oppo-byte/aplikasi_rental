<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
// UMUM
Route::view('/home', 'umum.home');
Route::view('/about', 'umum.about');
Route::view('/product', 'umum.product');
Route::view('/login', 'umum.login');
Route::view('/register', 'umum.register');

// ADMIN
Route::view('/dashboard-admin', 'admin.dashboard');
Route::view('/admin/barang', 'admin.barang');

// PELANGGAN
Route::view('/dashboard-pelanggan', 'pelanggan.dashboard');
Route::view('/booking', 'pelanggan.booking');
Route::view('/riwayat', 'pelanggan.riwayat');
Route::view('/perpanjang', 'pelanggan.perpanjang');
Route::view('/detail-biaya', 'pelanggan.detail_biaya');
Route::view('/denda', 'pelanggan.denda');
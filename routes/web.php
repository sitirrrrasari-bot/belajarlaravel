<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\SuppliersController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\CustomersController;


// Halaman utama
Route::get('/', [HomeController::class, 'home']);
Route::get('/about', [HomeController::class, 'about']);

Route::get('/artikel/berita', function () {
    return view('artikel.berita');
});

// Contoh route sederhana
Route::get('/user', function () {
    return "halaman user | GET";
});
Route::post('/user', function () {
    return "halaman user | POST";
});
Route::get('/product/{id}', function ($id) {
    return "halaman product : " . $id;
});
Route::get('/product/{id}/item/{item}', function ($id, $item) {
    return "halaman product : " . $id . " item: " . $item;
});

Auth::routes();
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Resource routes untuk operasi CRUD otomatis
Route::resource('siswa', SiswaController::class);
Route::resource('mobil', MobilController::class);
Route::resource('category', CategoryController::class);
Route::resource('articles', ArticleController::class);
Route::resource('suppliers', SuppliersController::class);
Route::resource('products', ProductsController::class);
Route::resource('customers', CustomersController::class);

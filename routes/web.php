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

// Auth Routes (Soal 2)
Route::get('/login', [\App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

// Protected Admin Route
Route::middleware(['role:admin'])->group(function () {
    Route::get('/admin', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

// Product Routes (Soal 1)
Route::resource('products', \App\Http\Controllers\ProductController::class);

// Category Routes (Soal 3)
Route::resource('categories', \App\Http\Controllers\CategoryController::class);

// Nested Resource: Category > Products
Route::resource('categories.products', \App\Http\Controllers\CategoryProductController::class)->shallow(); 
// shallow() biar url create/store tetap nested, tapi edit/update/destroy pakai id produk langsung (opsional, tapi soal minta nested crud)
// Untuk persis sesuai soal "nested resource /categories/(category)/products":
// Route::resource('categories.products', \App\Http\Controllers\CategoryProductController::class); 
// Kita pakai standar nested resource Laravel.

Route::get('/', function () {
    return redirect()->route('products.index');
});

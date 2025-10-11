<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/home', function () {
    return view('home');
});
Route::get('/laravel', function () {
    return view('laravel');
});
Route::get('/hello', function () {
    return "Hello, Saya Gagas Cahya Kamajengan. Salam kenal ya!";
});
Route::get('/user/{id}', function ($id) {
    return "User ID: " . $id;
});
Route::get('/user/{name?}', function ($name = 'Guest') {
    return "Hello, " . $name;
});
Route::get('/profile', function () {
    return "Ini adalah halaman profil saya, Gagas Cahya Kamajengan.";
})->name('profile');
Route::get('/redirect-to-profile', function () {
    return redirect()->route('profile');
});
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return "Admin Dashboard";
    });
    Route::get('/profile', function () {
        return "Admin Profile";
    });
});
Route::get('/dashboard', function () {
    return "Selamat datang di Dashboard sayaa!";
});
Route::resource('posts', PostController::class);
Route::get('/', function () {
    return view('welcome');
});


Route::get('/product', [ProductController::class, 'index'])->name('product-index');
Route::get('/product/create', [ProductController::class, 'create'])->name('product-create');
Route::post('/product', [ProductController::class, 'store'])->name('product-store');
Route::get('/product/{id}', [ProductController::class, 'show']);
Route::get('/product/{id}/edit', [ProductController::class, 'edit'])->name('product-edit');
Route::put('/product/{id}', [ProductController::class, 'update'])->name('product-update');
Route::delete('/product/{id}', [ProductController::class, 'destroy'])->name('product-destroy');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'RoleCheck:admin'])->name('dashboard');

Route::middleware(['auth', 'verified', 'RoleCheck:admin'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



require __DIR__.'/auth.php';

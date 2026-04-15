<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PCRAuthController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MatkulController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PenciptaController;
use App\Http\Controllers\ProdukViewController;

use App\Models\Produk;
use Illuminate\Support\Facades\Route;

// Route publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [ProdukViewController::class, 'index'])->name('katalog');
Route::get('/katalog/{id}', [ProdukViewController::class, 'show'])->name('katalog.show');

Route::get('/produk/{id}', [ProdukViewController::class, 'show'])->name('produk.show');
// Login
Route::get('/Auth', [AuthController::class, 'index'])->name('auth');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
// Register
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'storeRegister'])->name('register.store');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

// Route yang perlu login
// Route yang perlu login
Route::group(['middleware' => ['authlogin']], function () {

    // Dashboard
    Route::get('/admin', [ProductController::class, 'index'])->name('admin.dashboard');

    // ============================
    // Level 3 (super admin)
    // ============================
    Route::group(['middleware' => ['checkrole:3']], function () {
        
        Route::resource('user', UserController::class);
        Route::resource('prodi', ProdiController::class);
        Route::resource('matkul', MatkulController::class);

        // Matkul CRUD
        Route::post('/admin/matkul', [MatkulController::class, 'store'])->name('matkul.store');
        Route::put('/admin/matkul/{id}', [MatkulController::class, 'update'])->name('matkul.update');
        Route::delete('/admin/matkul/{id}', [MatkulController::class, 'destroy'])->name('matkul.destroy');
    });

    // ============================
    // Level 2 & 3 → Produk, Mitra, Pencipta
    // ============================
    Route::group(['middleware' => ['checkrole:2,3']], function () {

        // Produk CRUD
        Route::post('/admin/produk', [ProductController::class, 'store'])->name('produk.store');
        Route::put('/admin/produk/{id}', [ProductController::class, 'update'])->name('produk.update');
        Route::delete('/admin/produk/{id}', [ProductController::class, 'destroy'])->name('produk.destroy');

        // Mitra CRUD
        Route::get('/admin/mitra', [MitraController::class, 'index'])->name('mitra.index');
        Route::post('/admin/mitra', [MitraController::class, 'store'])->name('mitra.store');
        Route::put('/admin/mitra/{id}', [MitraController::class, 'update'])->name('mitra.update');
        Route::delete('/admin/mitra/{id}', [MitraController::class, 'destroy'])->name('mitra.destroy');

        // Pencipta CRUD
        Route::get('/admin/pencipta', [PenciptaController::class, 'index'])->name('pencipta.index');
        Route::post('/admin/pencipta', [PenciptaController::class, 'store'])->name('pencipta.store');
        Route::put('/admin/pencipta/{id}', [PenciptaController::class, 'update'])->name('pencipta.update');
        Route::delete('/admin/pencipta/{id}', [PenciptaController::class, 'destroy'])->name('pencipta.destroy');
    });
});

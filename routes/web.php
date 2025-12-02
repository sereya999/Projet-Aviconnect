<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;

// Redirection racine vers login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentification
Auth::routes();

// Routes de connexion/Inscription
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);


// Dashboard unique pour tous les utilisateurs
Route::middleware(['auth', 'active.user'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

      // Routes admin pour les produits
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('admin.products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('admin.products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('admin.products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('admin.products.destroy');
    Route::delete('/media/{media}', [ProductController::class, 'destroyMedia'])->name('admin.media.destroy');

       // Gestion des utilisateurs
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        
        // Modération
        Route::get('/moderation', [AdminController::class, 'moderation'])->name('moderation');

});



// Routes utilisateur
Route::middleware(['auth', 'check.user.active'])->group(function () {
    Route::get('/products', [UserController::class, 'index'])->name('user.index');
    Route::post('/products/{product}/like', [UserController::class, 'like'])->name('user.products.like');
    Route::post('/products/{product}/favorite', [UserController::class, 'favorite'])->name('products.favorite');
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->name('user.reviews.store');
});


 // ===== ROUTES SUPER ADMIN =====
    Route::middleware(['role:super_admin'])->prefix('super-admin')->name('super-admin.')->group(function () {
        Route::get('/system', function() {
            return view('dashboard.super-admin.system');
        })->name('system');
    });

// Route pour le template de démonstration
Route::get('/template', function () {
    return view('template');
})->name('template');
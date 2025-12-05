<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\UserProductController;
use App\Http\Controllers\ProductLikeController;

// Redirection racine vers login
Route::get('/', function () {
    return view('auth.login');                           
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
        // Routes pour la gestion des catégories
    Route::resource('categories', CategoryController::class)->names([
        'index' => 'admin.categories.accueil',
        'create' => 'admin.categories.create',
        'store' => 'admin.categories.store',
        'edit' => 'admin.categories.edit',
        'update' => 'admin.categories.update',
        'destroy' => 'admin.categories.destroy',
    ]);
        // Routes pour la gestion des tags
    Route::resource('tags', TagController::class)->names([
        'index' => 'admin.tags.accueil',
        'create' => 'admin.tags.create',
        'store' => 'admin.tags.store',
        'edit' => 'admin.tags.edit',
        'update' => 'admin.tags.update',
        'destroy' => 'admin.tags.destroy',
    ]);
        // Routes pour la gestion des produits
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
// Route::middleware(['auth', 'check.user.active'])->group(function () {
//     Route::get('/products', [UserProductController::class, 'index'])->name('user.index');
//     Route::post('/products/{product}/show', [UserProductController::class, 'like'])->name('user.show');
//     Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->name('user.reviews.store');
// })
// ;

// Routes utilisateur
Route::middleware(['auth', 'check.user.active'])->group(function () {
    // Liste des produits
    Route::get('/products', [UserProductController::class, 'index'])->name('user.index');
    
    // Détail d'un produit (GET pour afficher)
    Route::get('/products/{product}', [UserProductController::class, 'show'])->name('user.show');
    
    // Like un produit
    Route::post('/products/{product}/like', [ProductLikeController::class, 'toggleLike'])->name('user.likes.toggle');
    
    // Dislike un produit
    Route::post('/products/{product}/dislike', [ProductLikeController::class, 'toggleDislike'])->name('user.dislikes.toggle');
    
    // Ajouter un commentaire
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->name('user.reviews.store');
    
    // Répondre à un commentaire (si nécessaire)
    Route::post('/reviews/{review}/reply', [ReviewController::class, 'storeReply'])->name('user.reviews.reply');
     // Like sur un commentaire
    Route::post('/reviews/{review}/like', [ReviewController::class, 'toggleLike'])->name('user.reviews.like');
    
    // Modifier un commentaire
    Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('user.reviews.update');
    
    // Supprimer un commentaire
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('user.reviews.destroy');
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
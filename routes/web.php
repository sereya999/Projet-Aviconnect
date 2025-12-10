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
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\AvatarController;
use App\Http\Controllers\HomeController;


// Route racine - Liste des produits pour tous (connectés ou non)
Route::get('/', [UserProductController::class, 'index'])->name('home');

// Routes accessibles sans connexion
Route::get('/products', [UserProductController::class, 'index'])->name('user.index');
Route::get('/products/{product}', [UserProductController::class, 'show'])->name('user.show');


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


    //  Route::get('/reviews/moderation', [ReviewModerationController::class, 'index'])->name('admin.reviews.moderation');
    // Route::post('/reviews/{review}/reply', [ReviewModerationController::class, 'reply'])->name('admin.reviews.reply');
    // Route::post('/reviews/{review}/toggle-visibility', [ReviewModerationController::class, 'toggleVisibility'])->name('admin.reviews.toggle-visibility');
    // Route::post('/reviews/{review}/report', [ReviewModerationController::class, 'report'])->name('admin.reviews.report');
    // Route::delete('/reviews/{review}', [ReviewModerationController::class, 'destroy'])->name('admin.reviews.destroy');


       // Gestion des utilisateurs
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        
        // Modération
        // Route::get('/moderation', [AdminController::class, 'moderation'])->name('moderation');
         Route::get('/likes-stats', [AdminController::class, 'likesStats'])->name('likes.stats');


});

// Routes utilisateur
Route::middleware(['auth', 'check.user.active'])->group(function () {

    // Like un produit
    Route::post('/products/{product}/like', [ProductLikeController::class, 'toggleLike'])->name('user.likes.toggle');
    
    // Dislike un produit
    Route::post('/products/{product}/dislike', [ProductLikeController::class, 'toggleDislike'])->name('user.dislikes.toggle');
    
    // Ajouter un commentaire
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->name('user.reviews.store');
    
    // Répondre à un commentaire (si nécessaire)
    // Route::post('/reviews/{review}/reply', [ReviewController::class, 'storeReply'])->name('user.reviews.reply');
     // Like sur un commentaire
    Route::post('/reviews/{review}/like', [ReviewController::class, 'toggleLike'])->name('user.reviews.like');
    
    // REMPLACE PAR ÇA (utilise le paramètre {review} comme Laravel l'attend)
Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('user.reviews.update');
Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('user.reviews.destroy');

    //  Route::post('/reviews/{id}/toggle-like', [ReviewController::class, 'toggleLike'])
    //     ->name('user.reviews.toggleLike');
});


 // ===== ROUTES SUPER ADMIN =====
    Route::middleware(['role:super_admin'])->prefix('super-admin')->name('super-admin.')->group(function () {
        Route::get('/system', function() {
            return view('dashboard.super-admin.system');
        })->name('system');
    });



// Routes de profil utilisateur
Route::middleware(['auth'])->group(function () {
    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    
    // Mot de passe
    Route::get('/change-password', [PasswordController::class, 'edit'])->name('change-password.edit');
    Route::put('/change-password', [PasswordController::class, 'update'])->name('change-password.update');
    
    // Avatar
    Route::get('/avatar', [AvatarController::class, 'edit'])->name('avatar.edit');
    Route::post('/avatar', [AvatarController::class, 'update'])->name('avatar.update');
});

// Route pour le template de démonstration
Route::get('/template', function () {
    return view('template');
})->name('template');


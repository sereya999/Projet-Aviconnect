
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
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\AdminRequestController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\SocialController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\ReviewModerationController;
use Illuminate\Support\Facades\Password;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\Admin\CommentModerationController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\CompanyDirectoryController;

// Route racine - Liste des produits pour tous (connectés ou non)
Route::get('/', [UserProductController::class, 'index'])->name('home');

// Routes accessibles sans connexion
Route::get('/products', [UserProductController::class, 'index'])->name('user.index');
Route::get('/products/{product}', [UserProductController::class, 'show'])->name('user.show');
Route::prefix('entreprises')->name('company.')->group(function () {
    Route::get('/',              [CompanyDirectoryController::class, 'index'])->name('index');
    Route::get('/{company:slug}', [CompanyDirectoryController::class, 'show'])->name('show');
});

//Pages
Route::view('/about', 'pages.about')->name('about');
Route::view('/contact', 'pages.contact')->name('contact');
Route::post('/newsletter/subscribe', NewsletterController::class)->name('newsletter.subscribe');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::view('/conditions-utilisation', 'pages.legal.terms')->name('legal.terms');
Route::view('/politique-confidentialite', 'pages.legal.privacy')->name('legal.privacy');
Route::view('/mentions-legales', 'pages.legal.mentions')->name('legal.mentions');


// Authentification
Auth::routes(['verify' => true]);

// Routes de connexion/Inscription
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/auth/{provider}', [SocialController::class, 'redirect'])->name('social.redirect');
Route::get('/auth/{provider}/callback', [SocialController::class, 'callback'])->name('social.callback');


//Mot de passe oublié

// Route pour afficher le formulaire (GET)
// Route::get('/password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])
//     ->name('password.request');

// // Route pour traiter l'envoi du lien (POST) - déjà existante
// Route::post('/password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])
//     ->name('password.email');


// Ces routes sont automatiquement ajoutées par Auth::routes(['verify' => true]);
Route::get('/email/verify', [VerificationController::class, 'show'])
    ->name('verification.notice')
    ->middleware('auth');

Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])
    ->name('verification.verify')
    ->middleware(['auth', 'signed', 'throttle:6,1']);

Route::post('/email/verification-notification', [VerificationController::class, 'resend'])
    ->name('verification.send')
    ->middleware(['auth', 'throttle:6,1']);



// Dashboard unique pour tous les utilisateurs
Route::middleware(['auth', 'verified.email', 'active.user'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

      // Routes admin pour les produits
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->group(function () {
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

    // Nouvelle route pour voir les détails + avis d'un produit (côté admin)
    Route::get('/products/{product}/reviews', [ProductController::class, 'adminShow'])
        ->name('admin.products.reviews');


// Historique des commentaires masqués
Route::get('/hidden-comments', [ReviewModerationController::class, 'hiddenComments'])
    ->name('admin.hidden_comments');

// Réactiver un commentaire masqué
Route::post('/reviews/{review}/unhide', [ReviewModerationController::class, 'unhideComment'])
    ->name('admin.reviews.unhide');

        Route::get('/users', [SuperAdminController::class, 'users'])->name('admin.users.index');

    // Bannir
        Route::delete('/users/{user}', [SuperAdminController::class, 'destroyUser'])
            ->name('admin.users.destroy');

        // Réactiver ← DÉPLACÉ ICI
        Route::post('/users/{user}/unban', [SuperAdminController::class, 'unbanUser'])
            ->name('admin.users.unban');

     // Modération
    // Route::get('/moderation', [AdminController::class, 'moderation'])->name('moderation');
     Route::get('/likes-stats', [AdminController::class, 'likesStats'])->name('likes.stats');


});

// Routes utilisateur
Route::middleware(['auth', 'verified', 'user.or.superadmin'])->group(function () {

    // Like un produit
    Route::post('/products/{product}/like', [ProductLikeController::class, 'toggleLike'])->name('user.likes.toggle');
    
    // Dislike un produit
    Route::post('/products/{product}/dislike', [ProductLikeController::class, 'toggleDislike'])->name('user.dislikes.toggle');

Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->name('user.reviews.store');
Route::put('/reviews/{review}', [ReviewController::class, 'update']);
Route::delete('/reviews/{review}', [ReviewController::class, 'destroy']);
Route::post('/reviews/{review}/vote', [ReviewController::class, 'toggleVote'])
    ->name('reviews.vote');

Route::post('/reviews/{review}/report', [ReviewController::class, 'report'])
    ->name('reviews.report')
    ->middleware('auth');

Route::post('/request-admin', [AdminRequestController::class, 'requestAdminRole'])
        ->name('request.admin');  

    // Demande d'entreprise (utilisateur normal)
Route::get('/company/request', [CompanyController::class, 'create'])
    ->name('company.request.create');
Route::post('/company/request', [CompanyController::class, 'store'])
    ->name('company.request.store');    
    
});



// ===== ROUTES SUPER ADMIN UNIQUES (seulement superadmin) =====
Route::middleware(['auth', 'verified', 'superadmin'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {

        Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');

        // Route::get('/users', [SuperAdminController::class, 'users'])->name('users.index');
        // Route::delete('/users/{user}', [SuperAdminController::class, 'destroyUser'])->name('users.destroy');

       // Gestion des demandes (superadmin uniquement)
Route::get('/companies/pending', [CompanyController::class, 'pending'])
    ->name('companies.pending');
Route::post('/companies/{company}/approve', [CompanyController::class, 'approve'])
    ->name('companies.approve');
Route::post('/companies/{company}/reject', [CompanyController::class, 'reject'])
    ->name('companies.reject');

  Route::get('/companies/approved', [CompanyController::class, 'approved'])
            ->name('companies.approved');

        Route::get('/companies/rejected', [CompanyController::class, 'rejected'])
            ->name('companies.rejected');

    // Gestion des produits en attente
    Route::get('/products/pending', [SuperAdminController::class, 'pendingProducts'])
            ->name('products.pending');

        Route::post('/products/{product}/approve', [SuperAdminController::class, 'approveProduct'])
            ->name('products.approve');

        Route::post('/products/{product}/reject', [SuperAdminController::class, 'rejectProduct'])
            ->name('products.reject');

            // Gestion des bannières
        Route::resource('banners', BannerController::class);

});



// ===== ROUTES DE MODÉRATION DES SIGNALEMENTS (admin ET superadmin) =====
Route::middleware(['auth', 'verified', 'admin']) // ← Nouveau middleware ou combinaison
    ->prefix('admin') // ← On garde le prefix admin pour cohérence
    ->group(function () {


        // Route::get('/comment-reports', [SuperAdminController::class, 'commentReports'])
                Route::get('/comment-reports', [CommentModerationController::class, 'index'])
            ->name('admin.comment_reports.index');

        Route::get('/comment-reports/user/{user}', [SuperAdminController::class, 'userCommentReports'])
            ->name('admin.comment_reports.user');

        // Masquer un commentaire
        Route::post('/reviews/{review}/hide', [SuperAdminController::class, 'hideComment'])
            ->name('admin.reviews.hide');

        // Supprimer un commentaire
        Route::delete('/reviews/{review}/delete', [SuperAdminController::class, 'deleteComment'])
            ->name('admin.reviews.delete');
});


//Routes de notifications
// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::get('/api/notifications', [NotificationController::class, 'apiIndex'])->name('api.notifications');
//     Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
//     Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])
//          ->name('notifications.destroy');
//           // Supprimer toutes les notifications
//     Route::delete('/notifications/delete-all', [NotificationController::class, 'deleteAll'])->name('notifications.delete-all');
//      // API pour le compteur de notifications non lues
//     Route::get('/api/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unread-count');

//     Route::post('/notifications/{notification}/mark-as-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-as-read');
// });
Route::middleware(['auth', 'verified'])->group(function () {
    // API pour dropdown
    Route::get('/api/notifications', [NotificationController::class, 'apiIndex'])->name('api.notifications');

    // Page complète notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

    // Supprimer une notification
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

    // Supprimer toutes les notifications
    Route::delete('/notifications/delete-all', [NotificationController::class, 'destroyAll'])->name('notifications.delete-all');

    // Marquer une notification comme lue
    Route::post('/notifications/{notification}/mark-as-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-as-read');

    // Compteur notifications non lues
    Route::get('/api/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
});


// Routes de profil utilisateur
Route::middleware(['auth'])->group(function () {
    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    
    // Mot de passe
    Route::get('/change-password', [PasswordController::class, 'edit'])->name('change-password.edit');
    Route::put('/change-password', [PasswordController::class, 'update'])->name('change-password.update');
    
   
});



// Route pour le template de démonstration
Route::get('/template', function () {
    return view('template');
})->name('template');


// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
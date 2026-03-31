<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Like;
use App\Models\Review;
use App\Models\ReviewLike;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Banner;



class UserProductController extends Controller
{

public function index(Request $request)
{
    $query = Product::query()
        // ->where('status', 'approved') 
        ->approved() // ← Scope pour ne prendre que les produits approuvés
        ->with(['media', 'category', 'tags'])
        ->withCount([
            'likes as likes_count' => fn($q) => $q->where('type', 'like'),
            'likes as dislikes_count' => fn($q) => $q->where('type', 'dislike'),
            'reviews as reviews_count'
        ]);

    if (auth()->check()) {
        $query->with('userLike');
    }

    // ---------------- Filtres ----------------
    if ($request->filled('search')) {
        $query->where('title', 'like', '%' . $request->search . '%');
        // éventuellement aussi sur la description :
        // ->orWhere('description', 'like', '%' . $request->search . '%');
    }

    if ($request->filled('category')) {
        $query->where('category_id', $request->category);
    }

    // Filtre tag - version corrigée
    if ($request->filled('tag')) {
        $query->whereHas('tags', function ($q) use ($request) {
            $q->where('tags.id_tag', $request->tag); // ← un seul tag
            // Si tu veux pouvoir sélectionner plusieurs tags plus tard :
            // $q->whereIn('tags.id_tag', (array) $request->input('tags'));
        });
    }

    if ($request->filled('useful')) {
        $query->where('is_useful', $request->boolean('useful'));
    }

    // ---------------- Tri ----------------
    $sort = $request->get('sort', 'recent');

    switch ($sort) {
        case 'oldest':
            $query->orderBy('date_ajout', 'asc');
            break;

        case 'likes':
            $query->orderByDesc('likes_count')      // ← DESC très important !
                   ->orderByDesc('date_ajout');     // 2e critère de secours
            break;

        case 'comments':
            $query->orderByDesc('reviews_count')
                  ->orderByDesc('date_ajout');
            break;

        case 'recent': // ← explicit pour être clair
        default:
            $query->orderByDesc('date_ajout');
            break;
    }

    $products = $query->paginate(16)->withQueryString(); // ← très utile pour garder les filtres dans la pagination

    $categories = Category::all();
    $tags = Tag::all();

    $banners = Banner::where('is_active', true)
    ->orderBy('order')
    ->get();

    return view('dashboard.user.index', compact('products', 'categories', 'tags', 'banners' 
));
}


 public function show(Product $product)
{
  
    // Incrémente les vues (une fois par session)
if (!session()->has("viewed_product_{$product->id}")) {
    $product->increment('views_count');
    session()->put("viewed_product_{$product->id}", true);
}

    $product->load([
    'media',
    'category',
    'tags',
    'user.company',           // ← AJOUT IMPORTANT
    'reviews' => fn($q) => $q->whereNull('parent_id')
                            ->where('is_hidden', false) // ← Masque les commentaires cachés
                            ->with(['user', 'replies.user', 'reviewLikes'])
                            ->latest(),
    'reviews.replies' => fn($q) => $q->where('is_hidden', false) // ← Masque aussi les réponses cachées
                                    ->with(['user', 'reviewLikes'])
                                    ->orderBy('created_at', 'asc'),
    'reviews.reviewLikes'
]);

    if (auth()->check()) {
        $product->load(['likes' => fn($q) => $q->where('user_id', auth()->id())]);
    }

    $product->loadCount('reviews');

    // Chargement complet des commentaires pour React
    $rootReviews = Review::with([
        'user', 
        'replies.user',
         'replies.reviewLikes',
          'reviewLikes', 
        //   'product.user:id,name,role'  // ← corrigé : pas d'espace avant role
          ]) // ← charge aussi l'auteur du produit pour pouvoir afficher son nom dans les commentaires
        ->where('product_id', $product->id)
        ->whereNull('parent_id')
        ->where('is_hidden', false) // ← IMPORTANT
        ->latest()
        ->get();

    // $rootReviews = $rootReviews->map(function ($review) {
    $rootReviews = $rootReviews->map(function ($review) use ($product) {
        $currentUser = auth()->user();

        $review->likes_count = $review->reviewLikes()->likes()->count();
        $review->dislikes_count = $review->reviewLikes()->dislikes()->count();

        $currentVote = $review->reviewLikes()->where('user_id', auth()->id())->first();
        $review->is_liked_by_user = $currentVote?->type ?? false;
        $review->is_disliked_by_user = $currentVote?->type === false;

        // Droit de modération admin (superadmin OU admin propriétaire du produit)
    $canModerate = $currentUser && (
        $currentUser->isSuperAdmin() ||
        ($currentUser->isAdmin() && $product->user_id === $currentUser->id)
    );

    $review->can_admin_moderate = $canModerate;
        // $review->replies = $review->replies->map(function ($reply) {
        //     $reply->likes_count = $reply->reviewLikes()->likes()->count();
        //     $reply->dislikes_count = $reply->reviewLikes()->dislikes()->count();

        //     $currentVote = $reply->reviewLikes()->where('user_id', auth()->id())->first();
        //     $reply->is_liked_by_user = $currentVote?->type ?? false;
        //     $reply->is_disliked_by_user = $currentVote?->type === false;

        // ─── AJOUT ICI ────────────────────────────────────────────────
    $review->product_owner_id = $product->user_id;

        // Traitement des réponses
    $review->replies = $review->replies->map(function ($reply) use ($canModerate, $product) {
        // Likes / dislikes de la réponse
        $reply->likes_count    = $reply->reviewLikes()->likes()->count();
        $reply->dislikes_count = $reply->reviewLikes()->dislikes()->count();

        $currentVote = $reply->reviewLikes()->where('user_id', auth()->id())->first();
        $reply->is_liked_by_user    = $currentVote?->type ?? false;
        $reply->is_disliked_by_user = $currentVote?->type === false;

        // Même droit de modération que le parent (pas besoin de recalculer)
        $reply->can_admin_moderate = $canModerate;

        // ─── ET ICI AUSSI ────────────────────────────────────────────
        $reply->product_owner_id = $product->user_id;

        return $reply;
        });

        return $review;
    });

    return view('dashboard.user.show', compact('product', 'rootReviews'));
}



public function welcome()
{
    return view('welcome');

}

public function about()
{
    return view('pages.about', [
        'productsCount' => Product::count(),
        'usersCount' => User::count(),
        'reviewsCount' => Review::count(),

    ]);
}

}























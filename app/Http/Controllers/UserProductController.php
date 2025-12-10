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



class UserProductController extends Controller
{
    public function index(Request $request){
        // $query = Product::with(['media', 'category', 'tags', 'admin', 'reviews.user', 'reviews.replies.user']);
             $query = Product::with(['media', 'category', 'tags', 'reviews'])
        ->withCount(['likes as likes_count' => function($q) {
            $q->where('type', 'like');
        }])
        ->withCount(['likes as dislikes_count' => function($q) {
            $q->where('type', 'dislike');
        }]);
    
    // Si l'utilisateur est connecté, charger ses likes
    if (auth()->check()) {
        $query->with(['likes' => function($q) {
            $q->where('user_id', auth()->id());
        }]);
    }

    
        // Rechercher par titre
         if ($request->has('search') && $request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        
         // Filtre par catégorie
        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }
            
          // Filtre par utilité
        if ($request->has('useful')) {
            $query->where('is_useful', $request->useful == '1');
        }
            // Filtrer par tags
            if ($request->has('tags') && is_array($request->tags)) {
            $query->whereHas('tags', function($q) use ($request) {
                $q->whereIn('id_tag', $request->tags);
            });
        }

        // Trier
        switch($request->get('sort', 'recent')){
            case 'oldest':
                $query->orderBy('date_ajout', 'asc');
                break;
            case 'likes':
                 $query->withCount(['likes as likes_count' => function($q) {
                    $q->where('type', 'like');
                }])->orderBy('likes_count', 'desc');
                break;
            case 'comments':
                $query->withCount('reviews')->orderBy('reviews_count', 'desc');
                break;
            default:
                $query->orderBy('date_ajout', 'desc');
        }
        $products = $query->paginate(10);
        $categories = Category::all();
        $tags = Tag::all();

        // $products = Product::with(['media', 'category', 'tags', 'admin', 'reviews.user', 'reviews.replies.user'])->paginate(10);
        return view('dashboard.user.index', compact('products', 'categories', 'tags'));
    }

    public function show(Product $product){
        
        $product->load(['media', 'category', 'tags', 'admin', 'reviews.user', 'reviews.replies.user', 'reviews.reviewLikes']);

        // Charger les likes de l'utilisateur courant
        //  if (auth()->check()) {
        //     $product->load(['userLike', 'reviews.userReviewLike']);
        // }
        // if (auth()->check()) {
        //     $product->load(['userLike']);
        //     // Charger les likes de l'utilisateur sur les commentaires
        //     $product->reviews->each(function ($review) {
        //         $review->load(['userReviewLike']);
        //         $review->replies->each(function ($reply) {
        //             $reply->load(['userReviewLike']);
        //         });
        //     });
        // }


       
         // Si l'utilisateur est connecté, charger ses likes
    if (auth()->check()) {
        // Charger le like de l'utilisateur sur le produit
        $product->load(['likes' => function($query) {
            $query->where('user_id', auth()->id());
        }]);
        
        // Charger les likes de l'utilisateur sur les commentaires
        $product->reviews->each(function ($review) {
            $review->load(['reviewLikes' => function($query) {
                $query->where('user_id', auth()->id());
            }]);
            
            $review->replies->each(function ($reply) {
                $reply->load(['reviewLikes' => function($query) {
                    $query->where('user_id', auth()->id());
                }]);
            });
        });
    }

   

        return view('dashboard.user.show', compact('product'));
    }
}

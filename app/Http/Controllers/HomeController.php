<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['media', 'category', 'tags', 'reviews'])
            ->withCount(['likes as likes_count' => function($q) {
                $q->where('type', 'like');
            }])
            ->withCount(['likes as dislikes_count' => function($q) {
                $q->where('type', 'dislike');
            }])
            ->where('is_active', true); // seulement les produits actifs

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
        
        $products = $query->paginate(12);
        $categories = Category::all();
        $tags = Tag::all();

        return view('home.index', compact('products', 'categories', 'tags'));
    }

    public function show(Product $product)
    {
        // Vérifier si le produit est actif
      

        $product->load(['media', 'category', 'tags', 'reviews.user', 'reviews.replies.user']);

        return view('home.show', compact('product'));
    }
}
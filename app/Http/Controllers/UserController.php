<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Like;
use App\Models\Favorite;
use App\Models\Review;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Afficher la liste des produits pour les utilisateurs normaux
     */
    public function index()
    {
        $products = Product::with(['media', 'reviews.user', 'likes'])
            ->withCount(['likes as likes_count' => function($query) {
                $query->where('type', 'like');
            }])
            ->withCount(['likes as dislikes_count' => function($query) {
                $query->where('type', 'dislike');
            }])
            ->latest()
            ->paginate(9);

        return view('dashboard.user.index', compact('products'));
    }

    /**
     * Like/dislike un produit
     */
    public function like(Product $product, Request $request)
    {
        $request->validate([
            'type' => 'sometimes|in:like,dislike'
        ]);

        $type = $request->input('type', 'like');

        // Supprimer tout like existant
        Like::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->delete();

        // Ajouter le nouveau like/dislike
        if ($type === 'like' || $type === 'dislike') {
            Like::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'type' => $type
            ]);
        }

        return back()->with('success', 'Action enregistrée !');
    }

    /**
     * Ajouter/retirer des favoris
     */
    // public function favorite(Product $product)
    // {
    //     $favorite = Favorite::where('user_id', auth()->id())
    //         ->where('product_id', $product->id)
    //         ->first();

    //     if ($favorite) {
    //         $favorite->delete();
    //         $message = 'Retiré des favoris';
    //     } else {
    //         Favorite::create([
    //             'user_id' => auth()->id(),
    //             'product_id' => $product->id
    //         ]);
    //         $message = 'Ajouté aux favoris';
    //     }

    //     return back()->with('success', $message);
    // }
}
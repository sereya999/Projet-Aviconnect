<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Like;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function __construct()
    {
        // Appliquer le middleware auth à toutes les méthodes
        $this->middleware('auth');
    }
    
    public function toggleLike(Product $product, Request $request)
    {
        try {
            $user = auth()->user();
            
            $existingLike = Like::where('user_id', $user->id)
                ->where('product_id', $product->id)
                ->first();
            
            if ($existingLike) {
                if ($existingLike->type === 'like') {
                    $existingLike->delete();
                    $liked = false;
                    $message = 'Like retiré';
                } else {
                    $existingLike->update(['type' => 'like']);
                    $liked = true;
                    $message = 'Dislike changé en like';
                }
            } else {
                Like::create([
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                    'type' => 'like'
                ]);
                $liked = true;
                $message = 'Produit liké';
            }
            
            // Recharger les counts
            $likesCount = $product->likes()->where('type', 'like')->count();
            $dislikesCount = $product->likes()->where('type', 'dislike')->count();
            
            return response()->json([
                'success' => true,
                'message' => $message,
                'likes_count' => $likesCount,
                'dislikes_count' => $dislikesCount,
                'liked' => $liked,
                'disliked' => false
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Erreur dans toggleLike: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue',
                'error' => env('APP_DEBUG') ? $e->getMessage() : null
            ], 500);
        }
    }
    
    public function toggleDislike(Product $product, Request $request)
    {
        try {
            $user = auth()->user();
            
            $existingLike = Like::where('user_id', $user->id)
                ->where('product_id', $product->id)
                ->first();
            
            if ($existingLike) {
                if ($existingLike->type === 'dislike') {
                    $existingLike->delete();
                    $disliked = false;
                    $message = 'Dislike retiré';
                } else {
                    $existingLike->update(['type' => 'dislike']);
                    $disliked = true;
                    $message = 'Like changé en dislike';
                }
            } else {
                Like::create([
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                    'type' => 'dislike'
                ]);
                $disliked = true;
                $message = 'Produit disliké';
            }
            
            // Recharger les counts
            $likesCount = $product->likes()->where('type', 'like')->count();
            $dislikesCount = $product->likes()->where('type', 'dislike')->count();
            
            return response()->json([
                'success' => true,
                'message' => $message,
                'likes_count' => $likesCount,
                'dislikes_count' => $dislikesCount,
                'liked' => false,
                'disliked' => $disliked
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Erreur dans toggleDislike: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue',
                'error' => env('APP_DEBUG') ? $e->getMessage() : null
            ], 500);
        }
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Like;
use Illuminate\Http\Request;
use App\Models\ProductLike;

class ProductLikeController extends Controller
{

    
    /**
     * Toggle like on a product
     */
    public function toggleLike(Product $product, Request $request)
    {
        try {
            $user = auth()->user();
            
            // Check if user already liked/disliked
            $existing = Like::where('user_id', $user->id)
                          ->where('product_id', $product->id)
                          ->first();
            
            if ($existing) {
                if ($existing->type == 'like') {
                    // Remove like
                    $existing->delete();
                    $liked = false;

                } else {
                    // Change dislike to like
                    $existing->update(['type' => 'like']);
                    $liked = true;
                }
            } else {
                // Create new like
                Like::create([
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                    'type' => 'like'
                ]);
                $liked = true;

            }
            
            // Get updated counts
            $likesCount = Like::where('product_id', $product->id)
                            ->where('type', 'like')
                            ->count();
            $dislikesCount = Like::where('product_id', $product->id)
                               ->where('type', 'dislike')
                               ->count();
            
            return response()->json([
                'success' => true,
                'liked' => $liked,
                'likes_count' => $likesCount,
                'dislikes_count' => $dislikesCount,
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Like error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur serveur'
            ], 500);
        }
    }
    
    /**
     * Toggle dislike on a product
     */
    public function toggleDislike(Product $product, Request $request)
    {
        try {
            $user = auth()->user();
            
            // Check if user already liked/disliked
            $existing = Like::where('user_id', $user->id)
                          ->where('product_id', $product->id)
                          ->first();
            
            if ($existing) {
                if ($existing->type == 'dislike') {
                    // Remove dislike
                    $existing->delete();
                    $disliked = false;

                } else {
                    // Change like to dislike
                    $existing->update(['type' => 'dislike']);
                    $disliked = true;
  
                }
            } else {
                // Create new dislike
                Like::create([
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                    'type' => 'dislike'
                ]);
                $disliked = true;

            }
            
            // Get updated counts
            $likesCount = Like::where('product_id', $product->id)
                            ->where('type', 'like')
                            ->count();
            $dislikesCount = Like::where('product_id', $product->id)
                               ->where('type', 'dislike')
                               ->count();
            
            return response()->json([
                'success' => true,
                'disliked' => $disliked,
                'likes_count' => $likesCount,
                'dislikes_count' => $dislikesCount,
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Dislike error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
            ], 500);
        }
    }
}
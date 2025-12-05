<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Product;
use App\Models\ReviewLike;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
     public function store(Product $product, Request $request)
    {
        $request->validate([
            'comment' => 'required|string|max:500',
            'parent_id' => 'nullable|exists:reviews,id'
        ]);

        $review = Review::create([
            'product_id' => $product->id,
            'user_id' => auth()->id(),
            'comment' => $request->comment,
            'parent_id' => $request->parent_id
        ]);

        // Review::create([
        //     'product_id' => $product->id,
        //     'user_id' => auth()->id(),
        //     'comment' => $request->comment
        // ]);

         if ($request->ajax()) {
            $review->load('user');
            return response()->json([
                'success' => true,
                'review' => $review,
                'html' => view('partials.review-item', compact('review'))->render()
            ]);
        }

        return back()->with('success', 'Commentaire ajouté !');
    }

    public function update(Request $request, Review $review)
    {
        $this->authorize('update', $review);

        $request->validate([
            'comment' => 'required|string|max:500'
        ]);
        $review->update([
            'comment' => $request->comment
        ]);


         if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Commentaire modifié !'
            ]);
        }

        return back()->with('success', 'Commentaire modifié !');
}
    
 public function destroy(Review $review)
    {
        $this->authorize('delete', $review);
        
        $review->delete();
        
        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Commentaire supprimé !'
            ]);
        }

        return back()->with('success', 'Commentaire supprimé !');
    }

     public function toggleLike(Review $review, Request $request)
    {
        $user = auth()->user();
        
        $existingLike = ReviewLike::where('user_id', $user->id)
            ->where('review_id', $review->id)
            ->first();
        
        if ($existingLike) {
            $existingLike->delete();
            $liked = false;
            $message = 'Like retiré';
        } else {
            ReviewLike::create([
                'user_id' => $user->id,
                'review_id' => $review->id,
                'type' => true
            ]);
            $liked = true;
            $message = 'Commentaire aimé';
        }
        
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'likes_count' => $review->reviewLikes()->count(),
                'liked' => $liked
            ]);
        }
        
        return back()->with('success', $message);
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Product;
use App\Models\ReviewLike;
use Illuminate\Support\Facades\Log;

class ReviewController extends Controller
{
    public function store(Product $product, Request $request)
    {
        try {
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

            $review->load(['user', 'replies', 'reviewLikes']);
            
            if ($request->ajax()) {
                $html = '';
                if ($request->parent_id) {
                    $html = view('partials.review-reply', ['reply' => $review])->render();
                } else {
                    $html = view('partials.review-item', ['review' => $review])->render();
                }
                
                return response()->json([
                    'success' => true,
                    'review' => $review,
                    'html' => $html,
                    'message' => 'Commentaire ajouté avec succès!'
                ]);
            }

            return back()->with('success', 'Commentaire ajouté !');
            
        } catch (\Exception $e) {
            Log::error('Erreur ajout commentaire: ' . $e->getMessage());
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur: ' . $e->getMessage()
                ], 500);
            }
            
            return back()->with('error', 'Erreur lors de l\'ajout');
        }
    }

    public function update(Request $request, $id)
    {
        
        try {
            // Trouver le commentaire par ID
            $review = Review::find($id);
            
            if (!$review) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Commentaire non trouvé'
                    ], 404);
                }
                return back()->with('error', 'Commentaire non trouvé');
            }
            
            // Vérifier les autorisations
            if (!auth()->check() || auth()->id() != $review->user_id) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Non autorisé'
                    ], 403);
                }
                return back()->with('error', 'Non autorisé');
            }

            $request->validate([
                'comment' => 'required|string|max:500'
            ]);
            
            $review->update(['comment' => $request->comment]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Commentaire modifié !',
                    'comment' => $review->comment
                ]);
            }

            return back()->with('success', 'Commentaire modifié !');
            
        } catch (\Exception $e) {
            Log::error('Erreur modification commentaire: ' . $e->getMessage());
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur: ' . $e->getMessage()
                ], 500);
            }
            
            return back()->with('error', 'Erreur lors de la modification');
        }
    }
    
    public function destroy(Request $request, $id)
    {
        try {
            // Trouver le commentaire par ID
            $review = Review::find($id);
            
            if (!$review) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Commentaire non trouvé'
                    ], 404);
                }
                return back()->with('error', 'Commentaire non trouvé');
            }
            
            // Vérifier les autorisations
            if (!auth()->check() || auth()->id() != $review->user_id) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Non autorisé'
                    ], 403);
                }
                return back()->with('error', 'Non autorisé');
            }
        

            // Compter le nombre total d'éléments supprimés
        $repliesCount = $review->replies()->count();
        $totalDeleted = 1 + $repliesCount; // 1 pour le commentaire + ses réponses




            // Supprimer réponses et likes
            $review->replies()->delete();
            $review->reviewLikes()->delete();
            $review->delete();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Commentaire supprimé !',
                    'total_deleted' => $totalDeleted  // ← On envoie le vrai nombre
                ]);
            }

            return back()->with('success', 'Commentaire supprimé !');
            
        } catch (\Exception $e) {
            Log::error('Erreur suppression commentaire: ' . $e->getMessage());
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur: ' . $e->getMessage()
                ], 500);
            }
            
            return back()->with('error', 'Erreur lors de la suppression');
        }
    }

    public function toggleLike(Request $request, $id)
    {
        try {
            $user = auth()->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous devez être connecté'
                ], 401);
            }
            
            // Trouver le commentaire par ID
            $review = Review::find($id);
            
            if (!$review) {
                return response()->json([
                    'success' => false,
                    'message' => 'Commentaire non trouvé'
                ], 404);
            }
            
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
                    'review_id' => $review->id
                ]);
                $liked = true;
                $message = 'Commentaire aimé';
            }
            
            $likesCount = $review->reviewLikes()->count();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'likes_count' => $likesCount,
                    'liked' => $liked
                ]);
            }
            
            return back()->with('success', $message);
            
        } catch (\Exception $e) {
            Log::error('Erreur like commentaire: ' . $e->getMessage());
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur: ' . $e->getMessage()
                ], 500);
            }
            
            return back()->with('error', 'Erreur lors du like');
        }
    }


    public function reply(Request $request, $id)
{
    $parentReview = Review::findOrFail($id);
    $product = $parentReview->product;

    $request->validate([
        'comment' => 'required|string|max:500',
    ]);

    $review = Review::create([
        'product_id' => $product->id,
        'user_id' => auth()->id(),
        'comment' => $request->comment,
        'parent_id' => $parentReview->id,
    ]);

    // ... retourner la réponse
}
}
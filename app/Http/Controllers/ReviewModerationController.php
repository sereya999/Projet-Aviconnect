<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Product;
use App\Models\User;
use App\Models\ReviewReport;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class ReviewModerationController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware(['auth', 'admin']);
    // }

    /**
     * Afficher la page de modération des avis
     */
    public function index(Request $request)
    {
        // Récupérer les filtres
        $filters = $request->only(['status', 'product', 'user', 'search']);
        
        // Requête de base
        $query = Review::with([
            'product:id,title',
            'user:id,name,email',
            'replies.user:id,name',
            'reviewLikes.user:id,name'
        ])->whereNull('parent_id'); // Seulement les commentaires principaux
        
        // Vérifier si la table review_reports existe
        if (Schema::hasTable('review_reports')) {
            $query->with('reports');
        }
        
        // Appliquer les filtres
        if (!empty($filters['status'])) {
            switch ($filters['status']) {
                case 'reported':
                    if (Schema::hasTable('review_reports')) {
                        $query->whereHas('reports');
                    }
                    break;
                case 'hidden':
                    if (Schema::hasColumn('reviews', 'is_hidden')) {
                        $query->where('is_hidden', true);
                    }
                    break;
                case 'visible':
                    if (Schema::hasColumn('reviews', 'is_hidden')) {
                        $query->where('is_hidden', false);
                    }
                    break;
                case 'with_replies':
                    $query->has('replies');
                    break;
            }
        }
        
        if (!empty($filters['product'])) {
            $query->where('product_id', $filters['product']);
        }
        
        if (!empty($filters['user'])) {
            $query->where('user_id', $filters['user']);
        }
        
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('comment', 'LIKE', "%{$search}%")
                  ->orWhereHas('product', function($q) use ($search) {
                      $q->where('title', 'LIKE', "%{$search}%");
                  })
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%");
                  });
            });
        }
        
        // Récupérer les données pour les filtres
        $recentProducts = Product::latest()->take(10)->get(['id', 'title']);
        $recentUsers = User::latest()->take(10)->get(['id', 'name', 'email']);
        
        // Récupérer les avis avec pagination
        $reviews = $query->latest()->paginate(20);
        
        // Statistiques - version adaptée si les tables n'existent pas encore
        $stats = [
            'total' => Review::whereNull('parent_id')->count(),
            'reported' => Schema::hasTable('review_reports') 
                ? Review::whereNull('parent_id')->whereHas('reports')->count() 
                : 0,
            'hidden' => Schema::hasColumn('reviews', 'is_hidden')
                ? Review::whereNull('parent_id')->where('is_hidden', true)->count()
                : 0,
            'with_replies' => Review::whereNull('parent_id')->has('replies')->count(),
            'today' => Review::whereNull('parent_id')->whereDate('created_at', today())->count(),
        ];
        
        return view('dashboard.admin.reviews.moderation', compact(
            'reviews', 
            'stats', 
            'recentProducts', 
            'recentUsers',
            'filters'
        ));
    }

    /**
     * Répondre à un avis (en tant qu'admin)
     */
    public function reply(Request $request, Review $review)
    {
        $request->validate([
            'reply' => 'required|string|max:500'
        ]);
        
        // Préparer les données de base
        $data = [
            'product_id' => $review->product_id,
            'user_id' => Auth::id(),
            'comment' => $request->reply,
            'parent_id' => $review->id
        ];
        
        // Ajouter le champ is_admin_reply s'il existe
        if (Schema::hasColumn('reviews', 'is_admin_reply')) {
            $data['is_admin_reply'] = true;
        }
        
        $adminReply = Review::create($data);
        
        return response()->json([
            'success' => true,
            'message' => 'Réponse ajoutée avec succès',
            'reply' => $adminReply->load('user')
        ]);
    }

    /**
     * Masquer/Afficher un avis
     */
    public function toggleVisibility(Request $request, Review $review)
    {
        // Vérifier si la colonne existe
        if (!Schema::hasColumn('reviews', 'is_hidden')) {
            return response()->json([
                'success' => false,
                'message' => 'La fonctionnalité de masquage n\'est pas encore disponible'
            ], 400);
        }
        
        $review->update([
            'is_hidden' => !$review->is_hidden
        ]);
        
        return response()->json([
            'success' => true,
            'message' => $review->is_hidden ? 'Avis masqué' : 'Avis visible',
            'is_hidden' => $review->is_hidden
        ]);
    }

    /**
     * Signaler un avis
     */
    public function report(Request $request, Review $review)
    {
        // Vérifier si la table existe
        if (!Schema::hasTable('review_reports')) {
            return response()->json([
                'success' => false,
                'message' => 'La fonctionnalité de signalement n\'est pas encore disponible'
            ], 400);
        }
        
        $request->validate([
            'reason' => 'required|string|max:255',
            'details' => 'nullable|string'
        ]);
        
        $report = ReviewReport::create([
            'review_id' => $review->id,
            'reporter_id' => Auth::id(),
            'reason' => $request->reason,
            'details' => $request->details,
            'status' => 'pending'
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Avis signalé avec succès',
            'report' => $report
        ]);
    }

    /**
     * Supprimer un avis
     */
    public function destroy(Review $review)
    {
        try {
            // Supprimer les réponses et les likes associés
            if (Schema::hasTable('review_likes')) {
                $review->reviewLikes()->delete();
            }
            
            if (Schema::hasTable('review_reports')) {
                $review->reports()->delete();
            }
            
            $review->replies()->delete();
            $review->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Avis supprimé avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
            ], 500);
        }
    }
}
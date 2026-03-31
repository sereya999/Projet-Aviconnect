<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Product;
use App\Models\ReviewLike;
use App\Notifications\CommentRepliedNotification;
use App\Notifications\CommentLikedNotification;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\ReviewReport;
use App\Notifications\NewCommentReportNotification;

class ReviewController extends Controller
{
    public function index()
{
    // sécurité basique
    if (!auth()->check() || !auth()->user()->isEffectiveAdmin()) {
        abort(403);
    }

    $reviews = Review::query()
        ->when(auth()->user()->isAdmin(), function ($q) {
            $q->whereHas('product', function ($q) {
                $q->where('user_id', auth()->id());
            });
        })
        ->with(['user', 'product'])
        ->latest()
        ->paginate(20);

    // si tu utilises React / API
    return response()->json($reviews);

    // OU si Blade
    // return view('admin.reviews.index', compact('reviews'));
}

    public function store(Product $product, Request $request)
    {
        // 1. Vérification précoce : utilisateur banni ?
        if (auth()->user()?->is_banned) {
            return $this->jsonError('Vous êtes banni et ne pouvez pas poster de commentaires.', 403);
        }

        // 2. Validation
        $request->validate([
            'comment'   => 'required|string|max:500',
            'parent_id' => 'nullable|exists:reviews,id',
        ]);

        $isAdminReply = auth()->user()->isAdmin() || auth()->user()->isSuperAdmin();
        // 3. Création du commentaire
        $review = Review::create([
            'product_id' => $product->id,
            'user_id'    => auth()->id(),
            'comment'    => $request->comment,
            'parent_id'  => $request->parent_id,
            'is_admin_reply' => $isAdminReply,
        ]);

        // 4. Notification de réponse
        if ($request->parent_id) {
            $parentReview = Review::find($request->parent_id);
            if ($parentReview && $parentReview->user_id !== auth()->id()) {
                $parentReview->user->notify(new CommentRepliedNotification(
                    $review,
                    $parentReview,
                    $product
                ));

                // ─────────────────────────────── AJOUT ───────────────────────────────
            // Notification spéciale SI le commentaire parent appartient à un admin/superadmin
            if ($parentReview->user && ($parentReview->user->isAdmin() || $parentReview->user->isSuperAdmin())) {
                $parentReview->user->notify(new AdminCommentRepliedNotification($review, auth()->user()));
            }
            // ───────
            }
        }

        // 5. Chargement des relations + compteurs
        $review->load(['user']);

        $review->likes_count = 0;
        $review->dislikes_count = 0;
        $review->is_liked_by_user = false;
        $review->is_disliked_by_user = false;

        // 6. Réponse JSON pour React
       if ($request->ajax() || $request->wantsJson()) {

    // return response()->json([
    //     'success' => true,
    //     'message' => 'Commentaire ajouté avec succès !',
    //     'review' => [
    //         'id' => $review->id,
    //         'comment' => $review->comment,
    //         'created_at' => $review->created_at->toJSON(),     // Appelle automatiquement la bonne méthode
    //         'user_id' => $review->user_id,
    //         'parent_id' => $review->parent_id,
    //         'user' => [
    //             'id' => $review->user->id,
    //             'name' => $review->user->name,
    //             'avatar' => $review->user->avatar_url ?? null,
    //         ],
    //         'replies' => [],
    //         'likes_count' => 0,
    //         'dislikes_count' => 0,
    //         'is_liked_by_user' => false,
    //         'is_disliked_by_user' => false,
    //     ]
    // ]);

return response()->json([
    'success' => true,
    'message' => 'Commentaire ajouté avec succès !',
    'review' => [
        'id' => $review->id,
        'comment' => $review->comment,
        'created_at' => $review->created_at->toJSON(),
        'user_id' => $review->user_id,
        'parent_id' => $review->parent_id,
        'is_admin_reply' => $review->is_admin_reply,
        'user' => [
            'id' => $review->user->id,
            'name' => $review->user->name,
            
            'avatar_url' => $review->user->avatar_url ?? asset('images/default-avatar.png'), // ← CORRIGÉ ICI
        ],
        'replies' => [],
        'likes_count' => 0,
        'dislikes_count' => 0,
        'is_liked_by_user' => false,
        'is_disliked_by_user' => false,
    ]
]);
}
        return back()->with('success', 'Commentaire ajouté !');
    }

    // Méthode utilitaire pour réponses JSON d'erreur
    private function jsonError($message, $status = 400)
    {
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message
            ], $status);
        }
        return back()->with('error', $message);
    }

    public function update(Request $request, $id)
    {
        $review = Review::findOrFail($id);

        if (auth()->id() !== $review->user_id) {
            return $this->jsonError('Non autorisé', 403);
        }

        $request->validate(['comment' => 'required|string|max:500']);

        $review->update(['comment' => $request->comment]);

        return $request->ajax() || $request->wantsJson()
            ? response()->json(['success' => true, 'comment' => $review->comment])
            : back()->with('success', 'Commentaire modifié !');
    }

    public function destroy(Request $request, $id)
    {
        $review = Review::findOrFail($id);

        if (auth()->id() !== $review->user_id) {
            return $this->jsonError('Non autorisé', 403);
        }

        // Promouvoir les réponses
        // if ($review->replies()->exists()) {
        //     $review->replies()->update(['parent_id' => null]);
        // }

         // ❌ INTERDICTION DE SUPPRIMER SI IL Y A DES RÉPONSES
    if ($review->replies()->exists()) {
        return $this->jsonError(
            'Impossible de supprimer ce commentaire car il contient des réponses.',
            422
        );
    }

        $review->reviewLikes()->delete();
        $review->delete();

        return $request->ajax() || $request->wantsJson()
            ? response()->json(['success' => true, 'deleted_id' => $id])
            : back()->with('success', 'Commentaire supprimé !');
    }

    // public function toggleVote(Request $request, Review $review)
    // {
    //     if (!auth()->check()) {
    //         return response()->json(['success' => false, 'message' => 'Connexion requise'], 401);
    //     }

    //     $userId = auth()->id();
    //     $type = $request->input('type') === 'dislike' ? false : true;

    //     $vote = $review->reviewLikes()->where('user_id', $userId)->first();

    //     $shouldNotify = false;

    //     if (!$vote) {
    //         $review->reviewLikes()->create(['user_id' => $userId, 'type' => $type]);
    //         $shouldNotify = true;
    //     } elseif ($vote->type === $type) {
    //         $vote->delete();
    //     } else {
    //         $vote->update(['type' => $type]);
    //         $shouldNotify = true;
    //     }

    //     // Notification seulement si c'est un nouveau like/dislike (pas un retrait)
    //     if ($shouldNotify && $review->user_id !== $userId) {
    //         $review->user->notify(new CommentLikedNotification($review, auth()->user(), $type));
    //     }

    //     // $likesCount = $review->reviewLikes()->where('type', true)->count();
    //     // $dislikesCount = $review->reviewLikes()->where('type', false)->count();

    //     // $currentVote = $review->reviewLikes()->where('user_id', $userId)->first();

    //     // return response()->json([
    //     //     'success' => true,
    //     //     'liked' => $currentVote?->type === true,
    //     //     'disliked' => $currentVote?->type === false,
    //     //     'likes_count' => $likesCount,
    //     //     'dislikes_count' => $dislikesCount,
    //     // ]);

    //     $currentVote = $review->reviewLikes()->where('user_id', $userId)->first();

    // $isLiked   = $currentVote && $currentVote->type === true;
    // $isDisliked = $currentVote && $currentVote->type === false;

    // return response()->json([
    //     'success'        => true,
    //     'is_liked_by_user'   => $isLiked,
    //     'is_disliked_by_user' => $isDisliked,
    //     'likes_count'       => $review->reviewLikes()->where('type', true)->count(),
    //     'dislikes_count'    => $review->reviewLikes()->where('type', false)->count(),
    // ]);
    // }

public function toggleVote(Request $request, Review $review)
{
    if (!auth()->check()) {
        return response()->json(['success' => false, 'message' => 'Connexion requise'], 401);
    }

    $userId = auth()->id();
    $inputType = $request->input('type'); // 'like' ou 'dislike'
    $newType = $inputType === 'dislike' ? false : true;

    $vote = $review->reviewLikes()->where('user_id', $userId)->first();

    $shouldNotify = false;
    $finalType = null; // null = pas de vote, true = like, false = dislike

    if (!$vote) {
        // Nouveau vote
        $review->reviewLikes()->create(['user_id' => $userId, 'type' => $newType]);
        $shouldNotify = true;
        $finalType = $newType;
    } elseif ($vote->type === $newType) {
        // Retrait du vote existant
        $vote->delete();
        $finalType = null;
    } else {
        // Changement de type (like → dislike ou inversement)
        $vote->update(['type' => $newType]);
        $shouldNotify = true;
        $finalType = $newType;
    }

    if ($shouldNotify && $review->user_id !== $userId) {
        $review->user->notify(new CommentLikedNotification($review, auth()->user(), $newType));

        // ─────────────────────────────── AJOUT ───────────────────────────────
        // Notification spéciale SI le commentaire appartient à un admin/superadmin
      if ($review->user && ($review->user->isAdmin() || $review->user->isSuperAdmin())) {
        $review->user->notify(new AdminCommentVotedNotification(
            $newType,               // ← booléen directement
            auth()->user(),
            $review
        ));
    }
        // ──────────────────────────────────────────────────────────────────────
    }

    // Calcul des compteurs (fresh)
    $likesCount = $review->reviewLikes()->where('type', true)->count();
    $dislikesCount = $review->reviewLikes()->where('type', false)->count();

    return response()->json([
        'success'             => true,
        'is_liked_by_user'    => $finalType === true,
        'is_disliked_by_user' => $finalType === false,
        'likes_count'         => $likesCount,
        'dislikes_count'      => $dislikesCount,
    ]);
}
    
    // public function report(Request $request, Review $review)
    // {
    //     if (!auth()->check()) {
    //         return response()->json(['success' => false, 'message' => 'Connexion requise'], 401);
    //     }

    //     if (auth()->id() === $review->user_id) {
    //         return response()->json(['success' => false, 'message' => 'Vous ne pouvez pas signaler votre propre commentaire'], 403);
    //     }

    //     $request->validate([
    //         'reason' => 'required|in:spam,harassment,inappropriate,other',
    //         'details' => 'nullable|string|max:300',
    //     ]);

    //     $alreadyReported = $review->reports()->where('reporter_id', auth()->id())->exists();
    //     if ($alreadyReported) {
    //         return response()->json(['success' => false, 'message' => 'Vous avez déjà signalé ce commentaire']);
    //     }

    //     $review->reports()->create([
    //         'reporter_id' => auth()->id(),
    //         'reason' => $request->reason,
    //         'details' => $request->details,
    //         'status' => 'pending',
    //     ]);

    //     // Envoie la notification aux admins et superadmins
    // $admins = User::whereIn('role', ['admin', 'super_admin'])->get();

    // foreach ($admins as $admin) {
    //     $admin->notify(new NewCommentReportNotification($report)); // ← $report = le nouveau ReviewReport
    // }

    //     return response()->json(['success' => true, 'message' => 'Commentaire signalé. Merci !']);
    // }


    public function report(Request $request, Review $review)
{
    if (!auth()->check()) {
        return response()->json(['success' => false, 'message' => 'Connexion requise'], 401);
    }

    if (auth()->id() === $review->user_id) {
        return response()->json(['success' => false, 'message' => 'Vous ne pouvez pas signaler votre propre commentaire'], 403);
    }

    $request->validate([
        'reason' => 'required|in:spam,harassment,inappropriate,other',
        'details' => 'nullable|string|max:300',
    ]);

    $alreadyReported = $review->reports()->where('reporter_id', auth()->id())->exists();
    if ($alreadyReported) {
        return response()->json(['success' => false, 'message' => 'Vous avez déjà signalé ce commentaire']);
    }

    // ← CRÉE ET STOCKE LE REPORT
    $report = $review->reports()->create([
        'reporter_id' => auth()->id(),
        'reason' => $request->reason,
        'details' => $request->details,
        'status' => 'pending',
    ]);

    // ← MAINTENANT $report EXISTE → envoie la notification
    // $admins = User::whereIn('role', ['admin', 'super_admin'])->get();
    // foreach ($admins as $admin) {
    //     $admin->notify(new NewCommentReportNotification($report));
    // }
    $productOwner = $review->product->user;
if ($productOwner && $productOwner->id !== auth()->id()) {
        $productOwner->notify(new NewCommentReportNotification($report));
    }

    // pour permettre aux superadmins de gérer les signalements
//     $superAdmins = User::where('role', 'super_admin')->get();
// foreach ($superAdmins as $sa) {
//     if ($sa->id !== auth()->id()) {
//         $sa->notify(new NewCommentReportNotification($report));
//     }
// }
    return response()->json(['success' => true, 'message' => 'Commentaire signalé. Merci !']);
}

    // Méthodes admin
    public function hideReportedComment(Review $review)
    {
        // $this->authorizeAdmin();
         $this->authorize('manage', $review);

        $review->update(['is_hidden' => true, 'hidden_at' => now(), 'hidden_by' => auth()->id()]);
        return response()->json(['success' => true]);
    }

    public function deleteReportedComment(Review $review)
    {
        // $this->authorizeAdmin();
        $this->authorize('manage', $review);
        $review->delete();
        return response()->json(['success' => true]);
    }

    private function authorizeAdmin()
    {
        if (!auth()->user()?->isAdmin() && !auth()->user()?->isSuperAdmin()) {
            abort(403);
        }
    }
}
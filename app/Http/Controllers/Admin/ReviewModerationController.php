<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewModerationController extends Controller
{
    public function __construct()
    {
        // $this->middleware(['auth', 'verified', 'admin']); // admin + superadmin grâce à ton middleware corrigé
    }

    // Historique des commentaires masqués
    // public function hiddenComments()
    // {
    //     $hiddenReviews = Review::with(['user', 'product', 'hiddenBy'])
    //         ->where('is_hidden', true)
    //         ->latest('hidden_at')
    //         ->paginate(20);

    //     return view('dashboard.admin.hidden_comments', compact('hiddenReviews'));
    // }

    public function hiddenComments()
{
    $myProductIds = auth()->user()->products()->pluck('id');

    $hiddenReviews = Review::with(['product', 'user', 'hiddenBy'])
        ->whereIn('product_id', $myProductIds)
        ->where('is_hidden', true)
        ->latest()
        ->paginate(15);

    return view('dashboard.admin.hidden_comments', compact('hiddenReviews'));
}
    // Réactiver un commentaire masqué
    public function unhideComment(Review $review)
    {
        $review->update([
            'is_hidden' => false,
            'hidden_at' => null,
            'hidden_by' => null,
        ]);

        return back()->with('success', 'Commentaire réactivé et visible à nouveau.');
    }
}
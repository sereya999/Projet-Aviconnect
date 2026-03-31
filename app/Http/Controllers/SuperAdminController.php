<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\AdminRequest;
use App\Models\ReviewReport;
use App\Models\Review;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; // ← À AJOUTER
use App\Notifications\NewProductNotification;
use App\Models\Product;  
use App\Notifications\CompanyRequestApproved;
use App\Notifications\CompanyRequestRejected; 
// use App\Notifications\ProductApprovedNotification;
// use App\Notifications\ProductRejectedNotification;
use App\Models\Company; // si tu veux utiliser $product->company

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        return view('dashboard.superadmin.dashboard');
    }

    // Liste des utilisateurs
    public function users()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(25);

        return view('dashboard.superadmin.users', compact('users'));
    }

    // Bannir un utilisateur
  // Bannir un utilisateur
public function destroyUser(User $user)
{
    // dd(['status' => 'handled']); // Doit afficher string(7) "handled"

    if ($user->role === 'super_admin') {
        return back()->with('error', 'Impossible de bannir un super admin.');
    }

    $user->update(['is_banned' => true]);

    // Masquage des commentaires signalés
    $reportedReviewIds = ReviewReport::where('status', 'pending')
        ->whereHas('review', fn($q) => $q->where('user_id', $user->id))
        ->pluck('review_id')
        ->unique();

    if ($reportedReviewIds->isNotEmpty()) {
        Review::whereIn('id', $reportedReviewIds)->update([
            'is_hidden' => true,
            'hidden_at' => now(),
            'hidden_by' => auth()->id(),
        ]);
    }

    ReviewReport::whereHas('review', fn($q) => $q->where('user_id', $user->id))
        ->where('status', 'pending')
        ->update(['status' => 'handled']);
    // Redirection avec cache vidé
    return redirect()->route('admin.users.index')
        ->with('success', 'Utilisateur désactivé avec succès. Ses commentaires signalés ont été masqués.');
}


// Réactiver un utilisateur
public function unbanUser(User $user)
{
    if ($user->role === 'super_admin') {
        return back()->with('error', 'Impossible de modifier un super admin.');
    }

    $user->update(['is_banned' => false]);

    return redirect()->route('admin.users.index')
        ->with('success', 'Utilisateur réactivé avec succès.');
}
    // Promouvoir un utilisateur en admin
    public function promoteToAdmin(User $user)
    {
        if ($user->role !== 'user') {
            return back()->with('error', 'Cet utilisateur ne peut pas être promu.');
        }

        $user->update(['role' => 'admin']);

        return back()->with('success', 'Utilisateur promu en admin.');
    }

    // Liste des demandes d'accès admin
    public function adminRequests()
    {
        $requests = AdminRequest::with('user')
            ->where('status', 'pending')
            ->latest()
            ->paginate(15);

        return view('dashboard.superadmin.admin_requests', compact('requests'));
    }

    // Approuver une demande
    public function approveAdminRequest(AdminRequest $adminRequest)
    {
        if ($adminRequest->status !== 'pending') {
            return back()->with('error', 'Cette demande a déjà été traitée.');
        }

        $adminRequest->update([
            'status' => 'approved',
            'handled_by' => auth()->id(),
        ]);

        $adminRequest->user->update(['role' => 'admin']);

        return back()->with('success', 'Demande acceptée : l\'utilisateur est maintenant administrateur.');
    }

    // Refuser une demande
    public function rejectAdminRequest(AdminRequest $adminRequest)
    {
        if ($adminRequest->status !== 'pending') {
            return back()->with('error', 'Cette demande a déjà été traitée.');
        }

        $adminRequest->update([
            'status' => 'rejected',
            'handled_by' => auth()->id(),
        ]);

        return back()->with('success', 'Demande refusée.');
    }

    // Liste des signalements de commentaires
    public function commentReports()
    {
        // Utilisateurs les plus signalés (signalements en attente)
       $usersWithReports = User::withCount(['pendingCommentReports'])
    ->having('pending_comment_reports_count', '>', 0)
    ->orderByDesc('pending_comment_reports_count')
    ->paginate(15);

        // Tous les signalements en attente
        $reports = ReviewReport::with(['review.product', 'review.user', 'reporter'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(20);
    
        return view('dashboard.superadmin.comment_reports', compact('usersWithReports', 'reports'));
    }

    // Détail des signalements pour un utilisateur spécifique
    public function userCommentReports(User $user)
    {
        $reports = ReviewReport::with(['review.product', 'review.user', 'reporter'])
            ->whereHas('review', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->where('status', 'pending')
            ->latest()
            ->paginate(20);

        $totalReports = $reports->total();

        return view('dashboard.superadmin.user_comment_reports', compact('user', 'reports', 'totalReports'));
    }

    // Masquer un commentaire signalé
    public function hideReportedComment(ReviewReport $report)
    {
        if ($report->status !== 'pending') {
            return back()->with('info', 'Ce signalement a déjà été traité.');
        }

        if (!$report->review) {
            $report->update(['status' => 'handled']);
            return back()->with('error', 'Le commentaire n\'existe plus.');
        }

        $report->review->update([
            'is_hidden' => true,
            'hidden_at' => now(),
            'hidden_by' => auth()->id(),
        ]);

        $report->update(['status' => 'handled']);

        return back()->with('success', 'Commentaire masqué avec succès.');
    }

    // Supprimer un commentaire signalé
    public function deleteReportedComment(ReviewReport $report)
    {
        if ($report->status !== 'pending') {
            return back()->with('info', 'Ce signalement a déjà été traité.');
        }

        if (!$report->review) {
            $report->update(['status' => 'handled']);
            return back()->with('error', 'Le commentaire a déjà été supprimé.');
        }

        $report->review->delete();
        $report->update(['status' => 'handled']);

        return back()->with('success', 'Commentaire supprimé et signalement traité.');
    }

    public function hideComment(Review $review)
{
    $user = auth()->user();
    // Autorisé seulement si:
    //- superadmin
    //- admin ET le produit lui appartient
    if(! $user->isSuperAdmin() && !($user->isAdmin() && $review->product->user_id == $user->id)) {
        abort(403, 'Vous n\'êtes pas autorisé à effectuer cette action.');
    }

    $review->update([
        'is_hidden' => true,
        'hidden_at' => now(),
        'hidden_by' => $user->id,
    ]);

    // Optionnel : marquer les signalements comme traités
    $review->reports()->where('status', 'pending')->update(['status' => 'handled']);

    // Si c'est une requête AJAX (depuis React), renvoyer du JSON
    if (request()->ajax() || request()->wantsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Commentaire masqué avec succès.'
        ]);
    }

    // REDIRECTION VERS LA MÊME PAGE → données rechargées
    return redirect()->route('admin.comment_reports.user', $review->user)
        ->with('success', 'Commentaire masqué avec succès.');
}

public function deleteComment(Review $review)
{

    $user = auth()->user();

    // Même logique d'autorisation 
    if(! $user->isSuperAdmin() && !($user->isAdmin() && $review->product->user_id == $user->id)) {
        abort(403, 'Vous n\'êtes pas autorisé à effectuer cette action.');
    }
    

    $review->delete();

    // Marquer les signalements comme traités
    ReviewReport::where('review_id', $review->id)
        ->where('status', 'pending')
        ->update(['status' => 'handled']);


        if (request()->ajax() || request()->wantsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Commentaire supprimé avec succès.'
        ]);
    }

    return redirect()->route('admin.comment_reports.user', $review->user)
        ->with('success', 'Commentaire supprimé avec succès.');
}


// ────────────────────────────────────────────────
    // Méthodes pour le SuperAdmin (à déplacer plus tard dans SuperAdminController si tu préfères)
    // ────────────────────────────────────────────────

    /**
     * Liste des demandes en attente (pour superadmin)
     */
    public function pending()
    {
        $this->authorizeSuperAdmin();

        $companies = Company::with('user')
            ->pending()
            ->latest()
            ->paginate(10);

        return view('superadmin.companies.pending', compact('companies'));
    }

    /**
     * Valider une demande
     */
    public function approve(Company $company)
    {
        $this->authorizeSuperAdmin();

        if (!$company->isPending()) {
            return back()->with('error', 'Cette demande a déjà été traitée.');
        }

        $company->update([
            'status'      => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        // Option : changer le rôle de l'utilisateur en 'admin'
        // $company->user->update(['role' => 'admin']);

        // TODO : envoyer une notification à l'utilisateur
        $company->user->notify(new CompanyRequestApproved($company));

        return back()->with('success', 'Demande approuvée. L\'utilisateur peut maintenant gérer son entreprise.');
    }

    /**
     * Refuser une demande
     */
    public function reject(Request $request, Company $company)
    {
        $this->authorizeSuperAdmin();

        if (!$company->isPending()) {
            return back()->with('error', 'Cette demande a déjà été traitée.');
        }

        $request->validate([
            'rejection_reason' => 'nullable|string|max:1000',
        ]);

        $company->update([
            'status'           => 'rejected',
            'rejection_reason' => $request->input('rejection_reason'),
        ]);

        // TODO : envoyer une notification avec la raison
        $company->user->notify(new CompanyRequestRejected($company));

        return back()->with('success', 'Demande refusée.');
    }

    private function authorizeSuperAdmin()
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Accès réservé aux super administrateurs.');
        }
    }


    /**
 * Liste des produits en attente (superadmin)
 */
public function pendingProducts()
{
    $this->authorizeSuperAdmin();
    $products = Product::with(['user', 'media', 'category'])
        ->pending()
        ->latest()
        ->paginate(15);

    return view('dashboard.superadmin.products.pending', compact('products'));
}

/**
 * Approuver un produit
 */
public function approveProduct(Product $product)
{
    $this->authorizeSuperAdmin();
    if (!$product->isPending()) {
        return back()->with('error', 'Ce produit a déjà été traité.');
    }

    $product->update([
        'status'      => 'approved',
        'approved_by' => auth()->id(),
        'approved_at' => now(),
    ]);

    // Notification à l'auteur du produit
    $product->user->notify(new \App\Notifications\ProductApprovedNotification($product));

    // Option : notifier tous les utilisateurs (comme avant)
    // User::where('role', 'user')->chunk(100, fn($users) => $users->each->notify(new NewProductNotification($product)));
 // NOTIFICATION : Nouveau produit pour TOUS les utilisateurs
    User::where('role', 'user') // ou tous les utilisateurs sauf admin/superadmin si tu veux
        ->chunk(100, function ($users) use ($product) {
            foreach ($users as $user) {
                $user->notify(new NewProductNotification($product));
            }
        });
    return back()->with('success', 'Produit approuvé et maintenant visible publiquement.');
}

/**
 * Refuser un produit
 */
public function rejectProduct(Request $request, Product $product)
{
     $this->authorizeSuperAdmin();
    if (!$product->isPending()) {
        return back()->with('error', 'Ce produit a déjà été traité.');
    }

    $request->validate([
        'rejection_reason' => 'nullable|string|max:1000',
    ]);

    $product->update([
        'status'           => 'rejected',
        'rejection_reason' => $request->rejection_reason,
        'approved_by'     => auth()->id(),
    ]);

    $product->user->notify(new \App\Notifications\ProductRejectedNotification($product));

    return back()->with('success', 'Produit refusé.');
}


}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use App\Models\Review;
use App\Models\ReviewReport;
use App\Models\Like;
use Illuminate\Support\Str;
use App\Notifications\InvoicePaid;
use Illuminate\Support\Facades\Notification;


class DashboardController extends Controller
{
    
public function index()
    {
        $user = auth()->user();

        if ($user->isUser()) {
            return redirect()->route('user.index');
        }

        if ($user->isSuperAdmin()) {
            $stats = $this->getSuperAdminStats();
            return view('dashboard.superadmin.index', compact('stats'));
            // ou la même vue que les admins si tu préfères un seul dashboard
            // return view('dashboard.admin.index', compact('stats'));
        }

        if ($user->isAdmin() || $user->isSuperAdmin()) {
            $stats = $this->getAdminStats();
            $recentReviewsOnMyProducts = Review::with(['user', 'product'])
                ->whereHas('product', fn($q) => $q->where('user_id', $user->id))
                ->latest()
                ->take(10)
                ->get();

            return view('dashboard.admin.index', compact('stats', 'recentReviewsOnMyProducts'));
        }

        return redirect()->route('home');
    }

   
    private function getSuperAdminStats()
{
    $stats = [
        'totalUsers'     => User::count(),
        'totalProducts'  => Product::count(),
        'totalReviews'   => Review::count(),
        'totalLikes'     => Like::where('type', 'like')->count(),
        'totalDislikes'  => Like::where('type', 'dislike')->count(),

        'recentProducts' => Product::with('media')->latest()->take(5)->get(),

        'productsThisMonth'  => Product::whereMonth('created_at', now()->month)
                                       ->whereYear('created_at', now()->year)->count(),
        'reviewsThisMonth'   => Review::whereMonth('created_at', now()->month)
                                      ->whereYear('created_at', now()->year)->count(),
        'likesThisMonth'     => Like::where('type', 'like')
                                    ->whereMonth('created_at', now()->month)
                                    ->whereYear('created_at', now()->year)->count(),
        'dislikesThisMonth'  => Like::where('type', 'dislike')
                                    ->whereMonth('created_at', now()->month)
                                    ->whereYear('created_at', now()->year)->count(),

        'recentReviews' => Review::with(['user', 'product'])->latest()->take(10)->get(),

        // Graphique : données globales (null = pas de filtre)
        'monthlyData' => $this->getMonthlyDataForChart(),

        // 'notifications' => $this->getNotificationsForSuperAdmin(), // à implémenter si besoin
    ];

    return $stats;
}

private function getAdminStats()
{
    $user = auth()->user();
    $myProductIds = $user->products()->pluck('id');

    $stats = [
        // Pas de totalUsers ici
        'totalProducts'  => $myProductIds->count(),
        'totalReviews'   => Review::whereIn('product_id', $myProductIds)->count(),
        'totalLikes'     => Like::whereIn('product_id', $myProductIds)->where('type', 'like')->count(),
        'totalDislikes'  => Like::whereIn('product_id', $myProductIds)->where('type', 'dislike')->count(),

        'recentProducts' => Product::with('media')
            ->whereIn('id', $myProductIds)
            ->latest()
            ->take(5)
            ->get(),

        'productsThisMonth'  => Product::whereIn('id', $myProductIds)
                                       ->whereMonth('created_at', now()->month)
                                       ->whereYear('created_at', now()->year)
                                       ->count(),
        'reviewsThisMonth'   => Review::whereIn('product_id', $myProductIds)
                                      ->whereMonth('created_at', now()->month)
                                      ->whereYear('created_at', now()->year)
                                      ->count(),
        'likesThisMonth'     => Like::whereIn('product_id', $myProductIds)
                                    ->where('type', 'like')
                                    ->whereMonth('created_at', now()->month)
                                    ->whereYear('created_at', now()->year)
                                    ->count(),
        'dislikesThisMonth'  => Like::whereIn('product_id', $myProductIds)
                                    ->where('type', 'dislike')
                                    ->whereMonth('created_at', now()->month)
                                    ->whereYear('created_at', now()->year)
                                    ->count(),

        'recentReviews' => Review::with(['user', 'product'])
            ->whereIn('product_id', $myProductIds)
            ->latest()
            ->take(10)
            ->get(),

        // Graphique : filtré sur ses produits
        'monthlyData' => $this->getMonthlyDataForChart($myProductIds),

    ];

    // ================= NOTIFICATIONS FILTRÉES (seulement sur SES produits) =================
    $notificationsList = collect();

    // 1. Commentaires des dernières 24h sur SES produits
    $recentReviews = Review::with(['user', 'product'])
        ->whereIn('product_id', $myProductIds)
        ->where('created_at', '>=', now()->subHours(24))
        ->latest()
        ->take(10)
        ->get();

    // 2. Signalements en attente sur SES produits
    $pendingReports = ReviewReport::with(['review.user', 'review.product', 'reporter'])
        ->whereHas('review', fn($q) => $q->whereIn('product_id', $myProductIds))
        ->where('status', 'pending')
        ->latest()
        ->take(10)
        ->get();

    // Construction des notifications
    $notificationsList = $recentReviews->map(function ($review) {
        return (object)[
            'type'    => 'new_comment',
            'title'   => 'Nouveau commentaire',
            'message' => '"' . Str::limit($review->comment, 60) . '"',
            'user'    => $review->user->name,
            'product' => $review->product->title,
            'url'     => route('admin.products.reviews', $review->product) . '#review-' . $review->id,
            'time'    => $review->created_at,
            'icon'    => 'bi-chat-text-fill text-success',
        ];
    })->concat(
        $pendingReports->map(function ($report) {
            return (object)[
                'type'     => 'reported_comment',
                'title'    => 'Commentaire signalé',
                'message'  => '"' . Str::limit($report->review?->comment ?? 'Commentaire supprimé', 60) . '"',
                'user'     => $report->review?->user?->name ?? 'Inconnu',
                'reporter' => $report->reporter->name,
                'product'  => $report->review?->product?->title ?? 'Produit inconnu',
                'url'      => route('admin.comment_reports.index'),
                'time'     => $report->created_at,
                'icon'     => 'bi-flag-fill text-danger',
            ];
        })
    )->sortByDesc('time')->take(15);

    $stats['notifications'] = [
        'count' => $notificationsList->count(),
        'list'  => $notificationsList,
    ];


    return $stats;
}


/**
 * Génère les données mensuelles pour le graphique (6 derniers mois)
 *
 * @param \Illuminate\Support\Collection|null $productIds IDs des produits à filtrer (null = tous)
 * @return array
 */
private function getMonthlyDataForChart($productIds = null)
{
    $months   = [];
    $products = [];
    $reviews  = [];
    $likes    = [];
    $dislikes = [];

    $monthNames = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'];

    for ($i = 5; $i >= 0; $i--) {
        $date  = now()->subMonths($i);
        $month = $date->month;
        $year  = $date->year;

        $months[] = $monthNames[$month - 1] . ' ' . $date->format('y');

        // Base de la requête pour les produits
        $productQuery = Product::whereMonth('created_at', $month)
                               ->whereYear('created_at', $year);

        if ($productIds !== null) {
            $productQuery->whereIn('id', $productIds);
        }

        $products[] = $productQuery->count();

        // Avis
        $reviewQuery = Review::whereMonth('created_at', $month)
                             ->whereYear('created_at', $year);

        if ($productIds !== null) {
            $reviewQuery->whereIn('product_id', $productIds);
        }

        $reviews[] = $reviewQuery->count();

        // Likes
        $likeQuery = Like::where('type', 'like')
                         ->whereMonth('created_at', $month)
                         ->whereYear('created_at', $year);

        if ($productIds !== null) {
            $likeQuery->whereIn('product_id', $productIds);
        }

        $likes[] = $likeQuery->count();

        // Dislikes
        $dislikeQuery = Like::where('type', 'dislike')
                            ->whereMonth('created_at', $month)
                            ->whereYear('created_at', $year);

        if ($productIds !== null) {
            $dislikeQuery->whereIn('product_id', $productIds);
        }

        $dislikes[] = $dislikeQuery->count();
    }

    return [
        'labels'   => $months,
        'products' => $products,
        'reviews'  => $reviews,
        'likes'    => $likes,
        'dislikes' => $dislikes,
    ];
}
}
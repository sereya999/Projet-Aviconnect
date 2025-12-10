<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use App\Models\Review;
use App\Models\Like;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->isUser()) {
            return redirect()->route('user.index');
        } elseif ($user->isAdmin()) {
            return view('dashboard.admin.index', [
                'stats' => $this->getAdminStats()
            ]);
        } elseif ($user->isSuperAdmin()) {
            return view('dashboard.super-admin.index', [
                'systemStats' => $this->getSystemStats()
            ]);
        }
        
        return redirect()->route('home');
    }
    
    private function getAdminStats()
    {
        // Calculer les statistiques de base
        $stats = [
            'totalUsers' => User::count(),
            'totalProducts' => Product::count(),
            'totalReviews' => Review::count(),
            'totalLikes' => Like::where('type', 'like')->count(),
            'totalDislikes' => Like::where('type', 'dislike')->count(),
            'recentProducts' => Product::with('media')->latest()->take(5)->get(),
            'productsThisMonth' => Product::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'reviewsThisMonth' => Review::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'likesThisMonth' => Like::where('type', 'like')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'dislikesThisMonth' => Like::where('type', 'dislike')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count()
        ];
        
        // Ajouter les données mensuelles pour le graphique
        // Note: Les données historiques sont simulées ici
        // Dans un cas réel, vous devriez récupérer les données des 6 derniers mois depuis la base de données
        $stats['monthlyData'] = $this->getMonthlyDataForChart($stats);
        
        return $stats;
    }
    
    private function getMonthlyDataForChart($currentStats)
    {
        // Générer les 6 derniers mois (incluant le mois courant)
        $months = [];
        $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthName = $monthNames[$date->month - 1];
            $yearShort = $date->format('y');
            $months[] = $monthName . " '" . $yearShort;
        }
        
        // Données simulées pour les 5 premiers mois (basées sur les données actuelles)
        // Dans un cas réel, vous devriez récupérer ces données depuis la base de données
        $baseProducts = $currentStats['productsThisMonth'];
        $baseReviews = $currentStats['reviewsThisMonth'];
        $baseLikes = $currentStats['likesThisMonth'];
        $baseDislikes = $currentStats['dislikesThisMonth'];
        
        // Créer des données historiques simulées
        $products = [];
        $reviews = [];
        $likes = [];
        $dislikes = [];
        
        for ($i = 0; $i < 6; $i++) {
            // Calculer un pourcentage décroissant pour les mois antérieurs
            $percentage = 0.5 + ($i * 0.1); // 50%, 60%, 70%, 80%, 90%, 100%
            
            $products[] = $i === 5 ? $baseProducts : round($baseProducts * $percentage);
            $reviews[] = $i === 5 ? $baseReviews : round($baseReviews * $percentage);
            $likes[] = $i === 5 ? $baseLikes : round($baseLikes * $percentage);
            $dislikes[] = $i === 5 ? $baseDislikes : round($baseDislikes * $percentage);
        }
        
        return [
            'labels' => $months,
            'products' => $products,
            'reviews' => $reviews,
            'likes' => $likes,
            'dislikes' => $dislikes
        ];
    }
    
    private function getSystemStats()
    {
        return [
            'serverLoad' => sys_getloadavg(),
            'memoryUsage' => memory_get_usage(true),
            'diskUsage' => disk_free_space('/'),
            'phpVersion' => PHP_VERSION,
            'laravelVersion' => app()->version()
        ];
    }
}
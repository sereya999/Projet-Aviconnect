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
                return redirect()->route('login');

    }
    
    private function getAdminStats()
    {
        return [
            'totalUsers' => User::count(),
            'totalProducts' => Product::count(),
            'totalReviews' => Review::count(),
            // 'totalLikes' => Like::where('type', 'like')->count(),
            // 'totalDislikes' => Like::where('type', 'dislike')->count(),
            'recentProducts' => Product::with('media')->latest()->take(5)->get(),
            // 'pendingReviews' => Review::where('status', 'pending')->count(),
            'productsThisMonth' => Product::whereMonth('created_at', now()->month)->count(),
            'reviewsThisMonth' => Review::whereMonth('created_at', now()->month)->count()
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
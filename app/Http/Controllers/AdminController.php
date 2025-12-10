<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use App\Models\Review;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function stats()
    {
        $stats = [
            'totalUsers' => User::count(),
            'totalProducts' => Product::count(),
            'totalReviews' => Review::count(),
            'totalLikes' => Like::count(),
            'recentProducts' => Product::with('media')->latest()->take(5)->get(),
            'productsThisMonth' => Product::whereMonth('created_at', now()->month)->count(),
            'reviewsThisMonth' => Review::whereMonth('created_at', now()->month)->count()
        ];

        return view('dashboard.admin.index', compact('stats'));
    }

    public function products()
    {
        // SI VOUS UTILISEZ UNE VUE DIFFÉRENTE, CRÉEZ-LA
        $products = Product::with(['media', 'reviews'])
            ->latest()
            ->paginate(10);

        return view('admin.products.gestion', compact('products'));
    }

    public function users()
    {
        $users = User::latest()->paginate(10);
        return view('dashboard.admin.users', compact('users'));
    }

    public function moderation()
    {
        $reviews = Review::with(['user', 'product'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(10);

        return view('dashboard.admin.moderation', compact('reviews'));
    }

        private function getLikePercentage()
    {
        $totalLikes = Like::where('type', 'like')->count();
        $totalDislikes = Like::where('type', 'dislike')->count();
        $total = $totalLikes + $totalDislikes;
        
        if ($total === 0) {
            return 0;
        }
        
        return round(($totalLikes / $total) * 100, 2);
    }

}
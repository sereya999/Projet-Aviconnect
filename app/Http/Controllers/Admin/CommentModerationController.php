<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReviewReport;
use App\Models\User;

class CommentModerationController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if (!$user->isAdmin() && !$user->isSuperAdmin()) {
            abort(403);
        }

        // 🔹 Utilisateurs les plus signalés (PENDING)
        $usersWithReports = User::withCount([
            'pendingCommentReports as pending_comment_reports_count' => function ($q) use ($user) {
                // admin → seulement les signalements liés à SES produits
                if ($user->isAdmin()) {
                    $q->whereHas('review.product', function ($q) use ($user) {
                        $q->where('user_id', $user->id);
                    });
                }
            }
        ])
        ->having('pending_comment_reports_count', '>', 0)
        ->orderByDesc('pending_comment_reports_count')
        ->paginate(15);

        // 🔹 Signalements en attente
        $reports = ReviewReport::query()
            ->where('status', 'pending')
            ->whereHas('review.product', function ($q) use ($user) {
                if ($user->isAdmin()) {
                    $q->where('user_id', $user->id);
                }
            })
            ->with(['review.user', 'review.product', 'reporter'])
            ->latest()
            ->paginate(20);

        return view(
            'dashboard.superadmin.comment_reports',
            compact('usersWithReports', 'reports')
        );
    }
}

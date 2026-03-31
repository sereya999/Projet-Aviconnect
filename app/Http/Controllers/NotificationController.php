<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class NotificationController extends Controller
{
    /**
     * API pour le dropdown (JSON)
     */
    
public function apiIndex()
{
    \Log::info('NotificationController@apiIndex appelé');

    $user = auth()->user();

    if (!$user) {
        return response()->json([
            'notifications' => [],
            'unread_count' => 0
        ]);
    }

    // ✅ BASE QUERY
    $query = $user->notifications()->latest();

    // ✅ Filtrage POUR NON SUPERADMIN
    if (!$user->isSuperAdmin()) {
        $query->whereNotIn('type', [
            \App\Notifications\NewCompanyRequestNotification::class,
        ]);
    }

    $notifications = $query
        ->take(15)
        ->get()
        ->map(function ($notification) {
            $data = is_string($notification->data)
                ? json_decode($notification->data, true) ?? []
                : (is_array($notification->data) ? $notification->data : []);

            // Causer
            $causer = null;
            $causerId = $data['reporter_id']
                ?? $data['voter_id']
                ?? $data['replier_id']
                ?? $data['causer_id']
                ?? null;

            if ($causerId) {
                $user = User::select('id', 'name', 'avatar')->find($causerId);
                if ($user) {
                    $causer = [
                        'name' => $user->name,
                        'avatar' => $user->avatar_url ?? asset('images/default-avatar.png'),
                    ];
                }
            }

            // Type court
            $type = match (class_basename($notification->type)) {
                'CommentLikedNotification' => 'comment_vote',
                'CommentRepliedNotification' => 'comment_reply',
                'NewProductNotification' => 'new_product',
                'NewCommentReportNotification' => 'comment_report',
                'NewCompanyRequestNotification' => 'new_company_request',
                'CompanyApprovedNotification' => 'company_approved',
                'CompanyRejectedNotification' => 'company_rejected',
                'AdminCommentRepliedNotification' => 'admin_comment_reply',
                'AdminCommentVotedNotification' => 'admin_comment_vote',
                default => 'generic',
            };

            return [
                'id' => $notification->id,
                'type' => $type,
                'data' => $data,
                'read_at' => $notification->read_at,
                'created_at' => $notification->created_at?->toIso8601String(),
                'causer' => $causer,
            ];
        });

    return response()->json([
        'notifications' => $notifications,
        'unread_count' => $user->unreadNotifications()->count(),
    ]);
}


    /**
     * Page complète des notifications (optionnel, si tu veux une page dédiée)
     */
    // Page complète des notifications
    public function index()  // ← Méthode standard Laravel
    {
        $notifications = auth()->user()
            ->notifications()
            ->latest()
            ->paginate(20);

            // On enrichit chaque notification avec le causer (sans relation Eloquent)
    $notifications->getCollection()->transform(function ($notification) {
        $data = is_string($notification->data)
            ? json_decode($notification->data, true) ?? []
            : (is_array($notification->data) ? $notification->data : []);

        $causer = null;
        $causerId = $data['reporter_id'] 
                 ?? $data['voter_id'] 
                 ?? $data['replier_id'] 
                 ?? $data['causer_id'] ?? null; // ajoute d'autres clés si besoin

        if ($causerId) {
            $causerUser = User::select('id', 'name', 'avatar')->find($causerId);
            if ($causerUser) {
                $causer = [
                    'name'   => $causerUser->name,
                    'avatar' => $causerUser->avatar_url ?? asset('images/default-avatar.png'),
                ];
            }
        }

        // Optionnel : tu peux aussi ajouter d'autres données utiles
        $notification->causer = $causer;

        return $notification;
    });
        // Marque comme lues à l'arrivée sur la page
        auth()->user()->unreadNotifications->markAsRead();

        return view('notifications.index', compact('notifications'));
    }

    /**
     * Marquer toutes les notifications comme lues
     */
//     public function markAsRead(Request $request)
//     {
//         $user = Auth::user();
//         if ($user) {
//             $user->unreadNotifications()->update(['read_at' => now()]);
//         }

//         return response()->json(['success' => true]);
//     }

//  public function destroy($id)
// {
//     $notification = Auth::user()->notifications()->findOrFail($id);
    
//     $notification->delete();

//     return back()->with('success', 'Notification supprimée');
// }


  public function markAsRead($id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();
        return response()->json(['success' => true]);
    }

    public function destroy($id)
{
    $notification = auth()->user()->notifications()->findOrFail($id);
    $notification->delete();
    return response()->json(['success' => true]);
}


    public function destroyAll()
    {
        Auth::user()->notifications()->delete();
        return response()->json(['success' => true]);
    }

    public function unreadCount()
    {
        $count = Auth::user()->unreadNotifications()->count();
        return response()->json(['unread_count' => $count]);
    }
}
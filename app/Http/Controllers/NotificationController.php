<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class NotificationController extends Controller
{
    public function index()
    {
        \Log::info('NotificationController@index appelé - VERSION SÉCURISÉE');

        $user = Auth::user();

        if (!$user) {
            return response()->json(['notifications' => [], 'unread_count' => 0]);
        }

        $notifications = $user->notifications()
            ->latest()
            ->take(15)
            ->get()
            ->map(function ($notification) {
                // Gestion sécurisée du champ data
                $data = $notification->data;

                if (is_string($data)) {
                    $decoded = json_decode($data, true);
                    $data = json_last_error() === JSON_ERROR_NONE ? $decoded : [];
                } elseif (!is_array($data)) {
                    $data = [];
                }

                // Causer
                $causer = null;
                $causerId = $data['voter_id'] ?? $data['replier_id'] ?? null;

                if ($causerId) {
                    $causerUser = User::select('id', 'name', 'avatar')->find($causerId);
                    if ($causerUser) {
                        $causer = [
                            'name'   => $causerUser->name,
                            'avatar' => $causerUser->avatar_url ?? null,
                        ];
                    }
                }

                return [
                    'id'         => $notification->id,
                    'type'       => class_basename($notification->type),
                    'data'       => $data,
                    'read_at'    => $notification->read_at,
                    'created_at' => $notification->created_at 
                        ? $notification->created_at->toIso8601String() 
                        : now()->toIso8601String(),
                    'causer'     => $causer,
                ];
            });

        return response()->json([
            'notifications' => $notifications,
            'unread_count'  => $user->unreadNotifications()->count(),
        ]);
    }

    public function markAsRead(Request $request)
    {
        Auth::user()->unreadNotifications()->update(['read_at' => now()]);
        return response()->json(['success' => true]);
    }
}
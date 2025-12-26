<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminRequestController extends Controller
{
    // Dans UserController ou un nouveau RequestController
public function requestAdminRole(Request $request)
{
    $request->validate([
        'reason' => 'required|string|min:20|max:2000',
    ]);

    $user = auth()->user();

    if ($user->role !== 'user') {
        return back()->with('error', 'Vous avez déjà un rôle élevé.');
    }

    // Optionnel : empêcher plusieurs demandes pending
    $existing = $user->adminRequests()->pending()->exists();
    if ($existing) {
        return back()->with('error', 'Vous avez déjà une demande en attente.');
    }

    AdminRequest::create([
        'user_id' => $user->id,
        'reason' => $request->reason,
        'status' => 'pending',
    ]);

    return back()->with('success', 'Votre demande pour devenir administrateur a été envoyée avec succès.');
}
}

<?php
// app/Http/Controllers/AvatarController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use  App\Models\User;
class AvatarController extends Controller
{
    public function edit()
    {
        return view('profile.avatar');
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ], [
            'avatar.required' => 'Veuillez sélectionner une image.',
            'avatar.image' => 'Le fichier doit être une image.',
            'avatar.mimes' => 'Seuls les formats JPEG, PNG, JPG, GIF et WEBP sont autorisés.',
            'avatar.max' => 'L\'image ne doit pas dépasser 2 Mo.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = Auth::user();

        // Supprimer l'ancien avatar s'il existe
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        // Enregistrer le nouvel avatar
        $path = $request->file('avatar')->store('avatars', 'public');

        // Mettre à jour l'utilisateur
        $user->avatar = $path;
        $user->save();

        return redirect()->route('avatar.edit')
            ->with('success', 'Photo de profil mise à jour avec succès.');
    }
}
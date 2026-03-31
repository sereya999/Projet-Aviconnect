<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMessage;
use App\Models\ContactMessage as ContactModel;

class ContactController extends Controller
{
    public function index()
    {
        return view('pages.contact'); // ← Correction : 'pages.contact' au lieu de '[pages.contact](http://pages.contact)'
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'nullable|string|max:255',
            'email'      => 'required|email|max:255',
            'phone'      => 'nullable|string|size:8|regex:/^[0-9]{8}$/', // ← Règle parfaite pour 8 chiffres
            'message'    => 'required|string|min:10|max:2000',
        ]);

        // Nettoyage optionnel du téléphone (supprime espaces, tirets, etc.)
        $phone = $validated['phone'] ? preg_replace('/[^0-9]/', '', $validated['phone']) : null;

        // 1. Enregistrer en base de données
        ContactModel::create([
            'first_name' => $validated['first_name'],
            'last_name'  => $validated['last_name'],
            'email'      => $validated['email'],
            'phone'      => $phone,
            'message'    => $validated['message'],
            'is_read'    => false,
            'sent_at'    => now(),
        ]);

        // 2. Envoyer l'email à l'admin
        Mail::to('dagohmeranda@gmail.com')->send(new ContactMessage($validated));

        return back()->with('success', 'Merci pour votre message ! Nous vous répondrons très bientôt.');
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMessage;

class ContactController extends Controller
{
    public function index()
    {
        return view('pages.contact');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'nullable|string|max:255',
            'email'      => 'required|email|max:255',
            'phone'      => 'nullable|string|max:50',
            'message'    => 'required|string|min:10|max:2000',
        ]);

        // Envoi direct à ton adresse Gmail
        Mail::to('dagohmeranda@gmail.com')->send(new ContactMessage($validated));

        return back()->with('success', 'Merci pour votre message ! Nous vous répondrons très bientôt 📩');
    }
}
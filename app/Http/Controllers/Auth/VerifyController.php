<?php

// namespace App\Http\Controllers\Auth;

// use App\Http\Controllers\Controller;
// use Illuminate\Foundation\Auth\VerifiesEmails;
// use Illuminate\Http\Request;

// class VerifyController extends Controller
// {
//     use VerifiesEmails;

//     // Redirection après vérification réussie
//     public function redirectTo()
//     {
//         return route('login') . '?verified=1';
//     }

//     public function show(Request $request)
//     {
//         return $request->user()->hasVerifiedEmail()
//             ? redirect($this->redirectTo())
//             : view('auth.verify');
//     }
// }
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReviewController extends Controller
{
     public function store(Product $product, Request $request)
    {
        $request->validate([
            'comment' => 'required|string|max:500'
        ]);

        Review::create([
            'product_id' => $product->id,
            'user_id' => auth()->id(),
            'comment' => $request->comment
        ]);

        return back()->with('success', 'Commentaire ajouté !');
    }
}

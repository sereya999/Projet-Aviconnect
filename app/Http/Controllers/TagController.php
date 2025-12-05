<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tag;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::latest()->paginate(10);
        return view('dashboard.admin.tags.accueil', compact('tags'));
    }

    public function create()
    {
        return view('dashboard.admin.tags.create');
    }

    public function store(Request $request){
        $validated = $request->validate([
            'nom_tag' => 'required|string|max:255|unique:tags,nom_tag',
        ]);

        Tag::create([
            'nom_tag' => $validated['nom_tag'],
        ]);

        return redirect()->route('admin.tags.accueil')->with('success', 'Tag créé avec succès.');
    }

    public function edit(Tag $tag){
        return view('dashboard.admin.tags.edit', compact('tag'));
    }

    public function update(Request $request, Tag $tag){
        $validated = $request->validate([
            'nom_tag' => 'required|string|max:255|unique:tags,nom_tag,' . $tag->id_tag . ',id_tag',
        ]);

        $tag->update($validated);

        return redirect()->route('admin.tags.accueil')->with('success', 'Tag mis à jour avec succès!');
    }

    public function destroy(Tag $tag){
         
        // Avant de supprimer le tag, vous pouvez vérifier si des produits y sont associés
        if($tag->products()->count() > 0){
            return redirect()->route('admin.tags.accueil')->with('error', 'Impossible de supprimer ce tag car des produits y sont associés.');
        }

        $tag->delete();

        return redirect()->route('admin.tags.accueil')->with('success', 'Tag supprimé avec succès.');
    }
}

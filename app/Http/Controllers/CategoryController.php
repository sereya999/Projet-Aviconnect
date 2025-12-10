<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
class CategoryController extends Controller
{
    /**
     * Afficher la liste des categories
     */
    public function index(){
        $categories = Category::latest()->paginate(10);
        return view('dashboard.admin.categories.accueil', compact('categories'));
    }

    /**
     * Afficher le formulaire de création de catégorie
     */

    public function create(){
        return view('dashboard.admin.categories.create');
    }

    /**
     * Enregistrer une nouvelle catégorie
     */
    public function store(Request $request){
        $validated = $request->validate([
            'nom_categorie' => 'required|string|max:255|unique:categories,nom_categorie',
        ]);

        Category::create([
            'nom_categorie' => $validated['nom_categorie'],
        ]);

        return redirect()->route('admin.categories.accueil')->with('success', 'Catégorie créée avec succès.');
    }

    /**
     * Afficher le formulaire d'édition de catégorie
     */

    public function edit(Category $category){
        return view('dashboard.admin.categories.edit', compact('category'));
    }

    /**
     * Mettre à jour une catégorie existante
     */
    public function update(Request $request, Category $category){
        $validated = $request->validate([
            'nom_categorie' => 'required|string|max:255|unique:categories,nom_categorie,' . $category->id_categorie . ',id_categorie',
        ]);

        $category->update($validated);

        return redirect()->route('admin.categories.accueil')->with('success', 'Catégorie mise à jour avec succès.');
    
}

    /**
     * Supprimer une catégorie
     */

    public function destroy(Category $category){
        // Avant de supprimer la catégorie, vous pouvez vérifier si des produits y sont associés
        if($category->products()->count() > 0){
            return redirect()->route('admin.categories.accueil')->with('error', 'Impossible de supprimer cette catégorie car des produits y sont associés.');
        }

        $category->delete();

        return redirect()->route('admin.categories.accueil')->with('success', 'Catégorie supprimée avec succès!');
}
}
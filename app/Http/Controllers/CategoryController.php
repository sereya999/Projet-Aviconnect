<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\User;
class CategoryController extends Controller
{
    use AuthorizesRequests; // ← optionnel si tu hérites déjà de Controller (mais explicite = plus sûr)
    /**
     * Afficher la liste des categories
     */
    // public function index(){
    //     $categories = Category::latest()->paginate(12);
    //     return view('dashboard.admin.categories.accueil', compact('categories'));
    // }

    public function index()
    {
        // $categories = auth()->user()->categories()->latest()->paginate(12);
        // return view('dashboard.admin.categories.accueil', compact('categories'));
        $query = Category::withCount('products') // optionnel : compter les produits associés
                         ->latest();

        // Superadmin voit TOUTES les catégories
        if (! auth()->user()->isSuperAdmin()) {
            // Admin normal → seulement les siennes
            $query->where('user_id', auth()->id());
        }

        $categories = $query->paginate(12);

        return view('dashboard.admin.categories.accueil', compact('categories'));
    
    }
    /**
     * Afficher le formulaire de création de catégorie
     */

    public function create(){
        $this->authorize('create', Category::class);
        return view('dashboard.admin.categories.create');
    }

    /**
     * Enregistrer une nouvelle catégorie
     */
    public function store(Request $request){
        $this->authorize('create', Category::class);
        $validated = $request->validate([
            'nom_categorie' => 'required|string|max:255|unique:categories,nom_categorie',
        ]);

        Category::create([
            'nom_categorie' => $validated['nom_categorie'],
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('admin.categories.accueil')->with('success', 'Catégorie créée avec succès.');
    }

    /**
     * Afficher le formulaire d'édition de catégorie
     */

    public function edit(Category $category){
        $this->authorize('update', $category);
        return view('dashboard.admin.categories.edit', compact('category'));
    }

    /**
     * Mettre à jour une catégorie existante
     */
    public function update(Request $request, Category $category){
        $this->authorize('update', $category);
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
        $this->authorize('delete', $category);
        // Avant de supprimer la catégorie, vous pouvez vérifier si des produits y sont associés
        if($category->products()->count() > 0){
            return redirect()->route('admin.categories.accueil')->with('error', 'Impossible de supprimer cette catégorie car des produits y sont associés.');
        }

        $category->delete();

        return redirect()->route('admin.categories.accueil')->with('success', 'Catégorie supprimée avec succès!');
}
}
<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Media;
use App\Models\Like;
use App\Models\Category; // Ajout de l'importation
use App\Models\Tag;      // Ajout de l'importation
use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Notifications\NewProductNotification;
class ProductController extends Controller
{
    use AuthorizesRequests;
    // public function index()
    // {
    //     $products = Product::with('media', 'category', 'tags')
    //         ->withCount('reviews') // ajoute cette ligne
    //         ->latest()
    //         ->paginate(15);
            
    //     return view('dashboard.admin.products.index', compact('products'));
    // }
public function index()
{
    $query = Product::with('media', 'category', 'tags')
        ->withCount('reviews')
        ->latest();

    // IMPORTANT : filtre par propriétaire (sauf superadmin)
    if (! auth()->user()->isSuperAdmin()) {
        $query->where('user_id', auth()->id());
    }

    // Option : filtre par statut via query string (?status=pending)
    if (request()->filled('status')) {
        $query->where('status', request('status'));
    }

    $products = $query->paginate(15);

    return view('dashboard.admin.products.index', compact('products'));
}

    public function create()
    {
        $categories = Category::all();
       $tags = Tag::all();

       
        return view('dashboard.admin.products.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Product::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'nullable|exists:categories,id_categorie',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id_tag',
            'is_useful' => 'boolean',
            'medias.*' => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4,mp3,mpeg|max:10240'
        ]);
        
        $product = Product::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category_id' => $validated['category_id'],
            'is_useful' => $request->has('is_useful'),
            'date_ajout' => now(),
            'updated_date' => now(),
            'user_id' => auth()->id(), // Ajoutez cette ligne
            'status' => 'pending', // Valeur par défaut

        ]);



         // Attacher les tags (relation many-to-many)
    if ($request->has('tags')) {
        $product->tags()->attach($validated['tags']);
    }
        
        // Gestion des médias
        if ($request->hasFile('medias')) {
            foreach ($request->file('medias') as $mediaFile) {
                $path = $mediaFile->store('products', 'public');
                
                Media::create([
                    'product_id' => $product->id,
                    'file_name' => $mediaFile->getClientOriginalName(),
                    'file_path' => '/storage/' . $path, // Chez public
                    'file_type' => $mediaFile->getMimeType(),
                    'file_size' => $mediaFile->getSize()

                ]);
            }
            
        }
 // NOTIFICATION : Nouveau produit pour TOUS les utilisateurs
    // User::where('role', 'user') // ou tous les utilisateurs sauf admin/superadmin si tu veux
    //     ->chunk(100, function ($users) use ($product) {
    //         foreach ($users as $user) {
    //             $user->notify(new NewProductNotification($product));
    //         }
    //     });

        return redirect()->route('products.index')
            ->with('success', 'Produit soumis avec succès! Il est en attente de validation.');
    }
    
    public function edit(Product $product)
    {
        $this->authorize('update', $product);
        $categories = Category::all();
        $tags = Tag::all();
        $productTags = $product->tags->pluck('id_tag')->toArray();
        // CORRECTION: Utilisez 'product' au singulier, pas 'products'
        return view('dashboard.admin.products.edit', compact('product', 'categories', 'tags', 'productTags'));
    }
    
    public function update(Request $request, Product $product)
    {
        $this->authorize('update', $product);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'nullable|exists:categories,id_categorie',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id_tag',
            'is_useful' => 'boolean',
            'medias.*' => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4,mp3,mpeg|max:10240'
        ]);
        
        $product->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'is_useful' => $request->has('is_useful'),
            'category_id' => $validated['category_id'],
            'updated_date' => now()
        ]);
        
          // Synchroniser les tags
    if ($request->has('tags')) {
        $product->tags()->sync($validated['tags']);
    } else {
        $product->tags()->detach();
    }


        // Gestion des nouveaux médias
        if ($request->hasFile('medias')) {
            foreach ($request->file('medias') as $mediaFile) {
                $path = $mediaFile->store('products', 'public');
                
                Media::create([
                    'product_id' => $product->id,
                    'file_name' => $mediaFile->getClientOriginalName(),
                    'file_path' => '/storage/' . $path,
                    'file_type' => $mediaFile->getMimeType(),
                    'file_size' => $mediaFile->getSize()
                ]);
            }
        }
        
        return redirect()->route('products.index')
            ->with('success', 'Produit mis à jour avec succès!');
    }
    
    public function destroy(Product $product)
    {
        $this->authorize('delete', $product);
        // Supprimer les médias associés
        foreach ($product->media as $media) {
            // Supprimer le fichier physique
            // Storage::delete(str_replace('/storage', 'public', $media->file_path));
            // $media->delete();
             $path = str_replace('/storage/', '', $media->file_path);
            Storage::disk('public')->delete($path);
            $media->delete();
        }
        
        $product->delete();
        
        return redirect()->route('products.index')
            ->with('success', 'Produit supprimé avec succès!');
    }
    
    public function destroyMedia(Media $media)
    {
        $this->authorize('update', $media->product);
        // // Supprimer le fichier physique
        // Storage::delete(str_replace('/storage/', 'public', $media->file_path));
        // Storage::delete($path);


        // $media->delete();
        // return back()->with('success', 'Média supprimé avec succès!');
        try {
            // Supprimer le fichier physique
            $path = str_replace('/storage/', '', $media->file_path);
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
            
            // Supprimer l'enregistrement de la base de données
            $media->delete();
            
            return response()->json(['success' => true]);
            
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }

    
    }

    public function show(Product $product)
{
    // Charge toutes les relations nécessaires
    $product->load([
        'media',
        'category',
        'tags',
        // 'reviews.user', // Ceci charge les reviews avec les utilisateurs
        // 'reviews.replies.user' // Ceci charge les réponses avec leurs utilisateurs
         'reviews' => function ($query) {
                $query->whereNull('parent_id') // Seulement les commentaires principaux
                      ->with(['user', 'replies.user', 'reviewLikes'])
                      ->orderBy('created_at', 'desc');
            },
            'reviews.user',
            'reviews.replies' => function ($query) {
                $query->with(['user', 'reviewLikes'])
                      ->orderBy('created_at', 'asc');
            },
            'reviews.reviewLikes'
    ]);
    
    return view('products.show', compact('product'));
}

public function adminShow(Product $product)
{
    $this->authorize('view', $product);   // ou 'update'
    // Chargement des relations
    $product->load([
        'media',
        'category',
        'tags',
        'reviews' => function ($query) {
            $query->whereNull('parent_id')
                  ->where('is_hidden', false) // ← Masque les commentaires cachés
                  ->with(['user', 'replies.user', 'reviewLikes'])
                  ->orderBy('created_at', 'desc');
        },
        'reviews.user',
        'reviews.replies' => function ($query) {
            $query->where('is_hidden', false)
                  ->with(['user', 'reviewLikes'])
                  ->orderBy('created_at', 'asc');
        },
        'reviews.reviewLikes'
    ]);

    // Chargement et comptage des likes/dislikes du produit
    $product->loadCount([
        'likes as likes_count' => function ($query) {
            $query->where('type', 'like');
        },
        'likes as dislikes_count' => function ($query) {
            $query->where('type', 'dislike');
        }
    ]);

    // Préparation des reviews pour React (inchangé)
    $rootReviews = \App\Models\Review::with(['user', 'replies.user', 'replies.reviewLikes', 'reviewLikes'])
        ->where('product_id', $product->id)
        ->whereNull('parent_id')
        ->where('is_hidden', false) // ← IMPORTANT
        ->latest()
        ->get();

    $rootReviews = $rootReviews->map(function ($review) {
        $review->likes_count = $review->reviewLikes()->likes()->count();
        $review->dislikes_count = $review->reviewLikes()->dislikes()->count();

        $currentVote = $review->reviewLikes()->where('user_id', auth()->id())->first();
        $review->is_liked_by_user = $currentVote?->type ?? false;
        $review->is_disliked_by_user = $currentVote?->type === false;

        $review->replies = $review->replies->map(function ($reply) {
            $reply->likes_count = $reply->reviewLikes()->likes()->count();
            $reply->dislikes_count = $reply->reviewLikes()->dislikes()->count();

            $currentVote = $reply->reviewLikes()->where('user_id', auth()->id())->first();
            $reply->is_liked_by_user = $currentVote?->type ?? false;
            $reply->is_disliked_by_user = $currentVote?->type === false;

            return $reply;
        });

        return $review;
    });

    return view('dashboard.admin.products.reviews', compact('product', 'rootReviews'));
}

}
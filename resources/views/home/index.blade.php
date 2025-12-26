@extends('layouts.public')

@section('title', 'Produits')
@section('page-title', 'Découvrir les produits')

@section('content')
<div class="container">
    <!-- Filtres -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('home') }}" method="GET" class="row g-3" id="filter-form">
                        <div class="col-md-3">
                            <label for="search" class="form-label">Rechercher</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="{{ request('search') }}" placeholder="Rechercher un produit...">
                        </div>
                        <div class="col-md-2">
                            <label for="category" class="form-label">Catégorie</label>
                            <select class="form-select" id="category" name="category">
                                <option value="">Toutes</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id_categorie }}" 
                                    {{ request('category') == $category->id_categorie ? 'selected' : '' }}>
                                    {{ $category->nom_categorie }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="useful" class="form-label">Utilité</label>
                            <select class="form-select" id="useful" name="useful">
                                <option value="">Tous</option>
                                <option value="1" {{ request('useful') == '1' ? 'selected' : '' }}>Utiles</option>
                                <option value="0" {{ request('useful') == '0' ? 'selected' : '' }}>Non utiles</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="sort" class="form-label">Trier par</label>
                            <select class="form-select" id="sort" name="sort">
                                <option value="recent" {{ request('sort') == 'recent' ? 'selected' : '' }}>Plus récents</option>
                                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Plus anciens</option>
                                <option value="likes" {{ request('sort') == 'likes' ? 'selected' : '' }}>Plus likés</option>
                                <option value="comments" {{ request('sort') == 'comments' ? 'selected' : '' }}>Plus commentés</option>
                            </select>
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100 btn-sm">Filtrer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des produits (3 par ligne) -->
    <div class="row">
        @forelse($products as $product)
        <div class="col-md-4 mb-4">
            <div class="card product-card h-100">
                <!-- Afficher uniquement la première image -->
                @if($product->media->count() > 0)
                    @php $firstMedia = $product->media->first(); @endphp
                    <a href="{{ route('home.show', $product) }}" class="text-decoration-none">
                        @if(in_array($firstMedia->file_type, ['image/jpeg', 'image/png', 'image/gif']))
                        <img src="{{ asset($firstMedia->file_path) }}" 
                             class="card-img-top" 
                             alt="{{ $product->title }}"
                             style="height: 300px; object-fit: cover; width: 100%; cursor: pointer;">
                        @endif
                    </a>
                @endif

                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $product->title }}</h5>
                    
                    <!-- Actions (visibles mais non cliquables si non connecté) -->
                    <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top">
                        <!-- Like/Dislike -->
                        <div class="d-flex align-items-center">
                            @auth
                            <form action="{{ route('user.likes.toggle', $product) }}" method="POST" class="like-form me-2">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-primary p-1">
                                    <i class="bi bi-hand-thumbs-up"></i>
                                    <span class="like-count ms-1">{{ $product->likes_count ?? 0 }}</span>
                                </button>
                            </form>
                            
                            <form action="{{ route('user.dislikes.toggle', $product) }}" method="POST" class="dislike-form me-3">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger p-1">
                                    <i class="bi bi-hand-thumbs-down"></i>
                                    <span class="dislike-count ms-1">{{ $product->dislikes_count ?? 0 }}</span>
                                </button>
                            </form>
                            @else
                            <button type="button" class="btn btn-sm btn-outline-primary p-1" disabled>
                                <i class="bi bi-hand-thumbs-up"></i>
                                <span class="like-count ms-1">{{ $product->likes_count ?? 0 }}</span>
                            </button>
                            
                            <button type="button" class="btn btn-sm btn-outline-danger p-1 ms-2" disabled>
                                <i class="bi bi-hand-thumbs-down"></i>
                                <span class="dislike-count ms-1">{{ $product->dislikes_count ?? 0 }}</span>
                            </button>
                            @endauth
                        </div>
                        
                        <!-- Commentaire -->
                        <a href="{{ route('home.show', $product) }}#comment-section" class="btn btn-sm btn-outline-secondary p-1 text-decoration-none">
                            <i class="bi bi-chat"></i>
                            <span class="comment-count ms-1">{{ $product->reviews->count() }}</span>
                        </a>
                    </div>
                    
                    <!-- Message pour se connecter -->
                    @guest
                    <div class="mt-2 text-center">
                        <small class="text-muted">
                            <a href="{{ route('login') }}">Connectez-vous</a> pour liker/disliker
                        </small>
                    </div>
                    @endguest
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="bi bi-info-circle"></i> Aucun produit trouvé.
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($products->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $products->withQueryString()->links() }}
    </div>
    @endif
</div>

<style>
    .product-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: 1px solid #e0e0e0;
    }
    
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
</style>
@endsection
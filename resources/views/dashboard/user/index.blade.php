@extends('layouts.app')

@section('title', 'Produits')
@section('page-title', 'Découvrir les produits')

@section('content')
<div class="container">
    <!-- Filtres -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('user.index') }}" method="GET" class="row g-3" id="filter-form">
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
                    <a href="{{ route('user.show', $product) }}" class="text-decoration-none">
                        @if(in_array($firstMedia->file_type, ['image/jpeg', 'image/png', 'image/gif']))
                        <img src="{{ asset($firstMedia->file_path) }}" 
                             class="card-img-top" 
                             alt="{{ $product->title }}"
                             style="height: 300px; object-fit: cover; width: 100%; cursor: pointer;">
                        @elseif($firstMedia->file_type == 'video/mp4')
                        <div class="video-thumbnail" style="position: relative; height: 200px;">
                            <video style="width: 100%; height: 200px; object-fit: cover;">
                                <!-- <source src="{{ asset($firstMedia->file_path) }}" type="video/mp4"> -->
                            </video>
                            <div class="video-overlay">
                                <i class="bi bi-play-circle-fill fs-1 text-white"></i>
                            </div>
                        </div>
                        @elseif($firstMedia->file_type == 'audio/mpeg')
                        <div class="audio-thumbnail d-flex align-items-center justify-content-center bg-light" 
                             style="height: 200px;">
                            <i class="bi bi-music-note-beamed fs-1 text-secondary"></i>
                        </div>
                        @endif
                    </a>
                @else
                <!-- Aucun média -->
                <a href="{{ route('user.show', $product) }}" class="text-decoration-none">
                    <div class="no-media d-flex align-items-center justify-content-center bg-light" 
                         style="height: 200px;">
                        <i class="bi bi-image fs-1 text-secondary"></i>
                    </div>
                </a>
                @endif

                <div class="card-body d-flex flex-column">
                    <!-- <h5 class="card-title">{{ $product->title }}</h5> -->
<!--                     
                    <p class="card-text flex-grow-1">
                        {!! Str::limit(strip_tags($product->description), 100) !!}
                    </p> -->
                    
                    <!-- Informations produit -->
                    <!-- <div class="mb-2">
                        @if($product->is_useful)
                        <span class="badge bg-success"><i class="bi bi-check-circle"></i> Utile</span>
                        @else
                        <span class="badge bg-secondary"><i class="bi bi-x-circle"></i> Non utile</span>
                        @endif
                        
                        @if($product->category)
                        <span class="badge bg-info ms-1">{{ $product->category->nom_categorie }}</span>
                        @endif
                    </div>
                     -->
                    <!-- Actions alignées sur la même ligne -->
                    <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top">
                        <!-- Like/Dislike -->
                        <div class="d-flex align-items-center">
                            <form action="{{ route('user.likes.toggle', $product) }}" method="POST" class="like-form me-2">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-primary p-1">
                                    <i class="bi bi-hand-thumbs-up{{ auth()->check() && $product->userLike && $product->userLike->type == 'like' ? '-fill' : '' }}"></i>
                                    <span class="like-count ms-1">{{ $product->likesCount() }}</span>
                                </button>
                            </form>
                            
                            <form action="{{ route('user.dislikes.toggle', $product) }}" method="POST" class="dislike-form me-3">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger p-1">
                                    <i class="bi bi-hand-thumbs-down{{ auth()->check() && $product->userLike && $product->userLike->type == 'dislike' ? '-fill' : '' }}"></i>
                                    <span class="dislike-count ms-1">{{ $product->dislikesCount() }}</span>
                                </button>
                            </form>
                        </div>
                        
                        <!-- Commentaire -->
                        <a href="{{ route('user.show', $product) }}#comment-section" class="btn btn-sm btn-outline-secondary p-1 text-decoration-none">
                            <i class="bi bi-chat"></i>
                            <span class="comment-count ms-1">{{ $product->reviews->count() }}</span>
                        </a>
                    </div>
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


<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gestion AJAX pour les likes/dislikes
    document.querySelectorAll('.like-form, .dislike-form').forEach(form => {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            if (!{{ auth()->check() ? 'true' : 'false' }}) {
                window.location.href = '{{ route("login") }}';
                return;
            }
            
            const button = this.querySelector('button');
            const formData = new FormData(this);
            
            // Désactiver le bouton pendant la requête
            button.disabled = true;
            const originalText = button.innerHTML;
            button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
            
            try {
                const response = await fetch(this.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams(formData)
                });
                
                const data = await response.json();
                
                if (!response.ok) {
                    throw new Error(data.message || 'Erreur serveur');
                }
                
                if (data.success) {
                    // Mettre à jour les compteurs
                    const productCard = this.closest('.product-card') || this.closest('.card');
                    if (productCard) {
                        const likeCountSpan = productCard.querySelector('.like-count');
                        const dislikeCountSpan = productCard.querySelector('.dislike-count');
                        
                        if (likeCountSpan) likeCountSpan.textContent = data.likes_count;
                        if (dislikeCountSpan) dislikeCountSpan.textContent = data.dislikes_count;
                        
                        // Mettre à jour les icônes
                        const likeIcon = productCard.querySelector('.like-form button i');
                        const dislikeIcon = productCard.querySelector('.dislike-form button i');
                        
                        if (likeIcon) {
                            likeIcon.className = data.liked ? 
                                'bi bi-hand-thumbs-up-fill' : 'bi bi-hand-thumbs-up';
                        }
                        
                        if (dislikeIcon) {
                            dislikeIcon.className = data.disliked ? 
                                'bi bi-hand-thumbs-down-fill' : 'bi bi-hand-thumbs-down';
                        }
                    }
                    
                    // // Afficher un message
                    // showToast(data.message, 'success');
                }
            } catch (error) {
                console.error('Error:', error);
                showToast(error.message || 'Erreur de connexion', 'error');
            } finally {
                button.disabled = false;
                button.innerHTML = originalText;
            }
        });
    });
    
    // function showToast(message, type = 'info') {
    //     // Simple alert pour le moment
    //     alert(message);
    // }
});
</script>

<style>
    .product-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: 1px solid #e0e0e0;
    }
    
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .video-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0.8;
    }
    
    .product-card img {
        cursor: pointer;
        transition: opacity 0.3s ease;
    }
    
    .product-card img:hover {
        opacity: 0.9;
    }
    
    .no-media {
        cursor: pointer;
        transition: background-color 0.3s ease;
    }
    
    .no-media:hover {
        background-color: #f8f9fa !important;
    }
    
    .d-flex.align-items-center > * {
        margin-right: 0.5rem;
    }
    
    .d-flex.align-items-center > *:last-child {
        margin-right: 0;
    }
</style>
@endsection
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
                    <form action="{{ route('user.index') }}" method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label for="search" class="form-label">Rechercher</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="{{ request('search') }}" placeholder="Rechercher un produit...">
                        </div>
                        <div class="col-md-3">
                            <label for="useful" class="form-label">Utilité</label>
                            <select class="form-select" id="useful" name="useful">
                                <option value="">Tous</option>
                                <option value="1" {{ request('useful') == '1' ? 'selected' : '' }}>Utiles</option>
                                <option value="0" {{ request('useful') == '0' ? 'selected' : '' }}>Non utiles</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="sort" class="form-label">Trier par</label>
                            <select class="form-select" id="sort" name="sort">
                                <option value="recent" {{ request('sort') == 'recent' ? 'selected' : '' }}>Plus récents</option>
                                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Plus anciens</option>
                                <option value="likes" {{ request('sort') == 'likes' ? 'selected' : '' }}>Plus likés</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Filtrer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des produits -->
    <div class="row">
        @forelse($products as $product)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card product-card h-100">
                <!-- Carousel pour les médias -->
                @if($product->media->count() > 0)
                <div id="carousel{{ $product->id }}" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @foreach($product->media as $index => $media)
                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                            @if(in_array($media->file_type, ['image/jpeg', 'image/png', 'image/gif']))
                            <img src="{{ asset($media->file_path) }}" 
                                 class="card-img-top" 
                                 alt="{{ $product->title }}"
                                 style="height: 250px; object-fit: cover;">
                            @elseif($media->file_type == 'video/mp4')
                            <video class="card-img-top" controls style="height: 250px; object-fit: cover;">
                                <source src="{{ asset($media->file_path) }}" type="video/mp4">
                            </video>
                            @elseif($media->file_type == 'audio/mpeg')
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                                 style="height: 250px;">
                                <audio controls>
                                    <source src="{{ asset($media->file_path) }}" type="audio/mpeg">
                                </audio>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    @if($product->media->count() > 1)
                    <button class="carousel-control-prev" type="button" data-bs-target="#carousel{{ $product->id }}" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carousel{{ $product->id }}" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                    @endif
                </div>
                @endif

                <div class="card-body">
                    <h5 class="card-title">{{ $product->title }}</h5>
                    
                    <p class="card-text">{{ Str::limit($product->description, 150) }}</p>
                    
                    <div class="mb-2">
                        @if($product->is_useful)
                        <span class="badge bg-success">Produit utile</span>
                        @else
                        <span class="badge bg-secondary">Produit non utile</span>
                        @endif
                    </div>
                    
                    <p class="text-muted small mb-3">
                        <i class="bi bi-calendar"></i> Ajouté le {{ $product->date_ajout->format('d/m/Y') }}
                    </p>
                    
                    <!-- Actions utilisateur -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <!-- Like/Dislike -->
                        <div class="btn-group" role="group">
                            <form action="#" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-hand-thumbs-up{{ $product->userLikes->where('type', 'like')->count() > 0 ? '-fill' : '' }}"></i>
                                    <span class="ms-1">{{ $product->likes->where('type', 'like')->count() }}</span>
                                </button>
                            </form>
                            <form action="#" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="type" value="dislike">
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-hand-thumbs-down{{ $product->userLikes->where('type', 'dislike')->count() > 0 ? '-fill' : '' }}"></i>
                                    <span class="ms-1">{{ $product->likes->where('type', 'dislike')->count() }}</span>
                                </button>
                            </form>
                        </div>

                        <!-- Favori -->
                        <form action="#" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm {{ $product->userFavorite ? 'btn-warning' : 'btn-outline-warning' }}">
                                <i class="bi bi-star{{ $product->userFavorite ? '-fill' : '' }}"></i>
                                Favori
                            </button>
                        </form>
                    </div>

                    <!-- Section commentaires -->
                    <div class="mt-3">
                        <h6 class="mb-2">
                            <i class="bi bi-chat"></i> Commentaires ({{ $product->reviews->count() }})
                        </h6>
                        
                        @if($product->reviews->count() > 0)
                        <div class="comments-section" style="max-height: 200px; overflow-y: auto;">
                            @foreach($product->reviews->take(5) as $review)
                            <div class="border-bottom pb-2 mb-2">
                                <div class="d-flex justify-content-between">
                                    <strong>{{ $review->user->name }}</strong>
                                    <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="mb-1 small">{{ $review->comment }}</p>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <p class="text-muted small">Aucun commentaire pour le moment.</p>
                        @endif
                        
                        <!-- Formulaire d'ajout de commentaire -->
                        <form action="#" method="POST" class="mt-2">
                            @csrf
                            <div class="input-group">
                                <input type="text" name="comment" 
                                       class="form-control form-control-sm" 
                                       placeholder="Ajouter un commentaire..." 
                                       required>
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="bi bi-send"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="bi bi-info-circle"></i> Aucun produit disponible pour le moment.
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($products->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $products->links() }}
    </div>
    @endif
</div>

<script>
    // Script pour gérer les like/dislike avec feedback immédiat
    document.querySelectorAll('form[action*="like"]').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const button = this.querySelector('button[type="submit"]');
            const icon = button.querySelector('i');
            const countSpan = button.querySelector('span');
            
            // Animation
            button.disabled = true;
            icon.classList.add('animate__animated', 'animate__bounceIn');
            
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Mise à jour du compteur
                    if (countSpan) {
                        countSpan.textContent = data.count;
                    }
                    
                    // Mise à jour de l'icône
                    const type = formData.get('type') || 'like';
                    if (type === 'like') {
                        icon.className = data.liked ? 'bi bi-hand-thumbs-up-fill' : 'bi bi-hand-thumbs-up';
                    } else {
                        icon.className = data.liked ? 'bi bi-hand-thumbs-down-fill' : 'bi bi-hand-thumbs-down';
                    }
                }
            })
            .catch(error => console.error('Error:', error))
            .finally(() => {
                button.disabled = false;
                setTimeout(() => {
                    icon.classList.remove('animate__animated', 'animate__bounceIn');
                }, 500);
            });
        });
    });
</script>

<style>
    .product-card {
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
    }
    
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .comments-section::-webkit-scrollbar {
        width: 5px;
    }
    
    .comments-section::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    
    .comments-section::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }
</style>
@endsection
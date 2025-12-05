@extends('layouts.app')

@section('title', $product->title)
@section('page-title', 'Détails du produit')

@section('content')
<div class="container">
    <div class="row">
        <!-- Galerie des médias -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-body">
                    
                    <!-- Galerie de tous les médias -->
                    @if($product->media->count() > 0)
                    <div class="row g-3 mb-4">
                        @foreach($product->media as $media)
                        <div class="col-md-4 col-sm-6">
                            <div class="media-item card border-0 shadow-sm">
                                @if(in_array($media->file_type, ['image/jpeg', 'image/png', 'image/gif']))
                                <img src="{{ asset($media->file_path) }}" 
                                     class="card-img-top" 
                                     alt="{{ $media->file_name }}"
                                     style="height: 200px; object-fit: cover;">
                                @elseif($media->file_type == 'video/mp4')
                                <div class="card-img-top bg-dark d-flex align-items-center justify-content-center" 
                                     style="height: 200px;">
                                    <video controls style="max-width: 100%; max-height: 200px;">
                                        <!-- <source src="{{ asset($media->file_path) }}" type="video/mp4"> -->
                                    </video>
                                </div>
                                @elseif($media->file_type == 'audio/mpeg')
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                                     style="height: 200px;">
                                    <audio controls style="width: 90%;">
                                        <!-- <source src="{{ asset($media->file_path) }}" type="audio/mpeg"> -->
                                    </audio>
                                </div>
                                @endif
                                
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Aucun média associé à ce produit.
                    </div>
                    @endif
                    
                    <!-- Informations produit -->
                    <div class="product-info mb-4">
                        <!-- <div class="description-content p-3 bg-light rounded ">
                            <h2 class="card-title mb-4">{{ $product->title }}</h2>
                            {!! $product->description !!}
                        </div> -->

                        <!-- <div class="description-content p-3 bg-light rounded">
    <!-- Titre en haut --
    <h2 class="card-title mb-3">{{ $product->title }}</h2>
    <!-- Description en bas --
    <div class="description-text mt-4">
        {!! $product->description !!}
    </div>
</div> -->
                        <!-- <div class="description-content p-3  rounded d-flex flex-column"> 
                            <h2 class="card-title mb-4">{{ $product->title }}</h2>
                             <div class="description-text mt-auto"> {!! $product->description !!} </div>
                             </div> -->
                        
                        <div class="row mt-4">
                            <div class="description-content p-3 rounded d-flex flex-column"> 
                                <h2 class="card-title mb-4">{{ $product->title }}</h2>
                                 <div class="description-text mt-auto">
                                     {!! $product->description !!} 
                                    </div> 
                                </div>
                            <div class="col-md-6">
                                <div class="info-item mb-3">
                                    <strong><i class="bi bi-tag"></i> Catégorie:</strong>
                                    <span class="badge bg-info ms-2">
                                        {{ $product->category ? $product->category->nom_categorie : 'Non catégorisé' }}
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item mb-3">
                                    <strong><i class="bi bi-check-circle"></i> Utilité:</strong>
                                    @if($product->is_useful)
                                    <span class="badge bg-success ms-2">Produit utile</span>
                                    @else
                                    <span class="badge bg-secondary ms-2">Produit non utile</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <div class="info-item mb-3">
                            <strong><i class="bi bi-calendar"></i> Date d'ajout:</strong>
                            <span class="ms-2">{{ $product->date_ajout->format('d/m/Y à H:i') }}</span>
                        </div>
                        
                        @if($product->tags->count() > 0)
                        <div class="info-item mb-3">
                            <strong><i class="bi bi-tags"></i> Tags:</strong>
                            @foreach($product->tags as $tag)
                            <span class="badge bg-light text-dark border ms-1">{{ $tag->nom_tag }}</span>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Section commentaires -->
            <div class="card" id="comment-section">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-chat"></i> Commentaires 
                        <span class="badge bg-primary ms-2 comment-count">{{ $product->reviews->whereNull('parent_id')->count() }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Formulaire d'ajout de commentaire -->
                    @auth
                    <form action="{{ route('user.reviews.store', $product) }}" method="POST" class="mb-4" id="comment-form">
                        @csrf
                        <div class="mb-3">
                            <textarea name="comment" class="form-control" 
                                      rows="3" 
                                      placeholder="Ajouter un commentaire..." 
                                      id="comment-input"
                                      required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send"></i> Envoyer
                        </button>
                    </form>
                    @else
                    <div class="alert alert-info">
                        <a href="{{ route('login') }}" class="alert-link">Connectez-vous</a> pour ajouter un commentaire.
                    </div>
                    @endauth
                    
                    <!-- Liste des commentaires -->
                    <div class="comments-list">
                        @foreach($product->reviews()->whereNull('parent_id') as $review)
                        @include('partials.review-item', ['review' => $review])
                        @endforeach
                        
                        @if($product->reviews->whereNull('parent_id')->count() == 0)
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> Aucun commentaire pour le moment. Soyez le premier à commenter!
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sidebar avec actions -->
        <div class="col-md-4">
            <div class="sticky-top" style="top: 20px;">
                <!-- Actions -->
                <div class="card mb-4">
                    <!-- <div class="card-header">
                        <h5 class="mb-0">Actions</h5>
                    </div> -->
                    <div class="card-body">
                        <div class="d-flex justify-content-around mb-3">
                            <!-- Like -->
                            <form action="{{ route('user.likes.toggle', $product) }}" method="POST" class="like-form">
                                @csrf
                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="bi bi-hand-thumbs-up{{ auth()->check() && $product->userLike && $product->userLike->type == 'like' ? '-fill' : '' }}"></i>
                                    <!-- <span class="like-count ms-1">{{ $product->likesCount() }}</span> -->
                                </button>
                            </form>
                            
                            <!-- Dislike -->
                            <form action="{{ route('user.dislikes.toggle', $product) }}" method="POST" class="dislike-form">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="bi bi-hand-thumbs-down{{ auth()->check() && $product->userLike && $product->userLike->type == 'dislike' ? '-fill' : '' }}"></i>
                                    <!-- <span class="dislike-count ms-1">{{ $product->dislikesCount() }}</span> -->
                                </button>
                            </form>
                        </div>
                        
                        <!-- Statistiques -->
                        <div class="list-group">
                           
                        </div>
                    </div>
                </div>
                
                <!-- Produits similaires (avec images) -->
                @php
                    $similarProducts = App\Models\Product::where('category_id', $product->category_id)
                        ->where('id', '!=', $product->id)
                        ->with('media')
                        ->take(3)
                        ->get();
                @endphp
                
                @if($similarProducts->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Produits similaires</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            @foreach($similarProducts as $similar)
                            <div class="col-12">
                                <a href="{{ route('user.show', $similar) }}" class="text-decoration-none">
                                    <div class="similar-product-item d-flex align-items-center p-2 border rounded">
                                        @if($similar->media->count() > 0)
                                            @php $firstMedia = $similar->media->first(); @endphp
                                            @if(in_array($firstMedia->file_type, ['image/jpeg', 'image/png', 'image/gif']))
                                                <img src="{{ asset($firstMedia->file_path) }}" 
                                                     class="me-3" 
                                                     alt="{{ $similar->title }}"
                                                     style="width: 80px; height: 80px; object-fit: cover; border-radius: 5px;">
                                            @elseif($firstMedia->file_type == 'video/mp4')
                                                <div class="me-3 bg-dark d-flex align-items-center justify-content-center" 
                                                     style="width: 80px; height: 80px; border-radius: 5px;">
                                                    <i class="bi bi-play-circle-fill fs-4 text-white"></i>
                                                </div>
                                            @elseif($firstMedia->file_type == 'audio/mpeg')
                                                <div class="me-3 bg-light d-flex align-items-center justify-content-center" 
                                                     style="width: 80px; height: 80px; border-radius: 5px;">
                                                    <i class="bi bi-music-note-beamed fs-4 text-secondary"></i>
                                                </div>
                                            @endif
                                        @else
                                            <div class="me-3 bg-light d-flex align-items-center justify-content-center" 
                                                 style="width: 80px; height: 80px; border-radius: 5px;">
                                                <i class="bi bi-image fs-4 text-secondary"></i>
                                            </div>
                                        @endif
                                    </div> 
                                </a>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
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
    
});
</script>

<style>
    .product-card img, .media-item img {
        transition: transform 0.3s ease;
    }
    
    .product-card img:hover, .media-item img:hover {
        transform: scale(1.02);
    }
    
    .description-content {
        line-height: 1.6;
    }
    
    .description-content img {
        max-width: 100%;
        height: auto;
    }
    
    .sticky-top {
        z-index: 1020;
    }
    
    .comments-list {
        max-height: 500px;
        overflow-y: auto;
        padding-right: 10px;
    }
    
    .comments-list::-webkit-scrollbar {
        width: 5px;
    }
    
    .comments-list::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    
    .comments-list::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 5px;
    }
    
    .d-flex.justify-content-around > * {
        margin: 0 0.5rem;
    }

    .similar-product-item {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .similar-product-item:hover {
        background-color: #f8f9fa;
        transform: translateX(5px);
    }

    .badge-sm {
        font-size: 0.7em;
        padding: 2px 6px;
    }
</style>
@endsection
@extends('layouts.public')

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
                        <h2 class="card-title mb-4">{{ $product->title }}</h2>
                        
                        <div class="description-content p-3 rounded">
                            {!! $product->description !!}
                        </div>
                        
                        <div class="row mt-4">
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
                    </div>
                </div>
            </div>
            
            <!-- Section commentaires -->
            <div class="card" id="comment-section">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-chat"></i> Commentaires 
                        <span class="badge bg-primary ms-2 comment-count">
                            {{ $product->reviews->whereNull('parent_id')->count() }}
                        </span>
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
                        @php
                            $mainReviews = $product->reviews->whereNull('parent_id');
                        @endphp
                        
                        @forelse($mainReviews as $review)
                            <div class="review-item mb-3">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <img src="{{ $review->user->avatar ? asset('storage/' . $review->user->avatar) : asset('assets/img/user2-160x160.jpg') }}" 
                                             alt="{{ $review->user->name }}"
                                             class="rounded-circle" style="width: 40px; height: 40px;">
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-0">{{ $review->user->name }}</h6>
                                        <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                                        <p class="mt-2 mb-2">{{ $review->comment }}</p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> Aucun commentaire pour le moment.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sidebar avec actions -->
        <div class="col-md-4">
            <div class="sticky-top" style="top: 20px;">
                <!-- Actions -->
                @auth
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-around mb-3">
                            <!-- Like -->
                            <form action="{{ route('user.likes.toggle', $product) }}" method="POST" class="like-form">
                                @csrf
                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="bi bi-hand-thumbs-up"></i>
                                </button>
                            </form>
                            
                            <!-- Dislike -->
                            <form action="{{ route('user.dislikes.toggle', $product) }}" method="POST" class="dislike-form">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="bi bi-hand-thumbs-down"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @else
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <p class="mb-3">Connectez-vous pour interagir avec ce produit</p>
                        <a href="{{ route('login') }}" class="btn btn-primary">
                            <i class="bi bi-box-arrow-in-right"></i> Se connecter
                        </a>
                    </div>
                </div>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
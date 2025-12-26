@extends('layouts.app')

@section('title', 'Avis sur : ' . $product->title)
@section('page-title', 'Avis produit : ' . $product->title)

@section('content')
@push('meta')
    @if(isset($product))
        <meta name="product-id" content="{{ $product->id }}">
        <meta name="reviews-store-url" content="{{ route('user.reviews.store', $product) }}">
    @endif
@endpush
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <!-- En-tête avec titre à gauche et bouton retour à droite -->
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-box-seam"></i> {{ $product->title }}
                    </h4>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Retour à la liste
                    </a>
                </div>

                <div class="card-body">

                    <!-- Section Médias -->
                    <h5 class="mt-3 mb-3">
                        Médias associés 
                        <span class="text-muted">({{ $product->media->count() }})</span>
                    </h5>
                    @if($product->media->count() > 0)
                        <div class="row g-3 mb-4">
                            @foreach($product->media as $media)
                                <div class="col-md-3 col-sm-6">
                                    <div class="card border-0 shadow-sm">
                                        @if(in_array($media->file_type, ['image/jpeg', 'image/png', 'image/gif']))
                                            <img src="{{ asset($media->file_path) }}" 
                                                 class="card-img-top" 
                                                 alt="{{ $media->file_name }}"
                                                 style="height: 200px; object-fit: cover;">
                                        @elseif($media->file_type == 'video/mp4')
                                            <div class="card-img-top bg-dark position-relative d-flex align-items-center justify-content-center" 
                                                 style="height: 200px;">
                                                <video controls class="w-100 h-100" style="object-fit: cover;">
                                                    <source src="{{ asset($media->file_path) }}" type="video/mp4">
                                                </video>
                                                <div class="position-absolute top-50 start-50 translate-middle">
                                                    <i class="bi bi-play-circle-fill text-white fs-1"></i>
                                                </div>
                                            </div>
                                        @elseif($media->file_type == 'audio/mpeg')
                                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                                                 style="height: 200px;">
                                                <audio controls class="w-75">
                                                    <source src="{{ asset($media->file_path) }}" type="audio/mpeg">
                                                </audio>
                                            </div>
                                        @else
                                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                                                 style="height: 200px;">
                                                <i class="bi bi-file-earmark fs-1 text-secondary"></i>
                                                <small class="text-muted">Fichier</small>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-info mb-4">
                            <i class="bi bi-info-circle"></i> Aucun média associé à ce produit.
                        </div>
                    @endif

                    <hr>

                    <!-- Informations produit + Engagement -->
                    <div class="row mb-4">
                        <!-- Colonne gauche : Informations détaillées -->
                        <div class="col-md-8">
                            <h5>Informations produit</h5>
                            <div class="border rounded p-3 bg-light">
                                <!-- Description complète -->
                                <div class="mb-4">
                                    <h6 class="fw-bold">Description</h6>
                                    <div class="bg-white p-3 rounded border" 
                                         style="max-height: 300px; overflow-y: auto; line-height: 1.6;">
                                        {!! $product->description !!}
                                    </div>
                                    <!-- <small class="text-muted d-block mt-2">
                                        La description est scrollable si elle est longue
                                    </small> -->
                                </div>

                                <!-- Autres infos -->
                                <div class="row">
                                    <div class="col-sm-6">
                                        <p><strong>Catégorie :</strong><br>
                                            <span class="badge bg-info fs-6">
                                                {{ $product->category?->nom_categorie ?? 'Aucune' }}
                                            </span>
                                        </p>
                                    </div>
                                    <div class="">
                                        <p><strong>Utilité :</strong><br>
                                            <span class="badge {{ $product->is_useful ? 'bg-success' : 'bg-secondary' }} fs-6">
                                                {{ $product->is_useful ? 'Utile' : 'Non utile' }}
                                            </span>
                                        </p>
                                    </div>
                                </div>

                                <p><strong>Date d'ajout :</strong><br>
                                    <span class="text-muted">{{ $product->date_ajout->format('d/m/Y à H:i') }}</span>
                                </p>

                                @if($product->tags->count() > 0)
                                    <p><strong>Tags :</strong><br>
                                        @foreach($product->tags as $tag)
                                            <span class="badge bg-secondary me-1">{{ $tag->nom_tag }}</span>
                                        @endforeach
                                    </p>
                                @else
                                    <p><strong>Tags :</strong> <span class="text-muted">Aucun</span></p>
                                @endif

                                <!-- <p><strong>Nombre de médias :</strong>
                                    <span class="badge bg-primary">{{ $product->media->count() }}</span>
                                </p> -->
                            </div>
                        </div>

                        <!-- Colonne droite : Statistiques d'engagement -->
                        <div class="col-md-4">
                            <h5>Retours des utilisateurs</h5>
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <div class="d-flex justify-content-around">
                                        <div>
                                            <i class="bi bi-hand-thumbs-up-fill text-primary fs-3"></i>
                                            <p class="mb-0 fw-bold">{{ $product->likes_count ?? 0 }}</p>
                                            <small class="text-muted">Likes</small>
                                        </div>
                                        <div>
                                            <i class="bi bi-hand-thumbs-down-fill text-danger fs-3"></i>
                                            <p class="mb-0 fw-bold">{{ $product->dislikes_count ?? 0 }}</p>
                                            <small class="text-muted">Dislikes</small>
                                        </div>
                                        <div>
                                            <i class="bi bi-chat-dots-fill text-primary fs-3"></i>
                                            <p class="mb-0 fw-bold">{{ $product->reviews->count() }}</p>
                                            <small class="text-muted">Avis</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <hr>

                    <!-- Section Commentaires -->
                    <div class="card mt-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">
                                Avis des utilisateurs 
                                <span class="badge bg-primary ms-2">
                                    {{ $product->reviews->count() }}
                                </span>
                            </h5>
                        </div>
                        <div class="card-body p-0" style="max-height: 75vh; overflow-y: auto;">
                            <div id="react-comments-root"
                                 data-product-id="{{ $product->id }}"
                                 data-initial-comments="{{ $rootReviews->toJson() }}"
                                 data-current-user="{{ auth()->user() ? auth()->user()->toJson() : 'null' }}"
                                 class="p-3">
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
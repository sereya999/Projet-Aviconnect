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
                    <!-- Galerie de tous les médias -->
@if($product->media->count() > 0)
    <div class="row g-3 mb-4">
        @foreach($product->media as $media)
            <div class="col-md-4 col-sm-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="position-relative bg-light" style="height: 200px;">
                        @if(in_array($media->file_type, ['image/jpeg', 'image/png', 'image/gif']))
                            <img src="{{ asset($media->file_path) }}"
                                 class="position-absolute top-50 start-50 translate-middle"
                                 alt="{{ $media->file_name }}"
                                 style="max-height: 100%; max-width: 100%; object-fit: contain; border-radius: 0.375rem;">
                        @elseif($media->file_type == 'video/mp4')
                            <div class="position-absolute top-50 start-50 translate-middle text-center text-white">
                                <i class="bi bi-play-circle-fill fs-1"></i>
                                <p class="mt-2 mb-0 small">Vidéo</p>
                            </div>
                            <!-- Optionnel : mini aperçu vidéo si tu veux -->
                            <!-- <video class="position-absolute top-50 start-50 translate-middle" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                                <source src="{{ asset($media->file_path) }}" type="video/mp4">
                            </video> -->
                        @elseif($media->file_type == 'audio/mpeg')
                            <div class="position-absolute top-50 start-50 translate-middle text-center text-secondary">
                                <i class="bi bi-music-note-beamed fs-1"></i>
                                <p class="mt-2 mb-0 small">Audio</p>
                                <audio controls class="mt-3" style="width: 180px;">
                                    <source src="{{ asset($media->file_path) }}" type="audio/mpeg">
                                </audio>
                            </div>
                        @endif
                    </div>
                    {{-- <div class="card-body py-2 text-center">
                        <small class="text-muted">{{ $media->file_name }}</small>
                    </div> --}}
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="alert alert-info text-center">
        <i class="bi bi-image fs-4"></i><br>
        Aucun média associé à ce produit.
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

                        

                        <!-- Colonne droite : Retours des utilisateurs (sur une ligne) -->
<div class="col-md-4">
    <h5 class="mb-3">Retours des utilisateurs</h5>
    <div class="card bg-light border-0 shadow-sm">
        <div class="card-body">
            <!-- Une seule ligne avec flex -->
            <div class="d-flex justify-content-between align-items-center text-center flex-wrap gap-3">
                <!-- Vues -->
                <div class="flex-fill">
                    <i class="bi bi-eye-fill text-info fs-3 mb-2 d-block"></i>
                    <p class="mb-0 fw-bold fs-4">{{ number_format($product->views_count ?? 0) }}</p>
                    <small class="text-muted">Vues</small>
                </div>

                <!-- Likes -->
                <div class="flex-fill">
                    <i class="bi bi-hand-thumbs-up-fill text-primary fs-3 mb-2 d-block"></i>
                    <p class="mb-0 fw-bold fs-4">{{ $product->likes_count ?? 0 }}</p>
                    <small class="text-muted">Likes</small>
                </div>

                <!-- Dislikes -->
                <div class="flex-fill">
                    <i class="bi bi-hand-thumbs-down-fill text-danger fs-3 mb-2 d-block"></i>
                    <p class="mb-0 fw-bold fs-4">{{ $product->dislikes_count ?? 0 }}</p>
                    <small class="text-muted">Dislikes</small>
                </div>

                <!-- Commentaires -->
                <div class="flex-fill">
                    <i class="bi bi-chat-dots-fill text-muted fs-3 mb-2 d-block"></i>
                    <p class="mb-0 fw-bold fs-4">{{ $product->total_comments_count ?? $product->reviews->count() }}</p>
                    <small class="text-muted">Avis</small>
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
                                    {{ $product->total_comments_count ?? $product->reviews->count() }}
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
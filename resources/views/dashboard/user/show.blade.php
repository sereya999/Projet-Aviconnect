@extends('layouts.front')
@section('title', $product->title)
@section('page-title', 'Détails du produit')
@section('content')
<div class="container py-5">
    <div id="react-root"></div>
    <div class="row g-4">
        <!-- Colonne principale : Médias + Infos produit -->
        <div class="col-lg-8">
            <div class="row g-4 shadow-sm border rounded p-4">
                {{-- <div class="card-body p-3 p-md-4 d-flex"> --}}
                    <div class="col-lg-5 col-12 order-lg-1">
                    <!-- Médias principaux avec carousel -->
                    @if($product->media->count() > 0)
                        <div id="main-media-carousel" class="mb-4 position-relative">
                            <div class="main-media-container bg-light rounded overflow-hidden d-flex align-items-center justify-content-center"
                                 id="main-media"
                                 style="height: 380px; min-height: 300px;">
                                @php 
                                    $firstMedia = $product->media->first();
                                    $mediaCount = $product->media->count();
                                @endphp

                                @if(in_array($firstMedia->file_type, ['image/jpeg', 'image/png', 'image/gif']))
                                    <img src="{{ asset($firstMedia->file_path) }}"
                                         class="w-100 h-100 current-media"
                                         style="object-fit: contain;"
                                         data-index="0"
                                         alt="{{ $product->title }}">
                                @elseif($firstMedia->file_type == 'video/mp4')
                                    <video controls class="w-100 h-100 current-media" 
                                           style="object-fit: contain;"
                                           data-index="0">
                                        <source src="{{ asset($firstMedia->file_path) }}" type="video/mp4">
                                    </video>
                                @elseif($firstMedia->file_type == 'audio/mpeg')
                                    <div class="d-flex flex-column align-items-center justify-content-center h-100 current-media" data-index="0">
                                        <i class="bi bi-music-note-beamed display-1 text-secondary mb-4"></i>
                                        <audio controls class="w-75">
                                            <source src="{{ asset($firstMedia->file_path) }}" type="audio/mpeg">
                                        </audio>
                                        <p class="mt-3 text-muted">{{ $firstMedia->file_name }}</p>
                                    </div>
                                @endif

                                <!-- Flèches de navigation -->
                                @if($mediaCount > 1)
                                    <button class="btn btn-light rounded-circle border-0 shadow-sm position-absolute top-50 start-0 translate-middle-y ms-3"
                                            id="prev-media"
                                            style="width: 40px; height: 40px; z-index: 10;">
                                        <i class="bi bi-chevron-left"></i>
                                    </button>
                                    <button class="btn btn-light rounded-circle border-0 shadow-sm position-absolute top-50 end-0 translate-middle-y me-3"
                                            id="next-media"
                                            style="width: 40px; height: 40px; z-index: 10;">
                                        <i class="bi bi-chevron-right"></i>
                                    </button>

                                    <!-- Indicateur de position -->
                                    {{-- <div class="position-absolute bottom-0 start-50 translate-middle-x mb-2">
                                        <span id="current-index" class="badge bg-dark bg-opacity-75">1</span>
                                        <span class="text-light">/</span>
                                        <span id="total-media" class="text-light">{{ $mediaCount }}</span>
                                    </div> --}}
                                @endif
                            </div>

                            <!-- Miniatures -->
                            @if($product->media->count() > 1)
                                <div class="row g-2 mt-3" id="thumbnails-container">
                                    @foreach($product->media as $index => $media)
                                        <div class="col-3 col-sm-2 col-md-2">
                                            <div class="thumbnail border rounded overflow-hidden bg-light position-relative 
                                                        {{ $index == 0 ? 'active' : '' }}"
                                                 style="height: 80px; cursor: pointer;"
                                                 data-type="{{ $media->file_type }}"
                                                 data-src="{{ asset($media->file_path) }}"
                                                 data-index="{{ $index }}"
                                                 data-filename="{{ $media->file_name }}">
                                                @if(in_array($media->file_type, ['image/jpeg', 'image/png', 'image/gif']))
                                                    <img src="{{ asset($media->file_path) }}" 
                                                         class="w-100 h-100" 
                                                         style="object-fit: cover;"
                                                         alt="{{ $product->title }}">
                                                @elseif($media->file_type == 'video/mp4')
                                                    <div class="d-flex align-items-center justify-content-center h-100 bg-dark">
                                                        <i class="bi bi-play-circle-fill fs-4 text-white"></i>
                                                    </div>
                                                @elseif($media->file_type == 'audio/mpeg')
                                                    <div class="d-flex align-items-center justify-content-center h-100 bg-light">
                                                        <i class="bi bi-music-note-beamed fs-4 text-secondary"></i>
                                                    </div>
                                                @endif
                                                
                                                <!-- Indicateur pour l'audio -->
                                                @if($media->file_type == 'audio/mpeg')
                                                    <div class="position-absolute top-0 start-0 p-1">
                                                        <small class="text-muted">Audio</small>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="text-center py-5 bg-light rounded">
                            <i class="bi bi-image display-4 text-muted"></i>
                            <p class="mt-3 text-muted">Aucun média associé à ce produit.</p>
                        </div>
                    @endif
</div>

<!-- Colonne DROITE de l'image : titre, votes, description, etc. -->
                <div class="col-lg-7 col-12 order-lg-2">
                    <!-- Titre et votes -->
                   
                    <h3 class="fw-bold mb-2">{{ $product->title }}</h3>

                    <!-- Votes (likes / dislikes) + étoiles si tu en as -->
                    <div class="d-flex align-items-center gap-3 mb-3 flex-wrap">
                        <div class="d-flex gap-2">
                            <!-- Like -->
                            <form action="{{ route('user.likes.toggle', $product) }}" method="POST" class="like-form m-0">
                                @csrf
                                <button type="submit" class="btn btn-outline-primary btn-sm px-3 py-1">
                                    <i class="bi bi-hand-thumbs-up{{ auth()->check() && $product->userLike && $product->userLike->type == 'like' ? '-fill' : '' }}"></i>
                                    <span class="like-count ms-1">{{ $product->likesCount() }}</span>
                                </button>
                            </form>
                            <!-- Dislike -->
                            <form action="{{ route('user.dislikes.toggle', $product) }}" method="POST" class="dislike-form m-0">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm px-3 py-1">
                                    <i class="bi bi-hand-thumbs-down{{ auth()->check() && $product->userLike && $product->userLike->type == 'dislike' ? '-fill' : '' }}"></i>
                                    <span class="dislike-count ms-1">{{ $product->dislikesCount() }}</span>
                                </button>
                            </form>
                        </div>

                        <!-- Étoiles / note (optionnel – à toi de voir si tu veux garder) -->
                        {{-- <div class="d-flex align-items-center gap-1 text-warning small">
                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i>
                            <span class="text-muted ms-2">4.6 (105)</span>
                        </div> --}}
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <h6 class="fw-bold">Description</h6>
                        <div class="bg-white p-3 rounded border description-content"
                             style="max-height: 300px; overflow-y: auto; line-height: 1.6;">
                            {!! $product->description !!}
                        </div>
                    </div>

                   
<div class="d-flex flex-wrap gap-3">
                        <div>
                            <strong class="me-2">Catégorie :</strong>
                            <span class="badge bg-info">{{ $product->category?->nom_categorie ?? 'Non catégorisé' }}</span>
                        </div>
                        <div>
                            <strong class="me-2">Utilité :</strong>
                            @if($product->is_useful)
                                <span class="badge bg-success">Produit utile</span>
                            @else
                                <span class="badge bg-secondary">Non utile</span>
                            @endif
                        </div>
                    </div>

                    @if($product->tags->count() > 0)
                        <div class="mt-3">
                            <strong>Tags :</strong>
                            @foreach($product->tags as $tag)
                                <span class="badge bg-light text-dark border ms-1 mb-1">{{ $tag->nom_tag }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
</div>
                 <!-- Section commentaires -->
            <div class="card mt-4 shadow-sm border-0" id="comment-section">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Commentaires
                        <span class="badge bg-primary ms-2 comment-count">{{ $product->total_comments_count }}</span>
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div id="react-comments-root"
                         data-product-id="{{ $product->id }}"
                         data-initial-comments="{{ $rootReviews->toJson() }}"
                         data-current-user="{{ auth()->user() ? auth()->user()->toJson() : 'null' }}"
                         class="p-3">
                    </div>
                </div>
            </div>

            
            </div>

           

        <!-- Sidebar droite - Produits similaires -->
        <div class="col-lg-4 order-lg-3">
            <div class="sticky-sidebar" style="position: sticky; top: 24px;">

<!-- NOUVEAU BLOC : Infos de l'entreprise – version pro -->
 @if($product->user->company && $product->user->company->isApproved())
<div class="card shadow-sm border-0 mb-4 company-card">
    
    <!-- HEADER -->
    <div class="card-body pb-3">
        <div class="d-flex align-items-center gap-3">
            {{-- Logo --}}
            @if($product->user->company->logo)
                <img src="{{ asset('storage/'.$product->user->company->logo) }}"
                     class="rounded-circle border"
                     width="60" height="60"
                     style="object-fit:cover">
            @else
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                     style="width:60px;height:60px;font-size:1.6rem;">
                    <i class="bi bi-building"></i>
                </div>
            @endif

            {{-- Nom + badge --}}
            <div class="flex-grow-1">
                <small class="text-muted">Publié par</small>
                <h6 class="mb-1 fw-bold">
                    {{ $product->user->company->name }}
                </h6>
                {{-- <span class="badge bg-success-subtle text-success">
                    <i class="bi bi-patch-check-fill me-1"></i>
                    Entreprise vérifiée
                </span> --}}
            </div>
        </div>
    </div>

    <hr class="my-0">

    <!-- INFOS -->
    <div class="card-body py-3">
        <ul class="list-unstyled small mb-3">
            @if($product->user->company->activity_type)
                <li class="mb-2 d-flex gap-2">
                    <i class="bi bi-briefcase text-primary"></i>
                    <span>{{ $product->user->company->activity_type }}</span>
                </li>
            @endif

            @if($product->user->company->address)
                <li class="mb-2 d-flex gap-2">
                    <i class="bi bi-geo-alt text-primary"></i>
                    <span>{{ Str::limit($product->user->company->address, 60) }}</span>
                </li>
            @endif
        </ul>

        {{-- CTA --}}
        {{-- CTA : Afficher soit le site web, soit le téléphone --}}
<div class="d-grid gap-2">
    @if($product->user->company->website)
        <a href="{{ $product->user->company->website }}"
           target="_blank"
           class="btn btn-outline-primary btn-sm">
            <i class="bi bi-globe me-1"></i>
            Visiter le site
        </a>
    @elseif($product->user->company->phone)
        <div class="d-flex gap-2 align-items-center">
            <i class="bi bi-telephone me-1 text-primary"></i>
            <span>{{ $product->user->company->phone }}</span>
        </div>
    @endif
</div>
    </div>
</div>
@endif

        


                @php
                    $similarProducts = App\Models\Product::where('category_id', $product->category_id)
                        ->where('id', '!=', $product->id)
                        ->with('media')
                        ->take(4)
                        ->get();
                @endphp

                @if($similarProducts->count() > 0)
                    <div class="card shadow-sm mt-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0 h6">Produits similaires</h5>
                        </div>
                        <div class="card-body p-3">
                            <div class="d-flex flex-column gap-3">
                                @foreach($similarProducts as $similar)
                                    <a href="{{ route('user.show', $similar) }}" class="text-decoration-none text-dark">
                                        <div class="d-flex align-items-center gap-3 p-2 rounded hover-bg-light">
                                            @if($similar->media->count() > 0)
                                                @php $firstMedia = $similar->media->first(); @endphp
                                                @if(in_array($firstMedia->file_type, ['image/jpeg', 'image/png', 'image/gif']))
                                                    <img src="{{ asset($firstMedia->file_path) }}"
                                                         style="width: 70px; height: 70px; object-fit: cover; border-radius: 6px;"
                                                         alt="{{ $similar->title }}">
                                                @elseif($firstMedia->file_type == 'video/mp4')
                                                    <div class="bg-dark d-flex align-items-center justify-content-center rounded"
                                                         style="width: 70px; height: 70px;">
                                                        <i class="bi bi-play-circle-fill text-white fs-4"></i>
                                                    </div>
                                                @elseif($firstMedia->file_type == 'audio/mpeg')
                                                    <div class="bg-light d-flex align-items-center justify-content-center rounded border"
                                                         style="width: 70px; height: 70px;">
                                                        <i class="bi bi-music-note-beamed text-secondary fs-4"></i>
                                                    </div>
                                                @endif
                                            @else
                                                <div class="bg-light d-flex align-items-center justify-content-center rounded border"
                                                     style="width: 70px; height: 70px;">
                                                    <i class="bi bi-image text-secondary fs-4"></i>
                                                </div>
                                            @endif
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1 small fw-semibold">{{ Str::limit($similar->title, 40) }}</h6>
                                                <small class="text-muted">{{ $similar->category->nom_categorie ?? '' }}</small>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @else
                    <div class="card shadow-sm border-dashed text-center py-5 text-muted h-100">
                        <i class="bi bi-grid-3x3-gap fs-1"></i>
                        <p class="mt-3 small">Aucun produit similaire</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@include('components.footer')

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Vérifie si on revient juste après connexion
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('just_logged_in')) {
        const textarea = document.querySelector('.comment-form textarea');
        if (textarea && textarea.value.trim() !== '') {
            // Focus + sélection du texte
            textarea.focus();
            textarea.setSelectionRange(0, textarea.value.length);
            
            // Scroll doux vers le formulaire
            textarea.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            // Option : petite animation de surbrillance
            textarea.classList.add('border-primary', 'shadow');
            setTimeout(() => {
                textarea.classList.remove('border-primary', 'shadow');
            }, 2500);
        }
    }
});


document.addEventListener('DOMContentLoaded', function () {
    // Données des médias
    const mediaItems = @json($product->media->map(function($media) {
        return [
            'type' => $media->file_type,
            'src' => asset($media->file_path),
            'filename' => $media->file_name
        ];
    }));
    
    let currentIndex = 0;
    const totalMedia = mediaItems.length;
    
    // Éléments DOM
    const mainMedia = document.getElementById('main-media');
    const thumbnails = document.querySelectorAll('.thumbnail');
    const prevBtn = document.getElementById('prev-media');
    const nextBtn = document.getElementById('next-media');
    const currentIndexSpan = document.getElementById('current-index');
    const totalMediaSpan = document.getElementById('total-media');
    
    // Initialiser l'affichage
    if (totalMediaSpan) {
        totalMediaSpan.textContent = totalMedia;
    }
    
    // Fonction pour afficher un média
    function showMedia(index) {
        if (index < 0) index = totalMedia - 1;
        if (index >= totalMedia) index = 0;
        
        currentIndex = index;
        
        const media = mediaItems[index];
        
        // Mettre à jour le média principal
        mainMedia.innerHTML = '';
        
        if (media.type.startsWith('image')) {
            mainMedia.innerHTML = `
                <img src="${media.src}" 
                     class="w-100 h-100 current-media"
                     style="object-fit: contain;"
                     data-index="${index}"
                     alt="{{ $product->title }}">
            `;
        } else if (media.type === 'video/mp4') {
            mainMedia.innerHTML = `
                <video controls class="w-100 h-100 current-media"
                       style="object-fit: contain;"
                       data-index="${index}">
                    <source src="${media.src}" type="video/mp4">
                </video>
            `;
        } else if (media.type === 'audio/mpeg') {
            mainMedia.innerHTML = `
                <div class="d-flex flex-column align-items-center justify-content-center h-100 current-media" data-index="${index}">
                    <i class="bi bi-music-note-beamed display-1 text-secondary mb-4"></i>
                    <audio controls class="w-75">
                        <source src="${media.src}" type="audio/mpeg">
                    </audio>
                    <p class="mt-3 text-muted text-center small px-2">${media.filename}</p>
                </div>
            `;
        }
        
        // Mettre à jour l'indicateur
        if (currentIndexSpan) {
            currentIndexSpan.textContent = index + 1;
        }
        
        // Mettre à jour les miniatures actives
        thumbnails.forEach(thumb => {
            thumb.classList.remove('active', 'border-primary');
            thumb.classList.add('border-secondary');
            
            if (parseInt(thumb.dataset.index) === index) {
                thumb.classList.add('active', 'border-primary');
                thumb.classList.remove('border-secondary');
            }
        });
        
        // Ajouter les flèches si nécessaire
        if (totalMedia > 1) {
            const existingPrev = mainMedia.querySelector('#prev-media');
            const existingNext = mainMedia.querySelector('#next-media');
            
            if (!existingPrev) {
                const prevButton = document.createElement('button');
                prevButton.id = 'prev-media';
                prevButton.className = 'btn btn-light rounded-circle border-0 shadow-sm position-absolute top-50 start-0 translate-middle-y ms-3';
                prevButton.style = 'width: 40px; height: 40px; z-index: 10;';
                prevButton.innerHTML = '<i class="bi bi-chevron-left"></i>';
                prevButton.addEventListener('click', () => showMedia(currentIndex - 1));
                mainMedia.appendChild(prevButton);
            }
            
            if (!existingNext) {
                const nextButton = document.createElement('button');
                nextButton.id = 'next-media';
                nextButton.className = 'btn btn-light rounded-circle border-0 shadow-sm position-absolute top-50 end-0 translate-middle-y me-3';
                nextButton.style = 'width: 40px; height: 40px; z-index: 10;';
                nextButton.innerHTML = '<i class="bi bi-chevron-right"></i>';
                nextButton.addEventListener('click', () => showMedia(currentIndex + 1));
                mainMedia.appendChild(nextButton);
            }
            
            // Ajouter l'indicateur
            if (!mainMedia.querySelector('.position-absolute.bottom-0')) {
                const indicator = document.createElement('div');
                indicator.className = 'position-absolute bottom-0 start-50 translate-middle-x mb-2';
                indicator.innerHTML = `
                    <span id="current-index" class="badge bg-dark bg-opacity-75">${index + 1}</span>
                    <span class="text-light">/</span>
                    <span id="total-media" class="text-light">${totalMedia}</span>
                `;
                mainMedia.appendChild(indicator);
            }
        }
    }
    
    // Événements pour les miniatures
    thumbnails.forEach(thumbnail => {
        thumbnail.addEventListener('click', () => {
            const index = parseInt(thumbnail.dataset.index);
            showMedia(index);
        });
    });
    
    // Événements pour les flèches (si elles existent déjà)
    if (prevBtn) {
        prevBtn.addEventListener('click', () => showMedia(currentIndex - 1));
    }
    
    if (nextBtn) {
        nextBtn.addEventListener('click', () => showMedia(currentIndex + 1));
    }
    
    // Navigation au clavier
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') {
            showMedia(currentIndex - 1);
        } else if (e.key === 'ArrowRight') {
            showMedia(currentIndex + 1);
        }
    });
    
    // Script like/dislike (inchangé)
    const forms = document.querySelectorAll('.like-form, .dislike-form');
    forms.forEach(form => {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            @guest
                window.location.href = '{{ route("login") }}';
                return;
            @endguest

            const button = this.querySelector('button');
            const icon = button.querySelector('i');
            button.disabled = true;

            try {
                const response = await fetch(this.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: new FormData(this)
                });

                const data = await response.json();
                if (data.success) {
                    document.querySelector('.like-form button i').className = data.liked
                        ? 'bi bi-hand-thumbs-up-fill'
                        : 'bi bi-hand-thumbs-up';

                    document.querySelector('.dislike-form button i').className = data.disliked
                        ? 'bi bi-hand-thumbs-down-fill'
                        : 'bi bi-hand-thumbs-down';
                        
                         // Mettre à jour les compteurs
                document.querySelector('.like-form .like-count').textContent = data.likes_count;
                document.querySelector('.dislike-form .dislike-count').textContent = data.dislikes_count;
                }
            } catch (error) {
                console.error(error);
                alert('Erreur lors du vote');
            } finally {
                button.disabled = false;
            }
        });
    });
});
</script>
@endsection

@push('styles')
<style>
    .hover-bg-light:hover { 
        background-color: #f8f9fa !important; 
        transition: background-color 0.2s;
    }
    
    .border-dashed { 
        border: 2px dashed #dee2e6 !important; 
    }
    
    .thumbnail { 
        transition: all 0.3s ease; 
        border-width: 2px !important;
    }
    
    .thumbnail:hover { 
        transform: translateY(-2px); 
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .thumbnail.active {
        border-color: #0d6efd !important;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.25);
    }
    
    .description-content img {
        max-width: 100%;
        height: auto;
        border-radius: 0.375rem;
    }
    
    .sticky-sidebar {
        position: sticky;
        top: 20px;
        height: fit-content;
        max-height: calc(100vh - 40px);
        overflow-y: auto;
    }
    
    /* Responsive adjustments */
    @media (max-width: 991.98px) {
        .main-media-container {
            height: 350px !important;
        }
        
        .sticky-sidebar {
            position: static;
            max-height: none;
        }
    }
    
    @media (max-width: 767.98px) {
        .main-media-container {
            height: 300px !important;
        }
        
        .thumbnail {
            height: 60px !important;
        }
        
        .card-body {
            padding: 1rem !important;
        }
        
        .info-row .col-md-6 {
            margin-bottom: 1rem;
        }
        
        .description-content {
            max-height: 200px !important;
        }
    }
    
    @media (max-width: 575.98px) {
        .main-media-container {
            height: 250px !important;
        }
        
        .thumbnail {
            height: 50px !important;
        }
        
        #prev-media, #next-media {
            width: 35px !important;
            height: 35px !important;
            font-size: 0.8rem;
        }
        
        #prev-media {
            margin-left: 0.5rem !important;
        }
        
        #next-media {
            margin-right: 0.5rem !important;
        }
    }
    
    /* Scrollbar personnalisé pour la description */
    .description-content::-webkit-scrollbar {
        width: 6px;
    }
    
    .description-content::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    .description-content::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 10px;
    }
    
    .description-content::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }

    /* Fond global de la page produit – gradient violet-bleu comme dans la capture */
body {
    background: linear-gradient(135deg, #6b48ff 0%, #00d4ff 100%);
    background-attachment: fixed;
    min-height: 100vh;
}

/* Ou version plus douce / cosmique */
.product-hero-bg {
    background: linear-gradient(135deg, #7b5eff 0%, #a78bfa 30%, #00c6ff 100%);
    border-radius: 1.25rem;
    padding: 2rem 1.5rem;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
    border: 1px solid rgba(255, 255, 255, 0.12);
}

/* Alternative glassmorphism léger */
.product-hero-bg.glass {
    background: rgba(255, 255, 255, 0.07);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.18);
}
</style>
@endpush
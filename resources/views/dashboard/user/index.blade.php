@extends('layouts.front')
@section('title', 'Produits')
@section('page-title', 'Découvrir les produits')

@section('content')
<div class="bg-white">
    
    <!-- CARROUSEL DE BANNIÈRES (Plein écran ou large) -->
    {{-- @if($banners->count() > 0)
    <div id="pubCarousel" class="carousel slide shadow-sm mb-0" data-bs-ride="carousel">
        <div class="carousel-inner">
            @foreach($banners as $index => $banner)
                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}" style="height: 400px;">
                    <img src="{{ asset($banner->image_path) }}" 
                         class="d-block w-100 h-100 object-fit-cover {{ $banner->link ? 'cursor-pointer' : '' }}"
                         alt="{{ $banner->title }}">
                </div>
            @endforeach
        </div>
        @if($banners->count() > 1)
            <button class="carousel-control-prev" type="button" data-bs-target="#pubCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon custom-carousel-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#pubCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon custom-carousel-icon"></span>
            </button>
        @endif
    </div>
    @endif  --}}

     @if($banners->count() > 0)
<div id="pubCarousel" class="carousel slide h-500 shadow rounded overflow-hidden" 
     data-bs-ride="carousel" data-bs-interval="5000">

    <div class="carousel-inner">

        @foreach($banners as $index => $banner)
            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">

                @if($banner->link)
                    
                    <img src="{{ asset($banner->image_path) }}" 
     class="d-block w-100 {{ $banner->link ? 'cursor-pointer' : '' }}"
     alt="{{ $banner->title }}">

                @else
                    <img src="{{ asset($banner->image_path) }}" 
                         class="d-block w-100"
                         alt="{{ $banner->title }}">
                @endif

            </div>
        @endforeach

    </div>

    @if($banners->count() > 1)
        <button class="carousel-control-prev" type="button"
                data-bs-target="#pubCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next" type="button"
                data-bs-target="#pubCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    @endif

</div>
@endif 



    <!-- SECTION HERO (Design Moderne) -->
    <section class="py-3 bg-light overflow-hidden position-relative">
        <!-- Décorations d'arrière-plan (Cercles flous) -->
        <div class="position-absolute top-0 start-50 translate-middle-x w-100 h-100 opacity-25 pointer-events-none">
            <div class="position-absolute top-0 end-0 bg-primary rounded-circle blur-3xl" style="width: 300px; height: 300px; filter: blur(80px);"></div>
            <div class="position-absolute bottom-0 start-0 bg-info rounded-circle blur-3xl" style="width: 300px; height: 300px; filter: blur(80px);"></div>
        </div>

        <div class="container position-relative text-center">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    {{-- <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary px-3 py-2 mb-4 text-uppercase fw-bold tracking-wider">
                        <i class="bi bi-compass me-1"></i> Guide d'achat communautaire
                    </span> --}}
                    <h1 class="display-2 fw-black text-dark lh-sm">
                        Un avis <span class="text-primary italic">honnête</span> sur chaque produit.
                    </h1>
                    <p class="lead text-muted mb-2 px-md-2">
                        Évitez les déceptions. Accédez à des retours d'expérience réels et vérifiés avant de faire vos achats. Rejoignez notre communauté active.
                    </p>
                    
                    {{-- <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                        <a href="#produits" class="btn btn-primary btn-lg rounded-4 px-5 py-3 fw-bold shadow-lg border-0">
                            Explorer<i class="bi bi-arrow-right ms-2"></i>
                        </a>
                        @auth
                            <a href="#produits" class="btn btn-white btn-lg rounded-4 px-3 py-3 fw-bold border shadow-sm">
                                <i class="bi bi-plus-lg me-2"></i> Ajouter un avis
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-white btn-lg rounded-4 px-3 py-3 fw-bold border shadow-sm">
                                <i class="bi bi-plus-lg me-2"></i> Ajouter un avis
                            </a>
                        @endauth
                    </div> --}}
                    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center mb-5">
                        <a href="#produits" class="btn btn-primary btn-lg px-5 shadow-sm">
                        Explorer<i class="bi bi-arrow-right ms-2"></i>
                        </a>

                        @auth
                            
                                <a href="#produits" class="btn btn-outline-primary btn-lg shadow-sm">
                                      <i class="bi bi-plus-lg me-2"></i> Ajouter un avis

                                </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg shadow-sm">
                                 <i class="bi bi-plus-lg me-2"></i> Ajouter un avis
                            </a>
                        @endauth
                    </div>

                </div>
            </div>
        </div>
    </section>

     <!-- Filtres -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('user.index') }}" method="GET" class="row g-3 align-items-end">
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label for="search" class="form-label fw-medium">Rechercher</label>
                            <input type="text" class="form-control" id="search" name="search"
                                   value="{{ request('search') }}" placeholder="Nom du produit...">
                        </div>
                        <div class="col-6 col-sm-4 col-lg-2">
                            <label for="category" class="form-label fw-medium">Catégorie</label>
                            <select class="form-select" id="category" name="category">
                                <option value="">Toutes</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id_categorie }}" {{ request('category') == $category->id_categorie ? 'selected' : '' }}>
                                        {{ $category->nom_categorie }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 col-sm-4 col-lg-2">
                            <label for="tag" class="form-label fw-medium">Tag</label>
                            <select class="form-select" id="tag" name="tag">
                                <option value="">Tous</option>
                                @foreach($tags as $tag)
                                    <option value="{{ $tag->id_tag }}" {{ request('tag') == $tag->id_tag ? 'selected' : '' }}>
                                        {{ $tag->nom_tag }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-6 col-sm-4 col-lg-2">
                            <label for="useful" class="form-label fw-medium">Utilité</label>
                            <select class="form-select" id="useful" name="useful">
                                <option value="">Tous</option>
                                <option value="1" {{ request('useful') == '1' ? 'selected' : '' }}>Utiles</option>
                                <option value="0" {{ request('useful') == '0' ? 'selected' : '' }}>Non utiles</option>
                            </select>
                        </div>
                        <div class="col-6 col-sm-4 col-lg-2">
                            <label for="sort" class="form-label fw-medium">Trier par</label>
                            <select class="form-select" id="sort" name="sort">
                                <option value="recent" {{ request('sort') == 'recent' ? 'selected' : '' }}>Plus récents</option>
                                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Plus anciens</option>
                                <option value="likes" {{ request('sort') == 'likes' ? 'selected' : '' }}>Plus likés</option>
                                <option value="comments" {{ request('sort') == 'comments' ? 'selected' : '' }}>Plus commentés</option>
                            </select>
                        </div>
                        <div class="col-12 col-sm-4 col-lg-1">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-funnel"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <!-- Liste des produits -->
    <div class="row g-4 mt-3" id="produits">
        @forelse($products as $product)
            <div class="col-sm-6 col-lg-4 col-xl-3">
                <div class="card product-card h-100 border-0 shadow-sm position-relative overflow-hidden">
                    @if($product->date_ajout->diffInDays(now()) <= 7)
                        <span class="position-absolute top-0 start-0 badge bg-primary z-3 m-3">Nouveau</span>
                    @endif

                    <a href="{{ route('user.show', $product) }}" class="text-decoration-none d-block">
                        @if($product->media->count() > 0)
                            @php $firstMedia = $product->media->first(); @endphp
                            <div class="position-relative bg-light" style="height: 250px;">
                                @if(in_array($firstMedia->file_type, ['image/jpeg', 'image/png', 'image/gif']))
                                    <img src="{{ asset($firstMedia->file_path) }}"
                                         class="position-absolute top-50 start-50 translate-middle"
                                         alt="{{ $product->title }}"
                                         style="max-height: 100%; max-width: 100%; object-fit: contain;">
                                @elseif($firstMedia->file_type == 'video/mp4')
                                    <div class="position-absolute top-50 start-50 translate-middle text-black text-center">
                                        <i class="bi bi-play-circle-fill fs-1"></i>
                                        <p class="mt-2 mb-0 small fw-medium">Vidéo</p>
                                    </div>
                                     <!-- Optionnel : mini aperçu vidéo si tu veux -->
                             <video class="position-absolute top-50 start-50 translate-middle" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                                <source src="{{ asset($firstMedia->file_path) }}" type="video/mp4">
                            </video>
                                @elseif($firstMedia->file_type == 'audio/mpeg')
                                    <div class="position-absolute top-50 start-50 translate-middle text-center text-secondary">
                                        <i class="bi bi-music-note-beamed fs-1"></i>
                                        <p class="mt-2 mb-0 small fw-medium">Audio</p>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="position-relative bg-light d-flex flex-column align-items-center justify-content-center" style="height: 250px;">
                                <i class="bi bi-image fs-1 text-secondary"></i>
                                <p class="mt-3 mb-0 small text-secondary">Aucune image</p>
                            </div>
                        @endif
                    </a>

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title mb-3">
                            <a href="{{ route('user.show', $product) }}" class="text-dark text-decoration-none">
                                {{ Str::limit($product->title, 50) }}
                            </a>
                        </h5>

                        <div class="mt-auto pt-3 border-top">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div class="d-flex gap-2">
                                    <form action="{{ route('user.likes.toggle', $product) }}" method="POST" class="like-form d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1">
                                            <i class="bi bi-hand-thumbs-up{{ auth()->check() && $product->userLike?->type == 'like' ? '-fill' : '' }}"></i>
                                            <small>{{ $product->likesCount() }}</small>
                                        </button>
                                    </form>

                                    <form action="{{ route('user.dislikes.toggle', $product) }}" method="POST" class="dislike-form d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1">
                                            <i class="bi bi-hand-thumbs-down{{ auth()->check() && $product->userLike?->type == 'dislike' ? '-fill' : '' }}"></i>
                                            <small>{{ $product->dislikesCount() }}</small>
                                        </button>
                                    </form>
                                </div>

                                <a href="{{ route('user.show', $product) }}#comment-section"
                                   class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1">
                                    <i class="bi bi-chat-dots"></i>
                                    <small>{{ $product->total_comments_count }}</small>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="bi bi-inbox fs-1 text-muted"></i>
                    <p class="mt-3 text-muted fs-5">Aucun produit trouvé</p>
                    <a href="{{ route('user.index') }}" class="btn btn-primary mt-3">Réinitialiser les filtres</a>
                </div>
            </div>
        @endforelse
    </div>

   <!-- Pagination -->
    @if($products->hasPages())
    <div class="mt-5">
        <div class="border-0">
            <div class="bg-transparent clearfix">
                <ul class="pagination pagination-sm m-0 float-end">
                    @if ($products->onFirstPage())
                        <li class="page-item disabled"><span class="page-link">&laquo;</span></li>
                    @else
                        <li class="page-item"><a class="page-link" href="{{ $products->previousPageUrl() }}" rel="prev">&laquo;</a></li>
                    @endif

                    @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                        @if ($page == $products->currentPage())
                            <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach

                    @if ($products->hasMorePages())
                        <li class="page-item"><a class="page-link" href="{{ $products->nextPageUrl() }}" rel="next">&raquo;</a></li>
                    @else
                        <li class="page-item disabled"><span class="page-link">&raquo;</span></li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
    @endif

</div>


<!-- Modal d'authentification - Reproduction exacte du style Logoparc -->
<div class="modal fade" id="authModal" tabindex="-1" aria-labelledby="authModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm"> <!-- modal-sm pour réduire la largeur globale -->
        <div class="modal-content shadow-lg" style="border-radius: 12px; overflow: hidden; border: none;">
            
            <!-- En-tête bleu foncé -->
            <div class="modal-header border-0 text-white py-3 position-relative" 
                 style="background-color: #0876e4;">
                <h5 class="modal-title w-100 fw-bold mb-0" id="authModalLabel" style="font-size: 1.1rem;">
                    Connexion requise
                </h5>
                <button type="button" class="btn-close btn-close-white position-absolute end-0 me-4" 
                        data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>

            <!-- Corps du modal -->
            <div class="modal-body text-center py-5 px-4">
                <p class="mb-5 lead" style="color: #000; font-size: 1.05rem; line-height: 1.5;">
                    Veuillez vous connecter pour liker ou disliker un produit.
                </p>

                <!-- Bouton Se connecter - largeur réduite comme sur la photo -->
                <div class="d-flex justify-content-center">
                    <a id="loginLink" 
                       class="btn text-white fw-semibold shadow-sm"
                       style="
                           background-color: #0876e4;
                           border-radius: 50px;
                           padding: 12px 40px;
                           font-size: 1.1rem;
                           min-width: 180px;
                           display: inline-block;
                       ">
                        Se connecter
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

</div>



@include('components.footer')

<!-- STYLES PERSONNALISÉS (Bootstrap Extensions) -->
<style>
    /* Typographie */
    .fw-black { font-weight: 900; }
    .italic { font-style: italic; }
    .tracking-wider { letter-spacing: 0.05em; }

    /* Effets de cartes */
    .product-card-hover {
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
    .product-card-hover:hover {
        transform: translateY(-10px);
        box-shadow: 0 1.5rem 3rem rgba(0,0,0,0.1) !important;
    }
    .product-card-hover img {
        transition: transform 0.6s ease;
    }
    .product-card-hover:hover img {
        transform: scale(1.1);
    }

    /* Utilitaires */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    .object-fit-cover { object-fit: cover; }
    .blur-3xl { filter: blur(60px); }
    
    /* Boutons et liens */
    .hover-primary:hover { color: #0d6efd !important; }
    .hover-danger:hover { color: #dc3545 !important; }
    .btn-white { background-color: #fff; color: #212529; }
    .btn-white:hover { background-color: #f8f9fa; }
    
    /* Carousel */
    .custom-carousel-icon {
        background-color: rgba(0,0,0,0.2);
        border-radius: 50%;
        padding: 1.5rem;
        background-size: 50%;
    }

    /* FAB Animation */
    .fab-button {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .fab-button:hover {
        transform: scale(1.1) rotate(5deg);
    }


    /*styles existants...*/
  

.company-float-btn {
    transition: all 0.3s ease;
    box-shadow: 0 6px 20px rgba(13, 110, 253, 0.35) !important;
}

.company-float-btn:hover {
    transform: translateY(-4px) scale(1.08);
    box-shadow: 0 12px 30px rgba(13, 110, 253, 0.45) !important;
}

    .product-card {
        transition: all 0.3s ease;
        border-radius: 0.75rem;
        overflow: hidden;
    }
    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.12) !important;
    }
    .product-card .card-title a {
        font-weight: 600;
        transition: color 0.2s;
    }
    .product-card .card-title a:hover {
        color: var(--bs-primary) !important;
    }
    .badge.bg-danger {
        font-size: 0.75rem;
        padding: 0.35em 0.65em;
    }

    @media (max-width: 576px) {
        .display-5 {
            font-size: 2rem;
        }
        .lead {
            font-size: 1rem;
        }
    }
/* style pour le carrousel de bannières publicitaires */
    /* Flèches plus visibles */

    #pubCarousel {
    margin-bottom: 0 !important;
    border-bottom-left-radius: 0;
    border-bottom-right-radius: 0;
}

section.py-5.mb-2 {     /* la section hero */
    margin-top: 0 !important;
    padding-top: 1.5rem !important;   /* ou 2rem, 3rem... selon le visuel désiré */
}

    /* Flèches plus grandes et plus opaques */
    #pubCarousel .carousel-control-prev,
    #pubCarousel .carousel-control-next {
        width: 10%;                    /* un peu plus larges */
        opacity: 0.85 !important;      /* plus opaques */
        filter: drop-shadow(0 0 8px rgba(0,0,0,0.6)); /* ombre portée */
        transition: all 0.3s ease;
    }

    #pubCarousel .carousel-control-prev:hover,
    #pubCarousel .carousel-control-next:hover {
        opacity: 1 !important;
        transform: scale(1.15);        /* léger zoom au survol */
    }

    /* Icônes des flèches plus grandes et contrastées */
    #pubCarousel .carousel-control-prev-icon,
    #pubCarousel .carousel-control-next-icon {
        background-color: rgba(0, 0, 0, 0.55) !important; /* fond semi-noir */
        border-radius: 50%;
        width: 48px !important;
        height: 48px !important;
        background-size: 60% !important; /* flèche plus grosse */
        filter: brightness(1.3) drop-shadow(0 2px 4px rgba(0,0,0,0.5));
    }

    .cursor-pointer {
    cursor: pointer;
}

    /* Sur mobile : encore plus visibles */
    @media (max-width: 576px) {
        #pubCarousel .carousel-control-prev-icon,
        #pubCarousel .carousel-control-next-icon {
            width: 40px !important;
            height: 40px !important;
            background-size: 70% !important;
        }
    }
/* Fin du style pour le carrousel de bannières publicitaires */

#pubCarousel {
    margin-top: -30px; 
    border-radius: 0;
}


#pubCarousel .carousel-item img {
    width: 200%;
    height: auto;
    /* Optionnel : force une hauteur harmonieuse sur grand écran */
    max-height: 450px; 
    object-fit: cover; /* Important pour ne pas écraser l'image */
}

/* Si vous avez toujours des espaces blancs sur les côtés, 
vérifiez que le parent (main ou body) n'a pas de padding */
/* --- Carousel --- */
    .carousel-img {
        width: 100%;
        height: 350px;
        object-fit: cover;
    }
    @media (max-width: 768px) {
        .carousel-img { height: 200px; }
    }


</style>

<!-- SCRIPT AJAX (Likes/Dislikes) -->
<script>
document.querySelectorAll('.like-form, .dislike-form').forEach(form => {
    form.addEventListener('submit', async function(e) {
        // e.preventDefault();

        // if (!{{ auth()->check() ? 'true' : 'false' }}) {
        //     window.location.href = '{{ route("login") }}';
        //     return;
        // }
        // Si l'utilisateur n'est pas connecté
        if (!{{ auth()->check() ? 'true' : 'false' }}) {
            e.preventDefault();

            // Récupérer l'URL actuelle du produit
            const currentUrl = window.location.href;

            // Ouvrir le modal
            const authModal = new bootstrap.Modal(document.getElementById('authModal'));
            authModal.show();

            // Mettre à jour dynamiquement les liens du modal avec l'URL de retour
            document.getElementById('loginLink').href = 
                '{{ route("login") }}?return_url=' + encodeURIComponent(currentUrl);
            
            document.getElementById('registerLink').href = 
                '{{ route("register") }}?return_url=' + encodeURIComponent(currentUrl);

            return;
        }

        // === Comportement normal si connecté ===
        e.preventDefault();

        const button = this.querySelector('button');
        button.disabled = true;

        try {
            const response = await fetch(this.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: new FormData(this)
            });

            const data = await response.json();

            if (!data.success) return;

            const card = this.closest('.product-card');

            // Icônes
            const likeIcon = card.querySelector('.like-form i');
            const dislikeIcon = card.querySelector('.dislike-form i');

            // Compteurs
            const likeCount = card.querySelector('.like-form small');
            const dislikeCount = card.querySelector('.dislike-form small');

            // Mise à jour FORCÉE des compteurs
            likeCount.textContent = data.likes_count;
            dislikeCount.textContent = data.dislikes_count;

            // Mise à jour des icônes
            likeIcon.className = data.liked
                ? 'bi bi-hand-thumbs-up-fill'
                : 'bi bi-hand-thumbs-up';

            dislikeIcon.className = data.disliked
                ? 'bi bi-hand-thumbs-down-fill'
                : 'bi bi-hand-thumbs-down';

        } catch (error) {
            console.error(error);
        } finally {
            button.disabled = false;
        }
    });
});


</script>
@endsection
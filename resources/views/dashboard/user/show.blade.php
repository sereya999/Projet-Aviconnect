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
                                        <source src="{{ asset($media->file_path) }}" type="video/mp4">
                                    </video>
                                </div>
                                @elseif($media->file_type == 'audio/mpeg')
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                                     style="height: 200px;">
                                    <audio controls style="width: 90%;">
                                        <source src="{{ asset($media->file_path) }}" type="audio/mpeg">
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
                        <a href="{{ route('login') }}" class="alert-link" style="text-decoration: none;">Connectez-vous</a> pour ajouter un commentaire.
                    </div>
                    @endauth
                    
                    <!-- Liste des commentaires -->
                    <div class="comments-list">
                        @php
                            // Récupérer seulement les commentaires principaux (sans parent)
                            $mainReviews = $product->reviews->whereNull('parent_id');
                        @endphp
                        
                        @forelse($mainReviews as $review)
                            @include('partials.review-item', ['review' => $review, 'product' => $product])
                        @empty
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> Aucun commentaire pour le moment. Soyez le premier à commenter!
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div> <!-- Fermeture de col-md-8 -->
        
        <!-- Sidebar avec actions -->
        <div class="col-md-4">
            <div class="sticky-top" style="top: 20px;">
                <!-- Actions -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-around mb-3">
                            <!-- Like -->
                            <form action="{{ route('user.likes.toggle', $product) }}" method="POST" class="like-form">
                                @csrf
                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="bi bi-hand-thumbs-up{{ auth()->check() && $product->userLike && $product->userLike->type == 'like' ? '-fill' : '' }}"></i>
                                </button>
                            </form>
                            
                            <!-- Dislike -->
                            <form action="{{ route('user.dislikes.toggle', $product) }}" method="POST" class="dislike-form">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="bi bi-hand-thumbs-down{{ auth()->check() && $product->userLike && $product->userLike->type == 'dislike' ? '-fill' : '' }}"></i>
                                </button>
                            </form>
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
                                        <!-- <div class="flex-grow-1">
                                            <h6 class="mb-0" style="font-size: 0.9rem;">{{ Str::limit($similar->title, 40) }}</h6>
                                            <small class="text-muted">{{ $similar->category->nom_categorie ?? '' }}</small>
                                        </div> -->
                                    </div> 
                                </a>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div> <!-- Fermeture de col-md-4 -->
    </div> <!-- Fermeture de row -->
</div> <!-- Fermeture de container -->






<script>
document.addEventListener("DOMContentLoaded", () => {
    const csrfToken = "{{ csrf_token() }}";
    const productId = {{ $product->id }};

    /* ============================================================
       ========== 1. COMMENTAIRE : AJOUT PRINCIPAL ================
       ============================================================ */
    const commentForm = document.getElementById("comment-form");
    if (commentForm) {
        commentForm.addEventListener("submit", async (e) => {
            e.preventDefault();
            const button = commentForm.querySelector("button[type='submit']");
            const original = button.innerHTML;

            button.disabled = true;
            button.innerHTML = loader();

            try {
                const response = await fetch(commentForm.action, {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": csrfToken,
                        "Accept": "application/json",
                    },
                    body: new FormData(commentForm),
                });

                const data = await response.json();

                if (data.success) {
                    const list = document.querySelector(".comments-list");

                    if (list.querySelector(".alert")) {
                        list.innerHTML = data.html;
                    } else {
                        list.insertAdjacentHTML("afterbegin", data.html);
                    }

                    commentForm.reset();
                    updateCommentCount(1);
                    showToast(data.message, "success");
                } else {
                    showToast(data.message, "error");
                }
            } catch (err) {
                showToast("Erreur lors de l'ajout", "error");
            }

            button.disabled = false;
            button.innerHTML = original;
        });
    }
    /* ============================================================
       ========== 2. DÉLÉGATION : CLICS DYNAMIQUES =================
       ============================================================ */
    document.addEventListener("click", async (e) => {
        /* --- TOGGLE REPLY FORM --- */
        const replyBtn = e.target.closest(".reply-btn");
        if (replyBtn) {
            e.preventDefault();
            const id = replyBtn.dataset.reviewId;
            toggleDisplay(`#reply-form-${id}`);
        }

        /* --- CANCEL REPLY --- */
        const cancelReply = e.target.closest(".cancel-reply-btn");
        if (cancelReply) {
            e.preventDefault();
            const id = cancelReply.dataset.reviewId;
            const f = document.getElementById(`reply-form-${id}`);
            f.style.display = "none";
            f.querySelector("textarea").value = "";
        }

        /* --- EDIT BTN --- */
        const editBtn = e.target.closest(".edit-review-btn");
        if (editBtn) {
            e.preventDefault();
            const id = editBtn.dataset.reviewId;
            toggleEdit(id, true);
        }

        /* --- CANCEL EDIT --- */
        const cancelEdit = e.target.closest(".cancel-edit-btn");
        if (cancelEdit) {
            e.preventDefault();
            const id = cancelEdit.dataset.reviewId;
            toggleEdit(id, false);
        }

        /* --- DELETE COMMENT --- */
        
         /* SUPPRESSION (LE PLUS IMPORTANT) */
        const deleteBtn = e.target.closest(".delete-review-btn");
        if (deleteBtn) {
            e.preventDefault();

            if (!confirm("Voulez-vous vraiment supprimer ce commentaire ?")) {
                return;
            }

            const reviewId = deleteBtn.dataset.reviewId;
            const reviewElement = document.getElementById(`review-${reviewId}`) ||
                                  document.getElementById(`reply-${reviewId}`);

            try {
                const response = await fetch(`/reviews/${reviewId}`, {
                    method: "DELETE",
                    headers: {
                        "X-CSRF-TOKEN": csrfToken,
                        "Accept": "application/json",
                        "X-Requested-With": "XMLHttpRequest",
                    },
                });

                const data = await response.json();

                if (data.success) {
                    reviewElement?.remove();
                    const deletedCount = data.total_deleted || 1;
                    updateCommentCount(-deletedCount);
                    showToast("Commentaire supprimé", "success");
                } else {
                    showToast(data.message || "Erreur suppression", "error");
                }
            } catch (err) {
                console.error(err);
                showToast("Erreur réseau", "error");
            }
        }
    });

    /* ============================================================
       ========== 3. DÉLÉGATION : SUBMIT FORM DYNAMIQUES ===========
       ============================================================ */
    document.addEventListener("submit", async (e) => {
        /* --- LIKE / DISLIKE DU PRODUIT --- */
        if (e.target.matches(".like-form") || e.target.matches(".dislike-form")) {
            e.preventDefault();

            const form = e.target;
            const button = form.querySelector("button");
            button.disabled = true;

            try {
                const response = await fetch(form.action, {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": csrfToken,
                        "Accept": "application/json",
                    },
                    body: new FormData(form),
                });

                const data = await response.json();

                if (data.success) {
                    document.querySelector(".like-form i").className =
                        data.liked ? "bi bi-hand-thumbs-up-fill" : "bi bi-hand-thumbs-up";

                    document.querySelector(".dislike-form i").className =
                        data.disliked ? "bi bi-hand-thumbs-down-fill" : "bi bi-hand-thumbs-down";
                }
            } catch {
                showToast("Erreur", "error");
            }

            button.disabled = false;
            return;
        }

// LIKE SUR COMMENTAIRE 
if (e.target.closest(".like-review-btn")) {
    e.preventDefault();
    const btn = e.target.closest(".like-review-btn");
    const id = btn.dataset.reviewId;
    const icon = btn.querySelector("i");
    const count = btn.querySelector("span");

    if (btn.getAttribute("data-loading") === "true") return;
    btn.setAttribute("data-loading", "true");

    fetch(`/reviews/${id}/like`, {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "X-Requested-With": "XMLHttpRequest",
            "Accept": "application/json"
        }
    })
    .then(r => r.ok ? r.json() : Promise.reject(r.status))
    .then(data => {
        if (data.success) {
            icon.classList.toggle("bi-heart", !data.liked);
            icon.classList.toggle("bi-heart-fill", data.liked);
            if (data.liked) icon.classList.add("text-danger");
            else icon.classList.remove("text-danger");
            count.textContent = data.likes_count;
        }
    })
    .catch(() => alert("Erreur like"))
    .finally(() => btn.setAttribute("data-loading", "false"));
}



      
        /* --- SUBMIT REPLY FORM --- */
        if (e.target.matches(".submit-reply-form")) {
            e.preventDefault();
            const form = e.target;
            const id = form.dataset.reviewId;
            const button = form.querySelector("button");
            const original = button.innerHTML;

            button.disabled = true;
            button.innerHTML = loader();

            try {
                const response = await fetch(`/products/${productId}/reviews`, {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": csrfToken,
                        "Accept": "application/json",
                    },
                    body: new FormData(form),
                });

                const data = await response.json();

                if (data.success) {
                    const container = document.querySelector(`#review-${id} .replies`) ||
                        createRepliesContainer(id);

                    container.insertAdjacentHTML("beforeend", data.html);
                    form.closest(".reply-form").style.display = "none";
                    form.reset();
                    updateCommentCount(1);
                    showToast(data.message, "success");
                }
            } catch {
                showToast("Erreur lors de la réponse", "error");
            }

            button.disabled = false;
            button.innerHTML = original;
            return;
        }

        /* --- EDIT FORM --- */
        if (e.target.matches(".edit-review-form")) {
            e.preventDefault();
            const form = e.target;
            const id = form.dataset.reviewId;

            const button = form.querySelector("button");
            const original = button.innerHTML;
            button.disabled = true;
            button.innerHTML = loader();

            const comment = form.querySelector("textarea").value;

            try {
                const response = await fetch(`/reviews/${id}`, {
                    method: "PUT",
                    headers: {
                        "X-CSRF-TOKEN": csrfToken,
                        "Accept": "application/json",
                        "Content-Type": "application/x-www-form-urlencoded",
                    },
                    body: new URLSearchParams({ comment }),
                });

                const data = await response.json();

                if (data.success) {
                    document.getElementById(`review-text-${id}`).textContent = comment;
                    toggleEdit(id, false);
                    showToast(data.message, "success");
                }
            } catch {
                showToast("Erreur lors de la modification", "error");
            }

            button.disabled = false;
            button.innerHTML = original;
            return;
        }
    });

    /* ============================================================
       ========== FONCTIONS UTILES ================================
       ============================================================ */
    function loader() {
        return `<span class="spinner-border spinner-border-sm"></span>`;
    }

    function toggleDisplay(selector) {
        const el = document.querySelector(selector);
        el.style.display = el.style.display === "none" ? "block" : "none";
    }

    function toggleEdit(id, state) {
        document.getElementById(`review-text-${id}`).style.display = state ? "none" : "block";
        document.getElementById(`edit-form-${id}`).style.display = state ? "block" : "none";
    }

    function createRepliesContainer(id) {
        const review = document.querySelector(`#review-${id} .flex-grow-1`);
        const div = document.createElement("div");
        div.className = "replies mt-3 ms-4 ps-3 border-start";
        review.appendChild(div);
        return div;
    }

    function updateCommentCount(change) {
        const el = document.querySelector(".comment-count");
        const n = parseInt(el.textContent) || 0;
        el.textContent = Math.max(0, n + change);
    }

    function showToast(message, type = "info") {
        const alert = document.createElement("div");
        alert.className = `alert alert-${type} position-fixed top-0 end-0 m-3 fade show`;
        alert.style.zIndex = "99999";
        alert.innerHTML = `
            <strong>${message}</strong>
            <button class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(alert);
        setTimeout(() => alert.remove(), 3000);
    }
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
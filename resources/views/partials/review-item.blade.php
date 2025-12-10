@php
    $currentProduct = $product ?? $review->product ?? null;
@endphp

<div class="review-item mb-4 border-bottom pb-3" id="review-{{ $review->id }}" data-review-id="{{ $review->id }}">
    <div class="d-flex gap-2">
        <!-- Avatar utilisateur -->
        <!-- Dans review-item.blade.php et review-reply.blade.php -->
@if($review->user && $review->user->avatar)
    <img src="{{ asset('storage/' . $review->user->avatar) }}" 
         alt="{{ $review->user->name }}" 
         class="rounded-circle" 
         width="50" 
         height="50">
@else
    <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center" 
         style="width: 50px; height: 50px;">
        <i class="bi bi-person text-white fs-5"></i>
    </div>
@endif
        
        <!-- Contenu du commentaire -->
        <div class="flex-grow-1">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <h6 class="mb-0 fw-bold">
                        {{ $review->user ? $review->user->name : 'Utilisateur inconnu' }}
                    </h6>
                    <small class="text-muted">
                        <i class="bi bi-clock"></i> {{ $review->created_at->locale('fr')->diffForHumans() }}
                        @if($review->created_at != $review->updated_at)
                            <span class="ms-2">
                                <i class="bi bi-pencil"></i> Modifié
                            </span>
                        @endif
                    </small>
                </div>
                
                <!-- Actions (modifier/supprimer) -->
                @auth
                    @if(auth()->id() == $review->user_id)
                        <div class="dropdown">
                            <button class="btn btn-link text-dark p-0" type="button" 
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <button class="dropdown-item edit-review-btn" 
                                            data-review-id="{{ $review->id }}">
                                        <i class="bi bi-pencil"></i> Modifier
                                    </button>
                                </li>
                                <li>
                                    <button class="dropdown-item text-danger delete-review-btn" 
                                            data-review-id="{{ $review->id }}">
                                        <i class="bi bi-trash"></i> Supprimer
                                    </button>
                                </li>
                            </ul>
                        </div>
                    @endif
                @endauth
            </div>
            
            <!-- Texte du commentaire -->
            <div class="review-content mb-3">
                <p class="mb-2" id="review-text-{{ $review->id }}">{{ $review->comment }}</p>
                
                <!-- Formulaire d'édition (caché par défaut) -->
                <form class="edit-review-form" id="edit-form-{{ $review->id }}" style="display: none;">
                    @csrf
                    @method('PUT')
                    <div class="mb-2">
                        <textarea name="comment" class="form-control form-control-sm" 
                                  rows="2" required>{{ $review->comment }}</textarea>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-sm btn-outline-secondary me-2 cancel-edit-btn" 
                                data-review-id="{{ $review->id }}">
                            Annuler
                        </button>
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="bi bi-check"></i> Enregistrer
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Actions (répondre, like) -->
            <div class="d-flex align-items-center">
                @auth
                    <button class="btn btn-link text-dark p-0 me-3 reply-btn text-decoration-none" 
                    data-review-id="{{ $review->id }}"
                            >
                        <!-- <i class="bi bi-reply"></i>  -->
                        Répondre
                    </button>
                @endauth
                
                <!-- Like du commentaire -->
                <!-- Remplace TOUT le form par ÇA -->
<!-- Like du commentaire (VERSION FINALE QUI MARCHE) -->
<div class="like-review-btn d-inline" 
     data-review-id="{{ $review->id }}" 
     style="cursor: pointer; user-select: none;">
    <i class="bi {{ $review->is_liked_by_user ? 'bi-heart-fill text-danger' : 'bi-heart' }}"></i>
    <span class="ms-1 small" id="like-count-{{ $review->id }}">
        {{ $review->reviewLikes->count() }}
    </span>
</div>
            </div>
            
            <!-- Formulaire de réponse (caché par défaut) -->
            @auth
                <div class="reply-form mt-3" id="reply-form-{{ $review->id }}" style="display: none;">
                    @if($currentProduct)
                    <form class="submit-reply-form" data-review-id="{{ $review->id }}">
                        @csrf
                        <input type="hidden" name="parent_id" value="{{ $review->id }}">
                        <div class="mb-2">
                            <textarea name="comment" class="form-control form-control-sm" 
                                      rows="2" 
                                      placeholder="Écrivez votre réponse..." 
                                      required></textarea>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="button" 
                                    class="btn btn-sm btn-outline-secondary me-2 cancel-reply-btn" 
                                    data-review-id="{{ $review->id }}">
                                Annuler
                            </button>
                            <button type="submit" class="btn btn-sm btn-primary">
                                <i class="bi bi-send"></i> Envoyer
                            </button>
                        </div>
                    </form>
                    @endif
                </div>
            @endauth
            
            <!-- Réponses (commentaires enfants) -->
            @if($review->replies && $review->replies->count() > 0)
                <div class="replies mt-4 ms-4 ps-3 border-start">
                    @foreach($review->replies as $reply)
                        @include('partials.review-reply', ['reply' => $reply, 'product' => $currentProduct])
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
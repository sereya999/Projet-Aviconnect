@php
    $currentProduct = $product ?? $reply->product ?? null;
@endphp

<div class="review-reply mb-3" id="reply-{{ $reply->id }}" data-review-id="{{ $reply->id }}">
    <div class="d-flex gap-2">
        <!-- Avatar utilisateur -->
       @if($reply->user && $reply->user->avatar)
    <img src="{{ asset('storage/' . $reply->user->avatar) }}" 
         alt="{{ $reply->user->name }}" 
         class="rounded-circle" 
         width="40" 
         height="40">
@else
    <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center" 
         style="width: 40px; height: 40px;">
        <i class="bi bi-person text-white fs-6"></i>
    </div>
@endif
        
        <!-- Contenu de la réponse -->
        <div class="flex-grow-1">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <h6 class="mb-0 fw-bold" style="font-size: 0.95rem;">
                        {{ $reply->user ? $reply->user->name : 'Utilisateur inconnu' }}
                    </h6>
                    <small class="text-muted" style="font-size: 0.8rem;">
                        <i class="bi bi-clock"></i> {{ $reply->created_at->locale('fr')->diffForHumans() }}
                    </small>
                </div>
                
                <!-- Actions (modifier/supprimer) -->
                @auth
                    @if(auth()->id() == $reply->user_id)
                        <div class="dropdown">
                            <button class="btn btn-link text-dark p-0" type="button" 
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <button class="dropdown-item edit-review-btn" 
                                            data-review-id="{{ $reply->id }}">
                                        <i class="bi bi-pencil"></i> Modifier
                                    </button>
                                </li>
                                <li>
                                    <button class="dropdown-item text-danger delete-review-btn" 
                                            data-review-id="{{ $reply->id }}">
                                        <i class="bi bi-trash"></i> Supprimer
                                    </button>
                                </li>
                            </ul>
                        </div>
                    @endif
                @endauth
            </div>
            
            <!-- Texte de la réponse -->
            <div class="review-content mb-2">
                <p class="mb-1" id="review-text-{{ $reply->id }}" style="font-size: 0.9rem;">
                    {{ $reply->comment }}
                </p>
                
                <!-- Formulaire d'édition (caché par défaut) -->
                <form class="edit-review-form" id="edit-form-{{ $reply->id }}" style="display: none;">
                    @csrf
                    @method('PUT')
                    <div class="mb-2">
                        <textarea name="comment" class="form-control form-control-sm" 
                                  rows="1" style="font-size: 0.85rem;" required>{{ $reply->comment }}</textarea>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-sm btn-outline-secondary me-2 cancel-edit-btn" 
                                data-review-id="{{ $reply->id }}" style="font-size: 0.8rem;">
                            Annuler
                        </button>
                        <button type="submit" class="btn btn-sm btn-primary" style="font-size: 0.8rem;">
                            <i class="bi bi-check"></i> Enregistrer
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Like de la réponse -->
            <div class="d-flex align-items-center">
                 @auth
                    <button class="btn btn-link text-dark p-0 me-3 reply-btn text-decoration-none" 
                            data-review-id="{{ $reply->id }}">
                        <!-- <i class="bi bi-reply"></i>  -->
                        Répondre
                    </button>
                @endauth
                 
                 <!-- Like du commentaire -->
               <!-- Remplace TOUT le form par ÇA -->
<!-- Like de la réponse (VERSION FINALE QUI MARCHE) -->
<div class="like-review-btn d-inline" 
     data-review-id="{{ $reply->id }}" 
     style="cursor: pointer; user-select: none;">
    <i class="bi {{ $reply->is_liked_by_user ? 'bi-heart-fill text-danger' : 'bi-heart' }}"></i>
    <span class="ms-1 small" id="like-count-{{ $reply->id }}">
        {{ $reply->reviewLikes->count() }}
    </span>
</div>
            </div>

            
        </div>
    </div>
</div>
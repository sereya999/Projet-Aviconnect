@php
    // Évite la boucle infinie en ne passant pas de variable $product
    // On récupère le produit à partir de la relation du review
    $currentProduct = $review->product ?? $product ?? null;
@endphp

<div class="review-item mb-4 border-bottom pb-3" id="review-{{ $review->id }}">
    <div class="d-flex">
        <!-- Avatar utilisateur -->
        <div class="flex-shrink-0 me-3">
            @if($review->user && $review->user->profile_picture)
                <img src="{{ asset('storage/' . $review->user->profile_picture) }}" 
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
        </div>
        
        <!-- Contenu du commentaire -->
        <div class="flex-grow-1">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <h6 class="mb-0 fw-bold">
                        {{ $review->user ? $review->user->name : 'Utilisateur inconnu' }}
                    </h6>
                    <small class="text-muted">
                        <i class="bi bi-clock"></i> {{ $review->created_at->diffForHumans() }}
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
                            <ul class="dropdown-menu">
                                <li>
                                    <button class="dropdown-item" 
                                            onclick="editReview({{ $review->id }})">
                                        <i class="bi bi-pencil"></i> Modifier
                                    </button>
                                </li>
                                <li>
                                    <form action="{{ route('user.reviews.destroy', $review) }}" 
                                          method="POST" 
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="dropdown-item text-danger" 
                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce commentaire ?')">
                                            <i class="bi bi-trash"></i> Supprimer
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endif
                @endauth
            </div>
            
            <!-- Texte du commentaire -->
            <div class="review-content mb-3">
                <p class="mb-2">{{ $review->comment }}</p>
            </div>
            
            <!-- Actions (répondre, like) -->
            <div class="d-flex align-items-center">
                @auth
                    <button class="btn btn-link text-dark p-0 me-3" 
                            onclick="toggleReplyForm({{ $review->id }})">
                        <i class="bi bi-reply"></i> Répondre
                    </button>
                @endauth
            </div>
            
            <!-- Formulaire de réponse (caché par défaut) -->
            @auth
                <div class="reply-form mt-3" id="reply-form-{{ $review->id }}" style="display: none;">
                    @if($currentProduct)
                    <form action="{{ route('user.reviews.store', $currentProduct) }}" method="POST">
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
                                    class="btn btn-sm btn-outline-secondary me-2" 
                                    onclick="toggleReplyForm({{ $review->id }})">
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
                        @include('partials.review-item', ['review' => $reply, 'product' => $currentProduct])
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
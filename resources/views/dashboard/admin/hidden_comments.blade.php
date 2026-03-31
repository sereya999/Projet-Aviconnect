@extends('layouts.app')

@section('title', 'Commentaires masqués')
@section('page-title', 'Historique des commentaires masqués')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Commentaires masqués ({{ $hiddenReviews->total() }})</h3>
                </div>
                 <div class="card-body p-0">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible m-3">
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible m-3">
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    {{ session('error') }}
                </div>
            @endif
            
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Produit</th>
                                    <th>Auteur</th>
                                    <th>Commentaire</th>
                                    <th>Date masquage</th>
                                    <th>Masqué par</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($hiddenReviews as $review)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.products.reviews', $review->product) }}" style="text-decoration:none; ">
                                                {{ Str::limit($review->product->title, 40) }}
                                            </a>
                                        </td>
                                        <td>
                                            <img src="{{ $review->user->avatar_url ?? asset('images/default-avatar.png') }}"
                                                 class="rounded-circle me-2"
                                                 width="30" height="30">
                                            {{ $review->user->name }}
                                        </td>
                                        <td>{{ Str::limit($review->comment, 80) }}</td>
                                        <td>{{ $review->hidden_at ? \Carbon\Carbon::parse($review->hidden_at)->format('d/m/Y H:i') : 'Inconnue' }}</td>
                                        <td>{{ $review->hiddenBy->name ?? 'Système (bannissement)' }}</td>
                                        <td class="d-flex gap-2">
                                            {{-- <form action="{{ route('admin.reviews.unhide', $review) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success">
                                                    <i class="bi bi-eye"></i> Réactiver
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.reviews.delete', $review) }}" method="POST" class="d-inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer définitivement ?')">
                                                    <i class="bi bi-trash"></i> Supprimer
                                                </button>
                                            </form> --}}
                                            <!-- Réactiver -->
                                            <button type="button"
                                                    class="btn btn-sm btn-success unhide-btn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#reviewActionModal"
                                                    data-action="unhide"
                                                    data-comment="{{ Str::limit($review->comment, 60) }}"
                                                    data-url="{{ route('admin.reviews.unhide', $review) }}">
                                                <i class="bi bi-eye"></i> Réactiver
                                            </button>

                                            <!-- Supprimer -->
                                            <button type="button"
                                                    class="btn btn-sm btn-danger delete-btn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#reviewActionModal"
                                                    data-action="delete"
                                                    data-comment="{{ Str::limit($review->comment, 60) }}"
                                                    data-url="{{ route('admin.reviews.delete', $review) }}">
                                                <i class="bi bi-trash"></i> Supprimer
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <p class="text-muted">Aucun commentaire masqué pour le moment.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
               <!-- Pagination corrigée -->
@if($hiddenReviews->hasPages())
    <div class="card-footer clearfix">
        <ul class="pagination pagination-sm m-0 float-end">
            {{-- Previous Page Link --}}
            @if ($hiddenReviews->onFirstPage())
                <li class="page-item disabled"><span class="page-link">&laquo;</span></li>
            @else
                <li class="page-item"><a class="page-link" href="{{ $hiddenReviews->previousPageUrl() }}" rel="prev">&laquo;</a></li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($hiddenReviews->getUrlRange(1, $hiddenReviews->lastPage()) as $page => $url)
                @if ($page == $hiddenReviews->currentPage())
                    <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($hiddenReviews->hasMorePages())
                <li class="page-item"><a class="page-link" href="{{ $hiddenReviews->nextPageUrl() }}" rel="next">&raquo;</a></li>
            @else
                <li class="page-item disabled"><span class="page-link">&raquo;</span></li>
            @endif
        </ul>
    </div>
@endif
            </div>
        </div>
    </div>
</div>

<!-- MODAL UNIQUE POUR LES DEUX ACTIONS -->
<div class="modal fade" id="reviewActionModal" tabindex="-1" aria-labelledby="reviewActionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" id="modal-header">
                <h5 class="modal-title" id="reviewActionModalLabel"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body py-4">
                <p class="fs-5 mb-3" id="action-title"></p>
                <div class="alert alert-secondary small mb-3">
                    <strong>Commentaire concerné :</strong><br>
                    <em id="comment-preview"></em>
                </div>
                
                <div class="alert small mb-0" id="warning-message">
                    <!-- Contenu dynamique -->
                </div>
            </div>
            
            <div class="modal-footer justify-content-center gap-3">
                <button type="button" class="btn btn-outline-secondary px-5" data-bs-dismiss="modal">
                    Annuler
                </button>
                
                <form id="action-form" method="POST" class="d-inline">
                    @csrf
                    <!-- _method DELETE sera ajouté dynamiquement si besoin -->
                    <button type="submit" class="btn px-5" id="confirm-btn">
                        Confirmer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('reviewActionModal');
    const form = document.getElementById('action-form');
    const titleEl = document.getElementById('reviewActionModalLabel');
    const actionTitleEl = document.getElementById('action-title');
    const commentPreview = document.getElementById('comment-preview');
    const warningEl = document.getElementById('warning-message');
    const confirmBtn = document.getElementById('confirm-btn');
    const header = document.getElementById('modal-header');

    document.querySelectorAll('.unhide-btn, .delete-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const action = this.dataset.action;
            const comment = this.dataset.comment;
            const url = this.dataset.url;

            // Aperçu du commentaire
            commentPreview.textContent = comment;

            // Configuration selon l'action
            if (action === 'delete') {
                titleEl.textContent = 'Supprimer définitivement';
                actionTitleEl.textContent = 'Voulez-vous vraiment supprimer ce commentaire ?';
                header.className = 'modal-header bg-danger text-white';
                confirmBtn.className = 'btn btn-danger px-5';
                confirmBtn.innerHTML = '<i class="bi bi-trash me-1"></i> Supprimer';
                
                warningEl.className = 'alert alert-danger small mb-0';
                warningEl.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i>' +
                    'Cette action est irréversible.<br>' +
                    'Le commentaire sera supprimé de la base de données.';
                
                // Ajout _method DELETE
                if (!form.querySelector('input[name="_method"]')) {
                    const method = document.createElement('input');
                    method.type = 'hidden';
                    method.name = '_method';
                    method.value = 'DELETE';
                    form.appendChild(method);
                }
            } else { // unhide / réactiver
                titleEl.textContent = 'Réactiver le commentaire';
                actionTitleEl.textContent = 'Voulez-vous réafficher ce commentaire ?';
                header.className = 'modal-header bg-success text-white';
                confirmBtn.className = 'btn btn-success px-5';
                confirmBtn.innerHTML = '<i class="bi bi-eye me-1"></i> Réactiver';
                
                warningEl.className = 'alert alert-success small mb-0';
                warningEl.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>' +
                    'Le commentaire redeviendra visible publiquement.';
                
                // Suppression du _method si présent
                const methodInput = form.querySelector('input[name="_method"]');
                if (methodInput) methodInput.remove();
            }

            form.action = url;
        });
    });
});
</script>
@endsection
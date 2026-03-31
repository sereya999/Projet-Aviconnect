@extends('layouts.app')
@section('title', 'Signalements de ' . $user->name)
@section('page-title', 'Signalements de ' . $user->name)

@section('content')
<div class="container-fluid">
    <!-- Carte utilisateur -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <img src="{{ $user->avatar_url ?? asset('images/default-avatar.png') }}"
                         class="rounded-circle me-3" width="60" height="60">
                    <div>
                        <h4 class="mb-1">{{ $user->name }}</h4>
                        <p class="text-muted mb-0">{{ $user->email }}</p>
                        @if($user->is_banned)
                            <span class="badge bg-dark mt-2">Utilisateur banni</span>
                        @endif
                    </div>
                </div>
                <div class="text-end">
                    <h5 class="text-danger">{{ $totalReports }} signalement(s) </h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des signalements -->
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h5>Détail des signalements</h5>
            <a href="{{ route('admin.comment_reports.index', $user) }}" class="btn btn-sm btn-secondary">
                ← Retour
            </a>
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
            <table class="table table-sm table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Produit</th>
                        <th>Commentaire</th>
                        <th>Signalé par</th>
                        <th>Motif</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $report)
                    
                        <td>{{ $report->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('user.show', $report->review->product) }}" target="_blank" style="text-decoration: none;">
                                {{ Str::limit($report->review->product->title, 30) }}
                            </a>
                        </td>
                        <td>{{ Str::limit($report->review->comment, 60) }}</td>
                        <td>{{ $report->reporter->name }}</td>
                        <td>
                            <span class="badge bg-warning text-dark">
                                {{ [
                                    'spam' => 'Spam',
                                    'harassment' => 'Harcèlement',
                                    'inappropriate' => 'Inapproprié',
                                    'other' => 'Autre'
                                ][$report->reason] ?? 'Inconnu' }}
                            </span>
                        </td>
                    <td>
                            <div class="btn-group gap-2" role="group">
                                <!-- Masquer -->
                                {{-- <form action="{{ route('admin.reviews.hide', $report->review) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-warning"
                                            onclick="return confirm('Masquer ce commentaire ?')">
                                        <i class="bi bi-eye-slash"></i>
                                    </button>
                                </form>

                                <!-- Supprimer -->
                                <form action="{{ route('admin.reviews.delete', $report->review) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Supprimer définitivement ?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form> --}}

                            <!-- Masquer -->
                                <button type="button"
                                        class="btn btn-sm btn-warning hide-btn"
                                        data-bs-toggle="modal"
                                        data-bs-target="#actionModal"
                                        data-action="hide"
                                        data-title="Masquer le commentaire"
                                        data-message="Voulez-vous vraiment masquer ce commentaire ?"
                                        data-url="{{ route('admin.reviews.hide', $report->review) }}">
                                    <i class="bi bi-eye-slash"></i>
                                </button>

                                <!-- Supprimer -->
                                <button type="button"
                                        class="btn btn-sm btn-danger delete-btn"
                                        data-bs-toggle="modal"
                                        data-bs-target="#actionModal"
                                        data-action="delete"
                                        data-title="Supprimer définitivement"
                                        data-message="Cette action est irréversible. Le commentaire sera supprimé de façon permanente."
                                        data-url="{{ route('admin.reviews.delete', $report->review) }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Aucun signalement en attente.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination corrigée -->
@if($reports->hasPages())
    <div class="card-footer clearfix">
        <ul class="pagination pagination-sm m-0 float-end">
            {{-- Previous Page Link --}}
            @if ($reports->onFirstPage())
                <li class="page-item disabled"><span class="page-link">&laquo;</span></li>
            @else
                <li class="page-item"><a class="page-link" href="{{ $reports->previousPageUrl() }}" rel="prev">&laquo;</a></li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($reports->getUrlRange(1, $reports->lastPage()) as $page => $url)
                @if ($page == $reports->currentPage())
                    <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($reports->hasMorePages())
                <li class="page-item"><a class="page-link" href="{{ $reports->nextPageUrl() }}" rel="next">&raquo;</a></li>
            @else
                <li class="page-item disabled"><span class="page-link">&raquo;</span></li>
            @endif
        </ul>
    </div>
@endif
    </div>
</div>

<!-- MODAL UNIQUE POUR LES DEUX ACTIONS -->
<div class="modal fade" id="actionModal" tabindex="-1" aria-labelledby="actionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" id="modal-header">
                <h5 class="modal-title" id="actionModalLabel"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body text-center py-4">
                <p class="fs-5 mb-3" id="action-message"></p>
                {{-- <small class="text-muted">
                    Cette action concerne uniquement le commentaire signalé.
                </small> --}}
            </div>
            
            <div class="modal-footer justify-content-center gap-3">
                <button type="button" class="btn btn-outline-secondary px-5" data-bs-dismiss="modal">
                    Annuler
                </button>
                
                <form id="action-form" method="POST" class="d-inline">
                    @csrf
                    <!-- Le @method('DELETE') sera ajouté dynamiquement pour la suppression -->
                    <button type="submit" class="btn px-5" id="action-submit-btn">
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
    const modal = document.getElementById('actionModal');
    const form = document.getElementById('action-form');
    const titleEl = document.getElementById('actionModalLabel');
    const messageEl = document.getElementById('action-message');
    const submitBtn = document.getElementById('action-submit-btn');
    const header = document.getElementById('modal-header');

    // Pour tous les boutons d'action
    document.querySelectorAll('.hide-btn, .delete-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const action = this.dataset.action;
            const title = this.dataset.title;
            const message = this.dataset.message;
            const url = this.dataset.url;

            // Mise à jour du contenu du modal
            titleEl.textContent = title;
            messageEl.textContent = message;
            form.action = url;

            // Style selon l'action
            if (action === 'delete') {
                header.className = 'modal-header bg-danger text-white';
                submitBtn.className = 'btn btn-danger px-5';
                submitBtn.innerHTML = '<i class="bi bi-trash me-1"></i> Supprimer';
                // Ajout de @method('DELETE') pour la suppression
                if (!form.querySelector('input[name="_method"]')) {
                    const methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'DELETE';
                    form.appendChild(methodInput);
                }
            } else { // hide
                header.className = 'modal-header bg-warning text-dark';
                submitBtn.className = 'btn btn-warning px-5';
                submitBtn.innerHTML = '<i class="bi bi-eye-slash me-1"></i> Masquer';
                // Suppression du _method si présent
                const methodInput = form.querySelector('input[name="_method"]');
                if (methodInput) methodInput.remove();
            }
        });
    });
});
</script>
@endsection
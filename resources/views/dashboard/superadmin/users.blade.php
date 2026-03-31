@extends('layouts.app')

@section('title', 'Liste des utilisateurs')
@section('page-title', 'Gestion des utilisateurs')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Liste des utilisateurs</h3>
            <span class="text-muted">{{ $users->total() }} utilisateur(s)</span>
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

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Utilisateur</th>
                            <th>Email</th>
                            <th>Rôle</th>
                            <th>Inscrit le</th>
                            <th>Signalements</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $user->avatar_url ?? asset('images/default-avatar.png') }}"
                                             class="rounded-circle me-2" width="35" height="35">
                                        <strong>{{ $user->name }}</strong>
                                    </div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge 
                                        {{ $user->role === 'super_admin' ? 'bg-info' : 
                                           ($user->role === 'admin' ? 'bg-primary' : 'bg-secondary') }}">
                                        {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                                    </span>
                                </td>
                                <td>{{ $user->created_at->format('d/m/Y') }}</td>
                                <td>
                                    @if($user->pending_comment_reports_count > 0)
                                        <a href="{{ route('admin.comment_reports.user', $user) }}"
                                           class="badge bg-danger text-decoration-none">
                                            {{ $user->pending_comment_reports_count }}
                                        </a>
                                    @else
                                        <span class="text-muted">0</span>
                                    @endif
                                </td>
                                <td>
                                    @if($user->is_banned)
                                        <span class="badge bg-dark">Désactivé</span>
                                    @else
                                        <span class="badge bg-success">Actif</span>
                                    @endif
                                </td>

<td>
    <div class="btn-group gap-2" role="group">
        <!-- Voir les signalements -->
        <a href="{{ route('admin.comment_reports.user', $user) }}"
           class="btn btn-sm btn-outline-primary"
           title="Voir les signalements">
            <i class="bi bi-flag"></i>
        </a>

        {{-- <!-- Bannir -->
        @if(!$user->is_banned && $user->role !== 'super_admin')
            <form action="{{ route('admin.users.destroy', $user) }}"
                  method="POST"
                  class="d-inline"
                  onsubmit="return confirm('Désactiver définitivement {{ $user->name }} ?\nSes commentaires signalés seront masqués automatiquement.')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="btn btn-sm btn-danger"
                        title="Désactiver l'utilisateur">
                    <i class="bi bi-ban"></i> Désactiver
                </button>
            </form>
        @endif

        <!-- Réactiver -->
        @if($user->is_banned && $user->role !== 'super_admin')
            <form action="{{ route('admin.users.unban', $user) }}"
                  method="POST"
                  class="d-inline">
                @csrf
                <button type="submit"
                        class="btn btn-sm btn-success"
                        title="Réactiver l'utilisateur"
                        onclick="return confirm('Réactiver {{ $user->name }} ?')">
                    <i class="bi bi-check-circle"></i> Réactiver
                </button>
            </form>
        @endif --}}
        <!-- Désactiver / Bannir -->
                                        @if(!$user->is_banned && $user->role !== 'super_admin')
                                            <button type="button"
                                                    class="btn btn-sm btn-danger ban-user-btn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#userActionModal"
                                                    data-action="ban"
                                                    data-name="{{ addslashes($user->name) }}"
                                                    data-url="{{ route('admin.users.destroy', $user) }}">
                                                <i class="bi bi-ban"></i> Désactiver
                                            </button>
                                        @endif
                                        <!-- Réactiver -->
                                        @if($user->is_banned && $user->role !== 'super_admin')
                                            <button type="button"
                                                    class="btn btn-sm btn-success unban-user-btn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#userActionModal"
                                                    data-action="unban"
                                                    data-name="{{ addslashes($user->name) }}"
                                                    data-url="{{ route('admin.users.unban', $user) }}">
                                                <i class="bi bi-check-circle"></i> Réactiver
                                            </button>
                                        @endif
    </div>
</td>
                               

                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-people fs-1"></i>
                                    <p class="mt-3">Aucun utilisateur trouvé</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

<!-- OU si tu veux une pagination personnalisée comme avant : -->
@if($users->hasPages())
    <div class="card-footer clearfix">
        <ul class="pagination pagination-sm m-0 float-end">
            {{-- Previous Page Link --}}
            @if ($users->onFirstPage())
                <li class="page-item disabled"><span class="page-link">&laquo;</span></li>
            @else
                <li class="page-item"><a class="page-link" href="{{ $users->previousPageUrl() }}" rel="prev">&laquo;</a></li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                @if ($page == $users->currentPage())
                    <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($users->hasMorePages())
                <li class="page-item"><a class="page-link" href="{{ $users->nextPageUrl() }}" rel="next">&raquo;</a></li>
            @else
                <li class="page-item disabled"><span class="page-link">&raquo;</span></li>
            @endif
        </ul>
    </div>
@endif
    </div>
</div>


<!-- Modal commun pour Désactiver / Réactiver -->
<div class="modal fade" id="userActionModal" tabindex="-1" aria-labelledby="userActionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" id="modal-header">
                <h5 class="modal-title" id="userActionModalLabel"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body text-center py-4">
                <p class="fs-5 mb-2">Action pour :</p>
                <p class="fw-bold mb-4" id="user-name"></p>
                
                <div class="alert small mb-0" id="action-warning"></div>
            </div>
            
            <div class="modal-footer justify-content-center gap-3">
                <button type="button" class="btn btn-outline-secondary px-5" data-bs-dismiss="modal">
                    Annuler
                </button>
                
                <form id="user-action-form" method="POST" class="d-inline">
                    @csrf
                    <!-- _method sera ajouté dynamiquement si besoin -->
                    <button type="submit" class="btn px-5" id="confirm-action-btn">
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
    const form = document.getElementById('user-action-form');
    const title = document.getElementById('userActionModalLabel');
    const nameDisplay = document.getElementById('user-name');
    const warningBox = document.getElementById('action-warning');
    const confirmBtn = document.getElementById('confirm-action-btn');
    const header = document.getElementById('modal-header');

    document.querySelectorAll('.ban-user-btn, .unban-user-btn').forEach(button => {
        button.addEventListener('click', function () {
            const action = this.dataset.action;
            const name = this.dataset.name;
            const url = this.dataset.url;

            nameDisplay.textContent = name;
            form.action = url;

            if (action === 'ban') {
                title.textContent = 'Désactiver l\'utilisateur';
                header.className = 'modal-header bg-danger text-white';
                confirmBtn.className = 'btn btn-danger px-5';
                confirmBtn.innerHTML = '<i class="bi bi-ban me-1"></i> Désactiver';
                
                warningBox.className = 'alert alert-danger small mb-0';
                warningBox.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i>' +
                    'Cette action est irréversible.<br>' +
                    'Les commentaires signalés seront masqués automatiquement.';
                
                // Ajout du _method DELETE
                if (!form.querySelector('input[name="_method"]')) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = '_method';
                    input.value = 'DELETE';
                    form.appendChild(input);
                }
            } else { // unban
                title.textContent = 'Réactiver l\'utilisateur';
                header.className = 'modal-header bg-success text-white';
                confirmBtn.className = 'btn btn-success px-5';
                confirmBtn.innerHTML = '<i class="bi bi-check-circle me-1"></i> Réactiver';
                
                warningBox.className = 'alert alert-success small mb-0';
                warningBox.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>' +
                    'L\'utilisateur pourra à nouveau interagir.';
                
                // Suppression du _method si présent
                const methodInput = form.querySelector('input[name="_method"]');
                if (methodInput) methodInput.remove();
            }
        });
    });
});
</script>
@endsection
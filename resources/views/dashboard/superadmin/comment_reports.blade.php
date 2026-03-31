@extends('layouts.app')
@section('title', 'Signalements de commentaires')
@section('page-title', 'Modération des signalements')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">Utilisateurs signalés</h3>
            <span class="badge bg-danger ms-2">{{ $usersWithReports->total() }} utilisateur(s)</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Utilisateur</th>
                            <th>Email</th>
                            <th>Signalements en attente</th>
                            <th>Dernier signalement</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($usersWithReports as $user)
                        <tr>
                            <td>
                                <strong>{{ $user->name }}</strong>
                                @if($user->is_banned)
                                    <span class="badge bg-dark ms-2">Banni</span>
                                @endif
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge bg-danger">{{ $user->pending_comment_reports_count }}</span>
                            </td>
                            <td>
                                {{ $user->commentReports()->latest()->first()?->created_at->locale('fr')->diffForHumans() ?? 'N/A' }}
                            </td>
                            <td>
                                <div class="btn-group gap-2" role="group">
                                    <a href="{{ route('admin.comment_reports.user', $user) }}" class="btn btn-sm btn-primary">
                                        Détails
                                    </a>

                                    @if(!$user->is_banned && $user->role !== 'super_admin')
                                        {{-- <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Bannir définitivement {{ $user->name }} ?')">
                                                Bannir
                                            </button>
                                        </form> --}}
                                        <!-- Bouton qui ouvre le modal au lieu du form direct -->
                                        <button type="button"
                                                class="btn btn-sm btn-danger ban-btn"
                                                data-bs-toggle="modal"
                                                data-bs-target="#banModal"
                                                data-name="{{ $user->name }}"
                                                data-id="{{ $user->id }}"
                                                data-url="{{ route('admin.users.destroy', $user) }}">
                                            Bannir
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Aucun signalement en attente.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination corrigée : utilise $usersWithReports -->
        @if($usersWithReports->hasPages())
            <div class="card-footer clearfix">
                <ul class="pagination pagination-sm m-0 float-end">
                    {{-- Previous Page Link --}}
                    @if ($usersWithReports->onFirstPage())
                        <li class="page-item disabled"><span class="page-link">&laquo;</span></li>
                    @else
                        <li class="page-item"><a class="page-link" href="{{ $usersWithReports->previousPageUrl() }}" rel="prev">&laquo;</a></li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($usersWithReports->getUrlRange(1, $usersWithReports->lastPage()) as $page => $url)
                        @if ($page == $usersWithReports->currentPage())
                            <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($usersWithReports->hasMorePages())
                        <li class="page-item"><a class="page-link" href="{{ $usersWithReports->nextPageUrl() }}" rel="next">&raquo;</a></li>
                    @else
                        <li class="page-item disabled"><span class="page-link">&raquo;</span></li>
                    @endif
                </ul>
            </div>
        @endif
    </div>
</div>

<!-- MODAL DE CONFIRMATION DE BAN -->
<div class="modal fade" id="banModal" tabindex="-1" aria-labelledby="banModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="banModalLabel">
                    <i class="bi bi-shield-exclamation me-2"></i>
                    Bannir un utilisateur
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body text-center py-4">
                <p class="fs-5 mb-2">Voulez-vous vraiment bannir :</p>
                <p class="fw-bold text-danger mb-4" id="user-name-to-ban"></p>
                
                {{-- <div class="alert alert-warning small mb-0">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    Cette action est <strong>irréversible</strong>.<br>
                    L'utilisateur ne pourra plus se connecter ni poster de contenu.
                </div> --}}
            </div>
            
            <div class="modal-footer justify-content-center gap-3">
                <button type="button" class="btn btn-outline-secondary px-5" data-bs-dismiss="modal">
                    Annuler
                </button>
                
                <form id="ban-form" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger px-5">
                        <i class="bi bi-ban me-1"></i> Bannir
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
    const banForm = document.getElementById('ban-form');
    const nameDisplay = document.getElementById('user-name-to-ban');

    document.querySelectorAll('.ban-btn').forEach(button => {
        button.addEventListener('click', function () {
            const name = this.getAttribute('data-name');
            const url = this.getAttribute('data-url');

            nameDisplay.textContent = name;
            banForm.action = url;
        });
    });
});
</script>
@endsection
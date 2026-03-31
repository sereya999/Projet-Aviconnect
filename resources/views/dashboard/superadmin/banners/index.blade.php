@extends('layouts.app')

@section('title', 'Gestion des Bannières')
@section('page-title', 'Gestion des Bannières')

@section('content')
<div class="container-fluid">
    <div class="col-md-12">
        <div class="card mb-4">

            <!-- HEADER -->
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title mb-0">Liste des Bannières</h3>

                <div class="ms-auto">
                    <a href="{{ route('superadmin.banners.create') }}" 
                       class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle"></i> Ajouter
                    </a>
                </div>
            </div>

            <!-- BODY -->
            <div class="card-body p-0">

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible m-3">
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr>
                                <th style="width:10%">Image</th>
                                <th style="width:20%">Titre</th>
                                <th style="width:25%">Lien</th>
                                <th style="width:10%">Statut</th>
                                <th style="width:10%">Ordre</th>
                                <th style="width:15%">Date</th>
                                <th style="width:10%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>

                        @forelse($banners as $banner)
                            <tr>

                                <!-- IMAGE -->
                                <td>
                                    <img src="{{ asset($banner->image_path) }}"
                                         class="rounded"
                                         style="width:60px;height:60px;object-fit:cover;">
                                </td>

                                <!-- TITRE -->
                                <td>
                                    <div class="text-truncate" style="max-width:150px;">
                                        {{ $banner->title ?? '—' }}
                                    </div>
                                </td>

                                <!-- LIEN -->
                                <td>
                                    @if($banner->link)
                                        <a href="{{ $banner->link }}" 
                                           target="_blank"
                                           class="text-primary text-truncate d-inline-block"
                                           style="max-width:200px;">
                                            {{ $banner->link }}
                                        </a>
                                    @else
                                        <span class="text-muted">Aucun lien</span>
                                    @endif
                                </td>

                                <!-- STATUT -->
                                <td>
                                    @if($banner->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>

                                <!-- ORDRE -->
                                <td>
                                    <span class="badge bg-info">
                                        {{ $banner->order }}
                                    </span>
                                </td>

                                <!-- DATE -->
                                <td>
                                    <small>{{ $banner->created_at->format('d/m/Y') }}</small><br>
                                    <small class="text-muted">{{ $banner->created_at->format('H:i') }}</small>
                                </td>

                                <!-- ACTIONS -->
                                <td>
                                    <div class="d-flex gap-1">

                                        <a href="{{ route('superadmin.banners.edit', $banner) }}"
                                           class="btn btn-sm btn-warning"
                                           title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <button type="button"
                                                class="btn btn-sm btn-danger delete-btn"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteModal"
                                                data-name="{{ $banner->title ?? 'Bannière #' . $banner->id }}"
                                                data-url="{{ route('superadmin.banners.destroy', $banner) }}">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="bi bi-image fs-1 text-muted"></i>
                                    <p class="text-muted mt-2">Aucune bannière</p>
                                    <a href="{{ route('superadmin.banners.create') }}" 
                                       class="btn btn-primary btn-sm mt-2">
                                        <i class="bi bi-plus-circle"></i> Ajouter une bannière
                                    </a>
                                </td>
                            </tr>
                        @endforelse

                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- MODAL SUPPRESSION -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Confirmer la suppression
                </h5>
                <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center py-4">
                <p class="fs-5 mb-1">
                    Voulez-vous supprimer :
                </p>
                <p class="fw-bold text-danger" id="item-name-to-delete"></p>
            </div>

            <div class="modal-footer justify-content-center gap-3">
                <button type="button" class="btn btn-outline-secondary px-4"
                        data-bs-dismiss="modal">
                    Annuler
                </button>

                <form id="delete-form" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="bi bi-trash me-1"></i> Supprimer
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
    const deleteForm = document.getElementById('delete-form');
    const nameDisplay = document.getElementById('item-name-to-delete');

    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function () {
            nameDisplay.textContent = this.dataset.name;
            deleteForm.action = this.dataset.url;
        });
    });
});
</script>
@endsection

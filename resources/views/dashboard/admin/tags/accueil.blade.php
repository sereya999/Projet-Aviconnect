@extends('layouts.app')

@section('title', 'Gestion des Tags')
@section('page-title', 'Gestion des Tags')

@section('content')
<div class="container-fluid">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Liste des Tags</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.tags.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle"></i> Ajouter un tag
                    </a>
                </div>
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
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                {{-- <th>#</th> --}}
                                <th>Nom-Tag</th>
                                <th>Nombre-Produits</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tags as $tag)
                            <tr class="align-middle">
                                {{-- <td>{{ $tag->id_tag }}</td> --}}
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-secondary me-2">
                                            <i class="bi bi-tag"></i>
                                        </span>
                                        {{ $tag->nom_tag }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ $tag->products->count() }} produit(s)
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.tags.edit', $tag) }}" 
                                           class="btn btn-sm btn-warning" title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        {{-- <form action="{{ route('admin.tags.destroy', $tag) }}" 
                                              method="POST" 
                                              class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce tag ?')"
                                                    title="Supprimer">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form> --}}
                                        <!-- Bouton qui ouvre le modal -->
                                        <button type="button" 
                                                class="btn btn-sm btn-danger delete-btn"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteModal"
                                                data-id="{{ $tag->id_tag }}"
                                                data-name="{{ $tag->nom_tag }}"
                                                data-url="{{ route('admin.tags.destroy', $tag) }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                            
                            @if($tags->isEmpty())
                            <tr>
                                <td colspan="4" class="text-center py-4">
                                    <i class="bi bi-tags fs-1 text-muted"></i>
                                    <p class="text-muted mt-2">Aucun tag trouvé</p>
                                    <a href="{{ route('admin.tags.create') }}" class="btn btn-primary btn-sm mt-2">
                                        <i class="bi bi-plus-circle"></i> Ajouter un tag
                                    </a>
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
            
            @if($tags->hasPages())
            <div class="card-footer clearfix">
                <ul class="pagination pagination-sm m-0 float-end">
                    {{-- Previous Page Link --}}
                    @if ($tags->onFirstPage())
                        <li class="page-item disabled"><span class="page-link">&laquo;</span></li>
                    @else
                        <li class="page-item"><a class="page-link" href="{{ $tags->previousPageUrl() }}" rel="prev">&laquo;</a></li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($tags->getUrlRange(1, $tags->lastPage()) as $page => $url)
                        @if ($page == $tags->currentPage())
                            <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($tags->hasMorePages())
                        <li class="page-item"><a class="page-link" href="{{ $tags->nextPageUrl() }}" rel="next">&raquo;</a></li>
                    @else
                        <li class="page-item disabled"><span class="page-link">&raquo;</span></li>
                    @endif
                </ul>
            </div>
            @endif
        </div>
    </div>
</div>

  <!-- MODAL DE CONFIRMATION DE SUPPRESSION -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Confirmer la suppression
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body text-center py-4">
                <p class="fs-5 mb-1">Voulez-vous vraiment supprimer le tag :</p>
                <p class="fw-bold text-danger mb-4" id="tag-name-to-delete"></p>
                
                {{-- <small class="text-muted">
                    Cette action est irréversible. Les produits associés perdront ce tag.
                </small> --}}
            </div>
            
            <div class="modal-footer justify-content-center gap-3">
                <button type="button" class="btn btn-outline-secondary px-5" data-bs-dismiss="modal">
                    Annuler
                </button>
                
                <form id="delete-form" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger px-5">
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
    const deleteModal = document.getElementById('deleteModal');
    const deleteForm = document.getElementById('delete-form');
    const tagNameSpan = document.getElementById('tag-name-to-delete');

    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function () {
            const name = this.getAttribute('data-name');
            const url = this.getAttribute('data-url');

            // Mise à jour du nom affiché dans le modal
            tagNameSpan.textContent = name;

            // Mise à jour de l'action du formulaire
            deleteForm.action = url;
        });
    });
});
</script>
@endsection
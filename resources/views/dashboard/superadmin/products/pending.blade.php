@extends('layouts.app')

@section('title', 'Gestion des Produits')
@section('page-title', 'Gestion des Produits')

@section('content')
<div class="container-fluid">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Produits en attente de validation</h3>
                <div class="card-tools">
                   <span class="badge bg-warning fs-6 px-3 py-2">
            {{ $products->total() }} en attente
        </span>

                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body p-0">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible m-3">
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Table responsive avec défilement horizontal -->
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th style="width: 5%">#</th>
                                <th style="width: 8%">Image</th>
                                <th style="width: 12%">Titre</th>
                                <th style="width: 18%">Description</th>
                                <th style="width: 10%">Catégorie</th>
                                <th style="width: 15%">Tags</th>
                                <th style="width: 8%">Utilité</th>
                                <th style="width: 12%">Date ajout</th>
                                <th style="width: 7%">Médias</th>
                                <th style="width: 10%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                            <tr class="align-middle">
                                <td>{{ $product->id }}</td>
                                <td>
                                    @if($product->media->count() > 0)
                                        @if(in_array($product->media[0]->file_type, ['image/jpeg', 'image/png', 'image/gif']))
                                            <img src="{{ asset($product->media[0]->file_path) }}" 
                                                 alt="{{ $product->title }}" 
                                                 class="rounded"
                                                 style="width: 50px; height: 50px; object-fit: cover;">
                                        @elseif($product->media[0]->file_type == 'video/mp4')
                                            <div class="bg-dark rounded d-flex align-items-center justify-content-center"
                                                 style="width: 50px; height: 50px;">
                                                <i class="bi bi-play-circle-fill text-white fs-6"></i>
                                            </div>
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                 style="width: 50px; height: 50px;">
                                                <i class="bi bi-file-earmark text-secondary fs-6"></i>
                                            </div>
                                        @endif
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                             style="width: 50px; height: 50px;">
                                            <i class="bi bi-image text-secondary fs-6"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 120px;">
                                        {{ $product->title }}
                                    </div>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 200px;" 
                                         title="{{ $product->description }}">
                                        {!! Str::limit(strip_tags($product->description, '<b><i><u><em><strong><h1><h2>'), 100) !!}
                                    </div>
                                </td>
                                <td>
                                    @if($product->category)
                                        <span class="badge text-bg-info">{{ $product->category->nom_categorie }}</span>
                                    @else
                                        <small class="text-muted">Aucune</small>
                                    @endif
                                </td>
                                <td>
                                    @if($product->tags->count() > 0)
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach($product->tags->take(2) as $tag)
                                                <span class="badge text-bg-secondary">{{ $tag->nom_tag }}</span>
                                            @endforeach
                                            @if($product->tags->count() > 2)
                                                <span class="badge text-bg-light" title="+{{ $product->tags->count() - 2 }} autres">
                                                    +{{ $product->tags->count() - 2 }}
                                                </span>
                                            @endif
                                        </div>
                                    @else
                                        <small class="text-muted">Aucun</small>
                                    @endif
                                </td>
                                <td>
                                    @if($product->is_useful)
                                        <span class="badge text-bg-success">Utile</span>
                                    @else
                                        <span class="badge text-bg-secondary">Non utile</span>
                                    @endif
                                </td>
                                <td>
                                    <small>{{ $product->date_ajout->format('d/m/Y') }}</small>
                                    <br>
                                    <small class="text-muted">{{ $product->date_ajout->format('H:i') }}</small>
                                </td>
                                <td class="text-center">
                                    <span class="badge text-bg-info">{{ $product->media->count() }}</span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <!-- Bouton Visualiser (nouveau) -->
        <a href="{{ route('admin.products.reviews', $product) }}" 
           class="btn btn-sm btn-info" 
           title="Voir les avis utilisateurs"
           > <!-- optionnel : ouvre dans un nouvel onglet -->
            <i class="bi bi-eye"></i>
        </a>

        <form action="{{ route('superadmin.products.approve', $product) }}" method="POST" class="d-inline">
                @csrf
                {{-- <button type="submit" class="btn btn-sm btn-success">Approuver</button> --}}
                 <button class="btn btn-sm btn-success"
                         onclick="return confirm('Approuvez-vous ce produit ?')">
                                <i class="bi bi-check-lg"></i>
                            </button>
            </form>

            <form action="{{ route('superadmin.products.reject', $product) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger"
                        onclick="return confirm('Refuser ce produit ?')">
                    <i class="bi bi-x-lg"></i></button>
            </form>
                                      
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                            
                            @if($products->isEmpty())
                            <tr>
                                <td colspan="10" class="text-center py-4">
                                    <i class="bi bi-inbox fs-1 text-muted"></i>
                                    <p class="text-muted mt-2">Aucun produit trouvé</p>
                                    {{-- <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm mt-2">
                                        <i class="bi bi-plus-circle"></i> Ajouter un produit
                                    </a> --}}
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <!-- /.table-responsive -->
            </div>
            <!-- /.card-body -->
            
            @if($products->hasPages())
            <div class="card-footer clearfix">
                <ul class="pagination pagination-sm m-0 float-end">
                    {{-- Previous Page Link --}}
                    @if ($products->onFirstPage())
                        <li class="page-item disabled"><span class="page-link">&laquo;</span></li>
                    @else
                        <li class="page-item"><a class="page-link" href="{{ $products->previousPageUrl() }}" rel="prev">&laquo;</a></li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                        @if ($page == $products->currentPage())
                            <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($products->hasMorePages())
                        <li class="page-item"><a class="page-link" href="{{ $products->nextPageUrl() }}" rel="next">&raquo;</a></li>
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
                <p class="fs-5 mb-1">Voulez-vous vraiment supprimer le produit :</p>
                <p class="fw-bold text-danger mb-3" id="item-name-to-delete" style="word-break: break-word;"></p>
                
                {{-- <small class="text-muted">
                    Cette action est irréversible. Tous les médias, avis et associations seront supprimés.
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
    const deleteForm = document.getElementById('delete-form');
    const nameDisplay = document.getElementById('item-name-to-delete');

    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function () {
            const name = this.getAttribute('data-name');
            const url = this.getAttribute('data-url');

            nameDisplay.textContent = name;
            deleteForm.action = url;
        });
    });
});
</script>
@endsection

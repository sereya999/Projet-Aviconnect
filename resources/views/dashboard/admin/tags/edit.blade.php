@extends('layouts.app')

@section('title', 'Modifier un Tag')
@section('page-title', 'Modifier un Tag')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-secondary card-outline mb-4">
                <div class="card-header">
                    <div class="card-title">
                        <i class="bi bi-tag me-2"></i>Modifier le tag: {{ $tag->nom_tag }}
                    </div>
                </div>
                
                <form action="{{ route('admin.tags.update', $tag) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="nom_tag" class="form-label">Nom du tag</label>
                            <div class="input-group">
                                <input type="text" 
                                       class="form-control @error('nom_tag') is-invalid @enderror" 
                                       id="nom_tag" 
                                       name="nom_tag" 
                                       value="{{ old('nom_tag', $tag->nom_tag) }}" 
                                       required>
                                @error('nom_tag')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mt-3">
                                <!-- <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted">
                                        <i class="bi bi-box-seam me-1"></i>Produits associés :
                                    </span>
                                    <span class="badge bg-info">
                                        {{ $tag->products->count() }} produit(s)
                                    </span>
                                </div> -->
                                
                                @if($tag->products->count() > 0)
                                <div class="border rounded p-3 bg-light">
                                    <small class="d-block mb-2">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Ce tag est utilisé par les produits suivants :
                                    </small>
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach($tag->products->take(5) as $product)
                                            <span class="badge bg-secondary">
                                                {{ $product->title }}
                                                @if($product->category)
                                                    <span class="ms-1">({{ $product->category->nom_categorie }})</span>
                                                @endif
                                            </span>
                                        @endforeach
                                        @if($tag->products->count() > 5)
                                            <span class="badge bg-light text-dark">
                                                +{{ $tag->products->count() - 5 }} autres
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                @else
                                <div class="border rounded p-3 bg-light">
                                    <small class="text-muted">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Ce tag n'est actuellement associé à aucun produit.
                                    </small>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('admin.tags.accueil') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Retour
                        </a>
                        <div class="d-flex gap-2">
                            <!-- <button type="button" 
                                    class="btn btn-outline-danger"
                                    onclick="if(confirm('Supprimer ce tag ?')) document.getElementById('delete-form').submit();">
                                <i class="bi bi-trash me-1"></i> Supprimer
                            </button> -->
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i> Mettre à jour
                            </button>
                        </div>
                    </div>
                </form>
                
                <!-- Formulaire de suppression séparé -->
                <form id="delete-form" action="{{ route('admin.tags.destroy', $tag) }}" method="POST" class="d-none">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
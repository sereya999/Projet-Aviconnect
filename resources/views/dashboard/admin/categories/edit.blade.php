@extends('layouts.app')

@section('title', 'Modifier une Catégorie')
@section('page-title', 'Modifier une Catégorie')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-secondary card-outline mb-4">
                <div class="card-header">
                    <div class="card-title">Modifier la catégorie: {{ $category->nom_categorie }}</div>
                </div>
                
                <form action="{{ route('admin.categories.update', $category) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="nom_categorie" class="form-label">Nom de la catégorie</label>
                            <input type="text" 
                                   class="form-control @error('nom_categorie') is-invalid @enderror" 
                                   id="nom_categorie" 
                                   name="nom_categorie" 
                                   value="{{ old('nom_categorie', $category->nom_categorie) }}" 
                                   required>
                            @error('nom_categorie')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <!-- <div class="form-text">
                                Nombre de produits associés : 
                                <span class="badge bg-info">{{ $category->products->count() }}</span>
                            </div> -->
                        </div>
                    </div>
                    
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('admin.categories.accueil') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Retour
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Mettre à jour
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
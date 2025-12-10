@extends('layouts.app')

@section('title', 'Ajouter une Catégorie')
@section('page-title', 'Ajouter une Catégorie')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-secondary card-outline mb-4">
                <div class="card-header">
                    <div class="card-title">Formulaire d'ajout de catégorie</div>
                </div>
                
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="nom_categorie" class="form-label">Nom de la catégorie</label>
                            <input type="text" 
                                   class="form-control @error('nom_categorie') is-invalid @enderror" 
                                   id="nom_categorie" 
                                   name="nom_categorie" 
                                   value="{{ old('nom_categorie') }}" 
                                   placeholder="Ex: Électronique, Vêtements, etc."
                                   required>
                            @error('nom_categorie')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <!-- <div class="form-text">
                                Le nom doit être unique.
                            </div> -->
                        </div>
                    </div>
                    
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('admin.categories.accueil') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Annuler
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Ajouter la catégorie
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
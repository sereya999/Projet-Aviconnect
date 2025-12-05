@extends('layouts.app')

@section('title', 'Ajouter un Tag')
@section('page-title', 'Ajouter un Tag')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-secondary card-outline mb-4">
                <div class="card-header">
                    <div class="card-title">
                        <i class="bi bi-tag me-2"></i>Formulaire d'ajout de tag
                    </div>
                </div>
                
                <form action="{{ route('admin.tags.store') }}" method="POST">
                    @csrf
                    
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="nom_tag" class="form-label">Nom du tag</label>
                            <div class="input-group">
                                <input type="text" 
                                       class="form-control @error('nom_tag') is-invalid @enderror" 
                                       id="nom_tag" 
                                       name="nom_tag" 
                                       value="{{ old('nom_tag') }}" 
                                       placeholder="Ex: Nouveau, Promotion, Tendance, etc."
                                       required>
                                @error('nom_tag')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <!-- <div class="form-text mt-2">
                                <i class="bi bi-info-circle me-1"></i>
                                Le nom du tag doit être unique. Les tags peuvent être associés à plusieurs produits.
                            </div> -->
                        </div>
                        
                        <!-- <div class="alert alert-info">
                            <i class="bi bi-lightbulb me-2"></i>
                            <strong>Astuce :</strong> Utilisez des tags courts et significatifs pour mieux organiser vos produits.
                        </div> -->
                    </div>
                    
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('admin.tags.accueil') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-1"></i> Annuler
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i> Ajouter le tag
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
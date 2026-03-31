@extends('layouts.app')

@section('title', 'Ajouter une bannière')
@section('page-title', 'Ajouter une bannière')

@section('content')
<div class="container-fluid">
    <form action="{{ route('superadmin.banners.store') }}" 
          method="POST" 
          enctype="multipart/form-data">
        @csrf

        <div class="row justify-content-center">

            <!-- COLONNE GAUCHE -->
            <div class="col-md-7">
                <div class="card card-secondary card-outline mb-4">

                    <div class="card-header">
                        <div class="card-title">Informations de la bannière</div>
                    </div>

                    <div class="card-body">

                        {{-- Titre --}}
                        <div class="mb-3">
                            <label class="form-label">Titre (optionnel)</label>
                            <input type="text" 
                                   name="title"
                                   value="{{ old('title') }}"
                                   class="form-control @error('title') is-invalid @enderror">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Lien --}}
                        <div class="mb-3">
                            <label class="form-label">Lien (optionnel)</label>
                            <input type="url" 
                                   name="link"
                                   value="{{ old('link') }}"
                                   placeholder="https://exemple.com"
                                   class="form-control @error('link') is-invalid @enderror">
                            @error('link')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">
                                Si vide, la bannière ne sera pas cliquable.
                            </small>
                        </div>

                        {{-- Actif --}}
                        <div class="mb-3 form-check">
                            <input type="checkbox" 
                                   class="form-check-input" 
                                   name="is_active"
                                   id="is_active"
                                   value="1"
                                   checked>
                            <label class="form-check-label" for="is_active">
                                Bannière active
                            </label>
                        </div>

                    </div>

                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('superadmin.banners.index') }}" 
                           class="btn btn-secondary">
                            Annuler
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Enregistrer la bannière
                        </button>
                    </div>

                </div>
            </div>

            <!-- COLONNE DROITE -->
            <div class="col-md-5">
                <div class="card card-secondary card-outline mb-4">

                    <div class="card-header">
                        <div class="card-title">Image de la bannière</div>
                    </div>

                    <div class="card-body">

                        {{-- Upload --}}
                        <div class="input-group mb-3">
                            <input type="file" 
                                   name="image"
                                   id="image"
                                   accept="image/*"
                                   class="form-control @error('image') is-invalid @enderror"
                                   required>
                            <label class="input-group-text">Upload</label>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-text mb-3">
                            Formats acceptés : JPG, PNG, WEBP. 
                            Taille recommandée : 1200x400 px.
                        </div>

                        {{-- Preview --}}
                        <div id="image-preview-container">
                            <div class="text-center py-4 border rounded bg-light">
                                <i class="bi bi-image fs-1 text-muted"></i>
                                <p class="text-muted mb-0 mt-2">
                                    Aucune image sélectionnée
                                </p>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </form>
</div>

<script>
document.getElementById('image').addEventListener('change', function(e) {
    const previewContainer = document.getElementById('image-preview-container');
    previewContainer.innerHTML = '';

    const file = e.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function(event) {
        previewContainer.innerHTML = `
            <div class="card border">
                <img src="${event.target.result}" 
                     class="img-fluid rounded"
                     style="max-height:300px; object-fit:cover;">
            </div>
        `;
    };

    reader.readAsDataURL(file);
});
</script>
@endsection

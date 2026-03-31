@extends('layouts.app')

@section('title', 'Modifier la bannière')
@section('page-title', 'Modifier la bannière')

@section('content')
<div class="container-fluid">
    <form action="{{ route('superadmin.banners.update', $banner) }}" 
          method="POST" 
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row justify-content-center">

            <!-- COLONNE GAUCHE -->
            <div class="col-md-7">
                <div class="card card-secondary card-outline mb-4">

                    <div class="card-header">
                        <div class="card-title">Informations</div>
                    </div>

                    <div class="card-body">

                        {{-- Titre --}}
                        <div class="mb-3">
                            <label class="form-label">Titre (optionnel)</label>
                            <input type="text" 
                                   name="title"
                                   value="{{ old('title', $banner->title) }}"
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
                                   value="{{ old('link', $banner->link) }}"
                                   placeholder="https://exemple.com"
                                   class="form-control @error('link') is-invalid @enderror">
                            @error('link')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">
                                Si vide, la bannière ne sera pas cliquable.
                            </small>
                        </div>

                        {{-- Ordre --}}
                        <div class="mb-3">
                            <label class="form-label">Ordre d'affichage</label>
                            <input type="number"
                                   name="order"
                                   value="{{ old('order', $banner->order) }}"
                                   class="form-control @error('order') is-invalid @enderror">
                            @error('order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Statut --}}
                        <div class="mb-3 form-check">
                            <input type="checkbox" 
                                   class="form-check-input" 
                                   name="is_active"
                                   id="is_active"
                                   value="1"
                                   {{ old('is_active', $banner->is_active) ? 'checked' : '' }}>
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
                            <i class="bi bi-check-circle"></i> Mettre à jour
                        </button>
                    </div>

                </div>
            </div>

            <!-- COLONNE DROITE -->
            <div class="col-md-5">
                <div class="card card-secondary card-outline mb-4">

                    <div class="card-header">
                        <div class="card-title">Image</div>
                    </div>

                    <div class="card-body">

                        {{-- Image actuelle --}}
                        <div class="mb-3">
                            <label class="form-label">Image actuelle</label>
                            <div class="border rounded p-2 text-center bg-light">
                                <img src="{{ asset($banner->image_path) }}"
                                     class="img-fluid rounded"
                                     style="max-height:250px; object-fit:cover;">
                            </div>
                        </div>

                        {{-- Nouvelle image --}}
                        <div class="mb-3">
                            <label class="form-label">Changer l'image (optionnel)</label>
                            <input type="file"
                                   name="image"
                                   id="image"
                                   accept="image/*"
                                   class="form-control @error('image') is-invalid @enderror">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Preview nouvelle image --}}
                        <div id="new-image-preview"></div>

                        <small class="text-muted">
                            Si vous ne sélectionnez pas une nouvelle image, l'actuelle sera conservée.
                        </small>

                    </div>

                </div>
            </div>

        </div>
    </form>
</div>

<script>
document.getElementById('image').addEventListener('change', function(e) {
    const previewContainer = document.getElementById('new-image-preview');
    previewContainer.innerHTML = '';

    const file = e.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function(event) {
        previewContainer.innerHTML = `
            <div class="mt-3 border rounded p-2 text-center bg-light">
                <p class="fw-bold">Nouvelle image :</p>
                <img src="${event.target.result}" 
                     class="img-fluid rounded"
                     style="max-height:250px; object-fit:cover;">
            </div>
        `;
    };

    reader.readAsDataURL(file);
});
</script>
@endsection

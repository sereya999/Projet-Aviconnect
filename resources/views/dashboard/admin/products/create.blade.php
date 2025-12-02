@extends('layouts.app')

@section('title', 'Ajouter un Produit')
@section('page-title', 'Ajouter un Produit')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <!--begin::Quick Example-->
            <div class="card card-secondary card-outline mb-4">
                <!--begin::Header-->
                <div class="card-header">
                    <div class="card-title">Formulaire d'ajout de produit</div>
                </div>
                <!--end::Header-->
                <!--begin::Form-->
                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <!--begin::Body-->
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="title" class="form-label">Titre *</label>
                            <input type="text" 
                                   class="form-control @error('title') is-invalid @enderror" 
                                   id="title" 
                                   name="title" 
                                   value="{{ old('title') }}" 
                                   required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description *</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="4" 
                                      required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Nouveau champ Catégorie -->
                        <!-- <div class="mb-3">
                            <label for="categorie_id" class="form-label">Catégorie</label>
                            <select class="form-control @error('category_id') is-invalid @enderror" 
                                    id="category_id" 
                                    name="category_id">
                                <option value="">Aucune</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id_categorie }}" {{ old('category_id') == $category->id_categorie ? 'selected' : '' }}>
                                        {{ $category->nom_categorie }}
                                    </option>
                                @endforeach
                            </select>
                            @error('categorie_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div> -->

                        <label for="category_id" class="form-label">Catégorie</label>
<select class="form-control @error('category_id') is-invalid @enderror" 
        id="category_id" 
        name="category_id">
    <option value="">Aucune</option>
    @foreach($categories as $category)
        <option value="{{ $category->id_categorie }}" {{ old('category_id') == $category->id_categorie ? 'selected' : '' }}>
            {{ $category->nom_categorie }}
        </option>
    @endforeach
</select>
@error('category_id')
    <div class="invalid-feedback">{{ $message }}</div>
@enderror
                        
                        <!-- Nouveau champ Tags -->
                          <!-- Sélection de tags (multiple select) -->
                        <div class="mb-3">
                            <label for="tags" class="form-label">Tags</label>
                            <select class="form-control @error('tags') is-invalid @enderror" 
                                    id="tags" 
                                    name="tags[]" 
                                    multiple>
                                @foreach($tags as $tag)
                                    <option value="{{ $tag->id_tag }}" 
                                        {{ in_array($tag->id_tag, old('tags', [])) ? 'selected' : '' }}>
                                        {{ $tag->nom_tag }}
                                    </option>
                                @endforeach
                            </select>
                            @error('tags')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">
                                Maintenez Ctrl (Cmd sur Mac) pour sélectionner plusieurs tags
                            </small>
                        </div>
                         <!--------chek utilité---------->
                        <div class="mb-3 form-check">
                            <input type="checkbox" 
                                   class="form-check-input" 
                                   id="is_useful" 
                                   name="is_useful" 
                                   value="1" 
                                   checked>
                            <label class="form-check-label" for="is_useful">Produit utile</label>
                        </div>
                        
                        <!-- Champ de téléchargement de médias -->
                        <div class="input-group mb-3">
                            <input type="file" 
                                   class="form-control @error('medias.*') is-invalid @enderror" 
                                   id="medias" 
                                   name="medias[]" 
                                   multiple 
                                   accept="image/*,video/*,audio/*">
                            <label class="input-group-text" for="medias">Upload</label>
                            @error('medias.*')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-text mb-3">
                            Formats acceptés: JPG, PNG, GIF, MP4, MP3. Max 10MB par fichier
                        </div>
                        
                        <!-- Container pour la prévisualisation -->
                        <div id="media-preview-container" class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0">
                                    <i class="bi bi-images me-1"></i> Fichiers sélectionnés
                                    <span class="badge bg-primary ms-2" id="file-count">0</span>
                                </h6>
                                <button type="button" id="clear-all-media" class="btn btn-sm btn-outline-danger d-none">
                                    <i class="bi bi-trash me-1"></i> Tout effacer
                                </button>
                            </div>
                            <div id="media-preview" class="row g-2"></div>
                        </div>
                    </div>
                    <!--end::Body-->
                    <!--begin::Footer-->
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('products.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Annuler
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Ajouter le produit
                        </button>
                    </div>
                    <!--end::Footer-->
                </form>
                <!--end::Form-->
            </div>
        </div>
    </div>
</div>

<script>
// Tableau pour stocker les fichiers
let selectedFiles = [];

// Mettre à jour le compteur
function updateFileCount() {
    document.getElementById('file-count').textContent = selectedFiles.length;
    const clearBtn = document.getElementById('clear-all-media');
    if (selectedFiles.length > 0) {
        clearBtn.classList.remove('d-none');
    } else {
        clearBtn.classList.add('d-none');
    }
}

// Supprimer un fichier
function removeFile(index) {
    selectedFiles.splice(index, 1);
    updateFileInput();
    renderPreview();
}

// Mettre à jour l'input file
function updateFileInput() {
    const dataTransfer = new DataTransfer();
    selectedFiles.forEach(file => dataTransfer.items.add(file));
    document.getElementById('medias').files = dataTransfer.files;
}

// Afficher la prévisualisation
function renderPreview() {
    const preview = document.getElementById('media-preview');
    preview.innerHTML = '';
    
    if (selectedFiles.length === 0) {
        preview.innerHTML = `
            <div class="col-12">
                <div class="text-center py-3 border rounded bg-light">
                    <i class="bi bi-cloud-arrow-up fs-3 text-muted"></i>
                    <p class="text-muted mb-0 mt-2">Aucun fichier sélectionné</p>
                </div>
            </div>
        `;
        updateFileCount();
        return;
    }
    
    selectedFiles.forEach((file, index) => {
        const col = document.createElement('div');
        col.className = 'col-6 col-md-4';
        
        const reader = new FileReader();
        
        reader.onload = function(e) {
            let content = '';
            
            if (file.type.startsWith('image/')) {
                content = `
                    <div class="card border position-relative">
                        <div class="position-relative" style="height: 120px; overflow: hidden;">
                            <img src="${e.target.result}" 
                                 class="w-100 h-100" 
                                 style="object-fit: cover;"
                                 alt="${file.name}">
                            <button type="button" 
                                    class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1"
                                    onclick="removeFile(${index})"
                                    style="width: 26px; height: 26px; padding: 0; border-radius: 50%;">
                                <i class="bi bi-x" style="font-size: 14px;"></i>
                            </button>
                        </div>
                        <div class="card-body p-2">
                            <small class="d-block text-truncate fw-medium">${file.name}</small>
                            <small class="text-muted">${(file.size/1024).toFixed(1)} KB</small>
                        </div>
                    </div>
                `;
            } else if (file.type.startsWith('video/')) {
                content = `
                    <div class="card border position-relative">
                        <div class="position-relative bg-dark" style="height: 120px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-play-circle-fill fs-1 text-white"></i>
                            <button type="button" 
                                    class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1"
                                    onclick="removeFile(${index})"
                                    style="width: 26px; height: 26px; padding: 0; border-radius: 50%;">
                                <i class="bi bi-x" style="font-size: 14px;"></i>
                            </button>
                        </div>
                        <div class="card-body p-2">
                            <small class="d-block text-truncate fw-medium">${file.name}</small>
                            <small class="text-muted">${(file.size/1024).toFixed(1)} KB • Vidéo</small>
                        </div>
                    </div>
                `;
            } else {
                content = `
                    <div class="card border position-relative">
                        <div class="position-relative bg-light" style="height: 120px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-file-earmark fs-1 text-secondary"></i>
                            <button type="button" 
                                    class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1"
                                    onclick="removeFile(${index})"
                                    style="width: 26px; height: 26px; padding: 0; border-radius: 50%;">
                                <i class="bi bi-x" style="font-size: 14px;"></i>
                            </button>
                        </div>
                        <div class="card-body p-2">
                            <small class="d-block text-truncate fw-medium">${file.name}</small>
                            <small class="text-muted">${(file.size/1024).toFixed(1)} KB</small>
                        </div>
                    </div>
                `;
            }
            
            col.innerHTML = content;
            preview.appendChild(col);
        };
        
        reader.readAsDataURL(file);
    });
    
    updateFileCount();
}

// Gérer la sélection de fichiers
document.getElementById('medias').addEventListener('change', function(e) {
    const files = Array.from(e.target.files);
    
    // Limite à 10 fichiers
    if (selectedFiles.length + files.length > 10) {
        alert('Maximum 10 fichiers autorisés.');
        this.value = '';
        return;
    }
    
    files.forEach(newFile => {
        // Vérifier les doublons
        const exists = selectedFiles.some(f => 
            f.name === newFile.name && 
            f.size === newFile.size
        );
        
        if (!exists) {
            selectedFiles.push(newFile);
        }
    });
    
    updateFileInput();
    renderPreview();
});

// Bouton "Tout effacer"
document.getElementById('clear-all-media').addEventListener('click', function() {
    if (selectedFiles.length > 0 && confirm('Supprimer tous les fichiers ?')) {
        selectedFiles = [];
        document.getElementById('medias').value = '';
        renderPreview();
    }
});

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    renderPreview();
});
</script>
@endsection
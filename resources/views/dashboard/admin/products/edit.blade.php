@extends('layouts.app')

@section('title', 'Modifier un Produit')
@section('page-title', 'Modifier un Produit')

@section('content')
<div class="container-fluid">
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="row justify-content-center">
            <!-------------------colonne de gauche----------------->
            <div class="col-md-7">
                <!--begin::Quick Example-->
                <div class="card card-secondary card-outline mb-4">
                    <!--begin::Header-->
                    <div class="card-header">
                        <div class="card-title">Modifier le produit: {{ $product->title }}</div>
                    </div>
                    <!--end::Header-->
                    
                    <!--begin::Body-->
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="title" class="form-label">Titre </label>
                            <input type="text" 
                                   class="form-control @error('title') is-invalid @enderror" 
                                   id="title" 
                                   name="title" 
                                   value="{{ old('title', $product->title) }}" 
                                   required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <div id="editor-container" style="height: 200px;">
                                {!! old('description', $product->description) !!}
                            </div>
                            <textarea class="form-control d-none @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="4" 
                                      required>{{ old('description', $product->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Utilisez les outils ci-dessus pour formater votre texte (gras, italique, etc.)</small>
                        </div>

                        
                        <!-- Nouveau champ Catégorie -->
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Catégorie</label>
                            <div class="input-group">
                                <select class="form-select @error('category_id') is-invalid @enderror" 
                                        id="category_id" 
                                        name="category_id"
                                        required>
                                    <option value="" {{ old('category_id', $product->category_id) == '' ? 'selected' : '' }}>Aucune</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id_categorie }}" 
                                            {{ old('category_id', $product->category_id) == $category->id_categorie ? 'selected' : '' }}>
                                            {{ $category->nom_categorie }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('category_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tags</label>
                            <div class="border rounded p-3 bg-light">
                                <div class="row">
                                    @foreach($tags as $tag)
                                    <div class="col-6 col-md-4 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" 
                                                   type="checkbox" 
                                                   id="tag_{{ $tag->id_tag }}" 
                                                   name="tags[]" 
                                                   value="{{ $tag->id_tag }}"
                                                   {{ in_array($tag->id_tag, old('tags', $productTags)) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="tag_{{ $tag->id_tag }}">
                                                {{ $tag->nom_tag }}
                                            </label>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @error('tags')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                         
                        <!-----------cheker utilité d'un produit---------------->
                        <div class="mb-3 form-check">
                            <input type="checkbox" 
                                   class="form-check-input" 
                                   id="is_useful" 
                                   name="is_useful" 
                                   value="1" 
                                   {{ $product->is_useful ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_useful">Produit utile</label>
                        </div>
                    </div>
                    <!--end::Body-->
                    <!-- Boutons de soumission en bas -->
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('products.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Retour
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Mettre à jour
                        </button>
                </div>
            </div>
</div>
            <!---------colonne à droite----------------->
            <div class="col-md-5">
                <!--begin::Quick Example-->
                <div class="card card-secondary card-outline mb-4">
                    <!--begin::Header-->
                    <div class="card-header">
                        <div class="card-title">Images & Médias</div>
                    </div>
                    <!--end::Header-->
                    
                    <!--begin::Body-->
                    <div class="card-body">
                        <!-- Médias existants -->
                        @if($product->media->count() > 0)
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0">
                                    <i class="bi bi-images me-1"></i> Médias existants
                                    <span class="badge bg-secondary ms-2">{{ $product->media->count() }}</span>
                                </h6>
                            </div>
                            <div class="row g-3 justify-content-center">
                                @foreach($product->media as $media)
                                <div class="col-6 col-md-4">
                                    <div class="card border position-relative">
                                        @if(str_contains($media->file_type, 'image/'))
                                        <div class="position-relative" style="height: 100px; overflow: hidden;">
                                            <img src="{{ asset($media->file_path) }}" 
                                                 class="w-100 h-100" 
                                                 style="object-fit: cover;"
                                                 alt="{{ $media->file_name }}">
                                            <button type="button" 
                                                    class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 delete-media-btn"
                                                    data-id="{{ $media->id }}"
                                                    data-name="{{ $media->file_name }}"
                                                    style="width: 24px; height: 24px; padding: 0; border-radius: 50%;">
                                                <i class="bi bi-x" style="font-size: 12px;"></i>
                                            </button>
                                        </div>
                                        @elseif(str_contains($media->file_type, 'video/'))
                                        <div class="position-relative bg-dark" style="height: 100px; display: flex; align-items: center; justify-content: center;">
                                            <i class="bi bi-play-circle-fill fs-2 text-white"></i>
                                            <button type="button" 
                                                    class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 delete-media-btn"
                                                    data-id="{{ $media->id }}"
                                                    data-name="{{ $media->file_name }}"
                                                    style="width: 24px; height: 24px; padding: 0; border-radius: 50%;">
                                                <i class="bi bi-x" style="font-size: 12px;"></i>
                                            </button>
                                        </div>
                                        @else
                                        <div class="position-relative bg-light" style="height: 100px; display: flex; align-items: center; justify-content: center;">
                                            <i class="bi bi-file-earmark fs-2 text-secondary"></i>
                                            <button type="button" 
                                                    class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 delete-media-btn"
                                                    data-id="{{ $media->id }}"
                                                    data-name="{{ $media->file_name }}"
                                                    style="width: 24px; height: 24px; padding: 0; border-radius: 50%;">
                                                <i class="bi bi-x" style="font-size: 12px;"></i>
                                            </button>
                                        </div>
                                        @endif
                                        <div class="card-body p-2 text-center">
                                            <small class="d-block text-truncate">{{ $media->file_name }}</small>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                        
                        <!-- Champ de téléchargement de nouveaux médias -->
                        <div class="mb-4">
                            <div class="input-group">
                                <input type="file" 
                                       class="form-control @error('medias.*') is-invalid @enderror" 
                                       id="new-medias" 
                                       name="medias[]" 
                                       multiple 
                                       accept="image/*,video/*,audio/*">
                                <label class="input-group-text" for="new-medias">Ajouter</label>
                                @error('medias.*')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text text-center mt-2">
                                Formats acceptés: JPG, PNG, GIF, MP4, MP3. Max 10MB par fichier
                            </div>
                        </div>
                        
                        <!-- Prévisualisation des nouveaux médias -->
                        <div id="new-media-preview-container" class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0">
                                    <i class="bi bi-plus-circle me-1"></i> Nouveaux médias
                                    <span class="badge bg-success ms-2" id="new-file-count">0</span>
                                </h6>
                                <button type="button" id="clear-new-media" class="btn btn-sm btn-outline-danger d-none">
                                    <i class="bi bi-trash me-1"></i> Tout effacer
                                </button>
                            </div>
                            <div id="new-media-preview" class="row g-3 justify-content-center"></div>
                        </div>
                    </div>
                    <!--end::Body-->
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Inclure Quill.js pour l'éditeur de texte -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>


<script>
// Initialiser l'éditeur Quill
var quill = new Quill('#editor-container', {
    theme: 'snow',
    modules: {
        toolbar: [
            ['bold', 'italic', 'underline', 'strike'],
            ['blockquote', 'code-block'],
            [{ 'header': 1 }, { 'header': 2 }],
            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
            [{ 'script': 'sub'}, { 'script': 'super' }],
            [{ 'indent': '-1'}, { 'indent': '+1' }],
            [{ 'direction': 'rtl' }],
            [{ 'size': ['small', false, 'large', 'huge'] }],
            [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
            [{ 'color': [] }, { 'background': [] }],
            [{ 'font': [] }],
            [{ 'align': [] }],
            ['clean'],
            ['link', 'image', 'video']
        ]
    },
    placeholder: 'Rédigez la description de votre produit...'
});

// Synchroniser le contenu de Quill avec le textarea
quill.on('text-change', function() {
    document.getElementById('description').value = quill.root.innerHTML;
});


// Gestion des nouveaux fichiers (même script que create)
let newSelectedFiles = [];

function updateNewFileCount() {
    document.getElementById('new-file-count').textContent = newSelectedFiles.length;
    const clearBtn = document.getElementById('clear-new-media');
    if (newSelectedFiles.length > 0) {
        clearBtn.classList.remove('d-none');
    } else {
        clearBtn.classList.add('d-none');
    }
}

function removeNewFile(index) {
    newSelectedFiles.splice(index, 1);
    updateNewFileInput();
    renderNewPreview();
}

function updateNewFileInput() {
    const dataTransfer = new DataTransfer();
    newSelectedFiles.forEach(file => dataTransfer.items.add(file));
    document.getElementById('new-medias').files = dataTransfer.files;
}

function renderNewPreview() {
    const preview = document.getElementById('new-media-preview');
    preview.innerHTML = '';
    
    if (newSelectedFiles.length === 0) {
        preview.innerHTML = `
            <div class="col-12">
                <div class="text-center py-3 border rounded bg-light">
                    <i class="bi bi-plus-circle fs-3 text-muted"></i>
                    <p class="text-muted mb-0 mt-2">Aucun nouveau fichier</p>
                </div>
            </div>
        `;
        updateNewFileCount();
        return;
    }
    
    newSelectedFiles.forEach((file, index) => {
        const col = document.createElement('div');
        col.className = 'col-6 col-md-4';
        
        const reader = new FileReader();
        
        reader.onload = function(e) {
            let content = '';
            
            if (file.type.startsWith('image/')) {
                content = `
                    <div class="card border position-relative">
                        <div class="position-relative" style="height: 100px; overflow: hidden;">
                            <img src="${e.target.result}" 
                                 class="w-100 h-100" 
                                 style="object-fit: cover;"
                                 alt="${file.name}">
                            <button type="button" 
                                    class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1"
                                    onclick="removeNewFile(${index})"
                                    style="width: 24px; height: 24px; padding: 0; border-radius: 50%;">
                                <i class="bi bi-x" style="font-size: 12px;"></i>
                            </button>
                        </div>
                        <div class="card-body p-2">
                            <small class="d-block text-truncate">${file.name}</small>
                        </div>
                    </div>
                `;
            } else {
                content = `
                    <div class="card border position-relative">
                        <div class="position-relative bg-light" style="height: 100px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-file-earmark fs-2 text-secondary"></i>
                            <button type="button" 
                                    class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1"
                                    onclick="removeNewFile(${index})"
                                    style="width: 24px; height: 24px; padding: 0; border-radius: 50%;">
                                <i class="bi bi-x" style="font-size: 12px;"></i>
                            </button>
                        </div>
                        <div class="card-body p-2">
                            <small class="d-block text-truncate">${file.name}</small>
                        </div>
                    </div>
                `;
            }
            
            col.innerHTML = content;
            preview.appendChild(col);
        };
        
        reader.readAsDataURL(file);
    });
    
    updateNewFileCount();
}

document.getElementById('new-medias').addEventListener('change', function(e) {
    const files = Array.from(e.target.files);
    
    if (newSelectedFiles.length + files.length > 10) {
        alert('Maximum 10 fichiers autorisés.');
        this.value = '';
        return;
    }
    
    files.forEach(newFile => {
        const exists = newSelectedFiles.some(f => 
            f.name === newFile.name && 
            f.size === newFile.size
        );
        
        if (!exists) {
            newSelectedFiles.push(newFile);
        }
    });
    
    updateNewFileInput();
    renderNewPreview();
});

document.getElementById('clear-new-media').addEventListener('click', function() {
    if (newSelectedFiles.length > 0 && confirm('Supprimer tous les nouveaux fichiers ?')) {
        newSelectedFiles = [];
        document.getElementById('new-medias').value = '';
        renderNewPreview();
    }
});

// Suppression des médias existants
document.querySelectorAll('.delete-media-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const mediaId = this.getAttribute('data-id');
        const mediaName = this.getAttribute('data-name');
        
        if (confirm(`Supprimer le média "${mediaName}" ?`)) {
            fetch(`/admin/media/${mediaId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.closest('.col-6').remove();
                    // Rafraîchir le compteur
                    const count = document.querySelectorAll('.delete-media-btn').length;
                    // Mettre à jour l'interface si nécessaire
                }
            })
            .catch(error => console.error('Error:', error));
        }
    });
});

document.addEventListener('DOMContentLoaded', function() {
    renderNewPreview();
});
</script>
@endsection
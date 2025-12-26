@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <!--begin::Quick Example-->
            <div class="card card-secondary card-outline mb-4">
                <!--begin::Header-->
                <div class="card-header">
                    <div class="card-title">Modifier la photo de profil</div>
                </div>
                <!--end::Header-->
                <!--begin::Form-->
                <form method="POST" action="{{ route('avatar.update') }}" enctype="multipart/form-data" id="avatar-form">
                    @csrf
                    <!--begin::Body-->
                    <div class="card-body">
                        @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            @foreach ($errors->all() as $error)
                                {{ $error }}<br>
                            @endforeach
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        <div class="text-center mb-4">
                            <div class="position-relative d-inline-block">
                                <img src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : asset('assets/img/user2-160x160.jpg') }}" 
                                     alt="Avatar actuel" 
                                     class="rounded-circle shadow" 
                                     id="avatar-preview"
                                     style="width: 150px; height: 150px; object-fit: cover; border: 3px solid #dee2e6;">
                                <div class="position-absolute bottom-0 end-0 bg-primary rounded-circle p-1" 
                                     style="border: 2px solid white;">
                                    <i class="bi bi-camera text-white" style="font-size: 1rem;"></i>
                                </div>
                            </div>
                            <div class="mt-2">
                                <small class="text-muted">Votre photo actuelle</small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="avatar" class="form-label">Choisir une nouvelle photo</label>
                            <div class="input-group">
                                <input type="file" class="form-control @error('avatar') is-invalid @enderror" 
                                       id="avatar" name="avatar" accept="image/*" required>
                                <label class="input-group-text" for="avatar">
                                    <i class="bi bi-upload"></i>
                                </label>
                                @error('avatar')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>
                                Formats acceptés : JPG, PNG, GIF, WEBP. Taille maximale : 2 Mo.
                            </div>
                        </div>
                    </div>
                    <!--end::Body-->
                    <!--begin::Footer-->
                    <div class="card-footer gap-5">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-upload me-1"></i> Mettre à jour
                        </button>
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Retour
                        </a>
                    </div>
                    <!--end::Footer-->
                </form>
                <!--end::Form-->
            </div>
            <!--end::Quick Example-->
        </div>
    </div>
</div>

<script>
// Prévisualisation de l'image avant upload
document.addEventListener('DOMContentLoaded', function() {
    const avatarInput = document.getElementById('avatar');
    const avatarPreview = document.getElementById('avatar-preview');
    
    avatarInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                avatarPreview.src = e.target.result;
            }
            
            reader.readAsDataURL(file);
            
            // Vérifier la taille du fichier
            if (file.size > 2 * 1024 * 1024) { // 2 MB
                alert('Le fichier est trop volumineux. Taille maximale : 2 Mo.');
                avatarInput.value = '';
                return;
            }
            
            // Vérifier le type de fichier
            const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!validTypes.includes(file.type)) {
                alert('Format de fichier non supporté. Utilisez JPG, PNG, GIF ou WEBP.');
                avatarInput.value = '';
                return;
            }
        }
    });
    
    // Empêcher l'envoi du formulaire si aucun fichier n'est sélectionné
    const form = document.getElementById('avatar-form');
    form.addEventListener('submit', function(e) {
        if (!avatarInput.files || avatarInput.files.length === 0) {
            e.preventDefault();
            alert('Veuillez sélectionner une image.');
            return;
        }
    });
});
</script>

<style>
#avatar-preview {
    transition: transform 0.3s ease;
}

#avatar-preview:hover {
    transform: scale(1.05);
}

.input-group .input-group-text {
    border-top-left-radius: 0;
    border-bottom-left-radius: 0;
}

.form-text {
    font-size: 0.85rem;
}

.card.card-primary.card-outline {
    border-top: 3px solid #007bff;
}

.card-title {
    font-weight: 600;
    color: #495057;
}
</style>
@endsection
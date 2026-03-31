@extends('layouts.front') <!-- ou layouts.front, selon ton layout principal -->

@section('title', 'Modifier le profil')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <!-- Carte AdminLTE -->
            <div class="card card-primary card-outline shadow-sm m-5">
              

                <!-- Body -->
                <div class="card-body p-4">
                    <!-- Message de succès -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show mb-4">
                            <i class="bi bi-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Messages d'erreur -->
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show mb-4">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Formulaire combiné (nom + avatar) -->
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Avatar actuel -->
                        <div class="text-center mb-4">
                            <img src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : asset('assets/img/user2-160x160.jpg') }}"
                                 class="rounded-circle shadow-sm border border-3 border-white"
                                 alt="Avatar actuel"
                                 style="width: 120px; height: 120px; object-fit: cover;">
                            {{-- <p class="mt-3 mb-0 text-muted small">Avatar actuel</p> --}}
                        </div>

                        <!-- Champ Nom -->
                        <div class="mb-4">
                            <label for="name" class="form-label fw-medium">Nom complet</label>
                            <input type="text"
                                   name="name"
                                   id="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', auth()->user()->name) }}"
                                   required
                                   autofocus>
                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Champ Avatar -->
                        <div class="mb-4">
                            <label for="avatar" class="form-label fw-medium">Changer la photo de profil</label>
                            <input type="file"
                                   name="avatar"
                                   id="avatar"
                                   class="form-control @error('avatar') is-invalid @enderror"
                                   accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                            <div class="form-text text-muted small">
                                Formats acceptés : JPEG, PNG, JPG, GIF, WEBP (max 2 Mo)
                            </div>
                            @error('avatar')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Boutons -->
                        {{-- <div class="d-flex justify-content-between mt-5">
                            <a href="{{ url()->previous() }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-2"></i> Retour
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i> Enregistrer
                            </button>
                        </div> --}}
                        <!-- Boutons -->
<div class="d-flex flex-column flex-sm-row gap-3 justify-content-between mt-5">
    <a href="{{ url()->previous() }}" 
       class="btn btn-secondary w-100 w-sm-auto order-2 order-sm-1">
        <i class="bi bi-arrow-left me-2"></i> Retour
    </a>
    
    <button type="submit" 
            class="btn btn-primary w-100 w-sm-auto order-1 order-sm-2">
        <i class="bi bi-check-circle me-2"></i> Enregistrer
    </button>
</div>
                    </form>
                </div>
                <!-- Footer (optionnel, tu peux le garder vide ou ajouter un petit texte) -->
                {{-- <div class="card-footer text-center text-muted small">
                    Vos modifications seront visibles immédiatement sur votre profil.
                </div> --}}
            </div>
        </div>
    </div>
</div>
@endsection
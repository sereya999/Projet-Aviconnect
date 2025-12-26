@extends('layouts.front')

@section('title', 'Contact - ProductReview')

@section('content')
<!-- Hero Section Contact -->
<section class="py-5" style="background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%); min-height: 100vh; display: flex; align-items: center;">
    <div class="container">
        <div class="row align-items-center g-5">
            <!-- Partie gauche : Titre + Infos contact -->
            <div class="col-lg-5">
                <h1 class="display-4 fw-bold mb-4 text-primary">Contactez-Nous</h1>
                <!-- <p class="lead text-dark opacity-85 mb-5">
                    Une question ? Une suggestion ? Un problème technique ?<br>
                    L’équipe ProductReview est là pour vous aider.
                </p> -->

                <!-- <div class="mb-4">
                    <p class="mb-2 text-dark">
                        <i class="bi bi-envelope me-2 text-primary"></i>
                        <strong>E-mail :</strong><br>
                        <a href="mailto:contact@productreview.test" class="text-primary text-decoration-underline fw-medium">
                            contact@productreview.test
                        </a>
                    </p>
                    <p class="text-muted small">
                        Nous répondons généralement sous 24 à 48 heures.
                    </p>
                </div> -->

                <!-- <div class="text-dark opacity-75">
                    <p class="mb-1 small">
                        <i class="bi bi-info-circle me-2"></i>
                        ProductReview est un projet indépendant et communautaire.
                    </p>
                </div> -->
            </div>

            <!-- Partie droite : Formulaire -->
            <div class="col-lg-7">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-5">

                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show mb-4">
                                <i class="bi bi-check-circle me-2"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show mb-4">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('contact.store') }}" method="POST">
                            @csrf

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="first_name" class="form-label fw-medium">Prénom</label>
                                    <input type="text" name="first_name" id="first_name" 
                                           class="form-control rounded-3" 
                                           value="{{ old('first_name')}}" 
                                           placeholder="Prénom">
                                    @error('first_name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="last_name" class="form-label fw-medium">Nom</label>
                                    <input type="text" name="last_name" id="last_name" 
                                           class="form-control rounded-3" 
                                           value="{{ old('last_name') }}" 
                                           placeholder="Nom">
                                    @error('last_name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-medium">E-mail <span class="text-danger">*</span></label>
                                    <input type="email" name="email" id="email" 
                                           class="form-control rounded-3" 
                                           value="{{ old('email', auth()->user()?->email ?? '') }}" 
                                           required>
                                    @error('email')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label fw-medium">Téléphone <!--<small class="text-muted">(optionnel)</small>--></label>
                                    <input type="tel" name="phone" id="phone" 
                                           class="form-control rounded-3" 
                                           value="{{ old('phone') }}" 
                                           placeholder="Numéro de téléphone">
                                </div>
                            </div>

                            <div class="mb-5">
                                <label for="message" class="form-label fw-medium">Votre message <span class="text-danger">*</span></label>
                                <textarea name="message" id="message" rows="6" 
                                          class="form-control rounded-3" 
                                          placeholder="Décrivez votre demande, question ou suggestion..." 
                                          required>{{ old('message') }}</textarea>
                                @error('message')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary btn-lg px-5 py-3 rounded-3 shadow-sm">
                                    <i class="bi bi-send me-2"></i> Envoyer le message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@include('components.footer')

@endsection

@push('styles')
<style>
    /* Fond doux et agréable */
    section {
        background: linear-gradient(135deg, #f8fbff 0%, #e6f0ff 100%);
    }

    /* Formulaire : fond blanc net, bordures douces */
    .card {
        background: #ffffff;
        border: none;
    }

    /* Labels et texte plus lisibles */
    .form-label {
        color: #2c3e50;
        font-weight: 500;
    }

    /* Inputs propres */
    .form-control {
        border: 1px solid #ced4da;
        padding: 0.75rem 1rem;
        font-size: 1rem;
    }

    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
    }

    /* Bouton principal en bleu doux */
    .btn-primary {
        background-color: #0d6efd;
        border: none;
        font-weight: 600;
    }

    .btn-primary:hover {
        background-color: #0b5ed7;
    }
</style>
@endpush
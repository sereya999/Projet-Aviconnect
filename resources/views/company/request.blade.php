@extends('layouts.front')

@section('title', 'Demander le statut entreprise')

@section('content')

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">

            <!--begin::Card-->
            <div class="card card-primary card-outline mb-4">
                
                <!--begin::Header-->
                <div class="card-header">
                    <div class="card-title text-center w-100">
                        @if(auth()->user()->company?->isRejected())
                            Nouvelle tentative – Demande d'exposition
                        @else
                            Demande d'exposition – Rejoignez notre communauté d'entreprises
                        @endif
                    </div>
                </div>
                <!--end::Header-->

                <!--begin::Form-->
                <form method="POST" action="{{ route('company.request.store') }}" enctype="multipart/form-data">
                    @csrf

                    <!--begin::Body-->
                    <div class="card-body">

                        @if (session('warning'))
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            {{ session('warning') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            @foreach ($errors->all() as $error)
                                {{ $error }}<br>
                            @endforeach
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        <!-- Nom de l'entreprise -->
                        <div class="mb-3">
                            <label for="name" class="form-label">Nom de l'entreprise</label>
                            <input type="text" name="name" id="name"
                                   class="form-control form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" required autofocus
                                   placeholder="Ex : Joy Consulting SARL"
                                   maxlength="120">
                            {{-- <div class="form-text">Nom officiel tel qu'enregistré</div> --}}
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Type d'activité -->
                        <div class="mb-3">
                            <label for="activity_type" class="form-label">Type d'activité</label>
                            <input type="text" name="activity_type" id="activity_type"
                                   class="form-control @error('activity_type') is-invalid @enderror" 
                                   value="{{ old('activity_type') }}" required
                                   placeholder="Ex : Vente en ligne, Services informatiques,...">
                            {{-- <div class="form-text">Décrivez brièvement votre activité </div> --}}
                            @error('activity_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Logo -->
                        <div class="mb-3">
                            <label for="logo" class="form-label">Logo de l'entreprise</label>
                            <div class="input-group">
                                <input type="file" name="logo" id="logo"
                                       class="form-control @error('logo') is-invalid @enderror"
                                       required
                                       accept="image/jpeg,image/png,image/webp">
                                <button class="btn btn-outline-secondary" type="button">
                                    <i class="bi bi-upload"></i>
                                </button>
                            </div>
                            <div class="form-text">
                                JPG, PNG, WebP – Max. 2 Mo recommandé
                            </div>
                            @error('logo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Adresse -->
                        <div class="mb-3">
                            <label for="address" class="form-label">Adresse complète</label>
                            <textarea name="address" id="address" rows="2"
                                      class="form-control @error('address') is-invalid @enderror"
                                      required
                                      placeholder="Ex : 12 Rue des Entrepreneurs, Lomé, Togo">{{ old('address') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3">
                            <!-- Téléphone -->
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Téléphone</label>
                                <input type="tel" name="phone" id="phone"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       required
                                       value="{{ old('phone') }}"
                                       placeholder="+228 XX XX XX XX">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Site web -->
                            <div class="col-md-6">
                                <label for="website" class="form-label">Site internet</label>
                                <input type="url" name="website" id="website"
                                       class="form-control @error('website') is-invalid @enderror"
                                       value="{{ old('website') }}"
                                       placeholder="https://www.monentreprise.tg">
                                @error('website')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                    </div>
                    <!--end::Body-->

                    <!--begin::Footer-->
                    <div class="card-footer gap-5">
                        <a href="{{ route('company.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-1"></i> Annuler
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i> Envoyer
                        </button>
                    </div>
                    <!--end::Footer-->

                </form>
                <!--end::Form-->
            </div>
            <!--end::Card-->

        </div>
    </div>
</div>

@endsection
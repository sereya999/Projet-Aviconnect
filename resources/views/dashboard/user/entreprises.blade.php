@extends('layouts.front')

@section('title', 'Nos entreprises partenaires')

@section('content')

<div class="container my-5">

    <h1 class="mb-4 text-center">Entreprises sur la plateforme</h1>
    <p class="lead text-center text-muted mb-5">
        Découvrez toutes les entreprises validées qui exposent leurs produits et services
    </p>

    <!-- Filtres -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('companies.public.index') }}" id="filterForm">

                <!-- Recherche par nom -->
                <div class="mb-4">
                    <label for="search" class="form-label fw-bold">Rechercher une entreprise</label>
                    <input type="text" 
                           name="search" 
                           id="search" 
                           class="form-control" 
                           placeholder="Nom de l'entreprise..." 
                           value="{{ request('search') }}">
                </div>

                <!-- Filtres par activité -->
                <div class="mb-4">
                    <label class="form-label fw-bold">Types d'activités</label>
                    <div class="row g-2">
                        @forelse ($activities as $activity)
                            <div class="col-auto">
                                <div class="form-check">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           name="activities[]" 
                                           value="{{ $activity }}" 
                                           id="act_{{ Str::slug($activity) }}"
                                           {{ in_array($activity, (array) request('activities')) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="act_{{ Str::slug($activity) }}">
                                        {{ $activity }}
                                    </label>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted small">Aucune activité enregistrée pour le moment.</p>
                        @endforelse
                    </div>
                </div>

                <div class="d-flex gap-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-filter me-1"></i> Filtrer
                    </button>
                    <a href="{{ route('companies.public.index') }}" class="btn btn-outline-secondary">
                        Réinitialiser
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des entreprises -->
    @if($companies->isEmpty())
        <div class="alert alert-info text-center py-5">
            <i class="bi bi-emoji-neutral fs-1 d-block mb-3"></i>
            Aucune entreprise ne correspond à vos critères pour le moment.
        </div>
    @else
        <div class="row g-4">
            @foreach ($companies as $company)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0 hover-shadow">
                        <div class="card-body d-flex flex-column p-4">

                            <div class="d-flex align-items-center mb-3">
                                @if($company->logo)
                                    <img src="{{ Storage::url($company->logo) }}" 
                                         alt="Logo {{ $company->name }}"
                                         class="rounded me-3"
                                         style="width:70px; height:70px; object-fit:cover; border:1px solid #eee;">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center me-3"
                                         style="width:70px; height:70px;">
                                        <i class="bi bi-building fs-3 text-muted"></i>
                                    </div>
                                @endif

                                <div>
                                    <h5 class="card-title mb-1">{{ $company->name }}</h5>
                                    <span class="badge bg-info-subtle text-info">
                                        {{ $company->activity_type }}
                                    </span>
                                </div>
                            </div>

                            @if($company->address)
                                <p class="text-muted small mb-2">
                                    <i class="bi bi-geo-alt me-1"></i> {{ Str::limit($company->address, 60) }}
                                </p>
                            @endif

                            <div class="mt-auto">
                                @if($company->website)
                                    <a href="{{ $company->website }}" target="_blank" class="btn btn-sm btn-outline-primary me-2">
                                        <i class="bi bi-globe"></i> Site web
                                    </a>
                                @endif

                                @if($company->phone)
                                    <a href="tel:{{ $company->phone }}" class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-telephone"></i> {{ $company->phone }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-5">
            {{ $companies->appends(request()->query())->links() }}
        </div>
    @endif

</div>

@endsection
@extends('layouts.front')

@section('title', 'Nos entreprises partenaires')

@section('content')
<style>
    /* Styles personnalisés pour compléter Bootstrap */
    .bg-slate-50 { background-color: #f8fafc; }
    .rounded-4 { border-radius: 1rem !important; }
    .rounded-5 { border-radius: 2rem !important; }
    
    /* Hero Grid Background */
    .hero-section {
        position: relative;
        background-color: #fff;
        border-bottom: 1px solid #e2e8f0;
    }
    .hero-grid {
        position: absolute;
        inset: 0;
        background-image: radial-gradient(#e5e7eb 1px, transparent 1px);
        background-size: 16px 16px;
        mask-image: radial-gradient(ellipse 50% 50% at 50% 50%, #000 70%, transparent 100%);
        -webkit-mask-image: radial-gradient(ellipse 50% 50% at 50% 50%, #000 70%, transparent 100%);
    }

    /* Sector Pills */
    .sector-pills input[type="checkbox"] { display: none; }
    .sector-pills .pill {
        display: inline-block;
        padding: 0.5rem 1.25rem;
        border-radius: 0.75rem;
        border: 1px solid #e2e8f0;
        background-color: #fff;
        font-size: 0.875rem;
        font-weight: 500;
        color: #64748b;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .sector-pills .pill:hover { background-color: #f1f5f9; }
    .sector-pills input[type="checkbox"]:checked + .pill {
        background-color: #eff6ff;
        border-color: #bfdbfe;
        color: #1d4ed8;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    }

    /* Company Card */
    .company-card {
        transition: all 0.3s ease;
        border: 1px solid #e2e8f0 !important;
    }
    .company-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
    }

    /* CTA Bento */
    .cta-bento {
        background-color: #2563eb;
        border-radius: 2.5rem;
        position: relative;
        overflow: hidden;
        color: white;
    }
    .cta-glow {
        position: absolute;
        width: 24rem;
        height: 24rem;
        border-radius: 50%;
        filter: blur(64px);
        opacity: 0.4;
    }
    
</style>

<div class="bg-slate-30 min-vh-100">
     <!-- HERO SECTION -->
    <div class="hero-partners text-center mb-3">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h1 class="display-5 fw-bold">Découvrez les entreprises qui comptent sur AvisConnect</h1>
                    <p class="text-muted fs-5">Vous êtes une entreprise et vous voulez avoir le retour de vos clients, Exposez vos produits sur AvisConnect.</p>
                    
                    <!-- Bouton de demande d'exposition -->
                    <a href="{{ route('company.request.create') }}" 
                       class="btn btn-primary btn-lg px-2 py-2 fw-bold rounded-pill shadow-lg d-inline-flex align-items-center gap-2">
                        {{-- <i class="bi bi-plus-circle fs-4"></i> --}}
                        Exposer vos produits
                    </a>
                </div>
            </div>
        </div>
    </div>

<!-- SECTION HERO – Annuaire des entreprises (design moderne) -->
{{-- <section class="py-5 py-lg-7 bg-light position-relative overflow-hidden">
    <div class="position-absolute top-0 start-50 translate-middle-x w-100 h-100 pointer-events-none" style="z-index: 1;">
        <div class="position-absolute top-10 end-10 bg-primary rounded-circle" 
             style="width: 400px; height: 400px; filter: blur(120px); opacity: 0.15;"></div>
        <div class="position-absolute bottom-10 start-10 bg-info rounded-circle" 
             style="width: 350px; height: 350px; filter: blur(100px); opacity: 0.12;"></div>
        <div class="position-absolute top-50 start-0 bg-success rounded-circle" 
             style="width: 280px; height: 280px; filter: blur(90px); opacity: 0.08; transform: translate(-40%, -50%);"></div>
    </div>

    <div class="container position-relative" style="z-index: 2;">
        <div class="row justify-content-center">
            <div class="col-xl-9 col-lg-5 text-center">
                <h1 class="display-3 display-lg-2 fw-extrabold text-dark mb-4 lh-tight">
                    Les entreprises qui <span class="text-primary">comptent</span> sur AvisConnect
                </h1>
                <p class="lead text-muted fs-4 mb-5 mb-lg-6" style="max-width: 780px; margin-left: auto; margin-right: auto;">
                    Exposez vos produits, recevez des avis authentiques de vos clients et gagnez en visibilité.<br>
                    Rejoignez les entreprises togolaises qui font confiance à notre plateforme.
                </p>
                <div class="d-flex flex-column flex-sm-row gap-3 gap-sm-4 justify-content-center mb-5">
                    <a href="{{ route('company.request.create') }}" 
                       class="btn btn-primary btn-lg px-5 py-3 fw-bold rounded-pill shadow-lg d-inline-flex align-items-center gap-2">
                        <i class="bi bi-plus-circle fs-4"></i>
                        Exposer mes produits maintenant
                    </a>

                    <a href="#entreprises" 
                       class="btn btn-outline-primary btn-lg px-5 py-3 fw-bold rounded-pill">
                        Découvrir les partenaires
                    </a>
                </div>
                <div class="d-flex flex-wrap justify-content-center gap-5 text-muted small mt-4 pt-3">
                    <div class="text-center">
                        <div class="fs-3 fw-bold text-dark">{{ $companies->total() ?? '0+' }}</div>
                        entreprises inscrites
                    </div>
                    <div class="text-center">
                        <div class="fs-3 fw-bold text-dark">100 %</div>
                        gratuit pour commencer
                    </div>
                    <div class="text-center">
                        <div class="fs-3 fw-bold text-dark">Avis vérifiés</div>
                        par de vrais clients
                    </div>
                </div>

            </div>
        </div>
    </div>
</section> --}}



       <!-- BARRE DE FILTRES -->
<div class="card border-0 shadow-sm rounded-4 p-3 mb-3">

    <form method="GET" action="{{ route('company.index') }}" class="row g-4 align-items-end">

        <div class="col-lg-4 col-md-6">
            <label for="search" class="form-label small fw-bold text-secondary">Rechercher une entreprise</label>
            <div class="input-group">
               
                <input type="text" 
                       name="search" 
                       id="search" 
                       value="{{ request('search') }}" 
                       class="form-control bg-light border-start-0 rounded-end-3 py-2" 
                       placeholder="Nom de l'entreprise...">
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <label for="activity" class="form-label small fw-bold text-secondary">Secteur d’activité</label>
            <select class="form-select py-2" id="activity" name="activity">
                <option value="">Tous les secteurs</option>
                @foreach ($sectors as $activity)
                    <option value="{{ $activity }}"
                            {{ request('activity') === $activity ? 'selected' : '' }}>
                        {{ $activity }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-lg-4 col-md-6 d-flex align-items-end gap-3">
            <button type="submit" class="btn btn-primary flex-grow-1 rounded-3 py-2 fw-bold">
                 Rechercher 
            </button>
            <a href="{{ route('company.index') }}" 
               class="btn btn-outline-secondary flex-grow-1 rounded-3 py-2 fw-bold">
                <i class="bi bi-arrow-counterclockwise me-2"></i> Réinitialiser
            </a>
        </div>

    </form>
</div>
           <!-- LISTE ENTREPRISES -->
    @if($companies->isEmpty())
        <div class="alert alert-info text-center py-5 rounded-4 shadow-sm">
            {{-- <i class="bi bi-emoji-neutral fs-1 d-block mb-3"></i> --}}
            Aucune entreprise trouvée.
        </div>
    @else
        <div class="row g-4">
            @foreach ($companies as $company)
                <div class="col-md-6 col-lg-4">
                    <div class="card company-card h-100 border-0 rounded-4">

                        <div class="card-body text-center p-4 d-flex flex-column">

                            <!-- Logo -->
                            @if($company->logo)
                                <img src="{{ Storage::url($company->logo) }}"
                                     class="rounded-circle shadow-sm mb-3 mx-auto"
                                     style="width:90px; height:90px; object-fit:cover;">
                            @else
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto shadow-sm mb-3"
                                     style="width:90px; height:90px;">
                                    <i class="bi bi-building fs-2 text-muted"></i>
                                </div>
                            @endif

                            <!-- Nom -->
                            <h5 class="fw-bold mb-2">
                                {{ $company->name }}
                            </h5>

                            <!-- Activité -->
                            <span class=" text-primary px-3 py-2 rounded-pill mb-2">
                                {{ $company->activity_type }}
                            </span>

                            <!-- Adresse -->
                            @if($company->address)
                                <p class="text-muted small">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    {{ Str::limit($company->address, 60) }}
                                </p>
                            @endif

                            <!-- Bouton -->
                            <div class="mt-auto">
                                @if($company->website)
                                    <a href="{{ $company->website }}"
                                       target="_blank"
                                       class="btn btn-outline-primary rounded-pill px-4">
                                        <i class="bi bi-globe me-1"></i>
                                        Visiter le site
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

</div>
@include('components.footer')

@endsection
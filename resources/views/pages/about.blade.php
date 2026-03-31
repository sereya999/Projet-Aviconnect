@extends('layouts.front')

@section('title', 'À propos - AvisConnect')
@section('page-title', 'À propos')

@section('content')
<div class="container py-5 py-lg-7">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
            <!-- En-tête principal -->
            <div class="text-center mb-5">
                <h1 class="display-5 fw-bold text-primary mb-3">
                    À propos d'AvisConnect
                </h1>
                <p class="lead text-muted fs-5 max-w-700 mx-auto">
                    Découvrez qui nous sommes et la mission qui nous anime au quotidien.
                </p>
            </div>

            <!-- Contenu principal dans une carte élégante -->
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-lg-5">
                    <div class="about-content">

                        <!-- Section Introduction -->
                        <section class="mb-5 pb-4 border-bottom">
                            <h2 class="h3 fw-bold text-dark mb-3">
                                <span class="text-primary me-2">1.</span> Notre mission
                            </h2>
                            <p class="text-muted fs-5 lh-lg">
                                Chez <strong>AvisConnect</strong>, nous croyons que les meilleures décisions d’achat se prennent grâce aux <strong>avis authentiques</strong> d’autres consommateurs.
                            </p>
                            <p class="text-muted fs-5 lh-lg">
                                Trop souvent, on se retrouve à acheter un produit à cause d’une publicité alléchante… pour ensuite le regretter.  
                                Notre objectif est simple : vous aider à <strong>éviter ces déceptions</strong> en vous donnant accès à des retours d’expérience réels et  détaillés.
                            </p>
                        </section>

                        <!-- Section Fonctionnalités -->
                        <section class="mb-5 pb-4 border-bottom">
                            <h2 class="h3 fw-bold text-dark mb-3">
                                <span class="text-primary me-2">2.</span> Ce que nous vous offrons
                            </h2>
                            <ul class="list-unstyled fs-5 text-muted lh-lg">
                                <li class="mb-3">
                                    <i class="bi bi-check-circle-fill text-primary me-3 fs-4"></i>
                                    <strong>Avis 100% vérifiés et modérés</strong> pour garantir leur authenticité
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-check-circle-fill text-primary me-3 fs-4"></i>
                                    <strong>Comparaison facile</strong> entre produits similaires
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-check-circle-fill text-primary me-3 fs-4"></i>
                                    <strong>Photos et vidéos réelles</strong> pour chaque produit
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-check-circle-fill text-primary me-3 fs-4"></i>
                                    Système de <strong>likes/dislikes</strong> et commentaires sur l’utilité réelle des produits
                                </li>
                            </ul>
                        </section>

                        <!-- Section Engagement -->
                        <section class="mb-4">
                            <h2 class="h3 fw-bold text-dark mb-3">
                                <span class="text-primary me-2">3.</span> Notre engagement
                            </h2>
                            <p class="text-muted fs-5 lh-lg">
                                Nous travaillons chaque jour pour maintenir une plateforme <strong>transparente, utile et respectueuse</strong>.  
                                Vos retours nous aident à nous améliorer, et nous modérons activement le contenu pour garantir une expérience agréable et fiable pour tous.
                            </p>
                            <p class="text-muted fs-5 lh-lg">
                                Merci de faire partie de cette communauté et de contribuer à rendre les achats plus intelligents pour tout le monde.
                            </p>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('components.footer')
@endsection

@push('styles')
<style>
    .about-content h2 {
        font-size: 1.5rem;
    }

    .about-content p,
    .about-content li {
        line-height: 1.8;
    }

    .max-w-700 {
        max-width: 700px;
    }

    @media (max-width: 768px) {
        .about-content h2 {
            font-size: 1.35rem;
        }

        .card-body {
            padding: 1.5rem !important;
        }

        .fs-5 {
            font-size: 1rem !important;
        }
    }
</style>
@endpush
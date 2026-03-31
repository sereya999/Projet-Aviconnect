@extends('layouts.front')

@section('title', 'Politique de confidentialité - AvisConnect')
@section('page-title', 'Politique de confidentialité')

@section('content')
<div class="container py-5 py-lg-7">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
            <!-- En-tête principal -->
            <div class="text-center mb-5">
                <h1 class="display-5 fw-bold text-primary mb-3">
                    Politique de confidentialité
                </h1>
                <p class="lead text-muted fs-5 max-w-700 mx-auto">
                    Nous respectons votre vie privée et nous nous engageons à protéger vos données personnelles.
                </p>
            </div>

            <!-- Contenu principal dans une carte élégante -->
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-lg-5">
                    <div class="privacy-content">

                        <!-- Section 1 -->
                        <section class="mb-5 pb-4 border-bottom">
                            <h2 class="h3 fw-bold text-dark mb-3">
                                <span class="text-primary me-2">1.</span> Données collectées
                            </h2>
                            <p class="text-muted fs-5 lh-lg">
                                Lorsque vous utilisez <strong>AvisConnect</strong>, nous collectons les informations suivantes :
                            </p>
                            <ul class="list-unstyled fs-5 text-muted lh-lg ps-4">
                                <li class="mb-3">
                                    <i class="bi bi-dot text-primary me-2"></i>
                                    Votre <strong>nom</strong> et <strong>adresse email</strong> lors de l’inscription
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-dot text-primary me-2"></i>
                                    Les <strong>avis, commentaires, notes</strong> et médias (photos, vidéos) que vous publiez
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-dot text-primary me-2"></i>
                                    Des données techniques : adresse IP, type de navigateur, pages visitées (à des fins d’analyse et de sécurité)
                                </li>
                            </ul>
                        </section>

                        <!-- Section 2 -->
                        <section class="mb-5 pb-4 border-bottom">
                            <h2 class="h3 fw-bold text-dark mb-3">
                                <span class="text-primary me-2">2.</span> Utilisation des données
                            </h2>
                            <p class="text-muted fs-5 lh-lg">
                                Vos données personnelles sont utilisées exclusivement pour :
                            </p>
                            <ul class="list-unstyled fs-5 text-muted lh-lg ps-4">
                                <li class="mb-3">
                                    <i class="bi bi-check-circle-fill text-primary me-3"></i>
                                    Gérer et sécuriser votre compte
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-check-circle-fill text-primary me-3"></i>
                                    Publier et afficher vos avis et contenus
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-check-circle-fill text-primary me-3"></i>
                                    Modérer le contenu afin de maintenir une communauté respectueuse
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-check-circle-fill text-primary me-3"></i>
                                    Vous envoyer des notifications ou la newsletter (uniquement si vous y êtes inscrit)
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-check-circle-fill text-primary me-3"></i>
                                    Analyser l’utilisation du site et améliorer l’expérience utilisateur
                                </li>
                            </ul>
                        </section>

                        <!-- Section 3 -->
                        <section class="mb-5 pb-4 border-bottom">
                            <h2 class="h3 fw-bold text-dark mb-3">
                                <span class="text-primary me-2">3.</span> Protection et conservation des données
                            </h2>
                            <p class="text-muted fs-5 lh-lg">
                                Nous mettons en place des mesures de sécurité techniques et organisationnelles pour protéger vos données contre tout accès non autorisé, perte ou altération.  
                                Vos données sont conservées aussi longtemps que nécessaire pour les finalités décrites ci-dessus, ou conformément aux obligations légales.
                            </p>
                        </section>

                        <!-- Section 4 -->
                        <section class="mb-4">
                            <h2 class="h3 fw-bold text-dark mb-3">
                                <span class="text-primary me-2">4.</span> Vos droits
                            </h2>
                            <p class="text-muted fs-5 lh-lg">
                                Conformément à la réglementation en vigueur (RGPD), vous disposez des droits suivants sur vos données personnelles :
                            </p>
                            <ul class="list-unstyled fs-5 text-muted lh-lg ps-4">
                                <li class="mb-3">
                                    <i class="bi bi-check-circle-fill text-primary me-3"></i>
                                    Droit d’accès, de rectification et de suppression
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-check-circle-fill text-primary me-3"></i>
                                    Droit à la limitation du traitement
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-check-circle-fill text-primary me-3"></i>
                                    Droit d’opposition et de retrait du consentement
                                </li>
                            </ul>
                            {{-- <p class="text-muted fs-5 lh-lg mt-3">
                                Pour exercer ces droits, contactez-nous à l’adresse : <a href="mailto:contact@avisconnect.com" class="text-primary">contact@avisconnect.com</a>
                            </p> --}}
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
    .privacy-content h2 {
        font-size: 1.5rem;
    }

    .privacy-content p,
    .privacy-content li {
        line-height: 1.8;
    }

    .max-w-700 {
        max-width: 700px;
    }

    @media (max-width: 768px) {
        .privacy-content h2 {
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
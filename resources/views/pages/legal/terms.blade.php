@extends('layouts.front')

@section('title', 'Conditions d\'utilisation - ProductReview')
@section('page-title', 'Conditions d\'utilisation')

@section('content')
<div class="container py-5 py-lg-7">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
            <!-- En-tête principal -->
            <div class="text-center mb-5">
                <h1 class="display-5 fw-bold text-primary mb-3">
                    Conditions d'utilisation
                </h1>
                <p class="lead text-muted fs-5 max-w-700 mx-auto">
                    En utilisant ProductReview, vous acceptez les présentes conditions d’utilisation.
                    <!-- Dernière mise à jour : <strong>23 décembre 2025</strong> -->
                </p>
            </div>

            <!-- Contenu principal dans une carte élégante -->
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-lg-5">
                    <div class="legal-content">

                        <!-- Section 1 -->
                        <section class="mb-5 pb-4 border-bottom">
                            <h2 class="h3 fw-bold text-dark mb-3">
                                <span class="text-primary me-2">1.</span> Acceptation des conditions
                            </h2>
                            <p class="text-muted fs-5 lh-lg">
                                L’accès et l’utilisation du site <strong>ProductReview</strong> impliquent l’acceptation pleine et entière des présentes conditions générales d’utilisation. 
                                Si vous n’acceptez pas ces conditions, veuillez ne pas utiliser notre plateforme.
                            </p>
                        </section>

                        <!-- Section 2 -->
                        <section class="mb-5 pb-4 border-bottom">
                            <h2 class="h3 fw-bold text-dark mb-3">
                                <span class="text-primary me-2">2.</span> Contenu publié par les utilisateurs
                            </h2>
                            <p class="text-muted fs-5 lh-lg">
                                Les avis, commentaires, notes et tout autre contenu publié par les utilisateurs sont placés sous leur <strong>entière responsabilité</strong>. 
                                ProductReview agit en tant que simple hébergeur et se réserve le droit de modérer, modifier ou supprimer tout contenu jugé inapproprié, 
                                insultant, diffamatoire, ou contraire à la loi.
                            </p>
                        </section>

                        <!-- Section 3 -->
                        <!-- <section class="mb-5 pb-4 border-bottom">
                            <h2 class="h3 fw-bold text-dark mb-3">
                                <span class="text-primary me-2">3.</span> Propriété intellectuelle
                            </h2>
                            <p class="text-muted fs-5 lh-lg">
                                L’ensemble du contenu du site (textes, images, logos, charte graphique, code source) est la propriété exclusive de ProductReview 
                                ou de ses partenaires et est protégé par les lois françaises et internationales relatives à la propriété intellectuelle. 
                                Toute reproduction, représentation ou diffusion, totale ou partielle, est strictement interdite sans autorisation écrite préalable.
                            </p>
                        </section> -->

                        <!-- Section 4 -->
                        <section class="mb-5 pb-4 border-bottom">
                            <h2 class="h3 fw-bold text-dark mb-3">
                                <span class="text-primary me-2">3.</span> Responsabilité
                            </h2>
                            <p class="text-muted fs-5 lh-lg">
                                ProductReview s’efforce de maintenir la disponibilité et la qualité du service, mais ne saurait être tenu responsable 
                                des interruptions, erreurs ou dommages résultant de l’utilisation du site. 
                                Les avis exprimés n’engagent que leurs auteurs et ne reflètent pas nécessairement l’opinion de ProductReview.
                            </p>
                        </section>

                        <!-- Section 5 -->
                        <section class="mb-4">
                            <h2 class="h3 fw-bold text-dark mb-3">
                                <span class="text-primary me-2">4.</span> Modification des conditions
                            </h2>
                            <p class="text-muted fs-5 lh-lg">
                                ProductReview se réserve le droit de modifier à tout moment les présentes conditions d’utilisation. 
                                Les utilisateurs seront informés des modifications importantes par un avis visible sur le site. 
                                L’utilisation continue du service après modification vaut acceptation des nouvelles conditions.
                            </p>
                        </section>

                        <!-- Signature finale -->
                        <!-- <div class="text-center mt-5 pt-4 border-top">
                            <p class="text-muted mb-0">
                                Merci d'utiliser ProductReview avec respect et bienveillance ❤️
                            </p>
                        </div> -->
                    </div>
                </div>
            </div>

            <!-- Bouton retour -->
            <!-- <div class="text-center mt-4">
                <a href="{{ url()->previous() }}" class="btn btn-outline-secondary px-4">
                    ← Retour
                </a>
            </div> -->
        </div>
    </div>
</div>
@include('components.footer')
@endsection

@push('styles')
<style>
    .legal-content h2 {
        font-size: 1.5rem;
    }
    .legal-content p {
        line-height: 1.8;
    }
    .max-w-700 {
        max-width: 700px;
    }
    @media (max-width: 768px) {
        .legal-content h2 {
            font-size: 1.35rem;
        }
        .card-body {
            padding: 1.5rem !important;
        }
    }
</style>
@endpush
@extends('layouts.front') <!-- ou layouts.app, layouts.front, selon ton layout principal -->

@section('title', 'À propos - ProductReview')

@section('content')
<!-- Hero Section -->
<!-- <section class="bg-primary text-white py-5">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-4">À propos de ProductReview</h1>
        <p class="lead col-lg-8 mx-auto">
            La plateforme communautaire où les vrais utilisateurs partagent leurs expériences honnêtes sur les produits du quotidien.
        </p>
    </div>
</section> -->

<!-- Contenu principal -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">À propos de ProductReview</h2>
                <p class="lead">
                    Chez <strong>ProductReview</strong>, nous croyons que les meilleures décisions d'achat se prennent grâce aux avis authentiques d'autres consommateurs.
                </p>
                <p>
                    Trop souvent, on se retrouve à acheter un produit à cause d'une pub alléchante… pour ensuite le regretter.  
                    Notre objectif ? Vous aider à éviter ces déceptions en vous donnant accès à des retours d'expérience réels, détaillés et sans filtre.
                </p>
                <ul class="list-unstyled mt-4">
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-primary me-3"></i> Avis 100% vérifiés et modérés</li>
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-primary me-3"></i> Comparaison facile entre produits similaires</li>
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-primary me-3"></i> Photos et vidéos réelles ajoutées pour un produit spécifique</li>
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-primary me-3"></i> Système de likes/dislikes et commentaires sur l'utilité d'un produit</li>
                </ul>
            </div>
            <!-- <div class="col-lg-6 text-center">
                <img src="{{ asset('images/about-mission.svg') }}" alt="Notre mission" class="img-fluid rounded shadow" style="max-height: 400px;">
            </div> -->
        </div>
    </div>
</section>

<!-- Statistiques -->
<!-- <section class="bg-light py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">La communauté en chiffres</h2>
        <div class="row text-center">
            <div class="col-md-3 mb-4">
                <h3 class="display-5 fw-bold text-primary">{{ number_format($productsCount ?? 0) }}</h3>
                <p class="text-muted">Produits référencés</p>
            </div>
            <div class="col-md-3 mb-4">
                <h3 class="display-5 fw-bold text-primary">{{ number_format($reviewsCount ?? 0) }}</h3>
                <p class="text-muted">Avis publiés</p>
            </div>
            <div class="col-md-3 mb-4">
                <h3 class="display-5 fw-bold text-primary">{{ number_format($usersCount ?? 0) }}</h3>
                <p class="text-muted">Membres actifs</p>
            </div>
            <div class="col-md-3 mb-4">
                <h3 class="display-5 fw-bold text-primary">{{ number_format($categoriesCount ?? 0) }}</h3>
                <p class="text-muted">Catégories couvertes</p>
            </div>
        </div>
    </div>
</section> -->

<!-- Équipe / Valeurs -->
<!-- <section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5 flex-lg-row-reverse">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">Nos valeurs</h2>
                <div class="row g-4">
                    <div class="col-sm-6">
                        <div class="text-center">
                            <i class="bi bi-shield-check display-4 text-primary mb-3"></i>
                            <h5>Transparence</h5>
                            <p class="small">Aucun avis sponsorisé. Tous les commentaires sont authentiques.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-center">
                            <i class="bi bi-people display-4 text-primary mb-3"></i>
                            <h5>Communauté</h5>
                            <p class="small">Vous êtes au cœur du projet. Vos retours font évoluer le site.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-center">
                            <i class="bi bi-star display-4 text-primary mb-3"></i>
                            <h5>Qualité</h5>
                            <p class="small">Modération humaine pour garantir des avis utiles et respectueux.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-center">
                            <i class="bi bi-lightning-charge display-4 text-primary mb-3"></i>
                            <h5>Simplicité</h5>
                            <p class="small">Interface claire pour trouver rapidement ce que vous cherchez.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <img src="{{ asset('images/about-values.svg') }}" alt="Nos valeurs" class="img-fluid rounded shadow" style="max-height: 400px;">
            </div>
        </div>
    </div>
</section> -->

<!-- Call to Action -->
<!-- <section class="bg-primary text-white py-5 text-center">
    <div class="container">
        <h2 class="fw-bold mb-4">Rejoignez la communauté dès aujourd'hui !</h2>
        <p class="lead mb-4">Partagez vos avis, aidez les autres et découvrez les meilleurs produits.</p>
        <a href="{{ route('register') }}" class="btn btn-light btn-lg px-5">S'inscrire gratuitement</a>
        <a href="{{ url('/') }}" class="btn btn-outline-light btn-lg px-5 ms-3">Découvrir les produits</a>
    </div>
</section> -->
@include('components.footer')
@endsection
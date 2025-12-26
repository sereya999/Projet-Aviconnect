@extends('layouts.front')

@section('title', 'Politique de confidentialité - ProductReview')

@section('content')
<div class="container py-5">
    <h1 class="display-5 fw-bold mb-4">Politique de confidentialité</h1>
    <p class="lead mb-5">Nous respectons votre vie privée et protégeons vos données personnelles.</p>

    <h2>Données collectées</h2>
    <p>Nous collectons : nom, adresse email, avis publiés</p>

    <h2>Utilisation des données</h2>
    <p>Vos données servent à :</p>
    <ul>
        <li>Gérer votre compte</li>
        <li>Publier vos avis</li>
        <li>Modérer le contenu</li>
        <li>Envoyer la newsletter (si vous y êtes inscrit)</li>
        <li>Améliorer l’expérience utilisateur</li>
    </ul>

</div>
@include('components.footer')
@endsection
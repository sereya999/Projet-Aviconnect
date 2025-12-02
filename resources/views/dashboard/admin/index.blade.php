@extends('layouts.app')

@section('title', 'Tableau de Bord - Administrateur')
@section('page-title', 'Panel d\'Administration')

@section('content')
<div class="row">
    <!-- Cartes de statistiques -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $stats['totalUsers'] }}</h3>
                <p>Utilisateurs</p>
            </div>
            <div class="icon">
                <i class="bi bi-people"></i>
            </div>
            <a href="#" class="small-box-footer">
                Plus d'infos <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>
    
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $stats['totalProducts'] }}</h3>
                <p>Produits</p>
            </div>
            <div class="icon">
                <i class="bi bi-box-seam"></i>
            </div>
            <a href="#" class="small-box-footer">
                Plus d'infos <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>
    
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $stats['totalReviews'] }}</h3>
                <p>Avis</p>
            </div>
            <div class="icon">
                <i class="bi bi-chat-text"></i>
            </div>
            <a href="#" class="small-box-footer">
                Plus d'infos <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>
    
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <p>Avis en attente</p>
            </div>
            <div class="icon">
                <i class="bi bi-flag"></i>
            </div>
            <a href="#" class="small-box-footer">
                Modérer <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>
</div>


@endsection
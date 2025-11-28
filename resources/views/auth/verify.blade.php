<!-- @extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Verify Your Email Address') }}</div>

                <div class="card-body">
                    @if (session('resent'))
                        <div class="alert alert-success" role="alert">
                            {{ __('A fresh verification link has been sent to your email address.') }}
                        </div>
                    @endif

                    {{ __('Before proceeding, please check your email for a verification link.') }}
                    {{ __('If you did not receive the email') }},
                    <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
                        @csrf
                        <button type="submit" class="btn btn-link p-0 m-0 align-baseline">{{ __('click here to request another') }}</button>.
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection -->



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vérification Email - ProductReview</title>
    
    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="{{ asset('css/adminlte.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        .verify-box {
            width: 100%;
            max-width: 400px;
        }
        .email-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body class="login-page bg-body-secondary">

<div class="verify-box">
    <div class="login-logo">
        <a href="{{ url('/') }}"><b>Product</b>Review</a>
    </div>

    <div class="card">
        <div class="card-body login-card-body text-center">
            <!-- Icône email -->
            <div class="email-icon text-primary">
                <i class="bi bi-envelope-check"></i>
            </div>

            <h4 class="mb-3">Vérifiez votre adresse email</h4>

            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('resent'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    Un nouveau lien de vérification a été envoyé à votre adresse email.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <p class="mb-3">
                Avant de continuer, veuillez vérifier votre email 
                <strong class="text-primary">{{ Auth::user()->email }}</strong> 
                pour un lien de vérification.
            </p>

            <p class="text-muted mb-4">
                <small>
                    Si vous n'avez pas reçu l'email, cliquez sur le bouton ci-dessous 
                    pour en recevoir un nouveau.
                </small>
            </p>
            
            <!-- Formulaire de renvoi -->
            <form method="POST" action="{{ route('verification.resend') }}" class="mb-4">
                @csrf
                <button type="submit" class="btn btn-primary btn-lg w-100">
                    <i class="bi bi-send me-2"></i>
                    Renvoyer l'email de vérification
                </button>
            </form>

            <!-- Informations supplémentaires -->
            <div class="border-top pt-3">
                <div class="row">
                    <div class="col-6">
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm w-100">
                            <i class="bi bi-house me-1"></i> Accueil
                        </a>
                    </div>
                    <div class="col-6">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-dark btn-sm w-100">
                                <i class="bi bi-box-arrow-right me-1"></i> Déconnexion
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Aide -->
            <div class="mt-4">
                <small class="text-muted">
                    Problème avec la vérification ? 
                    <a href="mailto:support@productreview.com" class="text-decoration-none">Contactez le support</a>
                </small>
            </div>
        </div>
    </div>

    <!-- Message automatique si email déjà vérifié -->
    @if(Auth::check() && Auth::user()->hasVerifiedEmail())
        <div class="alert alert-info mt-3 text-center">
            <i class="bi bi-info-circle me-2"></i>
            Votre email est déjà vérifié. Redirection en cours...
        </div>
        <script>
            setTimeout(function() {
                window.location.href = '{{ route("dashboard") }}';
            }, 3000);
        </script>
    @endif
</div>

<!-- Scripts -->
<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/adminlte.min.js') }}"></script>

<script>
    // Auto-redirection si l'email est déjà vérifié
    @if(Auth::check() && Auth::user()->hasVerifiedEmail())
        setTimeout(function() {
            window.location.href = '{{ route("dashboard") }}';
        }, 3000);
    @endif

    // Animation pour les alertes
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-masquage des alertes après 5 secondes
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    });
</script>
</body>
</html>
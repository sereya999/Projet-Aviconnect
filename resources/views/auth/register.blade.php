<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription - AvisConnect</title>
    
    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="{{ asset('css/adminlte.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- Ajustements responsifs légers (sans changer le design AdminLTE) -->
    <style>
        @media (max-width: 576px) {
            .register-box {
                width: 90%;
                max-width: 360px;
                margin: 5% auto;
            }
            
            .register-card-body {
                padding: 1.5rem;
            }
            
            .register-box-msg {
                font-size: 1.1rem;
            }
            
            .btn-block {
                display: block;
                width: 100%;
            }
            
            /* Sur très petits écrans : checkbox et bouton passent en colonne */
            .row .col-8,
            .row .col-4 {
                flex: 0 0 100%;
                max-width: 100%;
            }
            
            .row .col-4 {
                margin-top: 1rem;
            }
            
            /* Bouton Google prend toute la largeur comme dans AdminLTE */
            .social-auth-links .btn {
                display: block;
                width: 100%;
            }
        }
        
        @media (min-width: 577px) and (max-width: 768px) {
            .register-box {
                width: 420px;
            }
        }
        
        /* Alertes dismissibles (meilleure UX) */
        .alert-dismissible .btn-close {
            padding: 0.75rem 1rem;
        }
    </style>
</head>
<body class="register-page bg-body-secondary">
<div class="register-box">
    <div class="register-logo">
        <a href="{{ url('/') }}"><b>Avis</b>Connect</a>
    </div>

    <div class="card">
        <div class="card-body register-card-body">
            <p class="register-box-msg">Créez un nouveau compte</p>

            <!-- Messages de statut (placés avant la boîte pour être visibles sur mobile) -->
{{-- @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show mx-3 mt-3">
        <i class="fas fa-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif --}}

@if (session('status'))
    <div class="alert alert-success alert-dismissible fade show mx-3 mt-3">
        <i class="fas fa-info-circle me-2"></i>
        Inscription réussie ! Vérifiez votre boîte mail pour activer votre compte.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <div class="input-group mb-3">
                    <input type="text" 
                           class="form-control @error('name') is-invalid @enderror" 
                           placeholder="Nom complet" 
                           name="name" 
                           value="{{ old('name') }}" 
                           required 
                           autofocus>
                    <div class="input-group-text">
                        <span class="bi bi-person"></span>
                    </div>
                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                
                <div class="input-group mb-3">
                    <input type="email" 
                           class="form-control @error('email') is-invalid @enderror" 
                           placeholder="Email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required>
                    <div class="input-group-text">
                        <span class="bi bi-envelope"></span>
                    </div>
                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                

                {{-- <div class="input-group mb-3">
                    <input type="password" 
                           class="form-control @error('password') is-invalid @enderror" 
                           placeholder="Mot de passe" 
                           name="password" 
                           required>
                    <div class="input-group-text">
                        <span class="bi bi-lock-fill"></span>
                    </div>
                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                
                <div class="input-group mb-3">
                    <input type="password" 
                           class="form-control" 
                           placeholder="Confirmer le mot de passe" 
                           name="password_confirmation" 
                           required>
                    <div class="input-group-text">
                        <span class="bi bi-lock-fill"></span>
                    </div>
                </div> --}}

                <!-- Mot de passe -->
<div class="input-group mb-3">
    <input type="password" 
           id="password" 
           class="form-control @error('password') is-invalid @enderror" 
           placeholder="Mot de passe" 
           name="password" 
           required>
    
    <button class="btn btn-outline-primary" 
            type="button" 
            id="togglePassword">
        <i class="bi bi-eye-slash" id="eyeIconPassword"></i>
    </button>

    @error('password')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

<!-- Confirmation mot de passe -->
<div class="input-group mb-3">
    <input type="password" 
           id="password_confirmation" 
           class="form-control @error('password_confirmation') is-invalid @enderror" 
           placeholder="Confirmer le mot de passe" 
           name="password_confirmation" 
           required>
    
    <button class="btn btn-outline-primary" 
            type="button" 
            id="togglePasswordConfirmation">
        <i class="bi bi-eye-slash" id="eyeIconConfirm"></i>
    </button>

    @error('password_confirmation')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>


                
                <div class="row align-items-center">
                    <div class="col-8">
                        <div class="form-check">
                            <input class="form-check-input @error('terms') is-invalid @enderror" 
                                   type="checkbox" 
                                   name="terms" 
                                   id="terms" 
                                   required>
                            <label class="form-check-label" for="terms">
                                J'accepte les <a href="#" class="text-decoration-none">conditions d'utilisation</a>
                            </label>
                            @error('terms')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-4">
                        <button type="submit" class="btn btn-primary btn-block">
                            S'inscrire
                        </button>
                    </div>
                </div>
            </form>

            <!-- Authentification sociale -->
            <div class="social-auth-links text-center mb-3 mt-4">
                <p>- OU -</p>
                <a href="{{ route('social.redirect', 'google') }}" class="btn btn-danger btn-block">
                    <i class="bi bi-google me-2"></i> S'inscrire avec Google
                </a>
            </div>

            <div class="text-center">
               <p class="mb-0">
                <a href="{{ route('login') }}" style="text-decoration: none"; class="text-center">J'ai déjà un compte</a>
            </p>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/adminlte.min.js') }}"></script>

<!-- Toggle visibilité mot de passe (inscription) -->
<script>
    // Pour le champ mot de passe principal
    document.getElementById('togglePassword')?.addEventListener('click', function () {
        const input = document.getElementById('password');
        const icon = document.getElementById('eyeIconPassword');
        
        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
        input.setAttribute('type', type);
        
        icon.classList.toggle('bi-eye');
        icon.classList.toggle('bi-eye-slash');
    });

    // Pour le champ confirmation
    document.getElementById('togglePasswordConfirmation')?.addEventListener('click', function () {
        const input = document.getElementById('password_confirmation');
        const icon = document.getElementById('eyeIconConfirm');
        
        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
        input.setAttribute('type', type);
        
        icon.classList.toggle('bi-eye');
        icon.classList.toggle('bi-eye-slash');
    });
</script>

</body>
</html>
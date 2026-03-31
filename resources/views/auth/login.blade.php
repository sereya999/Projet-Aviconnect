<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion - AvisConnect</title>
    
    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="{{ asset('css/adminlte.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- Petit ajustement responsive pour mobile (sans changer le design) -->
    <style>
        @media (max-width: 576px) {
            .login-box {
                width: 90%;
                max-width: 360px;
                margin: 5% auto;
            }
            
            .login-card-body {
                padding: 1.5rem;
            }
            
            .login-box-msg {
                font-size: 1.1rem;
            }
            
            .btn-block {
                display: block;
                width: 100%;
            }
            
            /* Empêche le bouton Connexion de déborder sur très petits écrans */
            .row .col-4 {
                flex: 0 0 100%;
                max-width: 100%;
                margin-top: 1rem;
            }
            
            .row .col-8 {
                flex: 0 0 100%;
                max-width: 100%;
            }
        }
        
        @media (min-width: 577px) and (max-width: 768px) {
            .login-box {
                width: 400px;
            }
        }
    </style>
</head>
<body class="login-page bg-body-secondary">

<div class="login-box">
    <div class="login-logo">
        <a href="{{ url('/') }}"><b>AvisConnect</b></a>
    </div>

    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">Connectez-vous pour commencer votre session</p>
            
 <!-- Message mot de passe réinitialisé -->
    @if (request()->query('password_reset'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>
            Votre mot de passe a été réinitialisé avec succès ! Connectez-vous maintenant.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('verified'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle-fill me-2"></i>
        Votre email a été vérifié avec succès ! Vous pouvez maintenant vous connecter.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if (session('status'))
    <div class="alert alert-info alert-dismissible fade show">
        <i class="bi bi-info-circle-fill me-2"></i>
            Un nouveau lien de vérification a été envoyé.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="input-group mb-3">
                    <input type="email" 
                           class="form-control @error('email') is-invalid @enderror" 
                           placeholder="Email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required 
                           autofocus>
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
                </div> --}}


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
        <i class="bi bi-eye-slash" id="eyeIcon"></i>
    </button>

    @error('password')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

                
                <div class="row align-items-center">
                    <div class="col-8">
                        <div class="form-check">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   name="remember" 
                                   id="remember" 
                                   {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">
                                Se souvenir de moi
                            </label>
                        </div>
                    </div>
                    <div class="col-4">
                        <button type="submit" class="btn btn-primary btn-block">
                            Connexion
                        </button>
                    </div>
                </div>
            </form>

            <!-- Authentification sociale -->
            <div class="social-auth-links text-center mb-3 mt-4">
                <p>- OU -</p>
                <a href="{{ route('social.redirect', 'google') }}" class="btn btn-danger btn-block">
                    <i class="bi bi-google me-2"></i> Se connecter avec Google
                </a>
            </div>

            <div class="text-center">
                @if (Route::has('password.request'))
    <p class="mb-1">
        <a href="{{ route('password.request') }}" style="text-decoration: none;">Mot de passe oublié ?</a>
    </p>
@endif

<p class="mb-0">
    <a href="{{ route('register') }}" style="text-decoration: none;">Créer un nouveau compte</a>
</p>



            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/adminlte.min.js') }}"></script>
<!-- Toggle mot de passe -->
<script>
document.getElementById('togglePassword')?.addEventListener('click', function () {
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    // Toggle du type
    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);

    // Toggle de l'icône
    eyeIcon.classList.toggle('bi-eye');
    eyeIcon.classList.toggle('bi-eye-slash');
});
</script>
</body>
</html>
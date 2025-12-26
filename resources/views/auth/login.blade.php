<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion - ProductReview</title>
    
    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="{{ asset('css/adminlte.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body class="login-page bg-body-secondary">

<div class="login-box">
    <div class="login-logo">
        <a href="{{ url('/') }}"><b>Product</b></a>
    </div>

    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">Connectez-vous pour commencer votre session</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="input-group mb-3">
                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                           placeholder="Email" name="email" value="{{ old('email') }}" required autofocus>
                    <div class="input-group-text">
                        <span class="bi bi-envelope"></span>
                    </div>
                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                
                <div class="input-group mb-3">
                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                           placeholder="Mot de passe" name="password" required>
                    <div class="input-group-text">
                        <span class="bi bi-lock-fill"></span>
                    </div>
                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                
                <div class="row">
                    <div class="col-8">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" 
                                   id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">
                                Se souvenir de moi
                            </label>
                        </div>
                    </div>
                    <div class="col-4">
                        <button type="submit" class="btn btn-primary btn-block">Connexion</button>
                    </div>
                </div>
            </form>

            <!-- Authentification sociale -->
            <div class="social-auth-links text-center mb-3">
                <p>- OU -</p>
                <a href="#" class="btn btn-primary mb-2">
                    <i class="bi bi-facebook me-2"></i> Se connecter avec Facebook
                </a>
                <a href="#" class="btn btn-danger">
                    <i class="bi bi-google me-2"></i> Se connecter avec Google
                </a>
            </div>

            <!-- Liens supplémentaires -->
            <!-- @if (Route::has('password.request'))
                <p class="mb-1 text-decoration-none">
                    <a href="{{ route('password.request') }}">Mot de passe oublié ?</a>
                </p>
            @endif
            
            <p class="mb-0 text-decoration-none">
                <a href="{{ route('register') }}" class="text-center">Créer un nouveau compte</a>
            </p> -->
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

    <!-- Messages de statut -->
    @if (session('status'))
        <div class="alert alert-success mt-3">
            {{ session('status') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger mt-3">
            {{ session('error') }}
        </div>
    @endif
</div>

<!-- Scripts -->
<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/adminlte.min.js') }}"></script>
</body>
</html>
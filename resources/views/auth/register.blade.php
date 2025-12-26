<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription - ProductReview</title>
    
    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="{{ asset('css/adminlte.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body class="register-page bg-body-secondary">

<div class="register-box">
    <div class="register-logo">
        <a href="{{ url('/') }}"><b>Product</b></a>
    </div>

    <div class="card">
        <div class="card-body register-card-body">
            <p class="register-box-msg">Créez un nouveau compte</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <div class="input-group mb-3">
                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                           placeholder="Nom complet" name="name" value="{{ old('name') }}" required autofocus>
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
                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                           placeholder="Email" name="email" value="{{ old('email') }}" required>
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
                
                <div class="input-group mb-3">
                    <input type="password" class="form-control" 
                           placeholder="Confirmer le mot de passe" name="password_confirmation" required>
                    <div class="input-group-text">
                        <span class="bi bi-lock-fill"></span>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-8">
                        <div class="form-check">
                            <input class="form-check-input @error('terms') is-invalid @enderror" 
                                   type="checkbox" name="terms" id="terms" required>
                            <label class="form-check-label" for="terms">
                                J'accepte les <a href="#" style="text-decoration: none";>conditions d'utilisation</a>
                            </label>
                            @error('terms')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-4">
                        <button type="submit" class="btn btn-primary btn-block">S'inscrire</button>
                    </div>
                </div>
            </form>

            <!-- Authentification sociale -->
            <div class="social-auth-links text-center mb-3">
                <p>- OU -</p>
                <a href="#" class="btn btn-primary mb-2">
                    <i class="bi bi-facebook me-2"></i> S'inscrire avec Facebook
                </a>
                <a href="#" class="btn btn-danger">
                    <i class="bi bi-google me-2"></i> S'inscrire avec Google
                </a>
            </div>

            <p class="mb-0">
                <a href="{{ route('login') }}" style="text-decoration: none"; class="text-center">J'ai déjà un compte</a>
            </p>
        </div>
    </div>

    <!-- Messages de statut -->
    @if (session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    @if(session('status'))
        <div class="alert alert-success mt-3">
            {{ session('status') }}
        </div>
    @endif
</div>

<!-- Scripts -->
<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/adminlte.min.js') }}"></script>
</body>
</html>
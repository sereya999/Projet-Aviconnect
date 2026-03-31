<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Réinitialiser le mot de passe - AvisConnect</title>

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="{{ asset('css/adminlte.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">

    <!-- Ajustements responsifs (sans modifier le design AdminLTE) -->
    <style>
        body.hold-transition.login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f4f6f9;
        }

        .login-box {
            width: 360px;
            margin: 0 auto;
        }

        .card-outline.card-primary {
            border-top: 3px solid #007bff;
        }

        @media (max-width: 576px) {
            .login-box {
                width: 90%;
                max-width: 360px;
                margin: 5% auto;
            }

            .card-body {
                padding: 1.5rem;
            }

            .login-box-msg {
                font-size: 1.1rem;
            }

            /* Bouton déjà en pleine largeur grâce à btn-block + w-100 */
            .btn-block {
                display: block;
                width: 100%;
            }
        }

        @media (min-width: 577px) and (max-width: 768px) {
            .login-box {
                width: 400px;
            }
        }
    </style>
</head>
<body class="hold-transition login-page">

<div class="login-box">
    <div class="card card-outline card-primary">
        <div class="card-header text-center py-4">
            <a href="{{ url('/') }}" class="h1" style="text-decoration: none;">
                <b>Avis</b>Connect
            </a>
        </div>
        <div class="card-body">

            <p class="login-box-msg">Définir un nouveau mot de passe</p>

            <!-- Affichage des erreurs globales ou de succès -->
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show mb-4">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-4">
                    <ul class="mb-0 pl-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="input-group mb-3">
                    <input type="email" 
                           name="email" 
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" 
                           placeholder="Email" 
                           required 
                           autofocus>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="bi bi-envelope"></span>
                        </div>
                    </div>
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                {{-- <div class="input-group mb-3">
                    <input type="password" 
                           name="password" 
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Nouveau mot de passe" 
                           required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="bi bi-lock-fill"></span>
                        </div>
                    </div>
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="input-group mb-3">
                    <input type="password" 
                           name="password_confirmation" 
                           class="form-control"
                           placeholder="Confirmer le mot de passe" 
                           required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="bi bi-lock-fill"></span>
                        </div>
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



                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary btn-block w-100">
                            Réinitialiser le mot de passe
                        </button>
                    </div>
                </div>
            </form>

            <p class="mt-4 mb-0 text-center">
                <a href="{{ route('login') }}" style="text-decoration: none;">Retour à la connexion</a>
            </p>
        </div>
    </div>
</div>

<!-- Scripts AdminLTE -->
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
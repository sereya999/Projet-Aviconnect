<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vérification Email - AvisConnect</title>

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="{{ asset('css/adminlte.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        body.hold-transition.login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f4f6f9;
            padding: 1rem;
        }

        .verify-box {
            width: 100%;
            max-width: 420px; /* Légèrement plus large que 400px pour mobile */
            margin: 0 auto;
        }

        .card-outline.card-primary {
            border-top: 3px solid #007bff;
        }

        /* Icône grande et centrée */
        .verify-icon {
            font-size: 4.5rem;
            margin-bottom: 1.5rem;
            color: #007bff;
        }

        /* Email cliquable */
        .user-email {
            font-size: 1.1rem;
            word-break: break-all; /* Pour les longs emails */
            color: #007bff;
            font-weight: 600;
        }

        .user-email:hover {
            text-decoration: underline;
        }

        /* Responsive ajustements */
        @media (max-width: 576px) {
            .verify-icon {
                font-size: 4rem;
            }

            .card-body {
                padding: 2rem 1.5rem;
            }

            h4 {
                font-size: 1.4rem;
            }

            .btn {
                padding: 0.75rem;
                font-size: 1rem;
            }
        }
    </style>
</head>
<body class="hold-transition login-page">

<div class="verify-box">
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header text-center py-4">
            <a href="{{ url('/') }}" class="h1 mb-0" style="text-decoration: none;">
                <b>Avis</b>Connect
            </a>
        </div>

        <div class="card-body text-center">
            {{-- <h4 class="mb-4">Vérifiez votre adresse email</h4> --}}

            @if (session('resent'))
                <div class="alert alert-success alert-dismissible fade show mb-4">
                    <i class="bi bi-check-circle me-2"></i>
                    Un nouveau lien de vérification a été envoyé à votre adresse !
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif

            <p class="mb-3">
    Un lien de vérification a été envoyé à :<br>
    @php
        $email = auth()->user()->email;
        $isGmail = str_ends_with(strtolower($email), '@gmail.com');
    @endphp

    @if($isGmail)
        <a href="https://mail.google.com/mail/u/0/#inbox" 
           target="_blank" 
           rel="noopener"
           class="user-email text-decoration-none fw-semibold text-primary">
            {{ $email }}
        </a>
    @else
        <a href="mailto:{{ $email }}" 
           class="user-email text-decoration-none fw-semibold text-primary">
            {{ $email }}
        </a>
    @endif
</p>

            <p class="text-muted mb-4">
                Cliquez sur le lien dans l’email pour activer votre compte.<br>
                {{-- <small>Pensez à vérifier vos spams si vous ne le voyez pas.</small> --}}
            </p>

            <form method="POST" action="{{ route('verification.resend') }}" class="mb-4">
                @csrf
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-send me-2"></i> Renvoyer l’email de vérification
                </button>
            </form>

            <div class="mt-4">
                <a href="{{ route('logout') }}" 
                   class="text-primary"
                   style="text-decoration: none;"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-right me-2"></i> Déconnexion
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Scripts AdminLTE -->
<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/adminlte.min.js') }}"></script>

</body>
</html>
<footer class="footer-custom text-dark py-5 mt-5">
<style>
    .footer-custom {
        
    background: linear-gradient(to bottom, #e3f2fd 0%, #bbdefb 100%);
    /* Dégradé bleu très clair → plus profond en bas */
    position: relative;
    overflow: hidden;
}

/* Optionnel : effet nuageux léger comme dans ton mockup */
.footer-custom::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: url('https://images.unsplash.com/photo-1557682250-33bd709cbe9d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
    opacity: 0.15; /* Très subtil */
    z-index: -1;
}

/* Hover effets */
.hover-text-primary { transition: color 0.3s; }
.hover-text-primary:hover { color: #0d6efd !important; }

.hover-opacity-100 { transition: opacity 0.3s; }
.hover-opacity-100:hover { opacity: 1 !important; }
    </style>

    <div class="container">
        <!-- Contenu principal -->
        <div class="row justify-content-center text-center text-md-start">
            <!-- Logo + Description -->
            <div class="col-lg-3 col-md-6 mb-5 mb-lg-0">
                <div class="mb-4 d-flex justify-content-center justify-content-md-start">
                    <a href="{{ route('user.index') }}" class="navbar-brand">
                        <img src="{{ asset('images/logo-avisconnect.png') }}" 
                             alt="AvisConnect Logo" 
                             class="img-fluid"
                             style="height: 90px; width: auto;">
                    </a>
                </div>
                <p class="text-muted mb-4 small">
                    La plateforme communautaire pour découvrir,<br>
                    partager et évaluer des produits utiles au quotidien.
                </p>
                <div class="d-flex gap-4 justify-content-center justify-content-md-start">
                    <a href="#" class="text-primary fs-4 opacity-75 hover-opacity-100"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-primary fs-4 opacity-75 hover-opacity-100"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="text-primary fs-4 opacity-75 hover-opacity-100"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-primary fs-4 opacity-75 hover-opacity-100"><i class="bi bi-youtube"></i></a>
                </div>
            </div>

            <!-- Navigation -->
            <div class="col-lg-2 col-md-3 col-6 mb-5 mb-lg-0 offset-lg-1">
                <h6 class="fw-bold mb-3">Navigation</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('user.index') }}" class="text-muted text-decoration-none hover-text-primary">Accueil</a></li>
                    <li class="mb-2"><a href="{{ route('about') }}" class="text-muted text-decoration-none hover-text-primary">À propos</a></li>
                    <li class="mb-2"><a href="{{ route('contact') }}" class="text-muted text-decoration-none hover-text-primary">Contact</a></li>
                </ul>
            </div>

            <!-- Liens utiles -->
            <div class="col-lg-2 col-md-3 col-6 mb-5 mb-lg-0">
                <h6 class="fw-bold mb-3">Liens utiles</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('legal.terms') }}" class="text-muted text-decoration-none hover-text-primary">Conditions d'utilisation</a></li>
                    <li class="mb-2"><a href="{{ route('legal.privacy') }}" class="text-muted text-decoration-none hover-text-primary">Politique de confidentialité</a></li>
                </ul>
            </div>

            <!-- Newsletter -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h6 class="fw-bold mb-3">Newsletter</h6>
                <p class="text-muted small mb-3">
                    Recevez les meilleures découvertes produits et actualités en avant-première.
                </p>

                @if (session('newsletter_success'))
                    <div class="alert alert-success small py-2 px-3 mb-3">
                        {{ session('newsletter_success') }}
                    </div>
                @endif

                <form action="{{ route('newsletter.subscribe') }}" method="POST">
                    @csrf
                    <div class="input-group">
                        <input 
                            type="email" 
                            name="email" 
                            class="form-control form-control-sm border-dark" 
                            placeholder="{{ Auth::check() ? Auth::user()->email : 'Votre email' }}"
                            value="{{ Auth::check() ? Auth::user()->email : old('email') }}"
                            required
                            {{ Auth::check() ? 'readonly' : '' }}
                        >
                        <button class="btn btn-primary btn-sm px-4" type="submit">
                            S’inscrire
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <hr class="my-5 border-secondary opacity-25">

        <div class="text-center text-muted small">
            © {{ date('Y') }} <strong>AvisConnect</strong>. Tous droits réservés.
        </div>
    </div>
</footer>
<footer class="bg-dark text-white py-5 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold mb-3">
                    <i class="bi bi-box-seam me-2"></i>ProductReview
                </h5>
                <p class="text-white-50 mb-4">
                    La plateforme communautaire pour découvrir, partager et évaluer des produits utiles au quotidien.
                </p>
                <div class="d-flex gap-3">
                    <a href="#" class="text-white-50 fs-4"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white-50 fs-4"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="text-white-50 fs-4"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-white-50 fs-4"><i class="bi bi-youtube"></i></a>
                </div>
            </div>

            <div class="col-md-2 mb-4 offset-md-1">
                <h6 class="fw-bold mb-3">Navigation</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('user.index') }}" class="text-white-50 text-decoration-none">Accueil</a></li>
                    <li class="mb-2"><a href="{{ route('about') }}" class="text-white-50 text-decoration-none">À propos</a></li>
                    <li class="mb-2"><a href="{{ route('contact') }}" class="text-white-50 text-decoration-none">Contact</a></li>
                </ul>
            </div>

            <div class="col-md-2 mb-4">
    <h6 class="fw-bold mb-3">Liens utiles</h6>
    <ul class="list-unstyled">
        <li class="mb-2"><a href="{{ route('legal.terms') }}" class="text-white-50 text-decoration-none">Conditions d'utilisation</a></li>
        <li class="mb-2"><a href="{{ route('legal.privacy') }}" class="text-white-50 text-decoration-none">Politique de confidentialité</a></li>
        <!-- <li class="mb-2"><a href="{{ route('legal.mentions') }}" class="text-white-50 text-decoration-none">Mentions légales</a></li> -->
    </ul>
</div>

            <div class="col-md-3 mb-4">
                <h6 class="fw-bold mb-3">Newsletter</h6>
                <p class="text-white-50 small mb-3">
                    Recevez les meilleures découvertes produits et actualités en avant-première.
                </p>

                <!-- Message de succès ou erreur -->
                @if (session('newsletter_success'))
                    <div class="alert alert-success small py-2 px-3 mb-3">
                        {{ session('newsletter_success') }}
                    </div>
                @endif

                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="mb-2">
                    @csrf
                    <div class="input-group">
                        <input 
                            type="email" 
                            name="email" 
                            class="form-control form-control-sm border-end-0" 
                            placeholder="{{ Auth::check() ? Auth::user()->email : 'Votre email' }}"
                            value="{{ Auth::check() ? Auth::user()->email : old('email') }}"
                            required
                            {{ Auth::check() ? 'readonly' : '' }}
                            style="background-color: rgba(255,255,255,0.1); color: white; border-color: rgba(255,255,255,0.3);"
                        >
                        <button class="btn btn-primary btn-sm px-4" type="submit">
                            S’inscrire
                        </button>
                    </div>
                </form>

                <!-- <small class="text-white-50 d-block mt-2">
                    Aucune pub. Désinscription en 1 clic.
                </small> -->
            </div>
        </div>

        <hr class="my-5 border-secondary opacity-25">

        <div class="text-center text-white-50 small">
            © {{ date('Y') }} <strong>ProductReview</strong>. Tous droits réservés.
        </div>
    </div>
</footer>
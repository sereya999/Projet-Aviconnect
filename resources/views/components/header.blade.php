<!-- Navbar -->
@auth
    <!-- Navbar pour utilisateurs connectés -->
    <nav class="app-header navbar navbar-expand bg-body">
      <!--begin::Container-->
      <div class="container-fluid">
        <!-- Start navbar links -->
        <ul class="navbar-nav">
          @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
          <!-- Bouton sidebar uniquement pour les admins -->
          <li class="nav-item">
            <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
              <i class="bi bi-list"></i>
            </a>
          </li>
          <li class="nav-item d-none d-md-block">
            <a href="{{ route('dashboard') }}" class="nav-link">Tableau de bord</a>
          </li>
          @else
          <!-- Pour les utilisateurs normaux -->
          <li class="nav-item d-none d-md-block">
            <a href="{{ route('user.index') }}" class="nav-link">Accueil</a>
          </li>
          @endif
        </ul>
        <!-- End navbar links -->

        <ul class="navbar-nav ms-auto">
          <!-- Messages Dropdown Menu - SUPPRIMÉ POUR LES UTILISATEURS NORMALUX -->
          @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
          <li class="nav-item dropdown dropdown-hover">
            <a class="nav-link" data-bs-toggle="dropdown" href="#">
              <i class="bi bi-chat-text"></i>
              <span class="navbar-badge badge text-bg-danger">3</span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
              <a href="#" class="dropdown-item">
                <!-- Message Start -->
                <div class="d-flex">
                  <div class="flex-shrink-0">
                    <img
                      src="{{ asset('assets/img/user1-128x128.jpg') }}"
                      alt="User Avatar"
                      class="img-size-50 rounded-circle me-3"
                    />
                  </div>
                  <div class="flex-grow-1">
                    <h3 class="dropdown-item-title">
                      Brad Diesel
                      <span class="float-end fs-7 text-danger">
                        <i class="bi bi-star-fill"></i>
                      </span>
                    </h3>
                    <p class="fs-7">Call me whenever you can...</p>
                    <p class="fs-7 text-secondary">
                      <i class="bi bi-clock-fill me-1"></i> 4 Hours Ago
                    </p>
                  </div>
                </div>
                <!-- Message End -->
              </a>
              <div class="dropdown-divider"></div>
              <a href="#" class="dropdown-item dropdown-footer">Voir tous les messages</a>
            </div>
          </li>
          @endif

         <!-- Notifications Dropdown Menu -->
      <li class="nav-item dropdown dropdown-hover">
        <a class="nav-link" data-bs-toggle="dropdown" href="#">
          <i class="bi bi-bell-fill"></i>
          <span class="navbar-badge badge text-bg-warning">15</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
          <span class="dropdown-item dropdown-header">15 Notifications</span>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <i class="bi bi-envelope me-2"></i> 4 nouveaux messages
            <span class="float-end text-secondary fs-7">3 mins</span>
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item dropdown-footer">
            Voir toutes les notifications
          </a>
        </div>
      </li>



          <!-- User Menu amélioré -->
          <li class="nav-item dropdown user-menu dropdown-hover">
            <a href="#" class="nav-link dropdown-toggle d-flex align-items-center">
              <div class="position-relative">
                <img
                  src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : asset('assets/img/user2-160x160.jpg') }}"
                  class="user-image rounded-circle shadow"
                  alt="User Image"
                  style="width: 32px; height: 32px; object-fit: cover;"
                />
                <span class="position-absolute bottom-0 end-0 bg-success rounded-circle" style="width: 10px; height: 10px; border: 2px solid white;"></span>
              </div>
              <span class="d-none d-md-inline ms-2">{{ auth()->user()->name }}</span>
            </a>
            <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 position-absolute" 
                 style="min-width: 250px; right: 0; left: auto; margin-top: 0;">
              <!-- Header du profil -->
              <div class="p-3 bg-primary text-white rounded-top">
                <div class="d-flex align-items-center">
                  <img
                    src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : asset('assets/img/user2-160x160.jpg') }}"
                    class="rounded-circle me-3 border border-3 border-white"
                    alt="User Avatar"
                    style="width: 64px; height: 64px; object-fit: cover;"
                  />
                  <div>
                    <h6 class="mb-0 fw-bold">{{ auth()->user()->name }}</h6>
                    <small class="opacity-75">{{ auth()->user()->email }}</small>
                    <div class="mt-1">
                      <small class="badge bg-white text-primary">
                        {{ auth()->user()->isAdmin() ? 'Administrateur' : (auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Utilisateur') }}
                      </small>
                    </div>
                  </div>
                </div>
              </div>
              
              <!-- Options du profil -->
              <div class="p-3">
                <h6 class="dropdown-header text-uppercase text-muted mb-2">Gestion du compte</h6>
                
                <!-- Modifier le profil -->
                <a href="{{ route('profile.edit') }}" class="dropdown-item d-flex align-items-center py-2">
                  <div class="bg-light rounded-circle p-2 me-3">
                    <i class="bi bi-person-fill text-primary"></i>
                  </div>
                  <div>
                    <span class="d-block">Modifier le profil</span>
                    <small class="text-muted">Nom</small>
                  </div>
                </a>

                <!-- Modifier le mot de passe -->
                <a href="{{ route('change-password.edit') }}" class="dropdown-item d-flex align-items-center py-2">
                  <div class="bg-light rounded-circle p-2 me-3">
                    <i class="bi bi-shield-lock text-primary"></i>
                  </div>
                  <div>
                    <span class="d-block">Modifier le mot de passe</span>
                  </div>
                </a>
               
                <!-- Changer l'avatar -->
                <a href="{{ route('avatar.edit') }}" class="dropdown-item d-flex align-items-center py-2">
                  <div class="bg-light rounded-circle p-2 me-3">
                    <i class="bi bi-camera-fill text-primary"></i>
                  </div>
                  <div>
                    <span class="d-block">Changer la photo</span>
                    <small class="text-muted">Avatar et image de profil</small>
                  </div>
                </a>
                
                <!-- Déconnexion -->
                <form method="POST" action="{{ route('logout') }}" class="w-100">
                  @csrf
                  <button type="submit" class="dropdown-item d-flex align-items-center py-2 text-danger w-100">
                    <div class="bg-light rounded-circle p-2 me-3">
                      <i class="bi bi-box-arrow-right text-danger"></i>
                    </div>
                    <div>
                      <span class="d-block">Se déconnecter</span>
                    </div>
                  </button>
                </form>
              </div>
              
              <!-- Footer -->
              <div class="dropdown-footer p-3 bg-light text-center rounded-bottom">
                <small class="text-muted">
                  <i class="bi bi-clock-history me-1"></i>
                  Connecté {{ auth()->user()->created_at->locale('fr')->diffForHumans() }}
                </small>
              </div>
            </div>
          </li>
        </ul>
      </div>
      <!--end::Container-->
    </nav>
@else
    <!-- Navbar simple pour visiteurs non connectés -->
    <!-- <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('home') }}">ProductReview</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Connexion</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">Inscription</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav> -->
@endauth

<!-- Styles pour les deux navbars -->
<style>
    /* Styles pour la navbar connectée */
    .user-menu .dropdown-menu {
        position: absolute !important;
        right: 0 !important;
        left: auto !important;
        top: 100% !important;
        margin-top: 0.125rem !important;
        z-index: 1000;
    }

    /* Pour éviter le dropdown qui dépasse de l'écran */
    @media (max-width: 576px) {
        .user-menu .dropdown-menu {
            min-width: 220px !important;
            right: 10px !important;
        }
    }

    /* Pour les dropdowns au survol */
    .dropdown-hover:hover .dropdown-menu {
        display: block !important;
    }

    /* Empêcher le scroll du body quand le menu est ouvert */
    body.dropdown-open {
        overflow: hidden;
    }
</style>

<script>
// Activer les dropdowns au survol (uniquement pour la navbar connectée)
document.addEventListener('DOMContentLoaded', function() {
    // Sélectionner tous les éléments avec dropdown-hover dans la navbar connectée
    const dropdownHovers = document.querySelectorAll('.dropdown-hover');
    
    dropdownHovers.forEach(function(dropdown) {
        const toggle = dropdown.querySelector('.dropdown-toggle');
        const menu = dropdown.querySelector('.dropdown-menu');
        
        if (!toggle || !menu) return;
        
        // Afficher au survol
        dropdown.addEventListener('mouseenter', function() {
            menu.classList.add('show');
            toggle.setAttribute('aria-expanded', 'true');
            document.body.classList.add('dropdown-open');
            
            // Vérifier si le menu dépasse à droite
            const menuRect = menu.getBoundingClientRect();
            const viewportWidth = window.innerWidth;
            
            if (menuRect.right > viewportWidth) {
                // Ajuster la position pour qu'il ne dépasse pas
                const overflow = menuRect.right - viewportWidth;
                menu.style.right = 'auto';
                menu.style.left = `-${overflow + 10}px`;
            }
        });
        
        // Cacher quand la souris quitte
        dropdown.addEventListener('mouseleave', function() {
            menu.classList.remove('show');
            toggle.setAttribute('aria-expanded', 'false');
            document.body.classList.remove('dropdown-open');
            
            // Réinitialiser la position
            menu.style.right = '0';
            menu.style.left = 'auto';
        });
    });
});
</script>
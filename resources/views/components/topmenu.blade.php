@auth
<nav class="navbar navbar-expand-lg fixed-top bg-body shadow-sm app-header">
    {{-- <div class="container-fluid d-flex align-items-center justify-content-between"> --}}
<div class="container-fluid d-flex align-items-center">

        <!-- GAUCHE : Hamburger -->
        <button class="navbar-toggler border-0" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarContent"
                aria-controls="navbarContent"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

            <div class="flex-grow-1"></div>


        <!-- CENTRE : Logo + Menu -->
        <div class="collapse navbar-collapse justify-content-center" id="navbarContent">
            {{-- <div class="collapse navbar-collapse" id="navbarContent"> --}}

{{-- <ul class="navbar-nav mx-auto text-center align-items-center gap-3"> --}}
        <ul class="navbar-nav text-center bg-white align-items-center gap-3">

                <!-- Logo -->
                <li class="nav-item logo-item">
                    <a class="navbar-brand d-flex align-items-center" href="{{ route('user.index') }}">
                        <img src="{{ asset('images/logo-avisconnect.png') }}"
                             alt="AvisConnect"
                             style="height: 55px; width: auto;">
                    </a>
                </li>

                @if(auth()->user()->isUser() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                    <li class="nav-item">
                        <a class="nav-link px-3 text-primary" href="{{ route('user.index') }}">
                            <i class="bi bi-house-door-fill"></i>
                        </a>
                    </li>
                @endif

                <!-- AJOUT ICI -->
    <li class="nav-item">
        <a class="nav-link px-3" href="{{ route('company.index') }}">
            Entreprises
        </a>
    </li>

                <li class="nav-item">
                    <a class="nav-link px-3" href="{{ route('about') }}">À propos</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link px-3" href="{{ route('contact') }}">Contact</a>
                </li>

            </ul>
        </div>

            <div class="flex-grow-1"></div>

        <!-- DROITE : Notifications + Profil (HORS COLLAPSE) -->
        <div class="d-flex align-items-center gap-3 flex-shrink-0">

            <!-- Notifications -->
            <div class="nav-item dropdown" id="notification-dropdown">
                <a class="nav-link position-relative" href="#"
                   data-bs-toggle="dropdown"
                   data-bs-auto-close="outside"
                   aria-expanded="false">
                    <i class="bi bi-bell-fill fs-4"></i>
                    <span class="badge rounded-pill bg-primary navbar-badge"
                          id="notification-count">0</span>
                </a>

                <div class="dropdown-menu dropdown-menu-end p-0 shadow-lg"
                     style="min-width:270px;">
                    <div class="dropdown-header bg-primary text-white py-3 px-4 d-flex justify-content-between">
                        <strong>Notifications</strong>
                        <small id="notification-total">Aucune</small>
                    </div>

                    <div id="notification-list"
                         class="list-group list-group-flush"
                         style="max-height:400px; overflow-y:auto;">
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-bell fs-1 opacity-50"></i>
                            <p class="mb-0">Aucune notification</p>
                        </div>
                    </div>

                    <a href="{{ route('notifications.index') }}"
                       class="dropdown-footer text-center py-3 bg-light text-decoration-none small fw-medium">
                        Voir toutes
                    </a>
                </div>
            </div>

            <!-- Profil -->
            <div class="nav-item dropdown user-menu">
                <a class="nav-link d-flex align-items-center"
                   href="#" data-bs-toggle="dropdown">
                    <img src="{{ auth()->user()->avatar
                        ? asset('storage/'.auth()->user()->avatar)
                        : asset('assets/img/user2-160x160.jpg') }}"
                         class="rounded-circle shadow"
                         style="width:32px;height:32px;object-fit:cover;">
                    <span class="d-none d-lg-inline ms-2">
                        {{ auth()->user()->name }}
                    </span>
                </a>

                <div class="dropdown-menu dropdown-menu-end shadow-lg border-0"
                     style="min-width:260px;">
                    <div class="p-4 bg-primary text-white text-center rounded-top">
                        <img src="{{ auth()->user()->avatar
                            ? asset('storage/'.auth()->user()->avatar)
                            : asset('assets/img/user2-160x160.jpg') }}"
                             class="rounded-circle border border-4 border-white mb-2"
                             style="width:70px;height:70px;">
                        <h6 class="mb-0">{{ auth()->user()->name }}</h6>
                        <small class="opacity-75">{{ auth()->user()->email }}</small>
                    </div>

                    <div class="p-3">
                        <h6 class="dropdown-header text-uppercase text-muted small mb-3">Gestion du compte</h6>
                        <a href="{{ route('profile.edit') }}" class="dropdown-item">
                            <i class="bi bi-person-circle text-primary me-2"></i> Modifier le profil
                        </a>

                        <a href="{{ route('change-password.edit') }}" class="dropdown-item">
                            <i class="bi bi-shield-lock text-primary me-2"></i> Modifier le Mot de passe
                        </a>

                        <!-- Dans le dropdown profil – après "Modifier le Mot de passe" -->

{{-- @if(!auth()->user()->hasCompany() && !auth()->user()->isSuperAdmin())
    <a href="{{ route('company.request.create') }}" class="dropdown-item">
        <i class="bi bi-building-add text-primary me-2"></i>
        J'ai une entreprise
    </a>

@elseif(auth()->user()->company?->isPending())
    <div class="dropdown-item text-muted">
        <i class="bi bi-hourglass-split me-2"></i>
        Demande d'entreprise en attente...
    </div>

@elseif(auth()->user()->company?->isApproved())
    <div class="dropdown-item text-success">
        <i class="bi bi-building-check me-2"></i>
        Entreprise validée
    </div>

@elseif(auth()->user()->company?->isRejected())
    <a href="{{ route('company.request.create') }}" class="dropdown-item text-warning">
        <i class="bi bi-exclamation-triangle me-2"></i>
        Demande refusée – nouvelle tentative
    </a>
@endif --}}

                        <!-- Lien ADMIN visible UNIQUEMENT pour admin/superadmin -->
    @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
    <a href="{{ route('dashboard') }}"
       class="dropdown-item fw-bold text-primary"
       target="_blank"
       >
        Tableau de bord
    </a>
@endif

                        <hr>

                        {{-- <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i> Déconnexion
                            </button>
                        </form> --}}
                     <button type="button"
        class="dropdown-item text-danger"
        data-bs-toggle="modal"
        data-bs-target="#logoutModal">
    <i class="bi bi-box-arrow-right me-2"></i> Déconnexion
</button>
   
                    </div>
                    <div class="dropdown-footer bg-light text-center small text-muted py-2 rounded-bottom">
            Connecté {{ auth()->user()->created_at->locale('fr')->diffForHumans() }}
        </div>

                </div>
            </div>
 
        </div>
    </div>
</nav>


@else
    <!-- Navbar pour visiteurs -->
    <nav class="app-header navbar navbar-expand-lg bg-body fixed-top shadow-sm">
        <div class="container-fluid">
            <button class="navbar-toggler border-0 order-1" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarGuestContent" aria-controls="navbarGuestContent" aria-expanded="false"
                    aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse order-3 order-lg-2" id="navbarGuestContent">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 align-items-center">
                    <!-- Logo agrandi pour visiteurs -->
                    <li class="nav-item me-4 me-lg-5">
                        <a class="navbar-brand d-flex align-items-center" href="{{ route('user.index') }}">
                            <img src="{{ asset('images/logo-avisconnect.png') }}" 
                                 alt="AvisConnect Logo" 
                                 class="me-2 img-fluid"
                                 style="height: 70px; width: auto; max-width: 280px;">
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 text-primary" href="{{ route('user.index') }}">
                            {{-- Accueil --}}
                            <i class="bi bi-house-door-fill"></i>
                            {{-- <span class="visually-hidden">Accueil</span> --}}
                        </a>
                    </li>
                    <!-- AJOUT ICI -->
    <li class="nav-item">
        <a class="nav-link px-3" href="{{ route('company.index') }}">
             Entreprises
        </a>
    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="{{ route('about') }}">À propos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>
            </div>

            <ul class="navbar-nav order-2 order-lg-3">
                <li class="nav-item">
                    <a class="nav-link btn btn-outline-primary px-4 mx-3" href="{{ route('login') }}">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Connexion/Inscription
                    </a>
                </li>
            </ul>
        </div>
    </nav>
@endauth

<!-- MODAL CONFIRMATION DÉCONNEXION -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">

            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-question-circle text-warning me-2"></i>
                    Confirmation
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">
                <p class="mb-0 fs-5">
                    Êtes-vous sûr de vouloir vous déconnecter ?
                </p>
            </div>

            <div class="modal-footer justify-content-center gap-3">

                <!-- NON → accueil -->
                <a href="{{ route('user.index') }}"
                   class="btn btn-outline-secondary px-4">
                    Non
                </a>

                <!-- OUI → logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger px-4">
                        Oui
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>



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

    #notification-list .list-group-item {
    position: relative;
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

    #notification-dropdown .dropdown-menu {
    right: 0 !important;
}


.app-header {
        height: 76px; /* même hauteur pour tous */
        z-index: 1030;
        transition: all 0.3s ease;
    }

    .app-header.scrolled {
        background-color: rgba(255, 255, 255, 0.95) !important;
        backdrop-filter: blur(10px);
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    }

    body {
        padding-top: 76px; /* Ajuste selon la hauteur réelle de ta navbar */
    }

   
    /* @media (max-width: 991.98px) {
        body {
            padding-top: 66px;
        }
        
        .navbar-nav .nav-link {
            padding-top: 0.75rem !important;
            padding-bottom: 0.75rem !important;
        }
    } */

    /* CENTRAGE DU MENU MOBILE */
@media (max-width: 991.98px) {
    #navbarContent {
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        background: white;
        padding: 1.5rem 0;
        box-shadow: 0 10px 20px rgba(0,0,0,.1);
    }

    #navbarContent .navbar-nav {
        width: 100%;
        flex-direction: column;
        align-items: center
    }
  #navbarContent .logo-item {
        margin-bottom: 1rem;
    }

    #navbarContent .navbar-brand {
        margin-right: 0;
        justify-content: center;
    }

    #navbarContent .nav-item {
        width: 100%;
        text-align: center;
    }

    #navbarContent .nav-link {
        justify-content: center;
        font-size: 1.1rem;
    }
}


    /* Badge notification */
    .navbar-badge {
        font-size: 0.65rem;
        padding: 0.2em 0.5em;
    }

    /* Hover dropdown */
    @media (min-width: 992px) {
        .dropdown-hover:hover > .dropdown-menu {
            display: block;
            margin-top: 0;
        }
    }

#notification-list .list-group-item {
    transition: background-color 0.2s;
}
#notification-list .list-group-item:hover {
    background-color: #f8f9fa;
}
#notification-list::-webkit-scrollbar {
    width: 6px;
}
#notification-list::-webkit-scrollbar-thumb {
    background-color: #dee2e6;
    border-radius: 3px;
}
.navbar-badge {
    font-size: 0.65rem;
    padding: 0.2em 0.4em;
    top: 0.5rem !important;
    start: 0.5rem !important;
}

</style>


<script>
window.Laravel = {
    userId: {{ auth()->check() ? auth()->id() : 'null' }},
    csrfToken: '{{ csrf_token() }}'
};



function formatRelativeDate(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diffInSeconds = Math.floor((now - date) / 1000);

    if (diffInSeconds < 60) return "à l'instant";
    if (diffInSeconds < 3600) {
        const minutes = Math.floor(diffInSeconds / 60);
        return `il y a ${minutes} minute${minutes > 1 ? 's' : ''}`;
    }
    if (diffInSeconds < 86400) {
        const hours = Math.floor(diffInSeconds / 3600);
        return `il y a ${hours} heure${hours > 1 ? 's' : ''}`;
    }

    const days = Math.floor(diffInSeconds / 86400);
    if (days < 7) return `il y a ${days} jour${days > 1 ? 's' : ''}`;

    const weeks = Math.floor(days / 7);
    if (weeks < 5) return `il y a ${weeks} semaine${weeks > 1 ? 's' : ''}`;

    const months = Math.floor(days / 30);
    if (months < 12) return `il y a ${months} mois`;

    const years = Math.floor(days / 365);
    return `il y a ${years} an${years > 1 ? 's' : ''}`;
}


// UN SEUL getNotificationUrl – CORRIGÉ ET COMPLET
function getNotificationUrl(notif) {
    const data = notif.data || {};
    const type = notif.type;

    // Réponse à un commentaire → va sur la RÉPONSE (review_id = l'ID de la réponse)
    if (type === 'comment_reply') {
        return `/products/${data.product_id}#review-${data.review_id}`;
    }

    // Like ou dislike → va sur le COMMENTAIRE concerné
    if (type === 'comment_vote') {
        return `/products/${data.product_id}#review-${data.review_id}`;
    }

    // Nouveau produit → va sur le produit
    if (type === 'new_product') {
        return `/products/${data.product_id}`;
    }

    // Nouveaux cas
    if (type === 'company_approved') {
        return '/admin/dashboard';  // ou '/admin/dashboard' ou route('dashboard')
    }

    if (type === 'company_rejected') {
        return '/company/request';  // pour refaire la demande
    }

    // Fallback
    return '#';
}


function renderNotification(notif) {
    const isUnread = !notif.read_at;
    const causerName = notif.causer?.name || 'Un utilisateur';
    let message = notif.data?.message || 'Nouvelle notification';

    // Personnalisation du message
    if (notif.type === 'comment_reply') {
        message = `${causerName} a répondu à votre commentaire`;
    } else if (notif.type === 'comment_vote') {
        const action = notif.data?.is_like ? 'a aimé' : 'n\'a pas aimé';
        message = `${causerName} ${action} votre commentaire`;
    } else if (notif.type === 'new_product') {
        message = `Nouveau produit : ${notif.data.product_title}`;
    }


    // Nouvelles notifications entreprise
    else if (notif.type === 'company_approved') {
        message = `Votre entreprise ${notif.data.company_name} a été approuvée !`;
    } else if (notif.type === 'company_rejected') {
        message = `Demande refusée pour ${notif.data.company_name}`;
        if (notif.data.reason) {
            message += ` (${notif.data.reason})`;
        }
    }

    const avatar = notif.causer?.avatar || '/images/default-avatar.png';

    return `
        <a href="${getNotificationUrl(notif)}" 
           class="list-group-item list-group-item-action d-flex align-items-start gap-3 py-3 px-4 ${isUnread ? 'bg-light' : ''}"
           style="text-decoration: none;">
            <img src="${avatar}" 
                 class="rounded-circle shadow-sm" 
                 width="44" height="44" 
                 alt="${causerName}"
                 onerror="this.src='/images/default-avatar.png'">
            <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="mb-1 fw-semibold text-dark">${message}</h6>
                        <small class="text-muted mt-1">
                         ${formatRelativeDate(notif.created_at)}
                        </small>
                    </div>
                </div>
            </div>
        </a>
    `;
}


if (window.Laravel.userId) {
    const fetchNotifications = async () => {
        try {
            const response = await fetch('/api/notifications', {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': window.Laravel.csrfToken,
                }
            });

            if (!response.ok) throw new Error('Erreur réseau');

            const { notifications, unread_count } = await response.json();

            const countBadge = document.getElementById('notification-count');
            const totalElement = document.getElementById('notification-total');
            const list = document.getElementById('notification-list');

            if (countBadge) {
                countBadge.textContent = unread_count > 99 ? '99+' : unread_count;
                countBadge.style.display = unread_count > 0 ? 'inline-block' : 'none';
            }

            if (totalElement) {
                totalElement.textContent = unread_count > 0 
                    ? `${unread_count} nouvelle${unread_count > 1 ? 's' : ''}`
                    : 'Aucune nouvelle';
            }

            if (list) {
                list.innerHTML = '';
                if (notifications.length === 0) {
                    list.innerHTML = `
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-bell-slash fs-1 opacity-50"></i>
                            <p class="mt-3 mb-0">Aucune notification pour le moment</p>
                        </div>
                    `;
                } else {
                    notifications.slice(0, 3).forEach(notif => {
                        list.insertAdjacentHTML('beforeend', renderNotification(notif));
                    });
                }
            }
        } catch (error) {
            console.error('Erreur lors du chargement des notifications:', error);
        }
    };

    fetchNotifications();
    setInterval(fetchNotifications, 30000);

    // Marquer comme lu à l'ouverture
    const dropdownToggle = document.querySelector('#notification-dropdown [data-bs-toggle="dropdown"]');
    if (dropdownToggle) {
        dropdownToggle.addEventListener('shown.bs.dropdown', async () => {
            if (document.getElementById('notification-count').style.display !== 'none') {
                try {
                    await fetch('/notifications/mark-as-read', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': window.Laravel.csrfToken,
                            'Content-Type': 'application/json'
                        }
                    });
                    fetchNotifications();
                } catch (error) {
                    console.error('Erreur mark as read:', error);
                }
            }
        });
    }
}
</script>
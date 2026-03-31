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
          @endif
        </ul>
        <!-- End navbar links -->

        <ul class="navbar-nav ms-auto">
          <!-- Messages Dropdown Menu - SUPPRIMÉ POUR LES UTILISATEURS NORMALUX -->
          @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
          {{-- <li class="nav-item dropdown dropdown-hover">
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
          </li> --}}
          @endif

         
           <!-- Notifications -->
                <li class="nav-item dropdown dropdown-hover" id="notification-dropdown">
                    <a class="nav-link position-relative" data-bs-toggle="dropdown" data-bs-auto-close="outside"
                       data-bs-display="static" href="#" aria-expanded="false">
                        <i class="bi bi-bell-fill fs-4"></i>
                        <span class="navbar-badge badge rounded-pill bg-primary"
                              id="notification-count">0</span>
                    </a>
<div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0 shadow-lg" 
                         style="width: 380px; max-height: 80vh;">
                        <!-- Header -->
                        <div class="dropdown-header bg-primary text-white d-flex justify-content-between align-items-center py-3 px-4">
                            <h6 class="mb-0 fw-bold">Notifications</h6>
                            <small id="notification-total">Aucune nouvelle</small>
                        </div>

                        <!-- Liste -->
                        <div id="notification-list" 
                             class="list-group list-group-flush" 
                             style="max-height: 400px; overflow-y: auto;">
                            <div class="text-center py-5 text-muted">
                                <i class="bi bi-bell fs-1 opacity-50"></i>
                                <p class="mt-3 mb-0">Aucune notification pour le moment</p>
                            </div>
                        </div>

                        <!-- Footer -->
                        <a href="{{ route('notifications.index') }}" 
                           class="dropdown-footer text-center py-3 bg-light text-decoration-none small fw-medium">
                            Voir toutes les notifications <i class="bi bi-arrow-right ms-1"></i>
                        </a> 
                    </div>
                </li>

               
                 <!-- User Menu -->
<li class="nav-item dropdown user-menu dropdown-hover">
    <a href="#" class="nav-link dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
        <img src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : asset('assets/img/user2-160x160.jpg') }}"
             class="rounded-circle shadow"
             alt="User Avatar"
             style="width: 32px; height: 32px; object-fit: cover;">
        <span class="d-none d-lg-inline">{{ auth()->user()->name }}</span>
    </a>

    <div class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="min-width: 250px; right: 0; left: auto; margin-top: 0;">
        <!-- Header profil -->
        <div class="p-4 bg-primary text-white rounded-top text-center">
            <img src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : asset('assets/img/user2-160x160.jpg') }}"
                 class="rounded-circle border border-4 border-white mb-3"
                 alt="User Avatar"
                 style="width: 80px; height: 80px; object-fit: cover;">
            <h6 class="mb-1 fw-bold">{{ auth()->user()->name }}</h6>
            <small class="opacity-75 d-block">{{ auth()->user()->email }}</small>
            {{-- <small class="badge bg-white text-primary mt-2">
                {{ auth()->user()->isAdmin() ? 'Administrateur' : (auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Utilisateur') }}
            </small> --}}
        </div>

        <!-- Options -->
        <div class="p-3">
            <h6 class="dropdown-header text-uppercase text-muted small mb-3">Gestion du compte</h6>

            <!-- Lien unique vers le formulaire combiné -->
            <a href="{{ route('profile.edit') }}" class="dropdown-item rounded py-2 px-3 mb-2 d-flex align-items-center">
                <i class="bi bi-person-circle text-primary me-3 fs-5"></i>
                <div>
                    <strong>Modifier le profil</strong><br>
                    <small class="text-muted">Nom et photo de profil</small>
                </div>
            </a>

            <a href="{{ route('change-password.edit') }}" class="dropdown-item rounded py-2 px-3 mb-2 d-flex align-items-center">
                <i class="bi bi-shield-lock text-primary me-3 fs-5"></i>
                <div>
                    <strong>Changer le mot de passe</strong>
                </div>
            </a>

            <hr class="my-3">


            {{-- <form method="POST" action="{{ route('logout') }}" class="d-inline w-100">
                @csrf
                <button type="submit" class="dropdown-item text-danger rounded py-2 px-3 w-100 text-start d-flex align-items-center">
                    <i class="bi bi-box-arrow-right me-3 fs-5"></i>
                    <span>Se déconnecter</span>
                </button>
            </form> --}}
            <a href="#" 
               class="dropdown-item text-danger rounded py-2 px-3 w-100 text-start d-flex align-items-center"
               data-bs-toggle="modal" 
               data-bs-target="#logoutModal">
                <i class="bi bi-box-arrow-right me-3 fs-5"></i>
                <span>Déconnexion</span>
            </a>
        </div>

        <div class="dropdown-footer bg-light text-center small text-muted py-2 rounded-bottom">
            Connecté {{ auth()->user()->created_at->locale('fr')->diffForHumans() }}
        </div>
    </div>
</li>
        </ul>
      </div>
      <!--end::Container-->
    </nav>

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

                <!-- NON → dashboard -->
                <a href="{{ route('dashboard') }}"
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

      #notification-dropdown .dropdown-menu {
    right: 0 !important;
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


function getNotificationUrl(notif) {
    const data = notif.data || {};
    const type = notif.type;

    switch (type) {
        case 'comment_report':
            return '/admin/comment-reports';

        case 'admin_comment_reply':
        case 'admin_comment_vote':
            // Lien vers le produit + ancre sur le commentaire concerné
            if (data.product_id && data.review_id) {
                return `/products/${data.product_id}#review-${data.review_id}`;
            }
            return '#';

        case 'comment_reply':
        case 'comment_vote':
            // Pour les notifications utilisateurs normaux (si besoin)
            if (data.product_id && data.review_id) {
                return `/products/${data.product_id}#review-${data.review_id}`;
            }

            // Dans getNotificationUrl(notif)
if (notif.type === 'new_company_request') {
    return '/superadmin/companies/pending';
}
            return '#';

        default:
            return '#';
    }
}


function getNotificationMessage(notif, causerName) {
    switch (notif.type) {

        case 'admin_comment_reply':
            return `${causerName} a répondu à votre commentaire`;

        case 'admin_comment_vote':
            return `${causerName} ${notif.data?.is_like ? 'a aimé' : 'n’a pas aimé'} votre commentaire`;

        case 'comment_reply':
            return `${causerName} a répondu à votre commentaire`;

        case 'comment_vote':
            return `${causerName} ${notif.data?.is_like ? 'a aimé' : 'n’a pas aimé'} votre commentaire`;

        case 'comment_report':
            return `${causerName} a signalé un commentaire`;

        case 'new_company_request':
            return `Nouvelle demande : ${notif.data.company_name} par ${notif.data.user_name}`;

        case 'company_approved':
            return `Votre entreprise a été approuvée`;

        case 'company_rejected':
            return `Votre entreprise a été refusée`;

        case 'new_product':
            return `Nouveau produit ajouté`;

        default:
            return notif.data?.message ?? 'Nouvelle notification';
    }
}



// function renderNotification(notif) {
//     const isUnread = !notif.read_at;
//     const causerName = notif.causer?.name ?? 'Un utilisateur';
//     const avatar = notif.causer?.avatar ?? '/images/default-avatar.png';

//     let message = 'Nouvelle notification';

//    // Dans renderNotification()
// if (notif.type === 'admin_comment_reply') {
//     message = `${causerName} a répondu à votre commentaire`;
// } else if (notif.type === 'admin_comment_vote') {
//     const action = notif.data?.is_like ? 'a aimé' : 'n\'a pas aimé';
//     message = `${causerName} ${action} votre commentaire`;
// } else if (notif.type === 'comment_report') {
//     message = `${causerName} a signalé un commentaire`;
// }
// // Dans renderNotification(notif)
// else if (notif.type === 'new_company_request') {
//     message = `Nouvelle demande : ${notif.data.company_name} par ${notif.data.user_name}`;
// }

//     return `
//         <a href="${getNotificationUrl(notif)}"
//            class="list-group-item list-group-item-action d-flex gap-3 py-3 px-4 ${isUnread ? 'bg-light' : ''}">
//             <img src="${avatar}" class="rounded-circle" width="44" height="44">
//             <div>
//                 <h6 class="mb-1">${message}</h6>
//                 <small class="text-muted">
//                     ${formatRelativeDate(notif.created_at)}
//                 </small>
//             </div>
//         </a>
//     `;
// }


function renderNotification(notif) {
    const isUnread = !notif.read_at;
    const causerName = notif.causer?.name ?? 'Un utilisateur';
    const avatar = notif.causer?.avatar ?? '/images/default-avatar.png';

    const message = getNotificationMessage(notif, causerName);

    return `
        <a href="${getNotificationUrl(notif)}"
           class="list-group-item list-group-item-action d-flex gap-3 py-3 px-4 ${isUnread ? 'bg-light' : ''}">
            <img src="${avatar}" class="rounded-circle" width="44" height="44">
            <div>
                <h6 class="mb-1">${message}</h6>
                <small class="text-muted">
                    ${formatRelativeDate(notif.created_at)}
                </small>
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
                countBadge.style.display = unread_count > 0 ? 'inline-block': 'none';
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
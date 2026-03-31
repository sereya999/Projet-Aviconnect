@auth
    @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
    <!--begin::Sidebar-->
    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <!--begin::Sidebar Brand-->
        <div class="sidebar-brand">
            <a href="{{ route('dashboard') }}" class="brand-link">
                {{-- <img src="{{ asset('assets/img/AdminLTELogo.png') }}" alt="AdminLTE Logo" class="brand-image opacity-75 shadow" /> --}}
                <span class="brand-text fw-light">AvisConnect</span>
            </a> 
            {{-- <a class="navbar-brand d-flex align-items-center" href="{{ route('user.index') }}">
                            <img src="{{ asset('images/logo-avisconnect.png') }}" 
                                 alt="AvisConnect Logo" 
                                 class="me-2 img-fluid"
                                 style="height: 90px; width: auto; max-width: 300px;">
                     <span class="brand-text fw-light">AvisConnect</span>

                        </a> --}}
                        
        </div> 

        <!--end::Sidebar Brand-->
        
        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                    
                    <!-- Tableau de bord -->
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Tableau de bord</p>
                        </a>
                    </li>

                    <!-- Catégories -->
                    <li class="nav-item">
                        <a href="{{ route('admin.categories.accueil') }}" class="nav-link {{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-tags"></i>
                            <p>Catégories</p>
                        </a>
                    </li>

                    <!-- Tags -->
                    <li class="nav-item">
                        <a href="{{ route('admin.tags.accueil') }}" class="nav-link {{ request()->routeIs('admin.tags*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-tag"></i>
                            <p>Tags</p>
                        </a>
                    </li>

                    <!-- Gestion Produits -->
                    <li class="nav-item">
                        <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products*') || request()->routeIs('admin.products*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-box-seam"></i>
                            <p>Gestion Produits</p>
                        </a>
                    </li>
                    <!-- Signalements (affiché pour admin ET superadmin) -->
                    <li class="nav-item">
                        <a href="{{ route('admin.comment_reports.index') }}"
                           class="nav-link {{ request()->routeIs('admin.comment_reports*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-flag"></i>
                            <p>Signalements</p>
                            {{-- @if($pendingReports = \App\Models\ReviewReport::where('status', 'pending')->count())
                                <span class="badge badge-danger right">{{ $pendingReports }}</span>
                            @endif --}}
                        </a>
                    </li>

<li class="nav-item">
    <a href="{{ route('admin.hidden_comments') }}"
       class="nav-link {{ request()->routeIs('admin.hidden_comments') ? 'active' : '' }}">
        <i class="nav-icon bi bi-eye-slash"></i>
        <p>Commentaires masqués</p>
        {{-- @if($hiddenCount = Review::where('is_hidden', true)->count())
            <span class="badge badge-warning right">{{ $hiddenCount }}</span>
        @endif --}}
    </a>
</li>

<li class="nav-item">
        <a href="{{ route('user.index') }}" class="nav-link" target="_blank">
            <i class="nav-icon bi bi-box-arrow-up-right"></i>
            <p>Voir le site public</p>
        </a>
    </li>


                    <!-- === SECTION EXCLUSIVE SUPERADMIN === -->
@if(auth()->user()->isSuperAdmin())
    <!-- Demandes d'entreprises en attente -->
       <!-- Liste des utilisateurs (affiché pour admin ET superadmin) -->
                    <li class="nav-item">
                        <a href="{{ route('admin.users.index') }}"
                           class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-people"></i>
                            <p>Liste des utilisateurs</p>
                        </a>
                    </li>
        <!-- Demandes d'entreprises en attente -->
    <li class="nav-item">
        <a href="{{ route('superadmin.companies.pending') }}" 
           class="nav-link {{ request()->routeIs('superadmin.companies.pending') ? 'active' : '' }}">
            <i class="nav-icon bi bi-building-up text-white"></i>
            <p>Demandes entreprises</p>
            @php
                $pendingCompaniesCount = \App\Models\Company::where('status', 'pending')->count();
            @endphp
            @if($pendingCompaniesCount > 0)
                <span class="badge badge-warning right">{{ $pendingCompaniesCount }}</span>
            @endif
        </a>
    </li>

    <li class="nav-item">
    <a href="{{ route('superadmin.banners.index') }}"
       class="nav-link {{ request()->routeIs('superadmin.banners*') ? 'active' : '' }}">
        <i class="nav-icon bi bi-image"></i>
        <p>Gestion Bannières</p>
    </a>
</li>


    <li class="nav-item">
    <a href="{{ route('superadmin.products.pending') }}" 
       class="nav-link {{ request()->routeIs('superadmin.products.pending') ? 'active' : '' }}">
        <i class="nav-icon bi bi-box-seam text-white"></i>
        <p>Produits en attente</p>
        @php
            $pendingProducts = \App\Models\Product::where('status', 'pending')->count();
        @endphp
        @if($pendingProducts > 0)
            <span class="badge bg-warning right">{{ $pendingProducts }}</span>
        @endif
    </a>
</li>

   
    <!-- Autres fonctionnalités superadmin si besoin -->
    <!-- ex: Sauvegarde base de données, logs, etc. -->
@endif

                </ul>
            </nav>
        </div>
        <!--end::Sidebar Wrapper-->
    </aside>
    <!--end::Sidebar-->
    @endif
@endauth
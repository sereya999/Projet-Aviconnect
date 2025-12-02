<!--begin::Sidebar-->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
  <!--begin::Sidebar Brand-->
  <div class="sidebar-brand">
    <!--begin::Brand Link-->
    <a href="{{ route('dashboard') }}" class="brand-link">
      <!--begin::Brand Image-->
      <img
        src="{{ asset('assets/img/AdminLTELogo.png') }}"
        alt="AdminLTE Logo"
        class="brand-image opacity-75 shadow"
      />
      <!--end::Brand Image-->
      <!--begin::Brand Text-->
      <span class="brand-text fw-light">ProductReview</span>
      <!--end::Brand Text-->
    </a>
    <!--end::Brand Link-->
  </div>
  <!--end::Sidebar Brand-->
  
  <!--begin::Sidebar Wrapper-->
  <div class="sidebar-wrapper">
    <nav class="mt-2">
      <!--begin::Sidebar Menu-->
      <ul
        class="nav sidebar-menu flex-column"
        data-lte-toggle="treeview"
        role="menu"
        data-accordion="false"
      >
        <!-- SECTION UTILISATEURS NORMaux -->
        @if(auth()->user()->isUser())
        <li class="nav-item">
          <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.index') ? 'active' : '' }}">
            <i class="nav-icon bi bi-house"></i>
            <p>Accueil</p>
          </a>
        </li>

        <!-- <li class="nav-item">
          <a href="{{ route('user.index') }}" class="nav-link {{ request()->routeIs('products.index') ? 'active' : '' }}">
            <i class="nav-icon bi bi-box-seam"></i>
            <p>Produits</p>
          </a>
        </li> -->

        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon bi bi-chat-text"></i>
            <p>Mes Avis</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon bi bi-heart"></i>
            <p>Favoris</p>
          </a>
        </li>
        @endif

        <!-- SECTION ADMINISTRATEURS -->
        @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
        <li class="nav-item">
          <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="nav-icon bi bi-speedometer2"></i>
            <p>Tableau de bord</p>
          </a>
        </li>


        <li class="nav-item">
          <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}">
            <i class="nav-icon bi bi-box-seam"></i>
            <p>Gestion Produits</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="#" class="nav-link {{ request()->routeIs('admin.moderation') ? 'active' : '' }}">
            <i class="nav-icon bi bi-shield-check"></i>
            <p>Modération Avis</p>
          </a>
        </li>
        @endif

        <!-- SECTION SUPER ADMIN -->
        @if(auth()->user()->isSuperAdmin())
        <li class="nav-header">SUPER ADMIN</li>
        
        <li class="nav-item">
          <a href="{{ route('super-admin.system') }}" class="nav-link {{ request()->routeIs('super-admin.system') ? 'active' : '' }}">
            <i class="nav-icon bi bi-gear"></i>
            <p>Paramètres Système</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="{{ route('super-admin.performance') }}" class="nav-link {{ request()->routeIs('super-admin.performance') ? 'active' : '' }}">
            <i class="nav-icon bi bi-database"></i>
            <p>Backup Base</p>
          </a>
        </li>
        @endif

        <!-- SECTION COMMUNE À TOUS -->
        <li class="nav-header">COMPTE</li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon bi bi-person"></i>
            <p>Mon Profil</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon bi bi-question-circle"></i>
            <p>Aide & Support</p>
          </a>
        </li>
      </ul>
      <!--end::Sidebar Menu-->
    </nav>
  </div>
  <!--end::Sidebar Wrapper-->
</aside>
<!--end::Sidebar-->
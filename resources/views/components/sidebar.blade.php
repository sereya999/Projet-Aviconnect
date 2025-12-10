@auth
    @php
        $user = auth()->user();
    @endphp
@if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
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
        <!-- SECTION ADMINISTRATEURS -->
        <li class="nav-item">
          <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="nav-icon bi bi-speedometer2"></i>
            <p>Tableau de bord</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="{{ route('admin.categories.accueil') }}" class="nav-link {{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
            <i class="nav-icon bi bi-tags"></i>
            <p>Catégories</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="{{ route('admin.tags.accueil') }}" class="nav-link {{ request()->routeIs('admin.tags*') ? 'active' : '' }}">
            <i class="nav-icon bi bi-tag"></i>
            <p>Tags</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products*') ? 'active' : '' }}">
            <i class="nav-icon bi bi-box-seam"></i>
            <p>Gestion Produits</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="{{ route('admin.reviews.moderation') }}" class="nav-link {{ request()->routeIs('admin.moderation*') ? 'active' : '' }}">
            <i class="nav-icon bi bi-shield-check"></i>
            <p>Modération Avis</p>
          </a>
        </li>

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
      </ul>
      <!--end::Sidebar Menu-->
    </nav>
  </div>
  <!--end::Sidebar Wrapper-->
</aside>
<!--end::Sidebar-->
@endif
@endauth

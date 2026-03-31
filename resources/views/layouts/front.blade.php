<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="user-name" content="{{ auth()->user()?->name ?? 'Vous' }}">
    <meta name="user-avatar" content="{{ auth()->user()?->avatar ? Storage::url(auth()->user()->avatar) : asset('images/default-avatar.png') }}">
    @if(isset($product))
        <meta name="product-id" content="{{ $product->id }}">
        <meta name="reviews-store-url" content="{{ route('user.reviews.store', $product) }}">
    @endif

    @auth
        <meta name="user-id" content="{{ auth()->id() }}">
    @endauth
    <title>@yield('title', 'AvisConnect')</title>
    
    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="{{ asset('css/adminlte.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    
    @viteReactRefresh
    @vite(['resources/js/comments.jsx'])
    {{-- @vite('resources/css/tailwind.css') --}}

   
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">

        <!-- Header fixe -->
        @include('components.topmenu')

        <!-- Sidebar fixe -->

        <!--begin::App Main-->
        <main class="app-main">
            <!--begin::App Content Header-->
            <div class="app-content-header">
                <!--begin::Container-->
                <div class="container-fluid">
                    <!--begin::Row-->
                    <div class="row">
                        <!-- <div class="col-sm-6">
                             <h3 class="mb-0">@yield('page-title', 'Tableau de Bord')</h3> 
                        </div> -->
                        <!-- <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                @yield('breadcrumb', '
                                <li class="breadcrumb-item"><a href="{{ route(\'dashboard\') }}">Accueil</a></li>
                                <li class="breadcrumb-item active">Dashboard</li>
                                ')
                            </ol>
                        </div> -->
                    </div>
                    <!--end::Row-->
                </div>
                <!--end::Container-->
            </div>
            <!--end::App Content Header-->

            <!--begin::App Content-->
            <div class="app-content">
                <!--begin::Container-->
                <div class="container-fluid">
                    <!-- Contenu spécifique à chaque rôle -->
                    @yield('content')
                </div>
                <!--end::Container-->
            </div>
            <!--end::App Content-->
        </main>
        <!--end::App Main-->
        <!--begin::Footer-->
        
        <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->


    <!-- === TOAST CONTAINER (à mettre juste avant la fermeture de </body>) === -->
    <div id="toast-container">
        <div class="toastify-container">
            <div class="Toastify__toast-container Toastify__toast-container--top-center"></div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/adminlte.min.js') }}"></script>
    
<!-- Avant la fermeture du body -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


 
    <!-- Scripts spécifiques aux pages -->
    
    @yield('scripts')
</body>
</html>
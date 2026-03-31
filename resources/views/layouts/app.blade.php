<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Métadonnées nécessaires pour le système de commentaires React -->
    <meta name="user-name" content="{{ auth()->user()?->name ?? 'Admin' }}">
    <meta name="user-avatar" content="{{ auth()->user()?->avatar ? Storage::url(auth()->user()->avatar) : asset('images/default-avatar.png') }}">
    
    @auth
        <meta name="user-id" content="{{ auth()->id() }}">
    @endauth

<!-- Ces métas seront définies dynamiquement dans la vue si un produit est présent -->
    @stack('meta')



    <title>@yield('title', 'Dashboard - AvisConnect')</title>
    
    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="{{ asset('css/adminlte.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet"> -->

    <!-- Chart.js CSS (optionnel, pour certains plugins) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/chart.js/dist/chart.min.css">

     @viteReactRefresh
    @vite(['resources/js/comments.jsx'])

</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
        <!-- Header fixe -->
        @include('components.header')

        <!-- Sidebar fixe -->
        @include('components.sidebar')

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
        <!-- <footer class="app-footer">
            <div class="float-end d-none d-sm-inline">
                ProductReview v1.0
            </div>
            <strong>
                Copyright &copy; 2025
                <a href="#" class="text-decoration-none">ProductReview</a>.
            </strong>
            Tous droits réservés.
        </footer> -->
        <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->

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
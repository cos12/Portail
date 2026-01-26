<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Google Fonts -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
        
        <!-- Essential CSS -->
        <link rel="stylesheet" href="{{asset('adminlte/plugins/fontawesome-free/css/all.min.css')}}">
        <link rel="stylesheet" href="{{asset('adminlte/dist/css/adminlte.min.css')}}">
        <link rel="stylesheet" href="{{asset('adminlte/plugins/overlayScrollbars/css/OverlayScrollbars.min.css')}}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
       
    </head>
    <body class="hold-transition sidebar-mini layout-fixed">
        <div class="wrapper"> 
            @include('layouts.navigation')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white dark:bg-gray-200 shadow">
                    <aside class=" main-sidebar sidebar-cyan-cyan elevation-4 sidebar-light-olive">
                        <a href="{{ route('dashboard') }}" class="brand-link brand-link bg-cyan">
                            <img src="{{asset('adminlte/images/LogoARMP.png')}}" alt="ARMP" class="brand-image img-circle elevation-3">
                            <span class="brand-text font-weight-light">Suivi CPMP</span>
                        </a>

                        <div class="sidebar">
                        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                            <div class="image">
                                <img src="{{asset('adminlte/images/LogoARMP.png')}}" class="img-circle elevation-2" alt="User">
                            </div>
                            <div class="info">
                                <a href="#" class="d-block">{{ Auth::user()->name }}</a>
                            </div>
                        </div>

                        <nav class="mt-2">
                            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                                <li class="nav-item menu-open">
                                    <a href="#" class="nav-link active">
                                        <i class="nav-icon fas fa-tachometer-alt"></i>
                                        <p>Tableau de Bord<i class="right fas fa-angle-left"></i></p>
                                    </a>
                                    <ul class="nav nav-treeview">
                                        <li class="nav-item"><a href="{{ route('ppm.index') }}" class="nav-link"><i class="far fa-circle nav-icon"></i><p>PPMs</p></a></li>
                                        <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i><p>PAAs</p></a></li>
                                    </ul>
                                </li>

                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="nav-icon fas fa-copy"></i>
                                        <p>Suivi par Commission<i class="right fas fa-angle-left"></i></p>
                                    </a>
                                    <ul class="nav nav-treeview">
                                        <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i><p>En attente</p></a></li>
                                        <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i><p>En cours</p></a></li>
                                        <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Suspendus</p></a></li>
                                        <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Annulés</p></a></li>
                                        <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i><p>En exécution</p></a></li>
                                        <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Exécutés</p></a></li>
                                    </ul>
                                </li>

                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="nav-icon fas fa-chart-pie"></i>
                                        <p>Gestion Marchés<i class="right fas fa-angle-left"></i></p>
                                    </a>
                                    <ul class="nav nav-treeview">
                                        <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Dossiers consultation</p></a></li>
                                        <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Fourniture</p></a></li>
                                        <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Services</p></a></li>
                                        <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Concession</p></a></li>
                                        <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Travaux</p></a></li>
                                        <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Prestations Intellectuelles</p></a></li>
                                    </ul>
                                </li>

                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="nav-icon fas fa-file-contract"></i>
                                        <p>Procédures<i class="right fas fa-angle-left"></i></p>
                                    </a>
                                    <ul class="nav nav-treeview">
                                        <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Lancement</p></a></li>
                                        <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Attribution</p></a></li>
                                        <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Notification</p></a></li>
                                        <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Signature</p></a></li>
                                        <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Publication</p></a></li>
                                    </ul>
                                </li>

                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="nav-icon fas fa-tasks"></i>
                                        <p>Exécution<i class="right fas fa-angle-left"></i></p>
                                    </a>
                                    <ul class="nav nav-treeview">
                                        <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Exécutés</p></a></li>
                                        <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Non exécutés</p></a></li>
                                        <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i><p>En retard</p></a></li>
                                    </ul>
                                </li>
                            </ul>
                        </nav>
            
                    </aside>
                </header>
            @endif

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>

             <footer class="main-footer">
                <strong>Copyright © 2025 <a href="#">ARMP</a></strong>
                Tous droits réservés.
                <div class="float-right d-none d-sm-inline-block">
                    <b>Version</b> 3.2
                </div>
            </footer>
        </div>
    </body>


    <script src="{{asset('adminlte/plugins/jquery/jquery.min.js')}}"></script>
    <script src="{{asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('adminlte/dist/js/adminlte.min.js')}}"></script>
    <script>$.widget.bridge('uibutton', $.ui.button);</script>
</html>

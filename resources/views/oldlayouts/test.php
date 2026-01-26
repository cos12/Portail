<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
         <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="canonical" href="https://getbootstrap.com/docs/5.3/examples/sidebars/">
        <link rel="stylesheet" href="..../resources/views/layouts/layouts.css">
        <link rel="stylesheet" href=".../sidebars/sidebars.css">
        <link type="text/css" rel="stylesheet" charset="UTF-8" href="https://www.gstatic.com/_/translate_http/_/ss/k=translate_http.tr.2f3WBw8L4SI.L.W.O/am=KAAD/d=0/rs=AN8SPfrhC_4sx0aCDCE726xGqFV0GIzW_Q/m=el_main_css">
        <!-- Scripts -->
        @vite(['resources/sass/scss/app.scss', 'resources/js/app.js'])
        
    </head>
    <body class="font-sans text-gray-900 antialiased">
        @include('layouts.navigation')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif
            <div class="b-example-divider b-example-vr"></div>
            <div class="flex-shrink-0 p-3" style="width: 280px;"> 
                    <a href="#" class="d-flex align-items-center pb-3 mb-3 link-body-emphasis text-decoration-none border-bottom"> 
                        <svg class="bi pe-none me-2" width="30" height="24" aria-hidden="true">
                            <use xlink:href="#bootstrap">

                            </use>
                        </svg> 
                        <span class="fs-5 fw-semibold">
                            <font dir="auto" style="vertical-align: inherit;">
                                <font dir="auto" style="vertical-align: inherit;">Suivi de performance des procédures de passation des marché publics</font><h6>
                            </font>
                        </span> 
                        <div class="b-example-divider b-example-vr" style="vertical-align: inherit;" href="#">
                            <font dir="auto" style="vertical-align: inherit;">
                                <h6><font dir="auto" style="vertical-align: inherit;">PPMs</font><h6>
                            </font>
                        </div>
                    </a> 
                    <ul class="list-unstyled ps-0"> 
                        <li class="mb-1"> 
                            <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#home-collapse" aria-expanded="false">
                                <font dir="auto" style="vertical-align: inherit;">
                                    <font dir="auto" style="vertical-align: inherit;">
                                    Suivi des Marchés par Commission</font>
                                </font>
                            </button> 
                            <div class="collapse" id="home-collapse"> 
                                <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small"> 
                                    <li>
                                        <a href="#" class="link-body-emphasis d-inline-flex text-decoration-none rounded">
                                            <font dir="auto" style="vertical-align: inherit;">
                                                <font dir="auto" style="vertical-align: inherit;">Aperçu</font>
                                            </font>
                                        </a>
                                    </li> 
                                    <li>
                                        <a href="#" class="link-body-emphasis d-inline-flex text-decoration-none rounded">
                                            <font dir="auto" style="vertical-align: inherit;">
                                                <font dir="auto" style="vertical-align: inherit;">Mises à jour</font>
                                            </font>
                                        </a>
                                    </li> 
                                    <li>
                                        <a href="#" class="link-body-emphasis d-inline-flex text-decoration-none rounded">
                                            <font dir="auto" style="vertical-align: inherit;">
                                                <font dir="auto" style="vertical-align: inherit;">Rapports</font>
                                            </font>
                                        </a>
                                    </li> 
                                </ul> 
                            </div> 
                        </li> 
                        <li class="mb-1"> <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#dashboard-collapse" aria-expanded="false">
                            <font dir="auto" style="vertical-align: inherit;">
                                <font dir="auto" style="vertical-align: inherit;">Les Marché Exécuté </font>
                            </font>
                        </button> 
                        <div class="collapse" id="dashboard-collapse"> 
                            <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small"> 
                                <li>
                                    <a href="#" class="link-body-emphasis d-inline-flex text-decoration-none rounded">
                                        <font dir="auto" style="vertical-align: inherit;">
                                            <font dir="auto" style="vertical-align: inherit;">Aperçu</font>
                                        </font>
                                    </a>
                                </li> 
                                <li>
                                    <a href="#" class="link-body-emphasis d-inline-flex text-decoration-none rounded">
                                        <font dir="auto" style="vertical-align: inherit;">
                                            <font dir="auto" style="vertical-align: inherit;">Hebdomadaire</font>
                                        </font>
                                    </a>
                                </li> 
                                <li>
                                    <a href="#" class="link-body-emphasis d-inline-flex text-decoration-none rounded">
                                        <font dir="auto" style="vertical-align: inherit;">
                                            <font dir="auto" style="vertical-align: inherit;">Mensuel</font>
                                        </font>
                                    </a>
                                </li> 
                                <li>
                                    <a href="#" class="link-body-emphasis d-inline-flex text-decoration-none rounded">
                                        <font dir="auto" style="vertical-align: inherit;">
                                            <font dir="auto" style="vertical-align: inherit;">Annuellement</font>
                                        </font>
                                    </a>
                                </li> 
                            </ul> 
                        </div> 
                    </li> 
                    <li class="mb-1"> 
                        <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#orders-collapse" aria-expanded="false">
                            <font dir="auto" style="vertical-align: inherit;">
                                <font dir="auto" style="vertical-align: inherit;">Les Marché en cours</font>
                            </font>
                        </button> 
                        <div class="collapse" id="orders-collapse"> 
                            <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small"> 
                                <li>
                                    <a href="#" class="link-body-emphasis d-inline-flex text-decoration-none rounded">
                                        <font dir="auto" style="vertical-align: inherit;">
                                            <font dir="auto" style="vertical-align: inherit;">Nouveau</font>
                                        </font>
                                    </a>
                                </li> 
                                <li>
                                    <a href="#" class="link-body-emphasis d-inline-flex text-decoration-none rounded">
                                        <font dir="auto" style="vertical-align: inherit;">
                                            <font dir="auto" style="vertical-align: inherit;">Traité</font>
                                        </font>
                                    </a>
                                </li> 
                                <li>
                                    <a href="#" class="link-body-emphasis d-inline-flex text-decoration-none rounded">
                                        <font dir="auto" style="vertical-align: inherit;">
                                            <font dir="auto" style="vertical-align: inherit;">Expédié</font>
                                        </font>
                                    </a>
                                </li> 
                                <li>
                                    <a href="#" class="link-body-emphasis d-inline-flex text-decoration-none rounded">
                                        <font dir="auto" style="vertical-align: inherit;">
                                            <font dir="auto" style="vertical-align: inherit;">Retourné</font>
                                        </font>
                                    </a>
                                </li> 
                            </ul> 
                        </div> 
                    </li> 
                    <li class="border-top my-3">

                    </li> 
                    <li class="mb-1"> 
                        <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#account-collapse" aria-expanded="false">
                            <font dir="auto" style="vertical-align: inherit;">
                                <font dir="auto" style="vertical-align: inherit;">Compte</font>
                            </font>
                        </button> 
                        <div class="collapse" id="account-collapse"> 
                            <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small"> 
                                <li>
                                    <a href="#" class="link-body-emphasis d-inline-flex text-decoration-none rounded">
                                        <font dir="auto" style="vertical-align: inherit;">
                                            <font dir="auto" style="vertical-align: inherit;">Nouveau...</font>
                                        </font>
                                    </a>
                                </li> 
                                <li>
                                    <a href="#" class="link-body-emphasis d-inline-flex text-decoration-none rounded">
                                        <font dir="auto" style="vertical-align: inherit;">
                                            <font dir="auto" style="vertical-align: inherit;">Profil</font>
                                        </font>
                                    </a>
                                </li> 
                                <li>
                                    <a href="#" class="link-body-emphasis d-inline-flex text-decoration-none rounded">
                                        <font dir="auto" style="vertical-align: inherit;">
                                            <font dir="auto" style="vertical-align: inherit;">Paramètres</font>
                                        </font>
                                    </a>
                                </li> 
                                <li>
                                    <a href="#" class="link-body-emphasis d-inline-flex text-decoration-none rounded">
                                        <font dir="auto" style="vertical-align: inherit;">
                                            <font dir="auto" style="vertical-align: inherit;">se déconnecter</font>
                                        </font>
                                    </a>
                                </li> 
                            </ul> 
                        </div> 
                    </li> 
                </ul> 
            </div>
            <div class="b-example-divider b-example-vr"></div>
            <!-- Page Content -->          
        </body>

 
   
   <script>
        document.addEventListener("DOMContentLoaded", function() {
            var main = document.querySelector("body > main");
                if (main) {
                    var div6 = main.querySelector("div:nth-child(6)");
                    var div8 = main.querySelector("div:nth-child(8)");
                    if (div6 && div8) {
                    div8.appendChild(div6);
                }
            }
        });
    </script>

    <style>
        body > main > div:nth-child(8) {
            display: flex;
            justify-content: center;
        }
        .btn-toggle {
            --bs-btn-padding-y: 0.25rem;
            --bs-btn-padding-x: 0.5rem;
            --bs-btn-font-size: 0.875rem;
            --bs-btn-color: #0f3c64ff;
            --bs-btn-hover-color: #1b5f9aff;
            --bs-btn-hover-bg: #166dc4ff;
            --bs-btn-active-color: #212529;
            --bs-btn-active-bg: #519ce7ff;
            --bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
            --bs-btn-disabled-color: #4174a7ff;
            --bs-btn-disabled-bg: transparent;
        }
        .bg-body-tertiary {
        --bs-bg-opacity: 1;
        background-color: rgb(57 109 161) !important;
        }
        .min-h-screen {
            min-height: 100vh;
        }
        .bg-gray-100 {
            background-color: #0f0000ff;
        }
        .dark\:bg-gray-900 {
            background-color: #212529;
        }
        .dark\:bg-gray-800 {
            background-color: #343a40;
        }
        .text-gray-900 {
            color: #212529;
        }
        .shadow {
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
        }
        .max-w-7xl {
            max-width: 1140px;
        }
        .mx-auto {
            margin-right: auto!important;
            margin-left: auto!important;
        }
        .py-6 {
            padding-top: 1.5rem!important;
            padding-bottom: 1.5rem!important;
        }
        .px-4 {
            padding-right: 1.5rem!important;
            padding-left: 1.5rem!important;
        }
        .sm\:px-6 {
            padding-right: 2rem!important;
            padding-left: 2rem!important;
        }
        .lg\:px-8 {
            padding-right: 3rem!important;
            padding-left: 3rem!important;
        }
        .font-sans {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .btn-toggle-nav a {
            padding: 0.1875rem 0.5rem;
            margin-top: 0.125rem;
            margin-left: 1.25rem;
        }
        .btn-toggle-nav a:hover {
            background-color: #4989caff;
        }
        .btn-toggle-nav a.active {
            font-weight: 600;
        }
        .btn-toggle::after {
            width: 0.625em;
            height: 0.625em;
            margin-left: 0.255em;
            content: "";
            border-right: 0.125em solid currentColor;
            border-bottom: 0.125em solid currentColor;
            transform: rotate(45deg);
        }
        .btn-toggle[aria-expanded="true"]::after {
            transform: rotate(135deg);
        }
        .btn-toggle-nav a {
            padding: 0.1875rem 0.5rem;
            margin-top: 0.125rem;
            margin-left: 1.25rem;
        }
        .btn-toggle-nav a:hover {
            background-color: #113151ff;
        }
        .btn-toggle-nav a.active {
            font-weight: 600;
        }
        .btn-toggle::after {
            width: 0.625em;
            height: 0.625em;
            margin-left: 0.255em;
            content: "";
            border-right: 0.125em solid currentColor;
            border-bottom: 0.125em solid currentColor;
            transform: rotate(45deg);
        }
        .btn-toggle[aria-expanded="true"]::after {
            transform: rotate(135deg);
        }
        .collapse:not(.show) {
            display: none;
        }
        .border-bottom {
            border-bottom: 1px solid #064788ff!important;
        }
        .link-body-emphasis {
            color: #0a73dcff;
        }
        .link-body-emphasis:hover {
            color: #212529;
            text-decoration: none;
        }
        .text-decoration-none {
            text-decoration: none!important;
        }
        .d-flex {
            display: flex!important;
        }
        .align-items-center {
            align-items: center!important;
        }
        .pb-3 {
            padding-bottom: 1rem!important;
        }
        .mb-3 {
            margin-bottom: 1rem!important;
        }
        .fs-5 {
            font-size: 1.25rem!important;
        }
        .fw-semibold {
            font-weight: 600!important;
        }
        .list-unstyled {
            padding-left: 0;
            list-style: none;
        }
        .ps-0 {
            padding-left: 0!important;
        }
        .mb-1 {
            margin-bottom: 0.25rem!important;
        }
        .d-inline-flex {
            display: inline-flex!important;
        }
        .rounded {
            border-radius: 0.25rem!important;
        }
        .border-0 {
            border: 0!important;
        }
        .btn-toggle:hover, .btn-toggle:focus {
            background-color: #022e5bff;
        }
        .collapsed {
            background-color: transparent;
        }
        .fw-normal {
            font-weight: 400!important;
        }
        .pb-1 {
            padding-bottom: 0.25rem!important;
        }
        .small {
            font-size: 0.875em;
        }
        .border-top {
            border-top: 1px solid #051e36ff!important;
        }
        .my-3 {
            margin-top: 1rem!important;
            margin-bottom: 1rem!important;
        }
        .flex-shrink-0 {
            flex-shrink: 0!important;
        }
        .p-3 {
            padding: 1rem!important;
        }
        .bg-white {
            background-color: #881111ff;
        }
        .bg-gray-100 {
            background-color: #245280ff;
        }
        .dark\:bg-gray-800 {
            background-color: #343a40;
        }
        .shadow {
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
        }
        .max-w-7xl {
            max-width: 1140px;
        }
        .mx-auto {
            margin-right: auto!important;
            margin-left: auto!important;
        }
        .py-6 {
            padding-top: 1.5rem!important;
            padding-bottom: 1.5rem!important;
        }
        .px-4 {
            padding-right: 1.5rem!important;
            padding-left: 1.5rem!important;
        }
        .sm\:px-6 {
            padding-right: 2rem!important;
            padding-left: 2rem!important;
        }
        .lg\:px-8 {
            padding-right: 3rem!important;
            padding-left: 3rem!important;
        }
        .font-sans {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .text-gray-900 {
            color: #212529;
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .min-h-screen {
            min-height: 100vh;
        }
        .bg-gray-100 {
            background-color: #144c85ff;
        }
        .dark\:bg-gray-900 {
            background-color: #212529;
        }
        .text-gray-900 {
            color: #212529;
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .shadow {
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
        }
        .max-w-7xl {
            max-width: 1140px;
        }
        .mx-auto {
            margin-right: auto!important;
            margin-left: auto!important;
        }
        .py-6 {
            padding-top: 1.5rem!important;
            padding-bottom: 1.5rem!important;
        }
        .px-4 {
            padding-right: 1.5rem!important;
            padding-left: 1.5rem!important;
        }
        .sm\:px-6 {
            padding-right: 2rem!important;
            padding-left: 2rem!important;
        }
        .lg\:px-8 {
            padding-right: 3rem!important;
            padding-left: 3rem!important;
        }
        .font-sans {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .btn-toggle-nav a {
            padding: 0.1875rem 0.5rem;
            margin-top: 0.125rem;
            margin-left: 1.25rem;
        }
        .btn-toggle-nav a:hover {
            background-color: #0e71b3ff;
        }
        .btn-toggle-nav a.active {
            font-weight: 600;
        }
        .btn-toggle::after {
            width: 0.625em;
            height: 0.625em;
            margin-left: 0.255em;
            content: "";
            border-right: 0.125em solid currentColor;
            border-bottom: 0.125em solid currentColor;
            transform: rotate(45deg);
        }
        .btn-toggle[aria-expanded="true"]::after {
            transform: rotate(135deg);
        }
        .btn-toggle-nav a {
            padding: 0.1875rem 0.5rem;
            margin-top: 0.125rem;
            margin-left: 1.25rem;
        }
        .btn-toggle-nav a:hover {
            background-color: #1f5994ff;
        }
        .btn-toggle-nav a.active {
            font-weight: 600;
        }
        .btn-toggle::after {
            width: 0.625em;
            height: 0.625em;
            margin-left: 0.255em;
            content: "";
            border-right: 0.125em solid currentColor;
            border-bottom: 0.125em solid currentColor;
            transform: rotate(45deg);
        }
        .btn-toggle[aria-expanded="true"]::after {
            transform: rotate(135deg);
        }
        .collapse:not(.show) {
            display: none;
        }
        .border-bottom {
            border-bottom: 1px solid #2f74b8ff!important;
        }
        .link-body-emphasis {
            color: #212529;
        }
        .link-body-emphasis:hover {
            color: #212529;
            text-decoration: none;
        }
        .text-decoration-none {
            text-decoration: none!important;
        }
        .d-flex {
            display: flex!important;
        }
        .align-items-center {
            align-items: center!important;
        }
        .pb-3 {
            padding-bottom: 1rem!important;
        }
        .mb-3 {
            margin-bottom: 1rem!important;
        }
        .fs-5 {
            font-size: 1.25rem!important;
        }
        .fw-semibold {
            font-weight: 600!important;
        }
        .list-unstyled {
            padding-left: 0;
            list-style: none;
        }
        .ps-0 {
            padding-left: 0!important;
        }
        .mb-1 {
            margin-bottom: 0.25rem!important;
        }
        .d-inline-flex {
            display: inline-flex!important;
        }
        .rounded {
            border-radius: 0.25rem!important;
        }
        .border-0 {
            border: 0!important;
        }
        .btn-toggle:hover, .btn-toggle:focus {
            background-color: #3f5367ff;
        }
        .collapsed {
            background-color: transparent;
        }
        .fw-normal {
            font-weight: 400!important;
        }
        .pb-1 {
            padding-bottom: 0.25rem!important;
        }
        .small {
            font-size: 0.875em;
        }
        .border-top {
            border-top: 1px solid #dee2e6!important;
        }
        .my-3 {
            margin-top: 1rem!important;
            margin-bottom: 1rem!important;
        }
        .flex-shrink-0 {
            flex-shrink: 0!important;
        }
        .p-3 {
            padding: 1rem!important;
        }
        .bg-white {
            background-color: #ffffffff;
        }
        .bg-gray-100 {
            background-color: #f8f9fa;
        }
        .dark\:bg-gray-800 {
            background-color: #343a40;
        }
        .shadow {
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
        }
        .max-w-7xl {
            max-width: 1140px;
        }
        .mx-auto {
            margin-right: auto!important;
            margin-left: auto!important;
        }
        .py-6 {
            padding-top: 1.5rem!important;
            padding-bottom: 1.5rem!important;
        }
        .px-4 {
            padding-right: 1.5rem!important;
            padding-left: 1.5rem!important;
        }
        .sm\:px-6 {
            padding-right: 2rem!important;
            padding-left: 2rem!important;
        }
        .lg\:px-8 {
            padding-right: 3rem!important;
            padding-left: 3rem!important;
        }
        .font-sans {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .text-gray-900 {
            color: #212529;
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }  
        .min-h-screen {
            min-height: 100vh;
        }
        .bg-gray-100 {
            background-color: #881640ff;
        }
        .dark\:bg-gray-900 {
            background-color: #212529;
        }  
        .text-gray-900 {
            color: #212529;
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .shadow {
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
        }
        .max-w-7xl {
            max-width: 1140px;
        }
        .mx-auto {
            margin-right: auto!important;
            margin-left: auto!important;
        }
        .py-6 {
            padding-top: 1.5rem!important;
            padding-bottom: 1.5rem!important;
        }
        .px-4 {
            padding-right: 1.5rem!important;
            padding-left: 1.5rem!important;
        }
        .sm\:px-6 {
            padding-right: 2rem!important;
            padding-left: 2rem!important;
        }
        .lg\:px-8 {
            padding-right: 3rem!important;
            padding-left: 3rem!important;
        }
        .font-sans {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .btn-toggle-nav a {
            padding: 0.1875rem 0.5rem;
            margin-top: 0.125rem;
            margin-left: 1.25rem;
        }
        .btn-toggle-nav a:hover {
            background-color: #0f4174ff;
        }
        .btn-toggle-nav a.active {
            font-weight: 600;
        }
        .btn-toggle::after {
            width: 0.625em;
            height: 0.625em;
            margin-left: 0.255em;
            content: "";
            border-right: 0.125em solid currentColor;
            border-bottom: 0.125em solid currentColor;
            transform: rotate(45deg);
        }
        .btn-toggle[aria-expanded="true"]::after {
            transform: rotate(135deg);
        }
        .btn-toggle-nav a {
            padding: 0.1875rem 0.5rem;
            margin-top: 0.125rem;
            margin-left: 1.25rem;
        }
        .btn-toggle-nav a:hover {
            background-color: #0f4174ff;
        }
        .btn-toggle-nav a.active {
            font-weight: 600;
        }
        .btn-toggle::after {
            width: 0.625em;
            height: 0.625em;
            margin-left: 0.255em;
            content: "";
            border-right: 0.125em solid currentColor;
            border-bottom: 0.125em solid currentColor;
            transform: rotate(45deg);
        }
        .btn-toggle[aria-expanded="true"]::after {
            transform: rotate(135deg);
        }
        .collapse:not(.show) {
            display: none;
        }
        .border-bottom {
            border-bottom: 1px solid #dee2e6!important;
        }
        .link-body-emphasis {
            color: #212529;
        }
        .link-body-emphasis:hover {
            color: #212529;
            text-decoration: none;
        }
        .text-decoration-none {
            text-decoration: none!important;
        }
        .d-flex {
            display: flex!important;
        }
        .align-items-center {
            align-items: center!important;
        }
        .pb-3 {
            padding-bottom: 1rem!important;
        }
        .mb-3 {
            margin-bottom: 1rem!important;
        }
        .fs-5 {
            font-size: 1.25rem!important;
        }
        .fw-semibold {
            font-weight: 600!important;
        }
        .list-unstyled {
            padding-left: 0;
            list-style: none;
        }
        .ps-0 {
            padding-left: 0!important;
        }
        .mb-1 {
            margin-bottom: 0.25rem!important;
        }
        .d-inline-flex {
            display: inline-flex!important;
        }
        .rounded {
            border-radius: 0.25rem!important;
        }
        .border-0 {
            border: 0!important;
        }
        .btn-toggle:hover, .btn-toggle:focus {
            background-color: #0f4174ff;
        }
        .collapsed {
            background-color: transparent;
        }
        .fw-normal {
            font-weight: 400!important;
        }
        .pb-1 {
            padding-bottom: 0.25rem!important;
        }
        .small {
            font-size: 0.875em;
        }
        .border-top {
            border-top: 1px solid #dee2e6!important;
        }
        .my-3 {
            margin-top: 1rem!important;
            margin-bottom: 1rem!important;
        }
        .flex-shrink-0 {
            flex-shrink: 0!important;
        }
        .p-3 {
            padding: 1rem!important;
        }
        .bg-white {
            background-color: #ffffffff;
        }
        .bg-gray-100 {
            background-color: #f8f9fa;
        }
        .dark\:bg-gray-800 {
            background-color: #343a40;
        }
        .shadow {
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
        }
        .max-w-7xl {
            max-width: 1140px;
        }
        .mx-auto {
            margin-right: auto!important;
            margin-left: auto!important;
        }
        .py-6 {
            padding-top: 1.5rem!important;
            padding-bottom: 1.5rem!important;
        }
        .px-4 {
            padding-right: 1.5rem!important;
            padding-left: 1.5rem!important;
        }
        .sm\:px-6 {
            padding-right: 2rem!important;
            padding-left: 2rem!important;
        }
        .lg\:px-8 {
            padding-right: 3rem!important;
            padding-left: 3rem!important;
        }
        .font-sans {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .text-gray-900 {
            color: #212529;
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .min-h-screen {
            min-height: 100vh;
        }
        .bg-gray-100 {
            background-color: #f8f9fa;
        }
        .dark\:bg-gray-900 {
            background-color: #212529;
        }
        .text-gray-900 {
            color: #212529;
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .shadow {
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
        }
        .max-w-7xl {
            max-width: 1140px;
        }
        .mx-auto {
            margin-right: auto!important;
            margin-left: auto!important;
        }
        .py-6 {
            padding-top: 1.5rem!important;
            padding-bottom: 1.5rem!important;
        }
        .px-4 {
            padding-right: 1.5rem!important;
            padding-left: 1.5rem!important;
        }
        .sm\:px-6 {
            padding-right: 2rem!important;
            padding-left: 2rem!important;
        }
        .lg\:px-8 {
            padding-right: 3rem!important;
            padding-left: 3rem!important;
        }
        .font-sans {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .btn-toggle-nav a {
            padding: 0.1875rem 0.5rem;
            margin-top: 0.125rem;
            margin-left: 1.25rem;
        }
        .btn-toggle-nav a:hover {
            background-color: #e2e6ea;
        }
        .btn-toggle-nav a.active {
            font-weight: 600;
        }
        .btn-toggle::after {
            width: 0.625em;
            height: 0.625em;
            margin-left: 0.255em;
            content: "";
            border-right: 0.125em solid currentColor;
            border-bottom: 0.125em solid currentColor;
            transform: rotate(45deg);
        }
        .btn-toggle[aria-expanded="true"]::after {
            transform: rotate(135deg);
        }
        .btn-toggle-nav a {
            padding: 0.1875rem 0.5rem;
            margin-top: 0.125rem;
            margin-left: 1.25rem;
        }
        .btn-toggle-nav a:hover {
            background-color: #e2e6ea;
        }
        .btn-toggle-nav a.active {
            font-weight: 600;
        }
        .btn-toggle::after {
            width: 0.625em;
            height: 0.625em;
            margin-left: 0.255em;
            content: "";
            border-right: 0.125em solid currentColor;
            border-bottom: 0.125em solid currentColor;
            transform: rotate(45deg);
        }
        .btn-toggle[aria-expanded="true"]::after {
            transform: rotate(135deg);
        } 
        .collapse:not(.show) {
            display: none;
        }

        .border-bottom {
            border-bottom: 1px solid #dee2e6!important;
        }
        .link-body-emphasis {
            color: #212529;
        }
        .link-body-emphasis:hover {
            color: #212529;
            text-decoration: none;
        }
        .text-decoration-none {
            text-decoration: none!important;
        }
        .d-flex {
            display: flex!important;
        }
        .align-items-center {
            align-items: center!important;
        }
        .pb-3 {
            padding-bottom: 1rem!important;
        }
        .mb-3 {
            margin-bottom: 1rem!important;
        }
        .fs-5 {
            font-size: 1.25rem!important;
        }
        .fw-semibold {
            font-weight: 600!important;
        }
        .list-unstyled {
            padding-left: 0;
            list-style: none;
        }
        .ps-0 {
            padding-left: 0!important;
        }
        .mb-1 {
            margin-bottom: 0.25rem!important;
        }
        .d-inline-flex {
            display: inline-flex!important;
        }
        .rounded {
            border-radius: 0.25rem!important;
        }
        .border-0 {
            border: 0!important;
        }
        .btn-toggle:hover, .btn-toggle:focus {
            background-color: #4591ddff;
        }
        .collapsed {
            background-color: transparent;
        }
        .fw-normal {
            font-weight: 400!important;
        }
        .pb-1 {
            padding-bottom: 0.25rem!important;
        }
        .small {
            font-size: 0.875em;
        }
        .border-top {
            border-top: 1px solid #1774d2ff!important;
        }
        .my-3 {
            margin-top: 1rem!important;
            margin-bottom: 1rem!important;
        }
        .flex-shrink-0 {
            flex-shrink: 0!important;
        }
        .p-3 {
            padding: 1rem!important;
        }
        .bg-white {
            background-color: #102055ff;
        }
        .bg-gray-100 {
            background-color: #6094c8ff;
        }
        .dark\:bg-gray-800 {
            background-color: #343a40;
        }
        .shadow {
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
        }
        .max-w-7xl {
            max-width: 1140px;
        }
        .mx-auto {
            margin-right: auto!important;
            margin-left: auto!important;
        }
        .py-6 {
            padding-top: 1.5rem!important;
            padding-bottom: 1.5rem!important;
        }
        .px-4 {
            padding-right: 1.5rem!important;
            padding-left: 1.5rem!important;
        }
        .sm\:px-6 {
            padding-right: 2rem!important;
            padding-left: 2rem!important;
        }
        .lg\:px-8 {
            padding-right: 3rem!important;
            padding-left: 3rem!important;
        }
        .font-sans {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .text-gray-900 {
            color: #212529;
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .min-h-screen {
            min-height: 100vh;
        }
        .bg-gray-100 {
            background-color: #f8f9fa;
        }
        .dark\:bg-gray-900 {
            background-color: #212529;
        }
        .text-gray-900 {
            color: #212529;
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .shadow {
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
        }
        .max-w-7xl {
            max-width: 1140px;
        }
        .mx-auto {
            margin-right: auto!important;
            margin-left: auto!important;
        }
        .py-6 {
            padding-top: 1.5rem!important;
            padding-bottom: 1.5rem!important;
        }
        .px-4 {
            padding-right: 1.5rem!important;
            padding-left: 1.5rem!important;
        }
        .sm\:px-6 {
            padding-right: 2rem!important;
            padding-left: 2rem!important;
        }
        .lg\:px-8 {
            padding-right: 3rem!important;
            padding-left: 3rem!important;
        }
        .font-sans {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .btn-toggle-nav a {
            padding: 0.1875rem 0.5rem;
            margin-top: 0.125rem;
            margin-left: 1.25rem;
        }
        .btn-toggle-nav a:hover {
            background-color: #e2e6ea;
        }
        .btn-toggle-nav a.active {
            font-weight: 600;
        }
        .btn-toggle::after {
            width: 0.625em;
            height: 0.625em;
            margin-left: 0.255em;
            content: "";
            border-right: 0.125em solid currentColor;
            border-bottom: 0.125em solid currentColor;
            transform: rotate(45deg);
        }
        .btn-toggle[aria-expanded="true"]::after {
            transform: rotate(135deg);
        }
        .btn-toggle-nav a {
            padding: 0.1875rem 0.5rem;
            margin-top: 0.125rem;
            margin-left: 1.25rem;
        }
        .btn-toggle-nav a:hover {
            background-color: #062545ff;
        }
        .btn-toggle-nav a.active {
            font-weight: 600;
        }
        .btn-toggle::after {
            width: 0.625em;
            height: 0.625em;
            margin-left: 0.255em;
            content: "";
            border-right: 0.125em solid currentColor;
            border-bottom: 0.125em solid currentColor;
            transform: rotate(45deg);
        }
        .btn-toggle[aria-expanded="true"]::after {
            transform: rotate(135deg);
        }
        .collapse:not(.show) {
            display: none;
        }
        .border-bottom {
            border-bottom: 1px solid #dee2e6!important;
        }
        .link-body-emphasis {
            color: #212529;
        }
        .link-body-emphasis:hover {
            color: #212529;
            text-decoration: none;
        }
        .text-decoration-none {
            text-decoration: none!important;
        }
        .d-flex {
            display: flex!important;
        }
        .align-items-center {
            align-items: center!important;
        }
        .pb-3 {
            padding-bottom: 1rem!important;
        }
        .mb-3 {
            margin-bottom: 1rem!important;
        }
        .fs-5 {
            font-size: 1.25rem!important;
        }
        .fw-semibold {
            font-weight: 600!important;
        }
        .list-unstyled {
            padding-left: 0;
            list-style: none;
        }
        .ps-0 {
            padding-left: 0!important;
        }
        .mb-1 {
            margin-bottom: 0.25rem!important;
        }
        .d-inline-flex {
            display: inline-flex!important;
        }
        .rounded {
            border-radius: 0.25rem!important;
        }
        .border-0 {
            border: 0!important;
        }
        .btn-toggle:hover, .btn-toggle:focus {
            background-color: #062545ff;
        }   
        .collapsed {
            background-color: transparent;
        }
        .fw-normal {
            font-weight: 400!important;
        }
        .pb-1 {
            padding-bottom: 0.25rem!important;
        }
        .small {
            font-size: 0.875em;
        }
        .border-top {
            border-top: 1px solid #dee2e6!important;
        }
        .my-3 {
            margin-top: 1rem!important;
            margin-bottom: 1rem!important;
        }
        .flex-shrink-0 {
            flex-shrink: 0!important;
        }
        .p-3 {
            padding: 1rem!important;
        }
        .bg-white {
            background-color: #ffffffff;
        }
        .bg-gray-100 {
            background-color: #f8f9fa;
        }
        .dark\:bg-gray-800 {
            background-color: #343a40;
        }
        .shadow {
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
        }
        .max-w-7xl {
            max-width: 1140px;
        }
        .mx-auto {
            margin-right: auto!important;
            margin-left: auto!important;
        }
        .py-6 {
            padding-top: 1.5rem!important;
            padding-bottom: 1.5rem!important;
        }
        .px-4 {
            padding-right: 1.5rem!important;
            padding-left: 1.5rem!important;
        }
        .sm\:px-6 {
            padding-right: 2rem!important;
            padding-left: 2rem!important;
        }
        .lg\:px-8 {
            padding-right: 3rem!important;
            padding-left: 3rem!important;
        }
        .font-sans {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .text-gray-900 {
            color: #212529;
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .min-h-screen {
            min-height: 100vh;
        }
        .bg-gray-100 {
            background-color: #f8f9fa;
        }
        .dark\:bg-gray-900 {
            background-color: #212529;
        }
        .text-gray-900 {
            color: #212529;
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .shadow {
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
        }
        .max-w-7xl {
            max-width: 1140px;
        }
        .mx-auto {
            margin-right: auto!important;
            margin-left: auto!important;
        }
        .py-6 {
            padding-top: 1.5rem!important;
            padding-bottom: 1.5rem!important;
        }
        .px-4 {
            padding-right: 1.5rem!important;
            padding-left: 1.5rem!important;
        }
        .sm\:px-6 {
            padding-right: 2rem!important;
            padding-left: 2rem!important;
        }
        .lg\:px-8 {
            padding-right: 3rem!important;
            padding-left: 3rem!important;
        }
        .font-sans {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .btn-toggle-nav a {
            padding: 0.1875rem 0.5rem;
            margin-top: 0.125rem;
            margin-left: 1.25rem;
        }
        .btn-toggle-nav a:hover {
            background-color: #e2e6ea;
        }
        .btn-toggle-nav a.active {
            font-weight: 600;
        }
        .btn-toggle::after {
            width: 0.625em;
            height: 0.625em;
            margin-left: 0.255em;
            content: "";
            border-right: 0.125em solid currentColor;
            border-bottom: 0.125em solid currentColor;
            transform: rotate(45deg);
        }
        .btn-toggle[aria-expanded="true"]::after {
            transform: rotate(135deg);
        }
        .btn-toggle-nav a {
            padding: 0.1875rem 0.5rem;
            margin-top: 0.125rem;
            margin-left: 1.25rem;
        }
        .btn-toggle-nav a:hover {
            background-color: #e2e6ea;
        }
        .btn-toggle-nav a.active {
            font-weight: 600;
        }
        .btn-toggle::after {
            width: 0.625em;
            height: 0.625em;
            margin-left: 0.255em;
            content: "";
            border-right: 0.125em solid currentColor;
            border-bottom: 0.125em solid currentColor;
            transform: rotate(45deg);
        }
        .btn-toggle[aria-expanded="true"]::after {
            transform: rotate(135deg);
        }
        .collapse:not(.show) {
            display: none;
        }
        .border-bottom {
            border-bottom: 1px solid #dee2e6!important;
        }
        .link-body-emphasis {
            color: #212529;
        }
        .link-body-emphasis:hover {
            color: #212529;
            text-decoration: none;
        }
        .text-decoration-none {
            text-decoration: none!important;
        }
        .d-flex {
            display: flex!important;
        }
        .align-items-center {
            align-items: center!important;
        }
        .pb-3 {
            padding-bottom: 1rem!important;
        }
        .mb-3 {
            margin-bottom: 1rem!important;
        }   
        .fs-5 {
            font-size: 1.25rem!important;
        }
        .fw-semibold {
            font-weight: 600!important;
        }
        .list-unstyled {
            padding-left: 0;
            list-style: none;
        }
        .ps-0 {
            padding-left: 0!important;
        }
        .mb-1 {
            margin-bottom: 0.25rem!important;
        }
        .d-inline-flex {
            display: inline-flex!important;
        }
        .rounded {
            border-radius: 0.25rem!important;
        }
        .border-0 {
            border: 0!important;
        }
        .btn-toggle:hover, .btn-toggle:focus {
            background-color: #e2e6ea;
        }
        .ul {
            color : #01080fff;
        }
        .collapsed {
            background-color: transparent;
        }
        .fw-normal {
            font-weight: 400!important;
        }
        .pb-1 {
            padding-bottom: 0.25rem!important;
        }
        .small {
            font-size: 0.875em;
        }
        .border-top {
            border-top: 1px solid #dee2e6!important;
        }
        .my-3 {
            margin-top: 1rem!important;
            margin-bottom: 1rem!important;
        }
        .flex-shrink-0 {
            flex-shrink: 0!important;
        }
        .p-3 {
            padding: 1rem!important;
        }
        .bg-white {
            background-color: #ffffffff;
        }
        .bg-gray-100 {
            background-color: #f8f9fa;
        }
        .dark\:bg-gray-800 {
            background-color: #343a40;
        }
        .shadow {
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
        }
        .max-w-7xl {
            max-width: 1140px;
        }
        .mx-auto {
            margin-right: auto!important;
            margin-left: auto!important;
        }
        .py-6 {
            padding-top: 1.5rem!important;
            padding-bottom: 1.5rem!important;
        }
        .px-4 {
            padding-right: 1.5rem!important;
            padding-left: 1.5rem!important;
        }
        .sm\:px-6 {
            padding-right: 2rem!important;
            padding-left: 2rem!important;
        }
        .lg\:px-8 {
            padding-right: 3rem!important;
            padding-left: 3rem!important;
        }
        .font-sans {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .text-gray-900 {
            color: #212529;
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .min-h-screen {
            min-height: 100vh;
        }
        .bg-gray-100 {
            background-color: #0f579eff;
        }
        .dark\:bg-gray-900 {
            background-color: #212529;
        }
        .text-gray-900 {
            color: #212529;
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .shadow {
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
        }
        .max-w-7xl {
            max-width: 1140px;
        }
        .mx-auto {
            margin-right: auto!important;
            margin-left: auto!important;
        }
        .py-6 {
            padding-top: 1.5rem!important;
            padding-bottom: 1.5rem!important;
        }
        .px-4 {
            padding-right: 1.5rem!important;
            padding-left: 1.5rem!important;
        }
        .sm\:px-6 {
            padding-right: 2rem!important;
            padding-left: 2rem!important;
        }
        .lg\:px-8 {
            padding-right: 3rem!important;
            padding-left: 3rem!important;
        }
        .font-sans {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .btn-toggle-nav a {
            padding: 0.1875rem 0.5rem;
            margin-top: 0.125rem;
            margin-left: 1.25rem;
        }
        .btn-toggle-nav a:hover {
            background-color: #a0bad4ff;
        }
        .btn-toggle-nav a.active {
            font-weight: 600;
        }
        .btn-toggle::after {
            width: 0.625em;
            height: 0.625em;
            margin-left: 0.255em;
            content: "";
            border-right: 0.125em solid currentColor;
            border-bottom: 0.125em solid currentColor;
            transform: rotate(45deg);
        }
        .btn-toggle[aria-expanded="true"]::after {
            transform: rotate(135deg);
        }
        .btn-toggle-nav a {
            padding: 0.1875rem 0.5rem;
            margin-top: 0.125rem;
            margin-left: 1.25rem;
        }
        .btn-toggle-nav a:hover {
            background-color: #a0bad4ff;
        }
        .btn-toggle-nav a.active {
            font-weight: 600;
        }
        .btn-toggle::after {
            width: 0.625em;
            height: 0.625em;
            margin-left: 0.255em;
            content: "";
            border-right: 0.125em solid currentColor;
            border-bottom: 0.125em solid currentColor;
            transform: rotate(45deg);
        }

        .btn-toggle[aria-expanded="true"]::after {
            transform: rotate(135deg);
        }
        .collapse:not(.show) {
            display: none;
        }
        .border-bottom {
            border-bottom: 1px solid #dee2e6!important;
        }
        .link-body-emphasis {
            color: #212529;
        }
        .link-body-emphasis:hover {
            color: #212529;
            text-decoration: none;
        }
        .text-decoration-none {
            text-decoration: none!important;
        }
        .d-flex {
            display: flex!important;
        }
        .align-items-center {
            align-items: center!important;
        }
        .pb-3 {
            padding-bottom: 1rem!important;
        }
        .mb-3 {
            margin-bottom: 1rem!important;
        }
        .fs-5 {
            font-size: 1.25rem!important;
        }
        .fw-semibold {
            font-weight: 600!important;
        }
        .list-unstyled {
            padding-left: 0;
            list-style: none;
        }
        .ps-0 {
            padding-left: 0!important;
        }
        .mb-1 {
            margin-bottom: 0.25rem!important;
        }
        .d-inline-flex {
            display: inline-flex!important;
        }
        .rounded {
            border-radius: 0.25rem!important;
        }

        .border-0 {
            border: 0!important;
        }
        .btn-toggle:hover, .btn-toggle:focus {
            background-color: #a0bad4ff;
        }
        .collapsed {
            background-color: transparent;
        }
        .fw-normal {
            font-weight: 400!important;
        }
        .pb-1 {
            padding-bottom: 0.25rem!important;
        }
        .small {
            font-size: 0.875em;
        }
        .border-top {
            border-top: 1px solid #dee2e6!important;
        }
        .my-3 {
            margin-top: 1rem!important;
            margin-bottom: 1rem!important;
        }
        .flex-shrink-0 {
            flex-shrink: 0!important;
        }
        .p-3 {
            padding: 1rem!important;
        }
        .bg-white {
            background-color: #ffffffff;
        }
        .bg-gray-100 {
            background-color: #f8f9fa;
        }
        .dark\:bg-gray-800 {
            background-color: #343a40;
        }
        .shadow {
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
        }
        .max-w-7xl {
            max-width: 1140px;
        }
        .mx-auto {
            margin-right: auto!important;
            margin-left: auto!important;
        }
        .py-6 {
            padding-top: 1.5rem!important;
            padding-bottom: 1.5rem!important;
        }
        .px-4 {
            padding-right: 1.5rem!important;
            padding-left: 1.5rem!important;
        }
        .sm\:px-6 {
            padding-right: 2rem!important;
            padding-left: 2rem!important;
        }
        .lg\:px-8 {
            padding-right: 3rem!important;
            padding-left: 3rem!important;
        }
        .font-sans {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .text-gray-900 {
            color: #212529;
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .min-h-screen {
            min-height: 100vh;
        }
        .bg-gray-100 {
            background-color: #f8f9fa;
        }
        .dark\:bg-gray-900 {
            background-color: #212529;
        }
        .text-gray-900 {
            color: #212529;
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .shadow {
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
        }
        .max-w-7xl {
            max-width: 1140px;
        }
        .mx-auto {
            margin-right: auto!important;
            margin-left: auto!important;
        }
        .py-6 {
            padding-top: 1.5rem!important;
            padding-bottom: 1.5rem!important;
        }
        .px-4 {
            padding-right: 1.5rem!important;
            padding-left: 1.5rem!important;
        }
        .sm\:px-6 {
            padding-right: 2rem!important;
            padding-left: 2rem!important;
        }
        .lg\:px-8 {
            padding-right: 3rem!important;
            padding-left: 3rem!important;
        }
        .font-sans {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .btn-toggle-nav a {
            padding: 0.1875rem 0.5rem;
            margin-top: 0.125rem;
            margin-left: 1.25rem;
        }
        .btn-toggle-nav a:hover {
            background-color: #e2e6ea;
        }
        .btn-toggle-nav a.active {
            font-weight: 600;
        }
        .btn-toggle::after {
            width: 0.625em;
            height: 0.625em;
            margin-left: 0.255em;
            content: "";
            border-right: 0.125em solid currentColor;
            border-bottom: 0.125em solid currentColor;
            transform: rotate(45deg);
        }
        .btn-toggle[aria-expanded="true"]::after {
            transform: rotate(135deg);
        }
        .btn-toggle-nav a {
            padding: 0.1875rem 0.5rem;
            margin-top: 0.125rem;
            margin-left: 1.25rem;
        }
        .btn-toggle-nav a:hover {
            background-color: #e2e6ea;
        }
        .btn-toggle-nav a.active {
            font-weight: 600;
        }
        .btn-toggle::after {
            width: 0.625em;
            height: 0.625em;
            margin-left: 0.255em;
            content: "";
            border-right: 0.125em solid currentColor;
            border-bottom: 0.125em solid currentColor;
            transform: rotate(45deg);
        }
        .btn-toggle[aria-expanded="true"]::after {
            transform: rotate(135deg);
        }
        .collapse:not(.show) {
            display: none;
        }
        .border-bottom {
            border-bottom: 1px solid #dee2e6!important;
        }.link-body-emphasis {
            color: #212529;
        } 
        .link-body-emphasis:hover {
            color: #212529;
            text-decoration: none;
        }
        .text-decoration-none {
            text-decoration: none!important;
        }
        .d-flex {
            display: flex!important;
        }
        .align-items-center {
            align-items: center!important;
        }
        .pb-3 {
            padding-bottom: 1rem!important;
        }
        .mb-3 {
            margin-bottom: 1rem!important;
        }
        .fs-5 {
            font-size: 1.25rem!important;
        }
        .fw-semibold {
            font-weight: 600!important;
        }
        .list-unstyled {
            padding-left: 0;
            list-style: none;
        }
        .ps-0 {
            padding-left: 0!important;
        }
        .mb-1 {
            margin-bottom: 0.25rem!important;
        }
        .d-inline-flex {
            display: inline-flex!important;
        }
        .rounded {
            border-radius: 0.25rem!important;
        }
        .border-0 {
            border: 0!important;
        }
        .btn-toggle:hover, .btn-toggle:focus {
            background-color: #e2e6ea;
        }
        .collapsed {
            background-color: transparent;
        }
        .fw-normal {
            font-weight: 400!important;
        }
        .pb-1 {
            padding-bottom: 0.25rem!important;
        }
        .small {
            font-size: 0.875em;
        }
        .border-top {
            border-top: 1px solid #dee2e6!important;
        }
        .my-3 {
            margin-top: 1rem!important;
            margin-bottom: 1rem!important;
        }
        .flex-shrink-0 {
            flex-shrink: 0!important;
        }
        .p-3 {
            padding: 1rem!important;
        }
        .bg-white {
            background-color: #ffffffff;
        }
        .bg-gray-100 {
            background-color: #f8f9fa;
        }
        .dark\:bg-gray-800 {
            background-color: #343a40;
        }
        .shadow {
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
        }
        .max-w-7xl {
            max-width: 1140px;
        }
        .mx-auto {
            margin-right: auto!important;
            margin-left: auto!important;
        }
        .py-6 {
            padding-top: 1.5rem!important;
            padding-bottom: 1.5rem!important;
        }
        .px-4 {
            padding-right: 1.5rem!important;
            padding-left: 1.5rem!important;
        }
        .sm\:px-6 {
            padding-right: 2rem!important;
            padding-left: 2rem!important;
        }
        .lg\:px-8 {
            padding-right: 3rem!important;
            padding-left: 3rem!important;
        }
        .font-sans {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .text-gray-900 {
            color: #212529;
        }
        .li{
            color:#01080fff;
        }
        .align-items-center{
            color:#01080fff;
            
        }
        .lg\:px-8 {
            padding-right: 3rem!important;
            padding-left: 3rem!important;
        }
        .align-items-center{
            color:#01080fff;
        }
        .btn-toggle-nav a {
            padding: 0.1875rem 0.5rem;
            margin-top: 0.125rem;
            margin-left: 1.25rem;
        }
        .btn-toggle-nav a:hover {
            background-color: #e2e6ea;
        }
        .btn-toggle-nav a.active {
            font-weight: 600;
        }
        .btn-toggle::after {
            width: 0.625em;
            height: 0.625em;
            margin-left: 0.255em;
            content: "";
            border-right: 0.125em solid currentColor;
            border-bottom: 0.125em solid currentColor;
            transform: rotate(45deg);
        }
        .btn-toggle[aria-expanded="true"]::after {
            transform: rotate(135deg);
        }
        .btn-toggle-nav a {
            padding: 0.1875rem 0.5rem;
            margin-top: 0.125rem;
            margin-left: 1.25rem;
        }
        .btn-toggle-nav a:hover {
            background-color: #e2e6ea;
        }
        .btn-toggle-nav a.active {
            font-weight: 600;
        }
        .btn-toggle::after {
            width: 0.625em;
            height: 0.625em;
            margin-left: 0.255em;
            content: "";
            border-right: 0.125em solid currentColor;
            border-bottom: 0.125em solid currentColor;
            transform: rotate(45deg);
        }
        .btn-toggle[aria-expanded="true"]::after {
            transform: rotate(135deg);
        }
        .collapse:not(.show) {
            display: none;
        }
        .border-bottom {
            border-bottom: 1px solid #dee2e6!important;
        }
        .link-body-emphasis {
            color: #212529;
        }
        .link-body-emphasis:hover {
            color: #212529;
            text-decoration: none;
        }
        .text-decoration-none {
            text-decoration: none!important;
        }
        .d-flex {
            display: flex!important;
        }
        .align-items-center {
            align-items: center!important;
        }
        .pb-3 {
            padding-bottom: 1rem!important;
        }
        .mb-3 {
            margin-bottom: 1rem!important;
        }
        .strcollapse:not(.show) {
            display: none;
        }
        .fs-5 {
            font-size: 1.25rem!important;
        }
        .fw-semibold {
            font-weight: 600!important;
        }
        .list-unstyled {
            padding-left: 0;
            list-style: none;
        }
        .ps-0 {
            padding-left: 0!important;
        }
        .mb-1 {
            margin-bottom: 0.25rem!important;
        }
        .d-inline-flex {
            display: inline-flex!important;
        }
        .rounded {
            border-radius: 0.25rem!important;
        }  
        .border-0 {
            border: 0!important;
        }
        .btn-toggle:hover, .btn-toggle:focus {
            background-color: #e2e6ea;
        }
        .collapsed {
            background-color: transparent;
        }
        .fw-normal {
            font-weight: 400!important;
        }
        .pb-1 {
            padding-bottom: 0.25rem!important;
        }
        .small {
            font-size: 0.875em;
        }
        .border-top {
            border-top: 1px solid #dee2e6!important;
        }
        .my-3 {
            margin-top: 1rem!important;
            margin-bottom: 1rem!important;
        }
        .flex-shrink-0 {
            flex-shrink: 0!important;
        }
        .p-3 {
            padding: 1rem!important;
        }
        .bg-white {
            background-color: #ffffffff;
        }
        .bg-gray-100 {
            background-color: #f8f9fa;
        }
        .dark\:bg-gray-800 {
            background-color: #343a40;
        }
        .shadow {
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
        }
        .max-w-7xl {
            max-width: 1140px;
        }
        .mx-auto {
            margin-right: auto!important;
            margin-left: auto!important;
        }
        .font-sans {

            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }
        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .text-gray-900 {
            color: #212529;
        }
        .btn-toggle-nav a {
            padding: 0.1875rem 0.5rem;
            margin-top: 0.125rem;
            margin-left: 1.25rem;
            border-collapse: collapse;
        }
        .btn-toggle-nav a:hover {
            background-color: #e2e6ea;
        }
</style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link type="text/css" rel="stylesheet" charset="UTF-8" href="https://www.gstatic.com/_/translate_http/_/ss/k=translate_http.tr.2f3WBw8L4SI.L.W.O/am=KAAD/d=0/rs=AN8SPfrhC_4sx0aCDCE726xGqFV0GIzW_Q/m=el_main_css">
</html>
        
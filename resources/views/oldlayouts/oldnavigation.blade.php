<nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800 dark:text-gray-200" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                </div>
            </div>

           

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-900 focus:text-gray-500 dark:focus:text-gray-400 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>


     <div class="sidebar">
                <a href="/" class="sidebar-brand">
                    <span class="brand-icon">P</span>
                    <span class="brand-text">Pliant</span>
                </a>

                <ul class="sidebar-menu">
                    <li class="menu-item">
                        <button class="menu-toggle" data-target="home-collapse" aria-expanded="true">
                            Maison
                        </button>
                        <div class="menu-collapse show" id="home-collapse">
                            <ul class="menu-nav">
                                <li><a href="#">Aperçu</a></li>
                                <li><a href="#">Mises à jour</a></li>
                                <li><a href="#">Rapports</a></li>
                            </ul>
                        </div>
                    </li>

                    <li class="menu-item">
                        <button class="menu-toggle" data-target="dashboard-collapse" aria-expanded="false">
                            Tableau de bord
                        </button>
                        <div class="menu-collapse" id="dashboard-collapse">
                            <ul class="menu-nav">
                                <li><a href="#">Aperçu</a></li>
                                <li><a href="#">Hebdomadaire</a></li>
                                <li><a href="#">Mensuel</a></li>
                                <li><a href="#">Annuellement</a></li>
                            </ul>
                        </div>
                    </li>

                    <li class="menu-item">
                        <button class="menu-toggle" data-target="orders-collapse" aria-expanded="false">
                            Ordres
                        </button>
                        <div class="menu-collapse" id="orders-collapse">
                            <ul class="menu-nav">
                                <li><a href="#">Nouveau</a></li>
                                <li><a href="#">Traité</a></li>
                                <li><a href="#">Expédié</a></li>
                                <li><a href="#">Retourné</a></li>
                            </ul>
                        </div>
                    </li>

                    <li class="sidebar-separator"></li>

                    <li class="menu-item">
                        <button class="menu-toggle" data-target="account-collapse" aria-expanded="false">
                            Compte
                        </button>
                        <div class="menu-collapse" id="account-collapse">
                            <ul class="menu-nav">
                                <li><a href="#">Nouveau...</a></li>
                                <li><a href="#">Profil</a></li>
                                <li><a href="#">Paramètres</a></li>
                                <li><a href="#">Se déconnecter</a></li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>

            <style>
                .sidebar {
                    flex-shrink: 0;
                    padding: 1rem;
                    width: 280px;
                    border-right: 1px solid #dee2e6;
                    font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
                    background-color: #f8f9fa;
                }

                .sidebar-brand {
                    display: flex;
                    align-items: center;
                    margin-bottom: 2rem;
                    text-decoration: none;
                    color: #212529;
                }
                .brand-icon {
                    font-size: 1.5rem;
                    font-weight: bold;
                    margin-right: 0.5rem;
                }

                .brand-text {
                    font-size: 1.25rem;
                    font-weight: 600;
                }

                .sidebar-menu {
                    list-style: none;
                    padding: 0;
                    margin: 0;
                }

                .menu-item {
                    margin-bottom: 1rem;
                }

                .menu-toggle {
                    background: none;
                    border: none;
                    width: 100%;
                    text-align: left;
                    padding: 0.5rem 0;
                    font-size: 1rem;
                    font-weight: 500;
                    color: #212529;
                    cursor: pointer;
                }

                .menu-collapse {
                    display: none;
                    margin-top: 0.5rem;
                }

                .menu-collapse.show {
                    display: block;
                }

                .menu-nav {
                    list-style: none;
                    padding-left: 1rem;
                    margin: 0;
                }

                .menu-nav li {
                    margin-bottom: 0.5rem;
                }

                .menu-nav a {
                    text-decoration: none;
                    color: #495057;
                    font-size: 0.95rem;
                }

                .sidebar-separator {
                    height: 1px;
                    background-color: #dee2e6;
                    margin: 1rem 0;
                }
            </style>

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    document.querySelectorAll('.menu-toggle').forEach(function (btn) {
                        btn.addEventListener('click', function () {
                            const targetId = btn.getAttribute('data-target');
                            const panel = document.getElementById(targetId);
                            const isOpen = panel.classList.contains('show');

                            // accordéon simple : refermer les autres
                            document.querySelectorAll('.menu-collapse').forEach(function (el) {
                                if (el !== panel) {
                                    el.classList.remove('show');
                                }
                            });
                            document.querySelectorAll('.menu-toggle').forEach(function (b) {
                                if (b !== btn) {
                                    b.setAttribute('aria-expanded', 'false');
                                }
                            });

                            if (isOpen) {
                                panel.classList.remove('show');
                                btn.setAttribute('aria-expanded', 'false');
                            } else {
                                panel.classList.add('show');
                                btn.setAttribute('aria-expanded', 'true');
                            }
                        });
                    });
                });
            </script>


    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
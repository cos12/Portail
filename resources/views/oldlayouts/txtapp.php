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

            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
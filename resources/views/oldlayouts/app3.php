<!DOCTYPE html>
<html lang="fr" x-data="{ darkMode: false, search: '', notifications: 15, user: { name: '{{ Auth::user()->name ?? "Utilisateur" }}', email: '{{ Auth::user()->email ?? "" }}' } }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ARMP - Dashboard CPMP Moderne</title>
    
    <!-- Tailwind CSS CDN (Production: self-host) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: { extend: { animation: { 'pulse-fast': 'pulse 1s cubic-bezier(0.4, 0, 0.6, 1) infinite' } } }
        }
    </script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Chart.js pour graphiques -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        [x-cloak] { display: none !important; }
        .glass { backdrop-filter: blur(20px); background: rgba(255,255,255,0.1); }
        .glass-dark { background: rgba(0,0,0,0.3); }
        .gradient-1 { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .gradient-2 { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .gradient-3 { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .gradient-4 { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
    </style>
</head>

<body class="bg-gradient-to-br from-slate-50 to-blue-50 dark:from-slate-900 dark:to-slate-800 min-h-screen font-inter transition-all duration-300"
      :class="darkMode ? 'dark' : ''">

    <!-- Toggle Dark Mode -->
    <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)" 
            class="fixed top-5 right-5 z-50 p-2 rounded-xl glass glass-dark dark:glass text-white shadow-2xl hover:scale-110 transition-all duration-300">
        <i :class="darkMode ? 'fas fa-sun' : 'fas fa-moon'"></i>
    </button>

    <div class="container mx-auto px-4 py-8 max-w-7xl">

        <!-- Header Moderne -->
        <header class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-12 gap-6">
            <div>
                <h1 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 dark:from-white dark:to-gray-200 bg-clip-text text-transparent mb-2">
                    Dashboard CPMP
                </h1>
                <p class="text-xl text-gray-600 dark:text-gray-300">Suivi en temps réel des marchés publics</p>
            </div>
            
            <!-- Search Moderne -->
            <div class="relative w-full lg:w-96" x-data="{ open: false }">
                <div class="relative">
                    <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input x-model="search" type="text" placeholder="Rechercher marchés, commissions..." 
                           class="w-full pl-12 pr-12 py-4 rounded-2xl bg-white/80 dark:bg-slate-800/80 backdrop-blur-xl border border-gray-200 dark:border-slate-700 shadow-xl focus:ring-4 focus:ring-blue-500/20 focus:outline-none transition-all duration-300 text-lg">
                    <button @click="open = !open" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <i class="fas fa-sliders-h"></i>
                    </button>
                </div>
                
                <!-- Filtres Avancés -->
                <div x-show="open" x-transition @click.away="open = false" 
                     class="absolute top-full left-0 right-0 mt-2 p-4 bg-white/90 dark:bg-slate-800/90 backdrop-blur-xl rounded-2xl shadow-2xl border border-gray-200 dark:border-slate-700 z-20">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        <select class="p-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm">
                            <option>Tous statuts</option>
                            <option>En cours</option>
                            <option>Exécutés</option>
                        </select>
                        <select class="p-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm">
                            <option>Tous types</option>
                            <option>Fourniture</option>
                            <option>Travaux</option>
                        </select>
                    </div>
                </div>
            </div>
        </header>

        <!-- Stats Cards Animées -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <div class="group cursor-pointer transform hover:-translate-y-2 transition-all duration-500">
                <div class="bg-gradient-1 p-8 rounded-3xl shadow-2xl text-white relative overflow-hidden">
                    <div class="absolute top-4 right-4 w-20 h-20 bg-white/20 rounded-2xl animate-pulse-fast"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-4">
                            <i class="fas fa-file-contract text-3xl opacity-90"></i>
                            <div class="text-2xl font-bold animate-pulse">+12%</div>
                        </div>
                        <div>
                            <div class="text-3xl font-bold mb-1">150</div>
                            <div class="text-blue-100">Marchés en cours</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="group cursor-pointer transform hover:-translate-y-2 transition-all duration-500">
                <div class="bg-gradient-2 p-8 rounded-3xl shadow-2xl text-white relative overflow-hidden">
                    <div class="absolute top-4 right-4 w-20 h-20 bg-white/20 rounded-2xl animate-pulse-fast"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-4">
                            <i class="fas fa-check-circle text-3xl opacity-90"></i>
                            <div class="text-2xl font-bold text-green-200">+8%</div>
                        </div>
                        <div>
                            <div class="text-3xl font-bold mb-1">53<sup class="text-lg">%</sup></div>
                            <div class="text-pink-100">Exécutés</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="group cursor-pointer transform hover:-translate-y-2 transition-all duration-500">
                <div class="bg-gradient-3 p-8 rounded-3xl shadow-2xl text-white relative overflow-hidden">
                    <div class="absolute top-4 right-4 w-20 h-20 bg-white/20 rounded-2xl animate-pulse-fast"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-4">
                            <i class="fas fa-clock text-3xl opacity-90"></i>
                            <div class="text-2xl font-bold text-yellow-200">-3%</div>
                        </div>
                        <div>
                            <div class="text-3xl font-bold mb-1">44</div>
                            <div class="text-cyan-100">En attente</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="group cursor-pointer transform hover:-translate-y-2 transition-all duration-500">
                <div class="bg-gradient-4 p-8 rounded-3xl shadow-2xl text-white relative overflow-hidden">
                    <div class="absolute top-4 right-4 w-20 h-20 bg-white/20 rounded-2xl animate-pulse-fast"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-4">
                            <i class="fas fa-exclamation-triangle text-3xl opacity-90"></i>
                            <div class="text-2xl font-bold text-red-200">+5%</div>
                        </div>
                        <div>
                            <div class="text-3xl font-bold mb-1">65</div>
                            <div class="text-emerald-100">En retard</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Graphiques Interactifs -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
            <div class="bg-white/70 dark:bg-slate-800/70 backdrop-blur-xl rounded-3xl p-8 shadow-2xl border border-gray-200/50 dark:border-slate-700/50">
                <h3 class="text-2xl font-semibold mb-6 text-gray-800 dark:text-white">Évolution Mensuelle</h3>
                <canvas id="monthlyChart" height="100"></canvas>
            </div>
            
            <div class="bg-white/70 dark:bg-slate-800/70 backdrop-blur-xl rounded-3xl p-8 shadow-2xl border border-gray-200/50 dark:border-slate-700/50">
                <h3 class="text-2xl font-semibold mb-6 text-gray-800 dark:text-white">Répartition par Type</h3>
                <canvas id="typeChart" height="100"></canvas>
            </div>
        </div>

        <!-- Quick Actions Moderne -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="group cursor-pointer p-8 rounded-3xl bg-gradient-to-br from-blue-500 to-purple-600 text-white hover:shadow-3xl hover:-translate-y-2 transition-all duration-500 transform">
                <i class="fas fa-plus-circle text-4xl mb-4 opacity-90 group-hover:scale-110 transition-transform"></i>
                <h4 class="text-xl font-semibold mb-2">Nouveau Marché</h4>
                <p class="opacity-90">Créer dossier de consultation</p>
            </div>
            
            <div class="group cursor-pointer p-8 rounded-3xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white hover:shadow-3xl hover:-translate-y-2 transition-all duration-500 transform">
                <i class="fas fa-chart-line text-4xl mb-4 opacity-90 group-hover:scale-110 transition-transform"></i>
                <h4 class="text-xl font-semibold mb-2">Rapport</h4>
                <p class="opacity-90">Générer statistiques</p>
            </div>
            
            <div class="group cursor-pointer p-8 rounded-3xl bg-gradient-to-br from-orange-500 to-red-600 text-white hover:shadow-3xl hover:-translate-y-2 transition-all duration-500 transform">
                <i class="fas fa-file-export text-4xl mb-4 opacity-90 group-hover:scale-110 transition-transform"></i>
                <h4 class="text-xl font-semibold mb-2">Export</h4>
                <p class="opacity-90">PDF / Excel complet</p>
            </div>
        </div>
    </div>

    <!-- Toast Notifications -->
    <div x-data="{ show: false }" x-show="show" x-init="setTimeout(() => show = true, 500)" 
         class="fixed bottom-6 right-6 bg-green-500 text-white px-8 py-4 rounded-2xl shadow-2xl animate-pulse" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0">
        <div class="flex items-center">
            <i class="fas fa-check-circle text-2xl mr-3"></i>
            <div>
                <div class="font-semibold">Dashboard chargé !</div>
                <div class="text-sm opacity-90">Données mises à jour en temps réel</div>
            </div>
        </div>
    </div>

    <script>
        // Graphique Évolution Mensuelle
        const ctx1 = document.getElementById('monthlyChart').getContext('2d');
        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'],
                datasets: [{
                    data: [12, 19, 3, 17, 28, 22],
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } } }
            }
        });

        // Graphique Répartition Types
        const ctx2 = document.getElementById('typeChart').getContext('2d');
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: ['Fourniture', 'Travaux', 'Services', 'Autres'],
                datasets: [{
                    data: [35, 25, 20, 20],
                    backgroundColor: ['#667eea', '#764ba2', '#f093fb', '#43e97b']
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom' } },
                cutout: '60%'
            }
        });

        // Dark mode persistant
        if (localStorage.getItem('darkMode') === 'true') {
            document.documentElement.classList.add('dark');
        }
    </script>
</body>
</html>

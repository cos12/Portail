<!DOCTYPE html>
<html lang="fr" x-data="{ 
    darkMode: localStorage.getItem('darkMode') === 'true', 
    search: '', 
    notifications: 15,
    user: { name: '{{ Auth::user()->name ?? "Utilisateur" }}', email: '{{ Auth::user()->email ?? "" }}' },
    stats: [
        { value: '150', label: 'En cours', icon: 'file-contract', color: 'blue', trend: '+12%', trendColor: 'emerald' },
        { value: '53%', label: 'Exécutés', icon: 'check-circle', color: 'green', trend: '+8%', trendColor: 'emerald' },
        { value: '44', label: 'En attente', icon: 'clock', color: 'yellow', trend: '-3%', trendColor: 'red' },
        { value: '65', label: 'En retard', icon: 'exclamation-triangle', color: 'red', trend: '+5%', trendColor: 'amber' }
    ]
}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>🚀 ARMP - Dashboard CPMP Interactif</title>
    
    <!-- Tailwind CSS v3.4 -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'system-ui'] },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'bounce-slow': 'bounce 2s infinite',
                        'pulse-glow': 'pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite'
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translate3d(0,0,0)' },
                            '50%': { transform: 'translate3d(0,-10px,0)' }
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Alpine.js v3 -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/v3/dist/cdn.min.js"></script>
    <!-- Heroicons (icônes modernes) -->
    <script src="https://cdn.tailwindcss.com/3.4.0"></script>
    <!-- Chart.js v4 -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
    <!-- Font Awesome 6 Pro-style -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        * { font-family: 'Inter', sans-serif; }
        .glass {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        .glass-dark {
            background: rgba(31, 41, 55, 0.6);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(75, 85, 99, 0.3);
        }
        .text-glow { text-shadow: 0 0 20px rgba(59, 130, 246, 0.5); }
        .gradient-hero { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 dark:from-slate-900 dark:via-slate-800 dark:to-slate-950 
              min-h-screen transition-all duration-1000" 
      :class="darkMode ? 'dark' : ''">

    <!-- 🔆 Toggle Dark Mode Flottant -->
    <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)" 
            class="fixed top-6 right-6 z-50 p-3 rounded-2xl glass glass-dark shadow-2xl hover:scale-125 hover:shadow-glow 
                   transition-all duration-500 animate-float text-white text-xl">
        <i :class="darkMode ? 'fas fa-sun' : 'fas fa-moon'"></i>
    </button>

    <div class="container mx-auto px-6 py-12 max-w-7xl">

        <!-- 🎯 Header Héroïque avec Animations -->
        <header class="text-center lg:text-left mb-20" x-data="{ heroAnim: true }">
            <div class="inline-block animate-bounce-slow mb-6 p-4 bg-gradient-hero rounded-3xl shadow-2xl">
                <i class="fas fa-rocket text-3xl text-white"></i>
            </div>
            <div x-show="heroAnim" x-init="setTimeout(() => heroAnim = false, 3000)">
                <h1 class="text-5xl md:text-7xl lg:text-8xl font-black bg-gradient-to-r 
                           from-gray-900 via-blue-900 to-purple-900 dark:from-blue-400 dark:via-white dark:to-blue-200 
                           bg-clip-text text-transparent mb-6 leading-tight drop-shadow-2xl">
                    Dashboard <br><span class="text-6xl md:text-7xl">CPMP</span>
                </h1>
            </div>
            <p class="text-2xl md:text-3xl font-light text-gray-700 dark:text-gray-300 mb-8 max-w-3xl mx-auto lg:mx-0 leading-relaxed">
                Suivi <strong class="font-semibold text-blue-600 dark:text-blue-400">temps réel</strong> des marchés publics 
                avec <i class="fas fa-sparkles text-yellow-500 text-xl animate-pulse"></i>
            </p>
        </header>

        <!-- 📊 Stats Cards Ultra-Interactives -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-20">
            <template x-for="stat in stats" :key="stat.label">
                <div class="group cursor-pointer p-8 rounded-3xl glass hover:glass-dark dark:glass-dark 
                           shadow-2xl hover:shadow-3xl hover:-translate-y-4 hover:scale-[1.02] transition-all duration-700 
                           border-2 border-white/30 hover:border-blue-300/50 backdrop-blur-xl">
                    <div class="flex items-start justify-between mb-6">
                        <div class="p-4 rounded-2xl bg-gradient-to-br from-[var(--color)]/20 to-[var(--color)]/10 
                                   border border-[var(--color)]/30 group-hover:scale-110 transition-all duration-500" 
                             :style="`--color: hsl(var(--tw-[color]-${stat.color}-h), var(--tw-[color]-${stat.color}-s), 60%)`">
                            <i :class="`fas fa-${stat.icon} text-3xl text-${stat.color}-500 group-hover:text-${stat.color}-400 
                                        group-hover:rotate-12 transition-all duration-500`"></i>
                        </div>
                        <span x-text="stat.trend" 
                              :class="`text-sm font-bold px-3 py-1 rounded-full ${stat.trendColor === 'emerald' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/50 dark:text-emerald-300' : 'bg-red-100 text-red-700 dark:bg-red-900/50 dark:text-red-300'} animate-pulse`"></span>
                    </div>
                    <div>
                        <div class="text-4xl md:text-5xl font-black text-gray-900 dark:text-white mb-3 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors" 
                             x-text="stat.value"></div>
                        <div class="text-xl md:text-2xl font-medium text-gray-700 dark:text-gray-300 capitalize" x-text="stat.label"></div>
                    </div>
                </div>
            </template>
        </div>

        <!-- 📈 Graphiques Interactifs Premium -->
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-8 mb-20">
            <!-- Graphique Ligne Animé -->
            <div class="glass dark:glass-dark p-10 rounded-3xl shadow-3xl border border-white/20 dark:border-slate-700/50 backdrop-blur-xl group hover:shadow-glow">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-3xl font-bold bg-gradient-to-r from-gray-900 to-gray-700 dark:from-white dark:to-gray-300 bg-clip-text text-transparent">📊 Évolution</h3>
                    <div class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
                        <span class="w-3 h-3 bg-blue-500 rounded-full animate-pulse"></span>
                        <span>Mensuel</span>
                    </div>
                </div>
                <canvas id="lineChart" class="w-full h-80"></canvas>
            </div>

            <!-- Graphique Doughnut 3D -->
            <div class="glass dark:glass-dark p-10 rounded-3xl shadow-3xl border border-white/20 dark:border-slate-700/50 backdrop-blur-xl group hover:shadow-glow">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-3xl font-bold bg-gradient-to-r from-gray-900 to-gray-700 dark:from-white dark:to-gray-300 bg-clip-text text-transparent">🎯 Répartition</h3>
                    <div class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
                        <span class="w-3 h-3 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full"></span>
                        <span>Par type</span>
                    </div>
                </div>
                <div class="relative">
                    <canvas id="doughnutChart" class="w-full h-80 mx-auto"></canvas>
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        <div class="text-center">
                            <div class="text-4xl font-black text-gray-900 dark:text-white">247</div>
                            <div class="text-lg text-gray-600 dark:text-gray-400">Total</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ⚡ Quick Actions avec Effets 3D -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="group relative p-10 rounded-3xl bg-gradient-to-br from-blue-500 via-purple-500 to-pink-500 
                       text-white shadow-2xl hover:shadow-3xl hover:-translate-y-6 transition-all duration-1000 overflow-hidden cursor-pointer"
                 @mouseenter="$el.style.transform = 'rotateY(5deg) translateZ(20px)'"
                 @mouseleave="$el.style.transform = 'rotateY(0deg)'">
                <div class="absolute inset-0 bg-white/20 blur opacity-75 group-hover:opacity-0 transition-all duration-500"></div>
                <div class="absolute top-6 right-6 w-24 h-24 bg-white/30 rounded-3xl animate-pulse-fast blur"></div>
                <i class="fas fa-plus text-5xl mb-6 relative z-10 group-hover:scale-125 group-hover:rotate-180 transition-all duration-700"></i>
                <h4 class="text-2xl font-bold mb-4 relative z-10">Nouveau Marché</h4>
                <p class="opacity-90 relative z-10">Créer dossier consultation</p>
            </div>

            <div class="group relative p-10 rounded-3xl bg-gradient-to-br from-emerald-500 via-teal-500 to-cyan-500 
                       text-white shadow-2xl hover:shadow-3xl hover:-translate-y-6 transition-all duration-1000 overflow-hidden cursor-pointer"
                 @mouseenter="$el.style.transform = 'rotateY(-5deg) translateZ(20px)'"
                 @mouseleave="$el.style.transform = 'rotateY(0deg)'">
                <div class="absolute inset-0 bg-white/20 blur opacity-75 group-hover:opacity-0 transition-all duration-500"></div>
                <div class="absolute top-6 right-6 w-24 h-24 bg-white/30 rounded-3xl animate-pulse-fast blur"></div>
                <i class="fas fa-chart-line text-5xl mb-6 relative z-10 group-hover:scale-125 group-hover:rotate-180 transition-all duration-700"></i>
                <h4 class="text-2xl font-bold mb-4 relative z-10">Générer Rapport</h4>
                <p class="opacity-90 relative z-10">Statistiques complètes</p>
            </div>

            <div class="group relative p-10 rounded-3xl bg-gradient-to-br from-orange-500 via-red-500 to-rose-500 
                       text-white shadow-2xl hover:shadow-3xl hover:-translate-y-6 transition-all duration-1000 overflow-hidden cursor-pointer"
                 @mouseenter="$el.style.transform = 'rotateY(5deg) translateZ(20px)'"
                 @mouseleave="$el.style.transform = 'rotateY(0deg)'">
                <div class="absolute inset-0 bg-white/20 blur opacity-75 group-hover:opacity-0 transition-all duration-500"></div>
                <div class="absolute top-6 right-6 w-24 h-24 bg-white/30 rounded-3xl animate-pulse-fast blur"></div>
                <i class="fas fa-download text-5xl mb-6 relative z-10 group-hover:scale-125 group-hover:rotate-180 transition-all duration-700"></i>
                <h4 class="text-2xl font-bold mb-4 relative z-10">Exporter</h4>
                <p class="opacity-90 relative z-10">PDF + Excel complet</p>
            </div>
        </div>
    </div>

    <!-- 🔔 Toast Notification Premium -->
    <div x-data="{ toast: true }" x-show="toast" x-init="setTimeout(() => toast = false, 4000)"
         class="fixed bottom-8 right-8 z-50 p-6 rounded-3xl shadow-3xl bg-gradient-to-r from-emerald-500 to-teal-600 
                text-white backdrop-blur-xl border border-emerald-300/50 animate-bounce-slow">
        <div class="flex items-center space-x-4">
            <div class="p-3 bg-white/20 rounded-2xl animate-pulse">
                <i class="fas fa-check-double text-2xl"></i>
            </div>
            <div>
                <div class="font-bold text-xl mb-1">Dashboard Prêt ! 🚀</div>
                <div class="text-lg opacity-90">Données temps réel - 100% interactif</div>
            </div>
        </div>
    </div>

    <!-- 📊 Scripts Graphiques Premium -->
    <script>
        // LINE CHART - Animation fluide
        const lineCtx = document.getElementById('lineChart')?.getContext('2d');
        if (lineCtx) {
            new Chart(lineCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'],
                    datasets: [{
                        data: [12, 19, 3, 17, 28, 22],
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.5,
                        fill: true,
                        pointBackgroundColor: '#3b82f6',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 3,
                        pointRadius: 8,
                        pointHoverRadius: 12
                    }]
                },
                options: {
                    responsive: true,
                    interaction: { intersect: false },
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { display: false } },
                        y: { 
                            beginAtZero: true,
                            grid: { color: 'rgba(0,0,0,0.05)' },
                            ticks: { color: '#6b7280' }
                        }
                    },
                    animation: { duration: 2000, easing: 'easeOutQuart' }
                }
            });
        }

        // DOUGHNUT CHART - Effet 3D
        const doughnutCtx = document.getElementById('doughnutChart')?.getContext('2d');
        if (doughnutCtx) {
            new Chart(doughnutCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Fourniture', 'Travaux', 'Services', 'Concessions'],
                    datasets: [{
                        data: [35, 25, 20, 20],
                        backgroundColor: ['#8b5cf6', '#ec4899', '#10b981', '#f59e0b'],
                        borderWidth: 0,
                        offset: 10,
                        hoverOffset: 15
                    }]
                },
                options: {
                    responsive: true,
                    cutout: '65%',
                    plugins: { legend: { 
                        position: 'bottom',
                        labels: { 
                            padding: 30, 
                            usePointStyle: true,
                            font: { size: 14, weight: '600' }
                        }
                    }},
                    animation: { 
                        animateRotate: true, 
                        animateScale: true,
                        duration: 2500 
                    }
                }
            });
        }

        // Effet Parallax subtil
        window.addEventListener('mousemove', (e) => {
            const cards = document.querySelectorAll('.glass, .glass-dark');
            cards.forEach(card => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                const rotateX = (y - centerY) / 10;
                const rotateY = (centerX - x) / 10;
                card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
            });
        });
    </script>
</body>
</html>

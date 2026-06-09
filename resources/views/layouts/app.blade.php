<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MinesPredictor // Matrix Oracle')</title>
    
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Audiowide&family=Syne:wght@400;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Syne', sans-serif; }
        .font-tech { font-family: 'Audiowide', cursive; }
        .neon-glow-cyan { text-shadow: 0 0 12px rgba(6, 182, 212, 0.4); }
        .glass-panel { background: rgba(15, 23, 42, 0.55); backdrop-filter: blur(14px); border: 1px solid rgba(255, 255, 255, 0.06); }
        
        /* Custom scrollbar style pour rester dans l'ambiance terminal */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #030712; }
        ::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #06b6d4; }
        
        /* Menu burger animations */
        @media (max-width: 1024px) {
            html, body {
                overflow-x: hidden;
            }
            
            /* Désactiver le scroll du body quand le menu est ouvert */
            body[data-menu-open="true"] {
                overflow: hidden;
            }
        }
        
        /* Animation fluide du hamburger */
        .hamburger-line {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        /* Animation du menu depuis le côté gauche */
        @keyframes slideInFromLeft {
            from {
                transform: translateX(-100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOutToLeft {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(-100%);
                opacity: 0;
            }
        }
        
        @keyframes fadeInBackdrop {
            from {
                opacity: 0;
                backdrop-filter: blur(0px);
            }
            to {
                opacity: 1;
                backdrop-filter: blur(4px);
            }
        }
        
        /* Navigation links hover effect */
        nav a:hover {
            transform: translateX(4px);
        }
        
        /* Active link animation */
        nav a.active {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        
        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: .8;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-[#030712] text-slate-100 min-h-screen flex flex-col lg:flex-row antialiased overflow-x-hidden" x-data="{ sidebarOpen: false }" @click.away="sidebarOpen = false">

    <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-cyan-500/5 rounded-full blur-[150px] pointer-events-none z-0"></div>
    <div class="absolute bottom-0 right-0 w-[400px] h-[400px] bg-purple-600/5 rounded-full blur-[130px] pointer-events-none z-0"></div>

    <!-- Mobile Header avec Menu Burger -->
    <header class="lg:hidden w-full bg-gradient-to-r from-slate-950 to-slate-900 border-b border-cyan-500/20 px-4 py-4 flex items-center justify-between sticky top-0 backdrop-blur-md z-50 shadow-lg shadow-cyan-500/5">
        <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 shadow-[0_0_10px_#06b6d4] animate-pulse"></span>
            <span class="font-tech text-sm tracking-wider text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-indigo-400">VISIONPLUS</span>
        </div>
        <button @click="sidebarOpen = !sidebarOpen" 
                class="relative w-10 h-10 flex items-center justify-center rounded-lg hover:bg-slate-800/50 transition duration-300 group">
            <!-- Hamburger Icon -->
            <svg x-show="!sidebarOpen" class="w-6 h-6 text-cyan-400 group-hover:text-cyan-300 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
            </svg>
            <!-- X Icon -->
            <svg x-show="sidebarOpen" class="w-6 h-6 text-purple-400 group-hover:text-purple-300 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </header>

    <!-- Overlay semi-transparent quand menu ouvert -->
    <div x-show="sidebarOpen" 
         @click="sidebarOpen = false"
         x-transition:enter="transition ease-out duration-200"
         x-transition:leave="transition ease-in duration-150"
         class="fixed inset-0 bg-black/50 backdrop-blur-sm z-20 lg:hidden">
    </div>

    <!-- Sidebar Mobile/Desktop -->
    <aside 
        :class="sidebarOpen ? 'translate-x-0 shadow-2xl' : '-translate-x-full lg:translate-x-0'"
        class="fixed inset-y-0 left-0 w-64 bg-gradient-to-b from-slate-950/95 to-slate-900/90 border-r border-cyan-500/20 p-6 flex flex-col justify-between backdrop-blur-2xl transition-transform duration-300 ease-out z-30 lg:sticky lg:h-screen lg:translate-x-0 lg:shadow-none lg:border-r-slate-900/80 lg:bg-slate-950/60 lg:backdrop-blur-xl"
        @click.stop>
        
        <div class="flex flex-col gap-8">
            <!-- Logo Desktop Only -->
            <div class="hidden lg:flex items-center gap-2.5 pb-2 border-b border-slate-900/60">
                <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 shadow-[0_0_10px_#06b6d4] animate-pulse"></span>
                <div class="flex flex-col">
                    <span class="font-tech text-base text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-indigo-400 neon-glow-cyan tracking-wider uppercase">VisionPlus</span>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex flex-col gap-2 pt-20">
                <a href="/" 
                   @click="sidebarOpen = false"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl border transition-all duration-300 group {{ request()->is('/') ? 'border-cyan-500/30 bg-cyan-950/10 text-cyan-400 font-bold shadow-lg shadow-cyan-500/10' : 'border-transparent text-slate-400 hover:bg-slate-800/40 hover:text-slate-200 hover:border-slate-700/50' }} text-xs font-tech tracking-wider uppercase">
                    <svg class="w-4 h-4 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    <span>Jeu</span>
                </a>

                <a href="/dashboard" 
                   @click="sidebarOpen = false"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl border transition-all duration-300 group {{ request()->is('dashboard') ? 'border-cyan-500/30 bg-cyan-950/10 text-cyan-400 font-bold shadow-lg shadow-cyan-500/10' : 'border-transparent text-slate-400 hover:bg-slate-800/40 hover:text-slate-200 hover:border-slate-700/50' }} text-xs font-tech tracking-wider uppercase">
                    <svg class="w-4 h-4 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    <span>Dashboard</span>
                </a>
            </nav>
        </div>

        <!-- User Section Footer -->
        <div class="mt-auto pt-4 border-t border-slate-900/40 flex flex-col gap-3">
            <!-- Environment Info (Desktop Only) -->
            <div class="hidden lg:flex flex-col gap-2 text-[11px] text-slate-500">
                <div class="flex justify-between font-mono">
                    <span>ENGINE:</span>
                    <span class="text-emerald-500 uppercase">Connecté</span>
                </div>
            </div>

            @auth
                <!-- User Profile -->
                <div class="flex items-center gap-3 px-3 py-3 rounded-lg bg-slate-800/30 border border-slate-700/50">
                    <div class="w-8 h-8 bg-gradient-to-r from-cyan-500 to-purple-600 rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-white font-bold text-xs">{{ substr(auth()->user()->name, 0, 1) }}</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-slate-300 text-xs font-medium truncate">{{ auth()->user()->name }}</p>
                        <p class="text-slate-500 text-[10px] truncate">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                
                <!-- Logout Button -->
                <form method="POST" action="{{ route('auth.logout') }}" class="w-full">
                    @csrf
                    <button type="submit" 
                            @click="sidebarOpen = false"
                            class="w-full text-left px-4 py-2 rounded-lg text-slate-400 hover:bg-red-950/20 hover:text-red-400 text-xs transition font-tech uppercase tracking-wider border border-transparent hover:border-red-500/30 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Déconnexion
                    </button>
                </form>
            @else
                <!-- Auth Buttons for Guests -->
                <div class="flex flex-col gap-2">
                    <a href="{{ route('auth.login') }}" 
                       @click="sidebarOpen = false"
                       class="w-full text-center px-4 py-2 rounded-lg bg-cyan-500/10 text-cyan-400 hover:bg-cyan-500/20 text-xs transition font-tech uppercase tracking-wider border border-cyan-500/30 hover:border-cyan-400/50 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3v-1"></path></svg>
                        Connexion
                    </a>
                    <a href="{{ route('auth.register') }}" 
                       @click="sidebarOpen = false"
                       class="w-full text-center px-4 py-2 rounded-lg bg-purple-500/10 text-purple-400 hover:bg-purple-500/20 text-xs transition font-tech uppercase tracking-wider border border-purple-500/30 hover:border-purple-400/50 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                        S'inscrire
                    </a>
                </div>
            @endauth
        </div>
    </aside>

    <main class="flex-1 w-full relative z-10 flex flex-col justify-between min-h-[calc(100vh-68px)] lg:min-h-screen">
        
        <div class="w-full">
            @yield('content')
        </div>

        <footer class="w-full max-w-6xl mx-auto px-4 py-6 mt-12 border-t border-slate-900/60 text-center flex flex-col gap-2">
            <p class="text-[10px] font-mono tracking-wide text-slate-500 leading-relaxed uppercase">
                ⚠️ MinesPredictor est un outil d'analyse et de recherche uniquement. L'application ne garantit aucun gain ni résultat financier, ne constitue pas un service de jeux d'argent, et n'est pas affiliée aux plateformes de casino tierces.
            </p>
            <p class="text-[9px] font-tech text-slate-600 tracking-widest mt-1 uppercase">
                &copy; {{ date('Y') }} MinesPredictor Logic Systems - Tous droits réservés.
            </p>
        </footer>
    </main>

    <x-toast />

    <!-- Script pour améliorer les interactions du menu -->
    <script>
        // Gestion du menu burger avec Alpine.js
        document.addEventListener('alpine:initialized', () => {
            // Fermer le menu lors du redimensionnement au-delà de 1024px
            window.addEventListener('resize', () => {
                if (window.innerWidth >= 1024) {
                    // Trouver et mettre à jour l'état du menu
                    const menuToggle = document.querySelector('[x-data*="sidebarOpen"]');
                    if (menuToggle) {
                        // Fermer le menu en désactivant sidebarOpen
                        Alpine.store('sidebarOpen', false);
                    }
                }
            });
            
            // Ajouter un écouteur pour la touche ESC
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    const body = document.body;
                    if (body.__x && body.__x.$data.sidebarOpen) {
                        body.__x.$data.sidebarOpen = false;
                    }
                }
            });
        });
        
        // Alternative : gérer l'état du menu directement
        window.addEventListener('DOMContentLoaded', () => {
            // Fermer le menu si on redimensionne à desktop
            const observerResize = new ResizeObserver(() => {
                if (window.innerWidth >= 1024) {
                    // Déclencher la fermeture du menu
                    const closeButtons = document.querySelectorAll('button[class*="group"]');
                    closeButtons.forEach(btn => {
                        if (btn.closest('header')) {
                            // Le menu devrait être fermé automatiquement
                        }
                    });
                }
            });
            
            observerResize.observe(document.body);
        });
    </script>

    @stack('scripts')
</body>
</html>
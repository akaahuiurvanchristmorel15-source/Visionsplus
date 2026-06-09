<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VisionPlus - Prédicteur de Mines</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Audiowide&family=Syne:wght@400;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style>
        body { font-family: 'Syne', sans-serif; }
        .font-tech { font-family: 'Audiowide', cursive; }
        .neon-glow-cyan { text-shadow: 0 0 12px rgba(6, 182, 212, 0.4); }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 text-white overflow-x-hidden min-h-screen">
    <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-cyan-500/10 rounded-full blur-[150px] pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-[400px] h-[400px] bg-purple-600/10 rounded-full blur-[130px] pointer-events-none"></div>

    <nav class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 py-4 sm:py-6 flex items-center justify-between">
        <div class="flex items-center gap-2 min-w-0">
            <span class="w-2 h-2 sm:w-2.5 sm:h-2.5 rounded-full bg-cyan-400 shadow-[0_0_10px_#06b6d4] animate-pulse flex-shrink-0"></span>
            <span class="font-tech text-sm sm:text-lg text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-purple-500 tracking-wider truncate">VisionPlus</span>
        </div>
        
        <div class="flex items-center gap-2 sm:gap-4 flex-shrink-0">
            <a href="{{ route('auth.login') }}" class="px-3 sm:px-4 py-1.5 sm:py-2 text-cyan-400 hover:text-cyan-300 transition font-tech text-xs sm:text-sm uppercase tracking-wider">
                Connexion
            </a>
            <a href="{{ route('auth.register') }}" class="px-4 sm:px-6 py-1.5 sm:py-2 bg-gradient-to-r from-cyan-500 to-purple-600 text-white rounded-lg hover:from-cyan-600 hover:to-purple-700 transition font-tech text-xs sm:text-sm uppercase tracking-wider shadow-lg shadow-cyan-500/50">
                S'inscrire
            </a>
        </div>
    </nav>

    <section class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 py-12 sm:py-20 lg:py-32">
        <div class="text-center">
            <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-7xl font-bold mb-3 sm:mb-4 text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-purple-400 to-cyan-400 neon-glow-cyan leading-tight">
                VisionPlus
            </h1>
            <p class="text-base sm:text-lg md:text-xl lg:text-2xl text-gray-300 mb-2">Prédicteur Intelligent de Mines</p>
            <p class="text-xs sm:text-sm md:text-base text-gray-400 max-w-2xl mx-auto mb-6 sm:mb-8 px-2 sm:px-0">
                Analysez les patterns, calculez les probabilités et maximisez vos chances avec notre système de prédiction basé sur l'IA. 
            </p>
            
            <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center mb-12 sm:mb-16">
                <a href="{{ route('auth.register') }}" class="px-6 sm:px-8 py-2.5 sm:py-3 bg-gradient-to-r from-cyan-500 to-purple-600 text-white rounded-lg hover:from-cyan-600 hover:to-purple-700 transition font-tech text-xs sm:text-sm uppercase tracking-wider shadow-lg shadow-cyan-500/50">
                    Commencer Maintenant
                </a>
                <a href="{{ route('auth.login') }}" class="px-6 sm:px-8 py-2.5 sm:py-3 border border-cyan-500/50 text-cyan-400 rounded-lg hover:bg-cyan-500/10 transition font-tech text-xs sm:text-sm uppercase tracking-wider">
                    J'ai déjà un compte
                </a>
            </div>
        </div>
    </section>

    <section class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 py-12 sm:py-16 md:py-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5 md:gap-6">
            <div class="bg-slate-800/30 backdrop-blur border border-cyan-500/20 rounded-lg sm:rounded-xl p-4 sm:p-6 hover:border-cyan-500/50 transition">
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-cyan-500/20 rounded-lg flex items-center justify-center mb-3 sm:mb-4">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <h3 class="text-base sm:text-lg font-semibold text-cyan-400 mb-2">Analyse Statistique</h3>
                <p class="text-gray-400 text-xs sm:text-sm">Algorithmes Bayésiens et Markoviens pour une analyse profonde des patterns.</p>
            </div>

            <div class="bg-slate-800/30 backdrop-blur border border-purple-500/20 rounded-lg sm:rounded-xl p-4 sm:p-6 hover:border-purple-500/50 transition">
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-purple-500/20 rounded-lg flex items-center justify-center mb-3 sm:mb-4">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h3 class="text-base sm:text-lg font-semibold text-purple-400 mb-2">Performance en Temps Réel</h3>
                <p class="text-gray-400 text-xs sm:text-sm">Prédictions instantanées et mises à jour en direct pendant vos parties.</p>
            </div>

            <div class="bg-slate-800/30 backdrop-blur border border-emerald-500/20 rounded-lg sm:rounded-xl p-4 sm:p-6 hover:border-emerald-500/50 transition">
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-emerald-500/20 rounded-lg flex items-center justify-center mb-3 sm:mb-4">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <h3 class="text-base sm:text-lg font-semibold text-emerald-400 mb-2">Tableau de Bord Complet</h3>
                <p class="text-gray-400 text-xs sm:text-sm">Visualisez vos statistiques, historiques et heatmaps de densité.</p>
            </div>
        </div>
    </section>

    <section class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 py-12 sm:py-20 md:py-24">
        <div class="bg-gradient-to-r from-cyan-500/10 to-purple-600/10 backdrop-blur border border-cyan-500/30 rounded-lg sm:rounded-2xl p-6 sm:p-8 md:p-12 text-center">
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-white mb-3 sm:mb-4 leading-tight">Prêt à améliorer votre jeu?</h2>
            <p class="text-xs sm:text-sm md:text-base text-gray-300 mb-6 sm:mb-8 max-w-2xl mx-auto px-2 sm:px-0">
                Rejoignez des milliers d'utilisateurs qui utilisent VisionPlus pour analyser et optimiser leurs stratégies.
            </p>
            <a href="{{ route('auth.register') }}" class="px-6 sm:px-8 py-2.5 sm:py-3 bg-gradient-to-r from-cyan-500 to-purple-600 text-white rounded-lg hover:from-cyan-600 hover:to-purple-700 transition font-tech text-xs sm:text-sm uppercase tracking-wider shadow-lg shadow-cyan-500/50 inline-block">
                Commencer Gratuitement
            </a>
        </div>
    </section>

    <footer class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-8 mt-12 sm:mt-20 border-t border-slate-800/60 text-center flex flex-col gap-2">
        <p class="text-[10px] sm:text-xs font-mono tracking-wide text-slate-500 leading-relaxed uppercase px-2 sm:px-0">
            ⚠️ VisionPlus est un outil d'analyse statistique à des fins éducatives et de recherche uniquement. L'application ne garantit aucun gain ni résultat financier.
        </p>
        <p class="text-[10px] sm:text-xs font-tech text-slate-600 tracking-widest mt-1 uppercase">
            &copy; {{ date('Y') }} VisionPlus. Tous droits réservés.
        </p>
    </footer>
</body>
</html>
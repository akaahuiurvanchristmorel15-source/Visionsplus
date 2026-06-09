<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VisionPlus - Inscription</title>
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
<body class="bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 text-white min-h-screen flex items-center justify-center px-4 relative overflow-hidden py-12">
    
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-cyan-500/10 rounded-full blur-[150px] pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-purple-600/10 rounded-full blur-[130px] pointer-events-none"></div>

    <div class="w-full max-w-md relative z-10">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-purple-400 to-cyan-400 font-tech tracking-wider neon-glow-cyan mb-2">
                VisionPlus
            </h1>
            <p class="text-gray-400 text-sm">Créer un nouveau compte</p>
        </div>

        <div class="bg-slate-800/30 backdrop-blur-xl border border-cyan-500/20 rounded-2xl p-8 shadow-2xl shadow-cyan-950/20">
            
            @if ($errors->any())
                <div class="mb-5 p-4 bg-red-500/10 border border-red-500/30 rounded-lg">
                    @foreach ($errors->all() as $error)
                        <p class="text-red-400 text-sm">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('auth.register') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-xs uppercase tracking-wider font-tech text-cyan-400 mb-2">
                        Nom complet
                    </label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        class="w-full px-4 py-3 bg-slate-900/60 border border-slate-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition text-sm"
                        placeholder="Jean Dupont"
                    >
                </div>

                <div>
                    <label for="email" class="block text-xs uppercase tracking-wider font-tech text-cyan-400 mb-2">
                        Adresse Email
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full px-4 py-3 bg-slate-900/60 border border-slate-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition text-sm"
                        placeholder="vous@exemple.com"
                    >
                </div>

                <div>
                    <label for="password" class="block text-xs uppercase tracking-wider font-tech text-cyan-400 mb-2">
                        Mot de passe
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        class="w-full px-4 py-3 bg-slate-900/60 border border-slate-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition text-sm"
                        placeholder="••••••••"
                    >
                    <p class="text-gray-500 text-[11px] mt-1.5 tracking-wide">Minimum 8 caractères</p>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs uppercase tracking-wider font-tech text-cyan-400 mb-2">
                        Confirmer le mot de passe
                    </label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        required
                        class="w-full px-4 py-3 bg-slate-900/60 border border-slate-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition text-sm"
                        placeholder="••••••••"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full py-3 mt-2 bg-gradient-to-r from-cyan-500 to-purple-600 text-white font-semibold font-tech uppercase tracking-wider rounded-lg hover:from-cyan-600 hover:to-purple-700 transition shadow-lg shadow-cyan-500/20 active:scale-[0.99] transform"
                >
                    S'inscrire
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-gray-400 text-sm">
                    Vous avez déjà un compte?
                    <a href="{{ route('auth.login') }}" class="text-cyan-400 hover:text-cyan-300 font-semibold transition ml-1">
                        Se connecter
                    </a>
                </p>
            </div>
        </div>

        <div class="mt-8 text-center text-gray-600 text-xs uppercase tracking-widest font-tech">
            <p>&copy; {{ date('Y') }} VisionPlus. Tous droits réservés.</p>
        </div>
    </div>
</body>
</html>
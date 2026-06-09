@extends('layouts.admin')

@section('title', 'Gestion des Utilisateurs - VisionPlus Admin')

@section('content')

<style>
    .glass-panel {
        background: rgba(15, 23, 42, 0.4);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.06);
    }
</style>

<div class="w-full max-w-6xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-xl sm:text-2xl md:text-3xl font-bold tracking-wider text-transparent bg-clip-text bg-gradient-to-r from-red-400 to-pink-400 mb-2 uppercase">
            Gestion des Utilisateurs
        </h1>
        <p class="text-slate-400 text-xs sm:text-sm">Modifiez les crédits, activez ou désactivez les comptes utilisateurs.</p>
    </div>

    @if(session('success'))
      <div class="mb-6 p-3 sm:p-4 bg-emerald-950/30 border border-emerald-500/50 rounded-lg text-emerald-400 text-xs sm:text-sm flex items-center gap-2">
        <span>✓</span> {{ session('success') }}
      </div>
    @endif

    <!-- Affichage Tableau (Desktop) -->
    <div class="hidden lg:block glass-panel rounded-xl overflow-hidden shadow-xl">
      <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse">
          <thead>
            <tr class="border-b border-slate-700/50 bg-slate-900/40">
              <th class="px-6 py-4 text-slate-400 font-semibold tracking-wide uppercase text-xs">Utilisateur</th>
              <th class="px-6 py-4 text-slate-400 font-semibold tracking-wide uppercase text-xs">Email</th>
              <th class="px-6 py-4 text-slate-400 font-semibold tracking-wide uppercase text-xs">Statut</th>
              <th class="px-6 py-4 text-slate-400 font-semibold tracking-wide uppercase text-xs">Crédits</th>
              <th class="px-6 py-4 text-slate-400 font-semibold tracking-wide uppercase text-xs">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-700/30">
            @forelse($users as $user)
              <tr class="hover:bg-slate-800/30 transition-colors duration-150">
                <td class="px-6 py-4 font-medium text-slate-200 whitespace-nowrap">{{ $user->name }}</td>
                <td class="px-6 py-4 text-slate-400 text-xs font-mono whitespace-nowrap">{{ $user->email }}</td>
                
                <td class="px-6 py-4 whitespace-nowrap">
                  @if($user->is_active)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-950/40 text-emerald-400 rounded-full text-xs font-medium border border-emerald-500/30">
                      <span class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></span> Actif
                    </span>
                  @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-red-950/40 text-red-400 rounded-full text-xs font-medium border border-red-500/30">
                      <span class="w-2 h-2 bg-red-400 rounded-full"></span> Désactivé
                    </span>
                  @endif
                </td>
                
                <td class="px-6 py-4 whitespace-nowrap">
                  <form action="{{ route('admin.users.update_credits', $user->id) }}" method="POST" class="flex items-center gap-2">
                    @csrf
                    @method('PUT')
                    <input type="number" name="credits" value="{{ $user->credits }}" class="w-20 px-2 py-1 bg-slate-900/60 border border-slate-700 rounded text-slate-200 text-xs font-mono focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500/30 transition" min="0">
                    <button type="submit" class="px-3 py-1 bg-cyan-500/10 hover:bg-cyan-500/20 text-cyan-400 rounded text-xs font-medium transition duration-150 border border-cyan-500/30">
                      Maj
                    </button>
                  </form>
                </td>
                
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex flex-wrap gap-2">
                    <form action="{{ route('admin.users.toggle_status', $user->id) }}" method="POST" class="inline">
                      @csrf
                      @method('PATCH')
                      @if($user->is_active)
                        <button type="submit" class="px-3 py-1 bg-red-500/10 hover:bg-red-500/20 text-red-400 rounded text-xs font-medium transition duration-150 border border-red-500/30">
                          Désactiver
                        </button>
                      @else
                        <button type="submit" class="px-3 py-1 bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-400 rounded text-xs font-medium transition duration-150 border border-emerald-500/30">
                          Activer
                        </button>
                      @endif
                    </form>
                    
                    <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="px-3 py-1 bg-orange-500/10 hover:bg-orange-500/20 text-orange-400 rounded text-xs font-medium transition duration-150 border border-orange-500/30">
                        Supprimer
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                  Aucun utilisateur inscrit pour le moment.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <!-- Affichage Cartes (Mobile/Tablet) -->
    <div class="lg:hidden space-y-3">
      @forelse($users as $user)
        <div class="glass-panel rounded-lg p-4 sm:p-5">
          <div class="grid grid-cols-1 gap-4 sm:gap-3">
            <!-- Nom et Email -->
            <div>
              <p class="text-xs text-slate-500 uppercase tracking-wide mb-1">Utilisateur</p>
              <p class="font-semibold text-slate-200 text-sm sm:text-base">{{ $user->name }}</p>
              <p class="text-xs text-slate-400 font-mono mt-1">{{ $user->email }}</p>
            </div>

            <!-- Statut et Crédits -->
            <div class="grid grid-cols-2 gap-3">
              <div>
                <p class="text-xs text-slate-500 uppercase tracking-wide mb-2">Statut</p>
                @if($user->is_active)
                  <span class="inline-flex items-center gap-1.5 px-2 py-1 bg-emerald-950/40 text-emerald-400 rounded-full text-xs font-medium border border-emerald-500/30">
                    <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></span> Actif
                  </span>
                @else
                  <span class="inline-flex items-center gap-1.5 px-2 py-1 bg-red-950/40 text-red-400 rounded-full text-xs font-medium border border-red-500/30">
                    <span class="w-1.5 h-1.5 bg-red-400 rounded-full"></span> Désactivé
                  </span>
                @endif
              </div>
              
              <div>
                <p class="text-xs text-slate-500 uppercase tracking-wide mb-2">Crédits</p>
                <form action="{{ route('admin.users.update_credits', $user->id) }}" method="POST" class="flex items-center gap-2">
                  @csrf
                  @method('PUT')
                  <input type="number" name="credits" value="{{ $user->credits }}" class="flex-1 px-2 py-1 bg-slate-900/60 border border-slate-700 rounded text-slate-200 text-xs font-mono focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500/30 transition" min="0">
                  <button type="submit" class="px-2 py-1 bg-cyan-500/10 hover:bg-cyan-500/20 text-cyan-400 rounded text-xs font-medium transition duration-150 border border-cyan-500/30 whitespace-nowrap">
                    Maj
                  </button>
                </form>
              </div>
            </div>

            <!-- Actions -->
            <div>
              <p class="text-xs text-slate-500 uppercase tracking-wide mb-2">Actions</p>
              <div class="flex flex-wrap gap-2">
                <form action="{{ route('admin.users.toggle_status', $user->id) }}" method="POST" class="flex-1 min-w-fit">
                  @csrf
                  @method('PATCH')
                  @if($user->is_active)
                    <button type="submit" class="w-full px-2 py-1.5 bg-red-500/10 hover:bg-red-500/20 text-red-400 rounded text-xs font-medium transition duration-150 border border-red-500/30">
                      Désactiver
                    </button>
                  @else
                    <button type="submit" class="w-full px-2 py-1.5 bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-400 rounded text-xs font-medium transition duration-150 border border-emerald-500/30">
                      Activer
                    </button>
                  @endif
                </form>
                
                <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" class="flex-1 min-w-fit" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="w-full px-2 py-1.5 bg-orange-500/10 hover:bg-orange-500/20 text-orange-400 rounded text-xs font-medium transition duration-150 border border-orange-500/30">
                    Supprimer
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      @empty
        <div class="glass-panel rounded-lg p-8 text-center">
          <p class="text-slate-500">Aucun utilisateur inscrit pour le moment.</p>
        </div>
      @endforelse
    </div>
</div>

@endsection
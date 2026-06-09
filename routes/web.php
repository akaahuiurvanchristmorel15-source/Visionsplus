<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PredictionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CreditController;
use App\Http\Controllers\AdminController; // 💡 AJOUT : Importation obligatoire du contrôleur Admin

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ── ROUTES D'AUTHENTIFICATION ────────────────────────────────────────────

// Redirection intelligente de la racine : welcome si invité, admin si admin, game si joueur standard
Route::get('/', function () {
    if (auth()->check()) {
        // 💡 AJOUT : Si c'est un admin, on le redirige directement vers sa gestion
        return auth()->user()->role === 'admin' 
            ? redirect()->route('admin.users.index') 
            : redirect('/game');
    }
    return redirect('/welcome');
})->name('home');

// Page de bienvenue (accessible à tous)
Route::get('/welcome', function () {
    // 💡 AJOUT : Si un admin déjà connecté clique sur "Welcome", on le renvoie chez lui
    if (auth()->check() && auth()->user()->role === 'admin') {
        return redirect()->route('admin.users.index');
    }
    return view('welcome');
})->name('welcome');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('auth.login');
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('auth.register');
    Route::post('/register', [AuthController::class, 'register'])->name('auth.register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('auth.logout');

// ── VUES PRINCIPALES (UI NÉON) ───────────────────────────────────────────
// Ces routes sont protégées - nécessitent une authentification

Route::middleware('auth')->group(function () {
    // Vue principale : Le Jeu de Mines + Interface de Prédiction
    Route::view('/game', 'game.index')->name('game.index');

    // Tableau de bord global
    Route::view('/dashboard', 'dashboard.index')->name('dashboard.index');

    // Page d'achat de crédits
    Route::get('/credits', [CreditController::class, 'showPacks'])->name('credits.packs');

    // ── ENDPOINTS API POUR LE MOTEUR BAYÉSIEN & MARKOVIEN ────────────────────
    Route::prefix('api/prediction')->name('api.prediction.')->group(function () {
        Route::post('/start', [PredictionController::class, 'start'])->name('start');
        Route::get('/latest', [PredictionController::class, 'latest'])->name('latest');
        Route::post('/mark-mine', [PredictionController::class, 'markMine'])->name('mark-mine');
        Route::get('/heatmap', [PredictionController::class, 'heatmap'])->name('heatmap');
    });
});

// ── ESPACE ADMINISTRATEUR ────────────────────────────────────────────────
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Page d'accueil du panneau d'administration (liste des utilisateurs)
    Route::get('/users', [AdminController::class, 'index'])->name('users.index');
    
    // Action pour mettre à jour les crédits
    Route::put('/users/{user}/credits', [AdminController::class, 'updateCredits'])->name('users.update_credits');
    
    // Action pour intervertir le statut (activer/désactiver)
    Route::patch('/users/{user}/toggle-status', [AdminController::class, 'toggleStatus'])->name('users.toggle_status');
    
    // Action pour supprimer un utilisateur
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');
});
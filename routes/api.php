<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;
use App\Http\Controllers\PredictionController;
use App\Http\Controllers\CreditController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['web'])->group(function () {

    // 🎮 Gestion du Jeu (Game)
    Route::prefix('game')->group(function () {
        Route::get('/current', [GameController::class, 'current']);
        Route::post('/start', [GameController::class, 'start']);
        Route::post('/reveal', [GameController::class, 'reveal']);
        Route::post('/cashout', [GameController::class, 'cashout']);
        Route::post('/import', [GameController::class, 'import']);
    });

    // 🔮 Moteur de Prédiction (Prediction)
    Route::prefix('prediction')->group(function () {
        Route::post('/start', [PredictionController::class, 'start']);
        Route::post('/analyze', [PredictionController::class, 'start']); // Alias pour /start
        Route::get('/latest', [PredictionController::class, 'latest']);
        Route::post('/mark-mine', [PredictionController::class, 'markMine']);
        Route::get('/heatmap', [PredictionController::class, 'heatmap']);
    });

    // 💳 Système de Crédits
    Route::middleware('auth')->prefix('credits')->group(function () {
        Route::get('/', [CreditController::class, 'getCredits']);
        Route::post('/buy', [CreditController::class, 'buyPack']);
        Route::post('/use', [CreditController::class, 'useCredit']);
    });

});
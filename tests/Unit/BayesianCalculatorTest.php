<?php

use App\Algorithms\BayesianCalculator;
use App\Models\Game;
use Illuminate\Support\Facades\Config;

uses(Tests\TestCase::class);

beforeEach(function () {
    Config::set('mines.history_limit', 100);
    $this->calculator = new BayesianCalculator();
});

it('calculates prior probabilities based on clean state configuration', function () {
    // Sur une grille de 25 cases avec 3 mines, la probabilité initiale par case doit être de 3/25 = 12%
    $probability = $this->calculator->calculatePriorProbability(row: 1, col: 1, numMines: 3);
    
    expect($probability)->toBe(12.0);
});

it('adjusts posterior distribution weights given historical density factor', function () {
    // Simulation d'une forte récurrence statistique sur la coordonnée L3C3 dans l'historique
    $historyData = [
        'total_games' => 100,
        'mine_counts' => [
            '2,2' => 45 // Index 0-indexed pour L3C3
        ]
    ];

    $adjustedProbability = $this->calculator->calculatePosterior(
        row: 3, 
        col: 3, 
        numMines: 3, 
        history: $historyData, 
        bayesWeight: 0.6
    );

    // La probabilité ajustée doit être supérieure au taux à priori standard (12%)
    expect($adjustedProbability)->toBeGreaterThan(12.0);
});
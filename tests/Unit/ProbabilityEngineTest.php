<?php

use App\Services\ProbabilityEngine;
use App\Algorithms\BayesianCalculator;
use App\Algorithms\MarkovChain;

uses(Tests\TestCase::class);

it('ensures combined grid matrix probabilities align logically with overall configuration', function () {
    // Instanciation avec ses dépendances injectées
    $engine = new ProbabilityEngine(new BayesianCalculator(), new MarkovChain());
    
    // Simulation d'une session de jeu à 3 mines [cite: 22]
    $revealedCells = [];
    
    $predictionMap = $engine->generatePredictionMap(numMines: 3, revealedCells: $revealedCells);
    
    // Cas critique : Vérification de la distribution de probabilité 
    $totalSum = 0;
    foreach ($predictionMap as $row) {
        $totalSum += array_sum($row);
    }
    
    // Avec 3 mines sur 25 cases, chaque case vaut 12%. Somme totale = 12% * 25 = 300% (soit l'équivalent des 3 mines attendues)
    expect(round($totalSum, 0))->toEqual(300);
});
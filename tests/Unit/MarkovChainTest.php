<?php

use App\Algorithms\MarkovChain;

it('calculates transition vectors only for valid adjacent boundaries', function () {
    $markov = new MarkovChain();
    
    // Voisins pour le coin supérieur gauche L1C1 (0,0) -> Droite (0,1) et Bas (1,0)
    $adjacentsCorner = $markov->getAdjacentCoordinates(row: 1, col: 1);
    
    expect($adjacentsCorner)->toContain(['row' => 1, 'col' => 2])
        ->toContain(['row' => 2, 'col' => 1])
        ->not->toContain(['row' => 0, 'col' => 1])
        ->not->toContain(['row' => 1, 'col' => 0]);
});

it('evaluates probability transition modifier based on close proximity to active data', function () {
    $markov = new MarkovChain();
    
    // 1. Nettoyage de la ligne ci-dessous (retrait du tag de citation)
    $gridState = [
        ['row' => 2, 'col' => 2, 'type' => 'star', 'revealed' => true]
    ];

    // 2. Correction de l'ordre ou de la nomination des arguments pour PHP 8+
    $modifier = $markov->evaluateTransitionLink(row: 2, col: 3, type: 'mine', gridState: $gridState);
    
    expect($modifier)->toBeNumeric();
});
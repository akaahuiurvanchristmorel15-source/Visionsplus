<?php

use App\Algorithms\HeatmapGenerator;

it('generates a strictly dimensioned 5x5 matrix array', function () {
    $generator = new HeatmapGenerator();
    $matrix = $generator->buildBlankMatrix();

    expect($matrix)->toBeArray()
        ->and($matrix)->toHaveCount(5); // 5 lignes [cite: 19]

    foreach ($matrix as $row) {
        expect($row)->toBeArray()->toHaveCount(5); // 5 colonnes [cite: 19]
    }
});

it('populates heat spots correctly based on high danger thresholds', function () {
    $generator = new HeatmapGenerator();
    
    // Grille brute de probabilités transmise
    $rawProbabilities = array_fill(0, 5, array_fill(0, 5, 12.0));
    $rawProbabilities[0][4] = 85.0; // Danger extrême simulé sur L1C5 [cite: 31, 109]

    $heatmap = $generator->compileDensityMap($rawProbabilities);

    expect($heatmap[0][4])->toBe(85.0)
        ->and($heatmap[2][2])->toBe(12.0);
});
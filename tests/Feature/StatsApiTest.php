<?php

uses(Tests\TestCase::class);

it('returns aggregated metric datasets within strict performance timelines', function () {
    $startTime = microtime(true);

    $response = $this->getJson('/api/stats/summary?period=all'); [cite: 106]

    $endTime = microtime(true);
    $executionTimeMs = ($endTime - $startTime) * 1000;

    // Validation structurelle de la réponse JSON pour l'alimentation de charts.js [cite: 100]
    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'data' => [
                'timeline_labels',
                'confidence_history',
                'avg_multipliers'
            ]
        ]);

    // Cas de test critique : Réponse API sous la barre de performance des 200ms [cite: 117, 138]
    expect($executionTimeMs)->toBeLessThan(200);
});

it('serves structural map data endpoints for global heatmap cache layers', function () {
    $response = $this->getJson('/api/stats/heatmap?num_mines=3&limit=100'); [cite: 106]

    $response->assertStatus(200)
        ->assertJsonPath('success', true)
        ->assertJsonStructure(['data']);
});
<?php

use App\Models\PredictionSession;
use Illuminate\Support\Str;
use Illuminate\Support0\Facades\Cache;

uses(Tests\TestCase::class);

it('allows client initialization of a secured prediction session via api', function () {
    $response = $this->postJson('/api/prediction/start', [
        'num_mines' => 3, [cite: 106]
        'bet_amount' => 1000.00 [cite: 106]
    ]);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'data' => [
                'prediction_map', [cite: 109]
                'recommended_cells', [cite: 109]
                'mines_estimated', [cite: 109]
                'confidence' [cite: 109]
            ],
            'message' [cite: 109]
        ]);
});

it('recalculates statistical vector when revealing a safe cell', function () {
    $sessionId = (string) Str::uuid();
    
    // Création d'une fausse session de prédiction active
    Cache::put("prediction_session:{$sessionId}", [
        'num_mines' => 3,
        'revealed_cells' => []
    ], 300);

    $response = $this->postJson('/api/prediction/reveal', [
        'session_id' => $sessionId, [cite: 106]
        'row' => 1, [cite: 106]
        'col' => 3 [cite: 106]
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('success', true)
        ->assertJsonStructure(['data' => ['prediction_map', 'confidence']]); [cite: 109]
});

it('flags coordinates isolation protocol when setting a confirmed mine index', function () {
    $sessionId = (string) Str::uuid();
    Cache::put("prediction_session:{$sessionId}", [
        'num_mines' => 3,
        'revealed_cells' => []
    ], 300);

    $response = $this->postJson('/api/prediction/mine', [
        'session_id' => $sessionId, [cite: 106]
        'row' => 4, [cite: 106]
        'col' => 2 [cite: 106]
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('success', true);
});
<?php

uses(Tests\TestCase::class);

it('accepts and integrates structural standard payloads from external casino logs', function () {
    // Payload valide simulant l'architecture JSON demandée
    $payload = [
        'num_mines' => 3,
        'grid_config' => [
            ['row' => 1, 'col' => 1, 'type' => 'star'],
            ['row' => 5, 'col' => 5, 'type' => 'mine']
        ]
    ];

    // Ligne 15 nettoyée ici :
    $response = $this->postJson('/api/game/import', $payload);

    $response->assertStatus(200)
        ->assertJsonPath('success', true);
});

it('rejects corrupt anomaly data mapping or out of bounds inputs', function () {
    // Payload invalide : Coordonnée hors-grille 5x5 (Ligne 6)
    $corruptPayload = [
        'num_mines' => 3,
        'grid_config' => [
            ['row' => 6, 'col' => 1, 'type' => 'star']
        ]
    ];

    $response = $this->postJson('/api/game/import', $corruptPayload);

    // Doit être intercepté par les Form Requests de Laravel (Erreur de validation 422)
    $response->assertStatus(422);
});
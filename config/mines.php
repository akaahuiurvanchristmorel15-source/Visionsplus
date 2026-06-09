<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Paramètres de l'algorithme de prédiction MinesPredictor
    |--------------------------------------------------------------------------
    */

    // Version de l'algorithme (enregistrée dans chaque prédiction)
    'algorithm_version' => env('MINES_ALGO_VERSION', '1.0'),

    // Nombre de parties historiques utilisées pour les calculs
    'history_limit' => (int) env('MINES_HISTORY_LIMIT', 100),

    // ── Pondérations algorithmiques ─────────────────────────────────────────

    // Poids de l'analyse Bayésienne (0.1 – 1.0)
    'bayesian_weight' => (float) env('MINES_BAYESIAN_WEIGHT', 0.6),

    // Poids du pattern matching (0.1 – 1.0)
    'pattern_weight' => (float) env('MINES_PATTERN_WEIGHT', 0.4),

    // ── Seuils de décision ───────────────────────────────────────────────────

    // % au-dessus duquel une case est considérée dangereuse (rouge)
    'danger_threshold' => (float) env('MINES_DANGER_THRESHOLD', 40.0),

    // % en-dessous duquel une case est considérée sûre (vert)
    'safe_threshold' => (float) env('MINES_SAFE_THRESHOLD', 20.0),

    // ── Paramètres de la grille ──────────────────────────────────────────────

    'grid' => [
        'rows' => 5,
        'cols' => 5,
        'total_cells' => 25,
    ],

    // Nombre de mines par défaut
    'default_mines' => (int) env('MINES_DEFAULT_COUNT', 3),

    // Plage de mines configurables
    'min_mines' => 1,
    'max_mines' => 10,

    // ── Cache ────────────────────────────────────────────────────────────────

    // TTL en secondes pour les résultats de prédiction (Redis)
    'cache_ttl' => (int) env('MINES_CACHE_TTL', 300), // 5 minutes

    // ── Table des multiplicateurs (3 mines par défaut) ───────────────────────

    'multipliers' => [
        3 => [ // num_mines => [stars_revealed => multiplier]
            1  => 1.06,
            2  => 1.22,
            3  => 1.40,
            4  => 1.62,
            5  => 1.89,
            6  => 2.21,
            7  => 2.61,
            8  => 3.12,
            9  => 3.79,
            10 => 4.50,
        ],
    ],

    // ── Markov Chain ─────────────────────────────────────────────────────────

    'markov' => [
        // Nombre d'états historiques considérés dans la chaîne de Markov
        'state_depth' => 3,
    ],

];

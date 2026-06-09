<?php

namespace App\Services;

use App\Algorithms\BayesianCalculator;
use App\Algorithms\MarkovChain;

class ProbabilityEngine
{
    public function __construct(
        private readonly BayesianCalculator $bayesianCalculator,
        private readonly MarkovChain $markovChain,
        private readonly PatternAnalyzer $patternAnalyzer
    ) {}

    /**
     * Fusionne les approches algorithmiques pour extraire la carte finale de probabilités d'étoiles.
     */
    public function run(string $sessionId, int $numMines, array $revealedCells, array $historicalHeatmap = []): array
    {
        $totalCells = config('mines.grid.total_cells', 25);
        
        // 1. Calcul Bayésien (Probabilité brute de mine)
        $bayesMap = $this->bayesianCalculator->calculate($totalCells, $numMines, $revealedCells);
        
        // 2. Chaîne de Markov (Tendance de transition séquentielle)
        $markovMap = $this->markovChain->getTransitionMatrix($revealedCells);
        
        // 3. Poids des patterns récurrents
        $patternWeights = $this->patternAnalyzer->getPatternWeights($sessionId, $numMines, $revealedCells);

        // Coefficients de pondération issus de la configuration
        $wBayes = config('mines.weights.bayesian', 0.6);
        $wMarkov = config('mines.weights.markov', 0.2);
        $wHistory = config('mines.weights.heatmap', 0.2);

        $finalMap = array_fill(1, 5, array_fill(1, 5, 0.0));
        $revealedKeys = collect($revealedCells)->map(fn($c) => "{$c['row']}:{$c['col']}")->toArray();

        for ($r = 1; $r <= 5; $r++) {
            for ($c = 1; $c <= 5; $c++) {
                if (in_array("{$r}:{$c}", $revealedKeys)) {
                    $finalMap[$r][$c] = 0.0; // Déjà cliquée
                    continue;
                }

                // Probabilité qu'il y ait une mine selon Bayes
                $pMineBayes = $bayesMap[$r][$c];
                // Conversion en probabilité d'étoile (Inversion)
                $pStarBayes = 1.0 - $pMineBayes;

                $pMarkov = $markovMap[$r][$c];
                
                // Intégration de la heatmap historique si disponible
                $pHistory = $historicalHeatmap[$r - 1][$c - 1] ?? 0.5;
                $pStarHistory = 1.0 - $pHistory; // On fuit les zones d'accumulation de mines historiques

                // Formule de fusion pondérée
                $score = ($pStarBayes * $wBayes) + ($pMarkov * $wMarkov) + ($pStarHistory * $wHistory);
                
                // Application du coefficient multiplicateur du PatternAnalyzer
                $score = $score * ($patternWeights[$r][$c] ?? 1.0);

                $finalMap[$r][$c] = max(0.0, min(1.0, round($score, 4)));
            }
        }

        return $finalMap;
    }
}
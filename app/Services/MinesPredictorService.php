<?php

namespace App\Services;

use App\Algorithms\HeatmapGenerator;
use App\Models\UserStats;

class MinesPredictorService
{
    public function __construct(
        private readonly ProbabilityEngine $probabilityEngine,
        private readonly HeatmapGenerator $heatmapGenerator
    ) {}

    /**
     * Analyse l'état complet et génère le rapport prédictif pour le contrôleur.
     */
    public function analyze(string $sessionId, int $numMines, array $revealedCells): array
    {
        $stats = UserStats::forSession($sessionId);
        $rawHeatmap = $stats->mine_heatmap ?? array_fill(0, 5, array_fill(0, 5, 0));
        
        $heatmapData = $this->heatmapGenerator->generate($rawHeatmap, $stats->total_games);

        // Lancement du calcul global
        $predictionMap = $this->probabilityEngine->run($sessionId, $numMines, $revealedCells, $heatmapData['grid']);

        // Extraction et classement des meilleures recommandations
        $recommendedCells = [];
        
        // ⚠️ Ajusté de 0 à 4 pour correspondre aux index natifs des tableaux JSON [[...]]
        for ($r = 0; $r < 5; $r++) {
            for ($c = 0; $c < 5; $c++) {
                // Vérification de l'existence de la ligne/colonne pour éviter les notices PHP
                $prob = $predictionMap[$r][$c] ?? null;
                
                if ($prob !== null && $prob > 0) {
                    $recommendedCells[] = [
                        'row' => $r + 1, // On stocke en base 1 (1-5) pour l'affichage et l'API
                        'col' => $c + 1,
                        'probability' => $prob
                    ];
                }
            }
        }

        // Tri par probabilité : si ton moteur calcule les chances de trouver une ÉTOILE, 
        // on veut la probabilité la plus HAUTE (décroissante).
        // Si ton moteur calcule le risque de MINE, change la flèche ($a <=> $b) pour vouloir la plus BASSE.
        usort($recommendedCells, fn($a, $b) => $b['probability'] <=> $a['probability']);

        // Sélectionner les 3 meilleures recommandations
        $topRecommendations = array_slice($recommendedCells, 0, 3);
        
        // Extraction de la cellule absolue à cibler en priorité
        $bestCell = $topRecommendations[0] ?? null;

        // Calcul du score de confiance globale de la prédiction
        $confidenceScore = $bestCell ? round($bestCell['probability'], 2) : 0.0;

        return [
            'prediction_map'    => $predictionMap,
            'recommended_cells' => $topRecommendations,
            'best_cell'         => $bestCell, // <-- Ajout crucial pour ton automatisation/extension Chrome
            'mines_positions'   => $this->deduceEstimatedMines($predictionMap),
            'confidence_score'  => $confidenceScore,
        ];
    }

    /**
     * Analyse secondaire prenant en compte des mines identifiées manuellement par l'utilisateur.
     */
    public function analyzeWithKnownMines(string $sessionId, int $numMines, array $revealedCells, array $knownMines): array
    {
        $mergedCells = array_merge($revealedCells, $knownMines);
        return $this->analyze($sessionId, $numMines, $mergedCells);
    }

    /**
     * Récupère la Heatmap historique formatée pour la session.
     */
    public function getHistoricalHeatmap(string $sessionId, int $numMines): array
    {
        $stats = UserStats::forSession($sessionId);
        $rawHeatmap = $stats->mine_heatmap ?? array_fill(0, 5, array_fill(0, 5, 0));

        return $this->heatmapGenerator->generate($rawHeatmap, $stats->total_games);
    }

    /**
     * Déduit l'emplacement hautement probable des mines (les cellules ayant les scores d'étoiles les plus bas).
     */
    private function deduceEstimatedMines(array $predictionMap): array
    {
        $mines = [];
        for ($r = 0; $r < 5; $r++) {
            for ($c = 0; $c < 5; $c++) {
                $prob = $predictionMap[$r][$c] ?? null;
                
                // Si la probabilité d'une étoile est très faible sur une cellule non ouverte, la mine y est presque certaine
                if ($prob !== null && $prob > 0 && $prob < 25.0) { // Adapté aux pourcentages (0-100)
                    $mines[] = [
                        'row' => $r + 1, 
                        'col' => $c + 1
                    ];
                }
            }
        }
        return $mines;
    }
}
<?php

namespace App\Services;

use App\Models\Game;
use App\Models\GameCell;

class PatternAnalyzer
{
    /**
     * Scanne l'historique pour pondérer les cases ayant le plus souvent abrité des étoiles après le pattern actuel.
     */
    public function getPatternWeights(string $sessionId, int $numMines, array $revealedCells): array
    {
        $weights = array_fill(1, 5, array_fill(1, 5, 1.0)); // Poids neutre par défaut

        // Récupérer les 10 dernières parties similaires
        $pastGameIds = Game::bySession($sessionId)
            ->where('num_mines', $numMines)
            ->lostOrWon()
            ->latest()
            ->limit(10)
            ->pluck('id');

        if ($pastGameIds->isEmpty()) {
            return $weights;
        }

        // Extraction des cellules associées
        $pastMines = GameCell::whereIn('game_id', $pastGameIds)
            ->where('type', 'mine')
            ->get()
            ->groupBy('game_id');

        foreach ($pastMines as $gameId => $cells) {
            foreach ($cells as $cell) {
                // Si une mine revient souvent au même endroit dans l'historique, on applique un malus pour l'étoile
                $weights[$cell->row][$cell->col] -= 0.05;
            }
        }

        return $weights;
    }
}
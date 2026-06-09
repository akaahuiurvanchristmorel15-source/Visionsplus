<?php

namespace App\Algorithms;

class HeatmapGenerator
{
    /**
     * Génère une grille normalisée (0 à 1) basée sur la fréquence brute de présence des mines.
     */
    public function generate(array $rawMatrix, int $totalGames): array
    {
        $normalizedGrid = array_fill(0, 5, array_fill(0, 5, 0.0));
        $peakValue = 0;
        $peakCell = ['row' => 1, 'col' => 1];

        // Trouver la valeur maximale pour la normalisation
        for ($r = 0; $r < 5; $r++) {
            for ($c = 0; $c < 5; $c++) {
                $val = $rawMatrix[$r][$c] ?? 0;
                if ($val > $peakValue) {
                    $peakValue = $val;
                    $peakCell = ['row' => $r + 1, 'col' => $c + 1];
                }
            }
        }

        // Normalisation
        for ($r = 0; $r < 5; $r++) {
            for ($c = 0; $c < 5; $c++) {
                $count = $rawMatrix[$r][$c] ?? 0;
                $normalizedGrid[$r][$c] = $peakValue > 0 ? round($count / $peakValue, 4) : 0.0;
            }
        }

        return [
            'grid' => $normalizedGrid,
            'total_games' => $totalGames,
            'peak_cell' => $peakCell,
        ];
    }
}
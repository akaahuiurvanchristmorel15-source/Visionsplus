<?php

namespace App\Algorithms;

class MarkovChain
{
    /**
     * Analyse les transitions basées sur la dernière case révélée.
     */
    public function getTransitionMatrix(array $revealedCells): array
    {
        $matrix = array_fill(1, 5, array_fill(1, 5, 0.0));
        if (empty($revealedCells)) {
            return $matrix;
        }

        // On récupère la dernière case ouverte pour calculer l'influence de proximité (Markov d'ordre 1)
        $lastCell = end($revealedCells);
        $lastRow = $lastCell['row'];
        $lastCol = $lastCell['col'];
        $lastType = $lastCell['type'] ?? 'star';

        $totalWeight = 0;
        $candidates = [];

        for ($row = 1; $row <= 5; $row++) {
            for ($col = 1; $col <= 5; $col++) {
                // Éviter de recalculer pour les cases déjà présentes dans la liste
                if ($this->isCellInArray($row, $col, $revealedCells)) {
                    continue;
                }

                // Distance de Manhattan entre la dernière action et la case testée
                $distance = abs($row - $lastRow) + abs($col - $lastCol);
                
                // Poids probabiliste : plus c'est proche, plus le coefficient de transition est fort (comportement de grappe)
                if ($distance === 1) {
                    $weight = $lastType === 'star' ? 2.5 : 0.5; // Attrait pour les adjacentes si étoile
                } elseif ($distance === 2) {
                    $weight = 1.5;
                } else {
                    $weight = 1.0;
                }

                $candidates[] = ['row' => $row, 'col' => $col, 'weight' => $weight];
                $totalWeight += $weight;
            }
        }

        if ($totalWeight > 0) {
            foreach ($candidates as $cand) {
                $matrix[$cand['row']][$cand['col']] = round($cand['weight'] / $totalWeight, 4);
            }
        }

        return $matrix;
    }

    private function isCellInArray(int $row, int $col, array $array): bool
    {
        foreach ($array as $item) {
            if ($item['row'] === $row && $item['col'] === $col) {
                return true;
            }
        }
        return false;
    }
}
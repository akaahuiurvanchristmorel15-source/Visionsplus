<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\GameCell;
use App\Models\Prediction;
use App\Models\UserStats;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatsController extends Controller
{
    // ── GET /api/stats ───────────────────────────────────────────────────────

    /**
     * Retourne le tableau de bord complet des statistiques de la session.
     */
    public function index(Request $request): JsonResponse
    {
        $sessionId = $request->session()->getId();
        $stats     = UserStats::forSession($sessionId);

        return response()->json([
            'success' => true,
            'data'    => [
                'overview' => [
                    'total_games'     => $stats->total_games,
                    'total_wins'      => $stats->total_wins,
                    'total_losses'    => $stats->total_losses,
                    'success_rate'    => $stats->success_rate,
                    'avg_multiplier'  => $stats->avg_multiplier,
                    'best_multiplier' => $stats->best_multiplier,
                ],
                'mine_heatmap'  => $stats->mine_heatmap,
                'last_updated'  => $stats->updated_at?->toISOString(),
            ],
        ]);
    }

    // ── GET /api/stats/history ───────────────────────────────────────────────

    /**
     * Retourne l'historique paginé des parties jouées.
     */
    public function history(Request $request): JsonResponse
    {
        $sessionId = $request->session()->getId();
        $perPage   = min((int) $request->query('per_page', 10), 50);

        $games = Game::bySession($sessionId)
            ->whereIn('status', [Game::STATUS_WON, Game::STATUS_LOST])
            ->orderByDesc('created_at')
            ->paginate($perPage);

        $formatted = $games->getCollection()->map(fn($g) => [
            'id'                 => $g->id,
            'status'             => $g->status,
            'num_mines'          => $g->num_mines,
            'bet_amount'         => $g->bet_amount,
            'multiplier_reached' => $g->multiplier_reached,
            'winnings'           => $g->status === Game::STATUS_WON
                ? round((float) $g->bet_amount * (float) $g->multiplier_reached, 2)
                : 0.0,
            'played_at' => $g->created_at?->toISOString(),
        ]);

        return response()->json([
            'success' => true,
            'data'    => $formatted,
            'meta'    => [
                'current_page' => $games->currentPage(),
                'last_page'    => $games->lastPage(),
                'per_page'     => $games->perPage(),
                'total'        => $games->total(),
            ],
        ]);
    }

    // ── GET /api/stats/accuracy ──────────────────────────────────────────────

    /**
     * Calcule la précision des prédictions (cases recommandées qui étaient des étoiles).
     */
    public function accuracy(Request $request): JsonResponse
    {
        $sessionId = $request->session()->getId();

        $predictions = Prediction::bySession($sessionId)
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();

        if ($predictions->isEmpty()) {
            return response()->json([
                'success' => true,
                'data'    => [
                    'accuracy'         => 0,
                    'total_predictions' => 0,
                    'correct'          => 0,
                    'incorrect'        => 0,
                ],
            ]);
        }

        // Comparer la meilleure case recommandée avec les vraies positions
        $correct   = 0;
        $incorrect = 0;

        foreach ($predictions as $prediction) {
            $bestCell = $prediction->best_cell;
            if (! $bestCell) {
                continue;
            }

            // Trouver la partie correspondante par timestamp
            $game = Game::bySession($sessionId)
                ->whereIn('status', [Game::STATUS_WON, Game::STATUS_LOST])
                ->where('created_at', '>=', $prediction->created_at->subMinutes(30))
                ->first();

            if (! $game) {
                continue;
            }

            $actualCell = GameCell::where('game_id', $game->id)
                ->where('row', $bestCell['row'])
                ->where('col', $bestCell['col'])
                ->first();

            if ($actualCell) {
                $actualCell->is_star ? $correct++ : $incorrect++;
            }
        }

        $total    = $correct + $incorrect;
        $accuracy = $total > 0 ? round(($correct / $total) * 100, 2) : 0;

        return response()->json([
            'success' => true,
            'data'    => [
                'accuracy'          => $accuracy,
                'total_predictions' => $total,
                'correct'           => $correct,
                'incorrect'         => $incorrect,
            ],
        ]);
    }

    // ── GET /api/stats/distribution ─────────────────────────────────────────

    /**
     * Distribution statistique des mines par colonne et ligne.
     */
    public function distribution(Request $request): JsonResponse
    {
        $sessionId = $request->session()->getId();
        $numMines  = (int) $request->query('num_mines', config('mines.default_mines'));

        $gameIds = Game::bySession($sessionId)
            ->where('num_mines', $numMines)
            ->whereIn('status', [Game::STATUS_WON, Game::STATUS_LOST])
            ->pluck('id');

        if ($gameIds->isEmpty()) {
            return response()->json([
                'success' => true,
                'data'    => [
                    'by_row' => array_fill(1, 5, 0),
                    'by_col' => array_fill(1, 5, 0),
                    'grid'   => array_fill(0, 5, array_fill(0, 5, 0)),
                    'total_games' => 0,
                ],
            ]);
        }

        // Distribution par ligne
        $byRow = GameCell::whereIn('game_id', $gameIds)
            ->where('type', 'mine')
            ->groupBy('row')
            ->selectRaw('row, COUNT(*) as count')
            ->pluck('count', 'row')
            ->toArray();

        // Distribution par colonne
        $byCol = GameCell::whereIn('game_id', $gameIds)
            ->where('type', 'mine')
            ->groupBy('col')
            ->selectRaw('col, COUNT(*) as count')
            ->pluck('count', 'col')
            ->toArray();

        // Distribution complète grille 5x5
        $rawGrid = GameCell::whereIn('game_id', $gameIds)
            ->where('type', 'mine')
            ->groupBy('row', 'col')
            ->selectRaw('row, col, COUNT(*) as count')
            ->get();

        $grid = array_fill(0, 5, array_fill(0, 5, 0));
        foreach ($rawGrid as $cell) {
            $grid[$cell->row - 1][$cell->col - 1] = $cell->count;
        }

        return response()->json([
            'success' => true,
            'data'    => [
                'by_row'      => $byRow,
                'by_col'      => $byCol,
                'grid'        => $grid,
                'total_games' => $gameIds->count(),
            ],
        ]);
    }

    // ── DELETE /api/stats/reset ──────────────────────────────────────────────

    /**
     * Réinitialise toutes les statistiques de la session courante.
     */
    public function reset(Request $request): JsonResponse
    {
        $sessionId = $request->session()->getId();

        UserStats::bySession($sessionId)->update([
            'total_games'     => 0,
            'total_wins'      => 0,
            'total_losses'    => 0,
            'success_rate'    => 0.0,
            'avg_multiplier'  => 1.0,
            'best_multiplier' => 1.0,
            'mine_heatmap'    => array_fill(0, 5, array_fill(0, 5, 0)),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Statistiques réinitialisées.',
        ]);
    }
}
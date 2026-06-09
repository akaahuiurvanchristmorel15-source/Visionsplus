<?php

namespace App\Http\Controllers;

use App\Http\Requests\RevealCellRequest;
use App\Http\Requests\ImportGameRequest;
use App\Models\Game;
use App\Models\GameCell;
use App\Models\UserStats;
use App\Services\MinesPredictorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GameController extends Controller
{
    public function __construct(
        private readonly MinesPredictorService $predictorService
    ) {}

    // ── GET /api/game/current ────────────────────────────────────────────────

    /**
     * Retourne la partie active de la session courante.
     */
    public function current(Request $request): JsonResponse
    {
        $sessionId = $request->session()->getId();

        $game = Game::bySession($sessionId)
            ->active()
            ->with('cells')
            ->latest()
            ->first();

        if (! $game) {
            return response()->json([
                'success' => false,
                'message' => 'Aucune partie active.',
                'data'    => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $this->formatGame($game),
        ]);
    }

    // ── POST /api/game/start ─────────────────────────────────────────────────

    /**
     * Démarre une nouvelle partie et génère la grille côté serveur.
     */
    public function start(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'num_mines'  => 'integer|min:1|max:10',
            'bet_amount' => 'numeric|min:0',
        ]);

        $sessionId = $request->session()->getId();

        // Annuler toute partie active existante
        Game::bySession($sessionId)
            ->active()
            ->update(['status' => Game::STATUS_LOST]);

        $numMines = $validated['num_mines'] ?? config('mines.default_mines', 3);
        $numStars = config('mines.grid.total_cells') - $numMines;

        DB::beginTransaction();
        try {
            $game = Game::create([
                'session_id'  => $sessionId,
                'num_mines'   => $numMines,
                'num_stars'   => $numStars,
                'bet_amount'  => $validated['bet_amount'] ?? 0,
                'status'      => Game::STATUS_ACTIVE,
                'grid_config' => [],
            ]);

            // Génère les 25 cases (mélangées aléatoirement)
            $this->generateGrid($game, $numMines);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de la partie.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Partie démarrée !',
            'data'    => $this->formatGame($game->fresh('cells')),
        ], 201);
    }

    // ── POST /api/game/reveal ────────────────────────────────────────────────

    /**
     * Révèle une case et retourne le résultat (étoile ou mine).
     */
    public function reveal(RevealCellRequest $request): JsonResponse
    {
        $sessionId = $request->session()->getId();

        $game = Game::bySession($sessionId)->active()->latest()->first();

        if (! $game) {
            return response()->json([
                'success' => false,
                'message' => 'Aucune partie active.',
            ], 404);
        }

        $cell = GameCell::where('game_id', $game->id)
            ->where('row', $request->row)
            ->where('col', $request->col)
            ->first();

        if (! $cell) {
            return response()->json([
                'success' => false,
                'message' => 'Case introuvable.',
            ], 404);
        }

        if ($cell->revealed) {
            return response()->json([
                'success' => false,
                'message' => 'Cette case a déjà été révélée.',
            ], 422);
        }

        $cell->reveal();

        $result = [
            'type'     => $cell->type,
            'row'      => $cell->row,
            'col'      => $cell->col,
            'is_mine'  => $cell->is_mine,
        ];

        // Fin de partie si mine touchée
        if ($cell->is_mine) {
            $game->update(['status' => Game::STATUS_LOST]);
            $this->updateStats($sessionId, $game);

            // Révéler toutes les cases restantes
            $allCells = $game->fresh('cells')->cells->map(fn($c) => [
                'row'      => $c->row,
                'col'      => $c->col,
                'type'     => $c->type,
                'revealed' => $c->revealed,
            ]);

            return response()->json([
                'success'   => true,
                'game_over' => true,
                'won'       => false,
                'result'    => $result,
                'all_cells' => $allCells,
            ]);
        }

        // Vérifier victoire (toutes les étoiles révélées)
        $remainingStars = GameCell::where('game_id', $game->id)
            ->where('type', 'star')
            ->where('revealed', false)
            ->count();

        if ($remainingStars === 0) {
            $game->update(['status' => Game::STATUS_WON]);
            $this->updateStats($sessionId, $game);

            return response()->json([
                'success'   => true,
                'game_over' => true,
                'won'       => true,
                'result'    => $result,
            ]);
        }

        return response()->json([
            'success'   => true,
            'game_over' => false,
            'result'    => $result,
        ]);
    }

    // ── POST /api/game/cashout ───────────────────────────────────────────────

    /**
     * Encaisse les gains et termine la partie en victoire.
     */
    public function cashout(Request $request): JsonResponse
    {
        $sessionId = $request->session()->getId();

        $game = Game::bySession($sessionId)->active()->latest()->first();

        if (! $game) {
            return response()->json([
                'success' => false,
                'message' => 'Aucune partie active à encaisser.',
            ], 404);
        }

        $revealedStars = GameCell::where('game_id', $game->id)
            ->where('type', 'star')
            ->where('revealed', true)
            ->count();

        if ($revealedStars === 0) {
            return response()->json([
                'success' => false,
                'message' => 'Révèle au moins une étoile avant d\'encaisser.',
            ], 422);
        }

        $multiplier = $this->getMultiplier($game->num_mines, $revealedStars);
        $game->update([
            'status'             => Game::STATUS_WON,
            'multiplier_reached' => $multiplier,
        ]);

        $this->updateStats($sessionId, $game);

        return response()->json([
            'success'    => true,
            'message'    => 'Gains encaissés !',
            'multiplier' => $multiplier,
            'winnings'   => round($game->bet_amount * $multiplier, 2),
        ]);
    }

    // ── POST /api/game/import ────────────────────────────────────────────────

    /**
     * Importe une partie depuis un fichier JSON externe.
     */
    public function import(ImportGameRequest $request): JsonResponse
    {
        $sessionId = $request->session()->getId();
        $data      = $request->getImportData();

        DB::beginTransaction();
        try {
            $game = Game::create([
                'session_id'         => $sessionId,
                'num_mines'          => $data['num_mines'],
                'num_stars'          => 25 - $data['num_mines'],
                'bet_amount'         => $data['bet_amount'] ?? 0,
                'status'             => $data['status'] ?? Game::STATUS_ACTIVE,
                'multiplier_reached' => $data['multiplier'] ?? 1.0,
                'grid_config'        => $data['grid_config'] ?? [],
            ]);

            foreach ($data['cells'] ?? [] as $cellData) {
                GameCell::create([
                    'game_id'  => $game->id,
                    'row'      => $cellData['row'],
                    'col'      => $cellData['col'],
                    'type'     => $cellData['type'],
                    'revealed' => $cellData['revealed'] ?? false,
                ]);
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'import.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Partie importée avec succès.',
            'data'    => $this->formatGame($game->fresh('cells')),
        ], 201);
    }

    // ── Helpers privés ───────────────────────────────────────────────────────

    private function generateGrid(Game $game, int $numMines): void
    {
        $positions = collect(range(0, 24))
            ->map(fn($i) => ['row' => (int) floor($i / 5) + 1, 'col' => ($i % 5) + 1])
            ->shuffle();

        $minePositions = $positions->take($numMines);
        $starPositions = $positions->skip($numMines);

        $cells = [];
        foreach ($minePositions as $pos) {
            $cells[] = ['game_id' => $game->id, 'row' => $pos['row'], 'col' => $pos['col'], 'type' => 'mine', 'revealed' => false];
        }
        foreach ($starPositions as $pos) {
            $cells[] = ['game_id' => $game->id, 'row' => $pos['row'], 'col' => $pos['col'], 'type' => 'star', 'revealed' => false];
        }

        GameCell::insert($cells);
    }

    private function formatGame(Game $game): array
    {
        return [
            'id'                 => $game->id,
            'session_id'         => $game->session_id,
            'num_mines'          => $game->num_mines,
            'num_stars'          => $game->num_stars,
            'bet_amount'         => $game->bet_amount,
            'status'             => $game->status,
            'multiplier_reached' => $game->multiplier_reached,
            'cells'              => $game->cells->map(fn($c) => [
                'row'      => $c->row,
                'col'      => $c->col,
                'revealed' => $c->revealed,
                'type'     => $c->revealed ? $c->type : null, // Masquer tant que non révélée
            ])->values(),
            'created_at' => $game->created_at?->toISOString(),
        ];
    }

    private function getMultiplier(int $numMines, int $revealedStars): float
    {
        return config("mines.multipliers.{$numMines}.{$revealedStars}", 1.0);
    }

    private function updateStats(string $sessionId, Game $game): void
    {
        $stats = UserStats::forSession($sessionId);
        $stats->recordGame($game);

        if ($game->status === Game::STATUS_LOST) {
            $minePositions = GameCell::where('game_id', $game->id)
                ->where('type', 'mine')
                ->get(['row', 'col'])
                ->toArray();
            $stats->updateHeatmap($minePositions);
        }
    }
}
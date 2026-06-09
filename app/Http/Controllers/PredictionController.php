<?php

namespace App\Http\Controllers;

use App\Http\Requests\StartPredictionRequest;
use App\Http\Requests\MarkMineRequest;
use App\Models\Game;
use App\Models\GameCell;
use App\Models\Prediction;
use App\Services\MinesPredictorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PredictionController extends Controller
{
    public function __construct(
        private readonly MinesPredictorService $predictorService
    ) {}

    // ── POST /api/prediction/start ───────────────────────────────────────────

    /**
     * Lance une analyse complète et retourne la carte de probabilités.
     */
    public function start(StartPredictionRequest $request): JsonResponse
    {
        // VERIFICATION ADMIN : Compte actif et crédits suffisants
        $user = $request->user();
        if ($user && (!$user->is_active || $user->credits <= 0)) {
            return response()->json([
                'success' => false,
                'message' => 'Accès refusé : Votre compte est désactivé ou vos crédits sont épuisés.',
            ], 403);
        }

        $sessionId = $request->session()->getId();
        $numMines  = $request->num_mines ?? config('mines.default_mines');

        $cacheKey = "prediction:{$sessionId}:{$numMines}";
        $cacheTtl = config('mines.cache_ttl', 300);

        // Retourner depuis le cache si disponible (Ne consomme pas de crédit)
        $cached = Cache::get($cacheKey);
        if ($cached && ! $request->boolean('force_refresh')) {
            return response()->json([
                'success' => true,
                'cached'  => true,
                'data'    => $cached,
            ]);
        }

        // Récupérer la grille actuelle si une partie est active
        $revealedCells = [];
        $activeGame = Game::bySession($sessionId)->active()->latest()->first();

        if ($activeGame) {
            $revealedCells = GameCell::where('game_id', $activeGame->id)
                ->where('revealed', true)
                ->get(['row', 'col', 'type'])
                ->toArray();
        }

        // Lancer l'analyse
        $result = $this->predictorService->analyze(
            sessionId:     $sessionId,
            numMines:      $numMines,
            revealedCells: $revealedCells,
        );

        // Sauvegarder en base
        $prediction = Prediction::create([
            'session_id'        => $sessionId,
            'prediction_map'    => $result['prediction_map'],
            'recommended_cells' => $result['recommended_cells'],
            'mines_positions'   => $result['mines_positions'],
            'confidence_score'  => $result['confidence_score'],
            'algorithm_version' => config('mines.algorithm_version'),
        ]);

        // CONSOMMATION DU CREDIT : Déduction d'un crédit après analyse réussie
        if ($user) {
            $user->decrement('credits');
        }

        // Mettre en cache
        Cache::put($cacheKey, $result, $cacheTtl);

        return response()->json([
            'success' => true,
            'cached'  => false,
            'data'    => array_merge($result, [
                'prediction_id' => $prediction->id,
                'remaining_credits' => $user ? $user->credits : null, // Retourne les crédits restants au front
            ]),
        ]);
    }

    // ── GET /api/prediction/latest ───────────────────────────────────────────

    /**
     * Retourne la dernière prédiction disponible pour la session.
     */
    public function latest(Request $request): JsonResponse
    {
        // VERIFICATION ADMIN : Un utilisateur banni ne doit plus rien voir
        $user = $request->user();
        if ($user && !$user->is_active) {
            return response()->json(['success' => false, 'message' => 'Compte désactivé.'], 403);
        }

        $sessionId = $request->session()->getId();

        $prediction = Prediction::bySession($sessionId)
            ->orderByDesc('created_at')
            ->first();

        if (! $prediction) {
            return response()->json([
                'success' => false,
                'message' => 'Aucune prédiction disponible. Lancez d\'abord une analyse.',
                'data'    => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => [
                'id'                => $prediction->id,
                'prediction_map'    => $prediction->prediction_map,
                'recommended_cells' => $prediction->recommended_cells,
                'mines_positions'   => $prediction->mines_positions,
                'confidence_score'  => $prediction->confidence_score,
                'best_cell'         => $prediction->best_cell,
                'algorithm_version' => $prediction->algorithm_version,
                'created_at'        => $prediction->created_at?->toISOString(),
            ],
        ]);
    }

    // ── POST /api/prediction/mark-mine ───────────────────────────────────────

    /**
     * L'utilisateur signale manuellement une mine sur une case.
     * Recalcule les probabilités en tenant compte de cette info.
     */
    public function markMine(MarkMineRequest $request): JsonResponse
    {
        // VERIFICATION ADMIN : Compte actif et crédits suffisants pour recalculer
        $user = $request->user();
        if ($user && (!$user->is_active || $user->credits <= 0)) {
            return response()->json([
                'success' => false,
                'message' => 'Accès refusé : Votre compte est désactivé ou vos crédits sont épuisés.',
            ], 403);
        }

        $sessionId = $request->session()->getId();
        $numMines  = $request->num_mines ?? config('mines.default_mines');

        // Récupérer les cases déjà révélées
        $revealedCells = [];
        $activeGame = Game::bySession($sessionId)->active()->latest()->first();

        if ($activeGame) {
            $revealedCells = GameCell::where('game_id', $activeGame->id)
                ->where('revealed', true)
                ->get(['row', 'col', 'type'])
                ->toArray();
        }

        // Ajouter la mine signalée manuellement
        $markedMines = array_merge(
            $request->existing_mines ?? [],
            [['row' => $request->row, 'col' => $request->col, 'type' => 'mine']]
        );

        $result = $this->predictorService->analyzeWithKnownMines(
            sessionId:   $sessionId,
            numMines:    $numMines,
            revealedCells: $revealedCells,
            knownMines:  $markedMines,
        );

        // CONSOMMATION DU CREDIT : Chaque recalcul manuel coûte un crédit
        if ($user) {
            $user->decrement('credits');
        }

        // Invalider le cache pour forcer un recalcul au prochain appel complet
        Cache::forget("prediction:{$sessionId}:{$numMines}");

        return response()->json([
            'success' => true,
            'data'    => array_merge($result, [
                'remaining_credits' => $user ? $user->credits : null,
            ]),
        ]);
    }

    // ── GET /api/prediction/heatmap ──────────────────────────────────────────

    /**
     * Retourne la heatmap de distribution historique des mines (5x5).
     */
    public function heatmap(Request $request): JsonResponse
    {
        $user = $request->user();
        if ($user && !$user->is_active) {
            return response()->json(['success' => false, 'message' => 'Compte désactivé.'], 403);
        }

        $sessionId = $request->session()->getId();
        $numMines  = $request->query('num_mines', config('mines.default_mines'));

        $heatmap = $this->predictorService->getHistoricalHeatmap(
            sessionId: $sessionId,
            numMines:  (int) $numMines,
        );

        return response()->json([
            'success' => true,
            'data'    => [
                'heatmap'      => $heatmap['grid'],
                'total_games'  => $heatmap['total_games'],
                'peak_cell'    => $heatmap['peak_cell'],
                'generated_at' => now()->toISOString(),
            ],
        ]);
    }

    // ── GET /api/prediction/stats ────────────────────────────────────────────

    /**
     * Retourne les statistiques globales de l'utilisateur.
     */
    public function stats(Request $request): JsonResponse
    {
        $user = $request->user();
        if ($user && !$user->is_active) {
            return response()->json(['success' => false, 'message' => 'Compte désactivé.'], 403);
        }

        $sessionId = $request->session()->getId();
        
        $games = Game::bySession($sessionId)->get();
        $totalGames = $games->count();
        $gamesWon = $games->where('status', 'won')->count();
        $gamesLost = $games->where('status', 'lost')->count();
        
        $totalProfit = $games->sum(fn($g) => ($g->multiplier_reached ?? 1) * $g->bet_amount - $g->bet_amount);
        
        return response()->json([
            'success' => true,
            'data' => [
                'total_games' => $totalGames,
                'games_won' => $gamesWon,
                'games_lost' => $gamesLost,
                'total_profit' => round($totalProfit, 2),
                'win_rate' => $totalGames > 0 ? round(($gamesWon / $totalGames) * 100, 2) : 0,
                'avg_bet' => $totalGames > 0 ? round($games->avg('bet_amount'), 2) : 0,
                'best_multiplier' => $games->max('multiplier_reached') ?? 1,
            ],
        ]);
    }

    // ── GET /api/prediction/engine-info ──────────────────────────────────────

    /**
     * Retourne les informations sur le moteur d'analyse.
     */
    public function engineInfo(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'version' => config('mines.algorithm_version', '1.0'),
                'algorithms' => [
                    [
                        'name' => 'Moteur Bayésien',
                        'description' => 'Calcul probabiliste basé sur les observations précédentes',
                        'weight' => 0.4,
                    ],
                    [
                        'name' => 'Chaînes de Markov',
                        'description' => 'Analyse des transitions d\'état entre cellules',
                        'weight' => 0.3,
                    ],
                    [
                        'name' => 'Heatmap Historique',
                        'description' => 'Distribution spatiale des cas précédentes',
                        'weight' => 0.3,
                    ],
                ],
                'grid_size' => 5,
                'total_cells' => 25,
                'min_mines' => 1,
                'max_mines' => 10,
                'cache_ttl' => config('mines.cache_ttl', 300),
            ],
        ]);
    }
}
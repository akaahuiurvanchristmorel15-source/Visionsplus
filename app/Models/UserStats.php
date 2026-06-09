<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserStats extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'total_games',
        'total_wins',
        'total_losses',
        'success_rate',
        'avg_multiplier',
        'best_multiplier',
        'mine_heatmap',
    ];

    protected $casts = [
        'total_games'     => 'integer',
        'total_wins'      => 'integer',
        'total_losses'    => 'integer',
        'success_rate'    => 'decimal:2',
        'avg_multiplier'  => 'decimal:4',
        'best_multiplier' => 'decimal:4',
        'mine_heatmap'    => 'array', // Tableau 5x5 des fréquences de mines
    ];

    // ── Scopes ──────────────────────────────────────────────────────────────

    public function scopeBySession($query, string $sessionId)
    {
        return $query->where('session_id', $sessionId);
    }

    // ── Méthodes métier ─────────────────────────────────────────────────────

    /**
     * Met à jour les stats après une partie terminée.
     */
    public function recordGame(Game $game): void
    {
        $this->total_games++;

        if ($game->status === Game::STATUS_WON) {
            $this->total_wins++;
        } else {
            $this->total_losses++;
        }

        // Recalcul du taux de réussite
        $this->success_rate = $this->total_games > 0
            ? round(($this->total_wins / $this->total_games) * 100, 2)
            : 0.0;

        // Mise à jour du multiplicateur moyen
        $this->avg_multiplier = Game::bySession($this->session_id)
            ->where('status', Game::STATUS_WON)
            ->avg('multiplier_reached') ?? 1.0;

        // Mise à jour du meilleur multiplicateur
        if ($game->multiplier_reached > $this->best_multiplier) {
            $this->best_multiplier = $game->multiplier_reached;
        }

        $this->save();
    }

    /**
     * Met à jour la heatmap des mines avec les positions de la partie.
     */
    public function updateHeatmap(array $minePositions): void
    {
        $heatmap = $this->mine_heatmap ?? array_fill(0, 5, array_fill(0, 5, 0));

        foreach ($minePositions as $pos) {
            $r = ($pos['row'] ?? 1) - 1;
            $c = ($pos['col'] ?? 1) - 1;
            if ($r >= 0 && $r < 5 && $c >= 0 && $c < 5) {
                $heatmap[$r][$c]++;
            }
        }

        $this->mine_heatmap = $heatmap;
        $this->save();
    }

    /**
     * Récupère ou crée les stats pour une session.
     */
    public static function forSession(string $sessionId): self
    {
        return static::firstOrCreate(
            ['session_id' => $sessionId],
            [
                'total_games'     => 0,
                'total_wins'      => 0,
                'total_losses'    => 0,
                'success_rate'    => 0.0,
                'avg_multiplier'  => 1.0,
                'best_multiplier' => 1.0,
                'mine_heatmap'    => array_fill(0, 5, array_fill(0, 5, 0)),
            ]
        );
    }
}

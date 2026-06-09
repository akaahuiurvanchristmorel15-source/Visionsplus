<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Prediction extends Model
{
    use HasFactory;

    public $timestamps = false; // Seulement created_at défini manuellement

    protected $fillable = [
        'session_id',
        'prediction_map',
        'recommended_cells',
        'mines_positions',
        'confidence_score',
        'algorithm_version',
    ];

    protected $casts = [
        'prediction_map'    => 'array',  // Tableau 5x5 de probabilités
        'recommended_cells' => 'array',  // [['row'=>1,'col'=>3,'safety'=>94.2], ...]
        'mines_positions'   => 'array',  // [['row'=>1,'col'=>5,'prob'=>87.3], ...]
        'confidence_score'  => 'decimal:2',
        'created_at'        => 'datetime',
    ];

    // ── Boot ────────────────────────────────────────────────────────────────

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $model->created_at = now();
        });
    }

    // ── Scopes ──────────────────────────────────────────────────────────────

    public function scopeBySession($query, string $sessionId)
    {
        return $query->where('session_id', $sessionId);
    }

    public function scopeLatestForSession($query, string $sessionId)
    {
        return $query->where('session_id', $sessionId)
                     ->orderByDesc('created_at')
                     ->limit(1);
    }

    // ── Accesseurs ──────────────────────────────────────────────────────────

    /**
     * Retourne la meilleure case recommandée (première de la liste triée).
     */
    public function getBestCellAttribute(): ?array
    {
        return $this->recommended_cells[0] ?? null;
    }

    /**
     * Retourne la probabilité d'une case spécifique.
     */
    public function getProbabilityAt(int $row, int $col): float
    {
        return (float) ($this->prediction_map[$row - 1][$col - 1] ?? 0.0);
    }

    /**
     * Retourne toutes les cases avec probabilité de mine > seuil.
     */
    public function getDangerousCells(float $threshold = 40.0): array
    {
        $dangerous = [];

        foreach ($this->prediction_map as $r => $rowData) {
            foreach ($rowData as $c => $prob) {
                if ($prob >= $threshold) {
                    $dangerous[] = [
                        'row'  => $r + 1,
                        'col'  => $c + 1,
                        'prob' => $prob,
                    ];
                }
            }
        }

        usort($dangerous, fn($a, $b) => $b['prob'] <=> $a['prob']);

        return $dangerous;
    }
}

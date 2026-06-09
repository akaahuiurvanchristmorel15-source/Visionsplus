<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'grid_config',
        'num_mines',
        'num_stars',
        'bet_amount',
        'status',
        'multiplier_reached',
    ];

    protected $casts = [
        'grid_config'        => 'array',
        'num_mines'          => 'integer',
        'num_stars'          => 'integer',
        'bet_amount'         => 'decimal:2',
        'multiplier_reached' => 'decimal:4',
        'created_at'         => 'datetime',
        'updated_at'         => 'datetime',
    ];

    // ── Constantes statut ───────────────────────────────────────────────────
    const STATUS_PENDING = 'pending';
    const STATUS_ACTIVE  = 'active';
    const STATUS_WON     = 'won';
    const STATUS_LOST    = 'lost';

    // ── Relations ───────────────────────────────────────────────────────────

    public function cells(): HasMany
    {
        return $this->hasMany(GameCell::class);
    }

    // ── Scopes ──────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeBySession($query, string $sessionId)
    {
        return $query->where('session_id', $sessionId);
    }

    public function scopeWithMines($query, int $numMines)
    {
        return $query->where('num_mines', $numMines);
    }

    // ── Accesseurs ──────────────────────────────────────────────────────────

    public function getIsActiveAttribute(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function getIsFinishedAttribute(): bool
    {
        return in_array($this->status, [self::STATUS_WON, self::STATUS_LOST]);
    }

    public function getRevealedStarsCountAttribute(): int
    {
        return $this->cells()
            ->where('type', 'star')
            ->where('revealed', true)
            ->count();
    }

    // ── Méthodes métier ─────────────────────────────────────────────────────

    /**
     * Calcule le nombre d'étoiles restant à révéler.
     */
    public function remainingStars(): int
    {
        return $this->num_stars - $this->revealed_stars_count;
    }

    /**
     * Retourne les cases non révélées.
     */
    public function unrevealedCells()
    {
        return $this->cells()->where('revealed', false)->get();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GameCell extends Model
{
    use HasFactory;

    public $timestamps = false; // Géré manuellement via revealed_at

    protected $fillable = [
        'game_id',
        'row',
        'col',
        'type',
        'revealed',
        'revealed_at',
    ];

    protected $casts = [
        'row'         => 'integer',
        'col'         => 'integer',
        'revealed'    => 'boolean',
        'revealed_at' => 'datetime',
    ];

    // ── Constantes type ─────────────────────────────────────────────────────
    const TYPE_STAR = 'star';
    const TYPE_MINE = 'mine';

    // ── Relations ───────────────────────────────────────────────────────────

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    // ── Scopes ──────────────────────────────────────────────────────────────

    public function scopeStars($query)
    {
        return $query->where('type', self::TYPE_STAR);
    }

    public function scopeMines($query)
    {
        return $query->where('type', self::TYPE_MINE);
    }

    public function scopeRevealed($query)
    {
        return $query->where('revealed', true);
    }

    public function scopeUnrevealed($query)
    {
        return $query->where('revealed', false);
    }

    // ── Accesseurs ──────────────────────────────────────────────────────────

    public function getIsMineAttribute(): bool
    {
        return $this->type === self::TYPE_MINE;
    }

    public function getIsStarAttribute(): bool
    {
        return $this->type === self::TYPE_STAR;
    }

    /**
     * Retourne la position sous forme de clé "row:col".
     */
    public function getPositionKeyAttribute(): string
    {
        return "{$this->row}:{$this->col}";
    }

    // ── Méthodes métier ─────────────────────────────────────────────────────

    /**
     * Révèle la case et enregistre l'heure.
     */
    public function reveal(): bool
    {
        $this->revealed    = true;
        $this->revealed_at = now();
        return $this->save();
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Models\User; 
use App\Models\Game;
use App\Models\GameCell;
use App\Models\UserStats;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Configuring admin account...');

        // ── 1. CRÉATION DU COMPTE ADMINISTRATEUR UNIQUEMENT ───────────────────
        $admin = User::updateOrCreate(
            ['email' => 'admin@minespredictor.com'], 
            [
                'name'      => 'Super Admin',
                'password'  => Hash::make('admin123'), // À modifier en production
                'role'      => 'admin',
                'credits'   => 999999, 
                'is_active' => true,
            ]
        );
        $this->command->info('👤 Admin account created: admin@minespredictor.com (password: admin123)');
        

        // ── 2. SIMULATION DES DONNÉES DE JEU EXISTANTES (PHP NATIF) ──────────
        $this->command->info('🎮 Seeding MinesPredictor game simulation database...');

        $sessionId = 'demo_session_' . Str::random(8);

        // Liste de statuts pour la sélection aléatoire native
        $statuses = ['won', 'lost', 'won'];

        for ($i = 0; $i < 10; $i++) {
            $numMines = 3;
            $numStars = 25 - $numMines;

            // Calcul natif d'un multiplicateur aléatoire entre 1.06 et 4.50
            $randomMultiplier = round(1.06 + mt_rand() / mt_getrandmax() * (4.50 - 1.06), 4);
            $randomStatus = $statuses[array_rand($statuses)];

            $game = Game::create([
                'session_id'         => $sessionId,
                'num_mines'          => $numMines,
                'num_stars'          => $numStars,
                'bet_amount'         => 100.00,
                'status'             => $randomStatus,
                'multiplier_reached' => $randomMultiplier,
                'grid_config'        => [],
            ]);

            // Générer les 25 cases de la grille
            $positions = collect(range(0, 24))->map(fn($index) => [
                'row' => (int) floor($index / 5) + 1,
                'col' => ($index % 5) + 1,
            ])->shuffle();

            $minePositions = $positions->take($numMines);
            $starPositions = $positions->skip($numMines);

            foreach ($minePositions as $pos) {
                GameCell::create([
                    'game_id'  => $game->id,
                    'row'      => $pos['row'],
                    'col'      => $pos['col'],
                    'type'     => 'mine',
                    'revealed' => false,
                ]);
            }

            foreach ($starPositions as $pos) {
                // 40% de chances d'être révélé (équivalent à boolean(40))
                $isRevealed = mt_rand(1, 100) <= 40;

                GameCell::create([
                    'game_id'  => $game->id,
                    'row'      => $pos['row'],
                    'col'      => $pos['col'],
                    'type'     => 'star',
                    'revealed' => $isRevealed,
                ]);
            }
        }

        // Créer les stats globales pour la session de démo
        UserStats::forSession($sessionId);

        $this->command->info('✅ Seeding terminé avec succès !');
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Models\User; // Ajouté pour la gestion des utilisateurs
use App\Models\Game;
use App\Models\GameCell;
use App\Models\Prediction;
use App\Models\UserStats;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Configuring users and admin accounts...');

        // ── 1. CRÉATION DU COMPTE ADMINISTRATEUR ──────────────────────────────
        $admin = User::updateOrCreate(
            ['email' => 'admin@minespredictor.com'], // Évite les doublons si exécuté plusieurs fois
            [
                'name'      => 'Super Admin',
                'password'  => Hash::make('admin123'), // À modifier en production
                'role'      => 'admin',
                'credits'   => 999999, // Crédits quasi-infinis pour l'admin
                'is_active' => true,
            ]
        );
        $this->command->info('👤 Admin account created: admin@minespredictor.com (password: admin123)');

        // ── 2. CRÉATION DE QUELQUES UTILISATEURS DE TEST POUR L'ADMIN ─────────
        $testUsers = [
            ['name' => 'Jean Dupont', 'email' => 'jean@test.com', 'credits' => 15, 'active' => true],
            ['name' => 'Marie Connor', 'email' => 'marie@test.com', 'credits' => 0, 'active' => true],
            ['name' => 'Utilisateur Suspect', 'email' => 'banned@test.com', 'credits' => 120, 'active' => false],
        ];

        foreach ($testUsers as $u) {
            User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'name'      => $u['name'],
                    'password'  => Hash::make('password'),
                    'role'      => 'user',
                    'credits'   => $u['credits'],
                    'is_active' => $u['active'],
                ]
            );
        }
        $this->command->info('👥 3 test users generated for your admin panel dashboard.');


        // ── 3. SIMULATION DES DONNÉES DE JEU EXISTANTES ────────────────────────
        $this->command->info('🎮 Seeding MinesPredictor game simulation database...');

        // Créer quelques parties de démonstration
        $sessionId = 'demo_session_' . Str::random(8);

        for ($i = 0; $i < 10; $i++) {
            $numMines = 3;
            $numStars = 25 - $numMines;

            $game = Game::create([
                'session_id'         => $sessionId,
                'num_mines'          => $numMines,
                'num_stars'          => $numStars,
                'bet_amount'         => 100.00,
                'status'             => fake()->randomElement(['won', 'lost', 'won']),
                'multiplier_reached' => fake()->randomFloat(4, 1.06, 4.50),
                'grid_config'        => [],
            ]);

            // Générer les 25 cases de la grille
            $positions = collect(range(0, 24))->map(fn($i) => [
                'row' => (int) floor($i / 5) + 1,
                'col' => ($i % 5) + 1,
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
                GameCell::create([
                    'game_id'  => $game->id,
                    'row'      => $pos['row'],
                    'col'      => $pos['col'],
                    'type'     => 'star',
                    'revealed' => fake()->boolean(40),
                ]);
            }
        }

        // Créer les stats de la session de démo
        UserStats::forSession($sessionId);

        $this->command->info('✅ Seeding terminé avec succès !');
    }
}
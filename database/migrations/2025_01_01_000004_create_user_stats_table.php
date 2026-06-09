<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_stats', function (Blueprint $table) {
            $table->id();
            $table->string('session_id', 100)->unique();
            $table->unsignedInteger('total_games')->default(0);
            $table->unsignedInteger('total_wins')->default(0);
            $table->unsignedInteger('total_losses')->default(0);
            $table->decimal('success_rate', 5, 2)->default(0.00);     // %
            $table->decimal('avg_multiplier', 8, 4)->default(1.0000);
            $table->decimal('best_multiplier', 8, 4)->default(1.0000);
            $table->json('mine_heatmap')->nullable(); // Distribution historique des mines 5x5
            $table->timestamps();

            $table->index('session_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_stats');
    }
};

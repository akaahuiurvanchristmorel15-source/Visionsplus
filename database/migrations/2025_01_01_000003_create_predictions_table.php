<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('predictions', function (Blueprint $table) {
            $table->id();
            $table->string('session_id', 100)->index();
            $table->json('prediction_map');       // Carte 5x5 des probabilités (0-100%)
            $table->json('recommended_cells');    // Cases recommandées triées par sécurité
            $table->json('mines_positions');      // Positions estimées des mines
            $table->decimal('confidence_score', 5, 2)->default(0.00); // Score 0-100%
            $table->string('algorithm_version', 20)->default('1.0');
            $table->timestamp('created_at')->useCurrent();

            $table->index(['session_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('predictions');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_cells', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')
                  ->constrained('games')
                  ->onDelete('cascade');
            $table->tinyInteger('row')->unsigned()->comment('Ligne 1-5');
            $table->tinyInteger('col')->unsigned()->comment('Colonne 1-5');
            $table->enum('type', ['star', 'mine']);
            $table->boolean('revealed')->default(false);
            $table->timestamp('revealed_at')->nullable();
            // Pas de timestamps() car géré manuellement via revealed_at

            $table->index('game_id');
            $table->unique(['game_id', 'row', 'col']); // Une seule case par position par partie
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_cells');
    }
};

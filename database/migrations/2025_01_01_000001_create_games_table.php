<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->string('session_id', 100)->index();
            $table->json('grid_config')->nullable();
            $table->tinyInteger('num_mines')->default(3)->unsigned();
            $table->tinyInteger('num_stars')->default(22)->unsigned();
            $table->decimal('bet_amount', 10, 2)->default(0.00);
            $table->enum('status', ['pending', 'active', 'won', 'lost'])->default('pending');
            $table->decimal('multiplier_reached', 8, 4)->default(1.0000);
            $table->timestamps();

            $table->index(['session_id', 'created_at']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};

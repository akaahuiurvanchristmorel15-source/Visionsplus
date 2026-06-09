<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // On ajoute 'role' seulement s'il n'existe pas déjà
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('user');
            }
            
            // On ajoute 'credits' seulement s'il n'existe pas déjà
            if (!Schema::hasColumn('users', 'credits')) {
                $table->integer('credits')->default(10);
            }
            
            // On ajoute 'is_active' seulement s'il n'existe pas déjà
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = [];
            
            if (Schema::hasColumn('users', 'role')) $columns[] = 'role';
            if (Schema::hasColumn('users', 'credits')) $columns[] = 'credits';
            if (Schema::hasColumn('users', 'is_active')) $columns[] = 'is_active';

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
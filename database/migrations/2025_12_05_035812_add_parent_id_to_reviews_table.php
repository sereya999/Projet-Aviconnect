<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
                    // Ajouter la colonne parent_id pour les réponses hiérarchiques
if (!Schema::hasColumn('reviews', 'parent_id')) {
                $table->foreignId('parent_id')->nullable()->after('id')->constrained('reviews')->onDelete('cascade');
            }
        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            // Supprimer la contrainte de clé étrangère
            $table->dropForeign(['parent_id']);
            // Supprimer la colonne
            $table->dropColumn('parent_id');
        });
    }
};

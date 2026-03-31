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
        Schema::table('categories', function (Blueprint $table) {
            // Ajout du champ user_id (clé étrangère vers users)
            $table->foreignId('user_id')
                  ->nullable()                    // ← nullable pour les anciennes catégories
                  ->constrained()                 // crée la contrainte foreign key
                  ->onDelete('set null');         // si l'utilisateur est supprimé → user_id devient null

            // Optionnel : index pour accélérer les requêtes
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            // Supprime la contrainte et la colonne en rollback
            $table->dropForeign(['user_id']);
            $table->dropIndex(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};
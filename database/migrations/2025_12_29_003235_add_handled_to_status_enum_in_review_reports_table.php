<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Méthode sécurisée pour modifier un ENUM
        DB::statement("ALTER TABLE review_reports MODIFY COLUMN status ENUM('pending', 'resolved', 'dismissed', 'handled') DEFAULT 'pending'");
    }

    public function down(): void
    {
        // Attention : les données avec 'handled' seront perdues ou tronquées
        DB::statement("ALTER TABLE review_reports MODIFY COLUMN status ENUM('pending', 'resolved', 'dismissed') DEFAULT 'pending'");
        
        // Optionnel : remettre 'handled' en 'resolved'
        DB::statement("UPDATE review_reports SET status = 'resolved' WHERE status = 'handled'");
    }
};
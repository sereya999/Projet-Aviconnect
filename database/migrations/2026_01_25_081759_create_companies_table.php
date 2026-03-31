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
        Schema::create('companies', function (Blueprint $table) {
         $table->id();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            $table->string('name', 120);
            $table->string('activity_type', 100); // ex: "Commerce", "Services", "Artisanat", etc.

            $table->string('logo')->nullable();           // chemin vers le logo stocké
            $table->text('address')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('website', 255)->nullable();

            $table->enum('status', ['pending', 'approved', 'rejected'])
                  ->default('pending');

            $table->foreignId('approved_by')
            ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
            
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();

            $table->timestamps();      
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};

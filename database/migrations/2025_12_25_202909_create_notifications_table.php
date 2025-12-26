<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('notifications', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->morphs('notifiable'); // notifiable_type + notifiable_id → pointe vers User
        $table->string('type');       // ex: App\Notifications\CommentRepliedNotification
        $table->json('data');         // Les données personnalisées (message, url, avatar, etc.)
        $table->timestamp('read_at')->nullable();
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('notifications');
}
};

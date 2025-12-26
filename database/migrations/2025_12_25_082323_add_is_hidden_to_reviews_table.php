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
    Schema::table('reviews', function (Blueprint $table) {
        if (!Schema::hasColumn('reviews', 'hidden_at')) {
            $table->timestamp('hidden_at')->nullable()->after('is_hidden');
        }
        if (!Schema::hasColumn('reviews', 'hidden_by')) {
            $table->unsignedBigInteger('hidden_by')->nullable()->after('hidden_at');
            $table->foreign('hidden_by')->references('id')->on('users')->onDelete('set null');
        }
    });
}

public function down()
{
    Schema::table('reviews', function (Blueprint $table) {
        $table->dropForeign(['hidden_by']);
        $table->dropColumn(['is_hidden', 'hidden_at', 'hidden_by']);
    });
}
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('simulations', function (Blueprint $table) {
            $table->integer('correct_score')->default(4);
            $table->integer('incorrect_score')->default(-1);
            $table->integer('unanswered_score')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('simulations', function (Blueprint $table) {
            $table->dropColumn(['correct_score', 'incorrect_score', 'unanswered_score']);
        });
    }
};

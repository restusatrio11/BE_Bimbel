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
        Schema::create('simulations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->json('question_list');
            $table->unsignedInteger('duration')->comment('in minutes');
            $table->timestamps();
        });

        Schema::create('user_simulations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('simulation_id');
            $table->unsignedInteger('score');
            $table->json('answers_given')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('simulation_id')->references('id')->on('simulations')->onDelete('cascade');
        });

        Schema::create('daily_challenges', function (Blueprint $table) {
            $table->id();
            $table->date('start_date');
            $table->date('end_date');
            $table->json('question_list');
            $table->unsignedInteger('points_reward');
            $table->timestamps();
        });

        Schema::create('user_daily_challenge_status', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('challenge_id');
            $table->string('status')->default('in_progress');
            $table->unsignedInteger('score')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('challenge_id')->references('id')->on('daily_challenges')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_daily_challenge_status');
        Schema::dropIfExists('daily_challenges');
        Schema::dropIfExists('user_simulations');
        Schema::dropIfExists('simulations');
    }
};

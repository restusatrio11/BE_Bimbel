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
        Schema::create('user_progress', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->unique();
            $table->unsignedInteger('total_questions_completed')->default(0);
            $table->unsignedInteger('total_correct_answers')->default(0);
            $table->date('last_active_date')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('user_subject_progress', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('subject_id');
            $table->unsignedInteger('questions_completed')->default(0);
            $table->unsignedInteger('questions_total')->default(0);
            $table->unsignedInteger('correct_answers')->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'subject_id']);
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
        });

        Schema::create('user_topic_progress', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('topic_id');
            $table->unsignedInteger('questions_completed')->default(0);
            $table->unsignedInteger('questions_total')->default(0);
            $table->decimal('score', 5, 2)->default(0.00);
            $table->timestamps();

            $table->unique(['user_id', 'topic_id']);
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('topic_id')->references('id')->on('topics')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_topic_progress');
        Schema::dropIfExists('user_subject_progress');
        Schema::dropIfExists('user_progress');
    }
};

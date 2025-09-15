<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Categories
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Tags
        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        // Forum Threads
        // Schema::create('forum_threads', function (Blueprint $table) {
        //     $table->id();
        //     $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        //     $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
        //     $table->string('title');
        //     $table->longText('content');
        //     $table->boolean('is_pinned')->default(false);
        //     $table->boolean('is_locked')->default(false);
        //     $table->timestamps();
        // });

        // // Forum Replies
        // Schema::create('forum_replies', function (Blueprint $table) {
        //     $table->id();
        //     $table->foreignId('thread_id')->constrained('forum_threads')->cascadeOnDelete();
        //     $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        //     $table->longText('content');
        //     $table->timestamps();
        // });

        // // Forum Likes
        // Schema::create('forum_likes', function (Blueprint $table) {
        //     $table->id();
        //     $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        //     $table->foreignId('thread_id')->nullable()->constrained('forum_threads')->cascadeOnDelete();
        //     $table->foreignId('reply_id')->nullable()->constrained('forum_replies')->cascadeOnDelete();
        //     $table->timestamps();
        // });

        // Pivot: Forum Thread - Tag
        Schema::create('forum_thread_tag', function (Blueprint $table) {
            $table->id();
            $table->foreignId('thread_id')->constrained('forum_threads')->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained('tags')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('forum_thread_tag');
        // Schema::dropIfExists('forum_likes');
        // Schema::dropIfExists('forum_replies');
        // Schema::dropIfExists('forum_threads');
        Schema::dropIfExists('tags');
        Schema::dropIfExists('categories');
    }
};

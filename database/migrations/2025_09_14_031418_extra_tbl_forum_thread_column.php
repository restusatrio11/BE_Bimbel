<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah kolom ke forum_threads
        Schema::table('forum_threads', function (Blueprint $table) {
            if (!Schema::hasColumn('forum_threads', 'category_id')) {
                $table->foreignId('category_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
            }
            if (!Schema::hasColumn('forum_threads', 'is_pinned')) {
                $table->boolean('is_pinned')->default(false)->after('content');
            }
            if (!Schema::hasColumn('forum_threads', 'is_locked')) {
                $table->boolean('is_locked')->default(false)->after('is_pinned');
            }
        });
    }

    public function down(): void
    {
        // Hapus kolom dari forum_threads
        Schema::table('forum_threads', function (Blueprint $table) {
            if (Schema::hasColumn('forum_threads', 'category_id')) {
                $table->dropConstrainedForeignId('category_id');
            }
            if (Schema::hasColumn('forum_threads', 'is_pinned')) {
                $table->dropColumn('is_pinned');
            }
            if (Schema::hasColumn('forum_threads', 'is_locked')) {
                $table->dropColumn('is_locked');
            }
        });
    }
};

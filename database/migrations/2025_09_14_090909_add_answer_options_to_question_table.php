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
        Schema::table('questions', function (Blueprint $table) {
            // Ubah tipe data kolom answer_options menjadi JSON dan izinkan NULL
            // Ini agar baris data yang sudah ada tidak error saat migrasi
            $table->json('answer_options')->nullable();

            // Tambahkan kolom topic_id dan izinkan NULL
            $table->unsignedBigInteger('topic_id')->nullable();
        });

        // Setelah kolom ditambahkan, baru tambahkan foreign key
        Schema::table('questions', function (Blueprint $table) {
            $table->foreign('topic_id')->references('id')->on('topics')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            // Hapus foreign key terlebih dahulu
            $table->dropForeign(['topic_id']);

            // Hapus kolom
            $table->dropColumn('topic_id');
            // Jika Anda ingin mengembalikan kolom answer_options ke kondisi semula
            $table->string('answer_options');
        });
    }
};

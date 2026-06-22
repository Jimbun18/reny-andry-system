<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus kolom kategori lama (karena format teks biasa akan error jika dipaksa jadi array)
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('kategori');
        });

        // Tambahkan deskripsi dan kategori dengan format JSON (Array)
        Schema::table('products', function (Blueprint $table) {
            $table->text('deskripsi')->nullable()->after('nama');
            $table->json('kategori')->nullable()->after('deskripsi');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['deskripsi', 'kategori']);
        });
    }
};
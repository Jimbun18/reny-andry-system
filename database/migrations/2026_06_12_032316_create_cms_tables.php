<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Testimoni
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pelanggan'); //
            $table->integer('rating')->default(5); //
            $table->text('review'); //
            $table->boolean('is_tampil')->default(true);
            $table->timestamps();
        });

        // 2. Tabel FAQ
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('pertanyaan');
            $table->text('jawaban');
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });

        // 3. Tabel Artikel / Blog
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('kategori'); // Tips fashion, Trend kebaya
            $table->longText('konten'); //
            $table->string('image_url')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('testimonials');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Customers (CRM)
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap'); // [cite: 148]
            $table->string('whatsapp')->unique(); // [cite: 149]
            $table->enum('status_lead', ['Baru', 'Dihubungi', 'Follow Up', 'Deal', 'Tidak Deal'])->default('Baru'); // [cite: 172, 173, 174, 175, 176, 177]
            $table->timestamps();
        });

        // 2. Tabel Katalog Produk / Kebaya Rental
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique(); // [cite: 214]
            $table->string('nama'); // [cite: 215]
            $table->enum('kategori', ['Jahit Custom', 'Sewa Kebaya', 'Sewa Batik']); // [cite: 110, 111, 112]
            $table->string('ukuran')->nullable(); // [cite: 217]
            $table->string('warna')->nullable(); // [cite: 218]
            $table->decimal('harga', 15, 2); // [cite: 219]
            $table->string('image_url')->nullable()->comment('Gunakan URL eksternal/Drive link');
            $table->timestamps();
        });

        // 3. Tabel Pesanan / Reservasi (Jahit & Rental)
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->enum('jenis_layanan', ['Jahit Custom', 'Sewa Kebaya', 'Sewa Batik', 'Konsultasi Styling']); // [cite: 150]
            $table->date('tanggal_acara')->nullable(); // [cite: 151]
            $table->text('catatan')->nullable(); // [cite: 152]
            
            // Kolom Khusus Jahit - Progress Produksi
            $table->enum('progress_produksi', ['Desain', 'Potong Kain', 'Jahit', 'Payet', 'Fitting', 'Finishing', 'Selesai'])->nullable(); // [cite: 194, 196, 197, 198, 199, 200, 201, 202]
            
            // Kolom Khusus Jahit - Detail Ukuran Customer
            $table->float('dada')->nullable(); // [cite: 205]
            $table->float('pinggang')->nullable(); // [cite: 206]
            $table->float('pinggul')->nullable(); // [cite: 207]
            $table->float('bahu')->nullable(); // [cite: 208]
            $table->float('panjang_tangan')->nullable(); // [cite: 209]
            $table->float('panjang_rok')->nullable(); // [cite: 210]

            // Kolom Khusus Rental
            $table->foreignId('product_id')->nullable()->constrained(); // Jika rental, referensi produk yang disewa
            $table->date('tanggal_ambil')->nullable(); // [cite: 223]
            $table->date('tanggal_kembali')->nullable(); // [cite: 224]
            $table->decimal('deposit', 15, 2)->nullable(); // [cite: 225]
            $table->enum('status_pengembalian', ['Belum Kembali', 'Sudah Kembali', 'Terlambat'])->nullable(); // [cite: 228, 229, 230, 231]

            // Keuangan & Status
            $table->decimal('total_harga', 15, 2)->nullable();
            $table->enum('status_pesanan', ['Menunggu', 'Dikonfirmasi', 'Produksi', 'Selesai', 'Batal'])->default('Menunggu'); // [cite: 179, 180, 181, 182, 183]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
        Schema::dropIfExists('products');
        Schema::dropIfExists('customers');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pos_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('no_invoice')->unique();
            $table->string('nama_pelanggan')->nullable()->comment('Bisa kosong untuk pelanggan walk-in cepat');
            $table->json('items')->comment('Menyimpan array produk/jasa yang dibeli'); //
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('diskon', 15, 2)->default(0); //
            $table->decimal('total_akhir', 15, 2)->default(0);
            $table->decimal('dp_atau_dibayar', 15, 2)->default(0); //
            $table->decimal('kembalian', 15, 2)->default(0);
            $table->enum('metode_pembayaran', ['Cash', 'Transfer', 'QRIS']); //
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pos_transactions');
    }
};
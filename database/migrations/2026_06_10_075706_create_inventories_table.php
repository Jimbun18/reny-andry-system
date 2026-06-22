<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang')->unique();
            $table->string('nama_barang');
            $table->enum('kategori', ['Kain', 'Brokat', 'Tile', 'Payet', 'Benang', 'Aksesoris']); // Sesuai PRD
            $table->decimal('stok', 10, 2)->default(0);
            $table->string('satuan'); // Contoh: Meter, Pcs, Roll, Gram
            $table->decimal('minimum_stok', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
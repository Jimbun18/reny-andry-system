<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pos_transactions', function (Blueprint $table) {
            $table->string('no_hp')->nullable()->after('nama_pelanggan');
            $table->text('alamat')->nullable()->after('no_hp');
            $table->decimal('sisa_tagihan', 15, 2)->default(0)->after('dp_atau_dibayar');
        });
    }

    public function down(): void
    {
        Schema::table('pos_transactions', function (Blueprint $table) {
            $table->dropColumn(['no_hp', 'alamat', 'sisa_tagihan']);
        });
    }
};
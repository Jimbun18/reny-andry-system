<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'jenis_layanan',
        'tanggal_acara',
        'catatan',
        'progress_produksi',
        'dada',
        'pinggang',
        'pinggul',
        'bahu',
        'panjang_tangan',
        'panjang_rok',
        'product_id',
        'tanggal_ambil',
        'tanggal_kembali',
        'deposit',
        'status_pengembalian',
        'total_harga',
        'status_pesanan',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
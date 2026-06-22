<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PosTransaction extends Model
{
    use HasFactory;

    // Ini mengizinkan SEMUA kolom form masuk ke database tanpa diblokir
    protected $guarded = [];

    protected $casts = [
        'items' => 'array', // Wajib agar Repeater Filament berfungsi
    ];

    // Otomatis membuat No Invoice saat data disimpan
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->no_invoice = 'INV-' . date('Ymd') . '-' . strtoupper(uniqid());
        });
    }
}
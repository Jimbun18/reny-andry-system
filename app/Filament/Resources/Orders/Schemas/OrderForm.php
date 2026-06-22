<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // --- KITA UBAH BAGIAN INI ---
                Select::make('customer_id')
                    ->label('Customer')
                    ->relationship('customer', 'nama_lengkap') // Menampilkan nama_lengkap, bukan ID
                    ->searchable() // Menambahkan fitur ketik untuk mencari nama
                    ->preload() // Mempercepat loading data dropdown
                    ->required(),
                
                Select::make('jenis_layanan')
                    ->options([
                        'Jahit Custom' => 'Jahit custom',
                        'Sewa Kebaya' => 'Sewa kebaya',
                        'Sewa Batik' => 'Sewa batik',
                        'Konsultasi Styling' => 'Konsultasi styling',
                    ])
                    ->required(),
                
                DatePicker::make('tanggal_acara'),
                
                Textarea::make('catatan')
                    ->columnSpanFull(),
                
                Select::make('progress_produksi')
                    ->options([
                        'Desain' => 'Desain',
                        'Potong Kain' => 'Potong kain',
                        'Jahit' => 'Jahit',
                        'Payet' => 'Payet',
                        'Fitting' => 'Fitting',
                        'Finishing' => 'Finishing',
                        'Selesai' => 'Selesai',
                    ]),
                
                TextInput::make('dada')
                    ->numeric(),
                TextInput::make('pinggang')
                    ->numeric(),
                TextInput::make('pinggul')
                    ->numeric(),
                TextInput::make('bahu')
                    ->numeric(),
                TextInput::make('panjang_tangan')
                    ->numeric(),
                TextInput::make('panjang_rok')
                    ->numeric(),
                
                // --- KITA UBAH JUGA BAGIAN INI AGAR SINKRON ---
                Select::make('product_id')
                    ->label('Produk (Untuk Sewa)')
                    ->relationship('product', 'nama') // Asumsi kolom di tabel produk adalah 'nama'
                    ->searchable()
                    ->preload(),
                
                DatePicker::make('tanggal_ambil'),
                DatePicker::make('tanggal_kembali'),
                
                TextInput::make('deposit')
                    ->numeric()
                    ->prefix('Rp'), // Tambahan estetika prefix Rp
                
                Select::make('status_pengembalian')
                    ->options([
                        'Belum Kembali' => 'Belum kembali',
                        'Sudah Kembali' => 'Sudah kembali',
                        'Terlambat' => 'Terlambat',
                    ]),
                
                TextInput::make('total_harga')
                    ->numeric()
                    ->prefix('Rp'), // Tambahan estetika prefix Rp
                
                Select::make('status_pesanan')
                    ->options([
                        'Menunggu' => 'Menunggu',
                        'Dikonfirmasi' => 'Dikonfirmasi',
                        'Produksi' => 'Produksi',
                        'Selesai' => 'Selesai',
                        'Batal' => 'Batal',
                    ])
                    ->default('Menunggu')
                    ->required(),
            ]);
    }
}
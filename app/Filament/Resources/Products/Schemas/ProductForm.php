<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode')
                    ->required(),
                TextInput::make('nama')
                    ->required(),
                // Form Deskripsi Baru
                \Filament\Forms\Components\Textarea::make('deskripsi')
                    ->label('Deskripsi Produk')
                    ->rows(3)
                    ->required()
                    ->columnSpanFull(), 
                
                // Form Kategori Multi-Select
                \Filament\Forms\Components\Select::make('kategori')
                    ->label('Kategori (Bisa pilih lebih dari satu)')
                    ->multiple() 
                    ->options([
                        'Kebaya Wisuda' => 'Kebaya Wisuda',
                        'Kebaya Lamaran' => 'Kebaya Lamaran',
                        'Kebaya Pengantin' => 'Kebaya Pengantin',
                        'Gaun Pesta' => 'Gaun Pesta',
                        'Busana Wanita' => 'Busana Wanita',
                        'Batik Pria' => 'Batik Pria',
                        'Batik Wanita' => 'Batik Wanita',
                    ])
                    ->required(),
                TextInput::make('ukuran'),
                TextInput::make('warna'),
                TextInput::make('harga')
                    ->required()
                    ->numeric(),
                
                // --- INI YANG KITA UBAH ---
                FileUpload::make('image_url')
                    ->label('Foto Produk')
                    ->image()
                    ->disk('public') // Memaksa gambar masuk ke area publik
                    ->directory('katalog'), // Memasukkan gambar ke dalam folder /storage/katalog/ agar rapi
            ]);
    }
}
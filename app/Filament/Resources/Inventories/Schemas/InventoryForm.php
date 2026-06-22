<?php

namespace App\Filament\Resources\Inventories\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class InventoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_barang')
                    ->required(),
                TextInput::make('nama_barang')
                    ->required(),
                Select::make('kategori')
                    ->options([
            'Kain' => 'Kain',
            'Brokat' => 'Brokat',
            'Tile' => 'Tile',
            'Payet' => 'Payet',
            'Benang' => 'Benang',
            'Aksesoris' => 'Aksesoris',
        ])
                    ->required(),
                TextInput::make('stok')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('satuan')
                    ->required(),
                TextInput::make('minimum_stok')
                    ->required()
                    ->numeric()
                    ->default(0.0),
            ]);
    }
}

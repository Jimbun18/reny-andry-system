<?php

namespace App\Filament\Resources\Finances\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class FinanceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('tipe')
                    ->options(['Pemasukan' => 'Pemasukan', 'Pengeluaran' => 'Pengeluaran'])
                    ->required(),
                TextInput::make('kategori')
                    ->required(),
                DatePicker::make('tanggal')
                    ->required(),
                TextInput::make('nominal')
                    ->required()
                    ->numeric(),
                Textarea::make('keterangan')
                    ->columnSpanFull(),
            ]);
    }
}

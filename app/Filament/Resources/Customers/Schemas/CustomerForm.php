<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_lengkap')
                    ->label('Nama Lengkap')
                    ->required(),
                TextInput::make('whatsapp')
                    ->label('Nomor WhatsApp')
                    ->tel()
                    ->required(),
                Select::make('status_lead')
                    ->label('Status Lead')
                    ->options([
                        'Baru' => 'Baru',
                        'Dihubungi' => 'Dihubungi',
                        'Follow Up' => 'Follow up',
                        'Deal' => 'Deal',
                        'Tidak Deal' => 'Tidak deal',
                    ])
                    ->default('Baru')
                    ->required(),
            ]);
    }
}
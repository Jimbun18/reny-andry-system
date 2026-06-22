<?php

namespace App\Filament\Resources\Dummies;

use App\Filament\Resources\Dummies\Pages\CreateDummy;
use App\Filament\Resources\Dummies\Pages\EditDummy;
use App\Filament\Resources\Dummies\Pages\ListDummies;
use App\Filament\Resources\Dummies\Schemas\DummyForm;
use App\Filament\Resources\Dummies\Tables\DummiesTable;
use App\Models\Dummy;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DummyResource extends Resource
{
    protected static ?string $model = Dummy::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return DummyForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DummiesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDummies::route('/'),
            'create' => CreateDummy::route('/create'),
            'edit' => EditDummy::route('/{record}/edit'),
        ];
    }
}

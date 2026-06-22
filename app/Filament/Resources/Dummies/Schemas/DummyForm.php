<?php

namespace App\Filament\Resources\Dummies\Schemas;

use Filament\Schemas\Schema;

class DummyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
            ]);
    }
}

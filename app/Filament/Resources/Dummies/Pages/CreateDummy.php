<?php

namespace App\Filament\Resources\Dummies\Pages;

use App\Filament\Resources\Dummies\DummyResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDummy extends CreateRecord
{
    protected static string $resource = DummyResource::class;
}

<?php

namespace App\Filament\Resources\Dummies\Pages;

use App\Filament\Resources\Dummies\DummyResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDummy extends EditRecord
{
    protected static string $resource = DummyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

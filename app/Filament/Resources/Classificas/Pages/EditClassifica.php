<?php

namespace App\Filament\Resources\Classificas\Pages;

use App\Filament\Resources\Classificas\ClassificaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditClassifica extends EditRecord
{
    protected static string $resource = ClassificaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

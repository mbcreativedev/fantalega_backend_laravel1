<?php

namespace App\Filament\Resources\Classificas\Pages;

use App\Filament\Resources\Classificas\ClassificaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListClassificas extends ListRecords
{
    protected static string $resource = ClassificaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

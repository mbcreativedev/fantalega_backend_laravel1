<?php

namespace App\Filament\Resources\Cards\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CardForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nome')
                    ->required(),
                TextInput::make('valore')
                    ->required()
                    ->numeric(),
                TextInput::make('tipo'),
            ]);
    }
}

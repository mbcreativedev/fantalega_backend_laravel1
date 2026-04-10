<?php

namespace App\Filament\Resources\Classificas\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ClassificaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('torneo_id')
                    ->required()
                    ->numeric(),
                TextInput::make('punti')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}

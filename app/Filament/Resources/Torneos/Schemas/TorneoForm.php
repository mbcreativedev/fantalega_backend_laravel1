<?php

namespace App\Filament\Resources\Torneos\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TorneoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('nome')
                    ->required()
                    ->maxLength(255),

                Textarea::make('descrizione')
                    ->columnSpanFull(),

                TextInput::make('quota_iscrizione')
                    ->numeric()
                    ->prefix('€'),

                TextInput::make('montepremi')
                    ->numeric()
                    ->prefix('€'),

                TextInput::make('posti_max')
                    ->numeric(),

                DatePicker::make('data_inizio')
                    ->required(),

                DatePicker::make('data_fine'),

                FileUpload::make('immagine')
                    ->image()
                    ->directory('tornei')
                    ->visibility('public'),

                Toggle::make('attivo')
                    ->label('Torneo attivo')
                    ->default(true),

            ]);
    }
}
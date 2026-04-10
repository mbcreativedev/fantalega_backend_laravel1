<?php

namespace App\Filament\Resources\Classificas;

use App\Filament\Resources\Classificas\Pages\CreateClassifica;
use App\Filament\Resources\Classificas\Pages\EditClassifica;
use App\Filament\Resources\Classificas\Pages\ListClassificas;
use App\Filament\Resources\Classificas\Schemas\ClassificaForm;
use App\Filament\Resources\Classificas\Tables\ClassificasTable;
use App\Models\Classifica;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ClassificaResource extends Resource
{
    protected static ?string $model = Classifica::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return ClassificaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ClassificasTable::configure($table);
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
            'index' => ListClassificas::route('/'),
            'create' => CreateClassifica::route('/create'),
            'edit' => EditClassifica::route('/{record}/edit'),
        ];
    }
}

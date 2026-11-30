<?php

namespace App\Filament\Resources\TechStackItems;

use App\Filament\Resources\TechStackItems\Pages\CreateTechStackItem;
use App\Filament\Resources\TechStackItems\Pages\EditTechStackItem;
use App\Filament\Resources\TechStackItems\Pages\ListTechStackItems;
use App\Filament\Resources\TechStackItems\Schemas\TechStackItemForm;
use App\Filament\Resources\TechStackItems\Tables\TechStackItemsTable;
use App\Models\TechStackItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class TechStackItemResource extends Resource
{
    protected static ?string $model = TechStackItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCodeBracket;

    protected static string|UnitEnum|null $navigationGroup = 'Portfolio Content';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return TechStackItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TechStackItemsTable::configure($table);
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
            'index' => ListTechStackItems::route('/'),
            'create' => CreateTechStackItem::route('/create'),
            'edit' => EditTechStackItem::route('/{record}/edit'),
        ];
    }
}

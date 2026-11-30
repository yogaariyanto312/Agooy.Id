<?php

namespace App\Filament\Resources\HighlightItems;

use App\Filament\Resources\HighlightItems\Pages\CreateHighlightItem;
use App\Filament\Resources\HighlightItems\Pages\EditHighlightItem;
use App\Filament\Resources\HighlightItems\Pages\ListHighlightItems;
use App\Filament\Resources\HighlightItems\Schemas\HighlightItemForm;
use App\Filament\Resources\HighlightItems\Tables\HighlightItemsTable;
use App\Models\HighlightItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class HighlightItemResource extends Resource
{
    protected static ?string $model = HighlightItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static string|UnitEnum|null $navigationGroup = 'Portfolio Content';

    protected static ?int $navigationSort = 7;

    public static function form(Schema $schema): Schema
    {
        return HighlightItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HighlightItemsTable::configure($table);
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
            'index' => ListHighlightItems::route('/'),
            'create' => CreateHighlightItem::route('/create'),
            'edit' => EditHighlightItem::route('/{record}/edit'),
        ];
    }
}

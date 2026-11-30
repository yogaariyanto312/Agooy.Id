<?php

namespace App\Filament\Resources\BuildingItems;

use App\Filament\Resources\BuildingItems\Pages\CreateBuildingItem;
use App\Filament\Resources\BuildingItems\Pages\EditBuildingItem;
use App\Filament\Resources\BuildingItems\Pages\ListBuildingItems;
use App\Filament\Resources\BuildingItems\Schemas\BuildingItemForm;
use App\Filament\Resources\BuildingItems\Tables\BuildingItemsTable;
use App\Models\BuildingItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class BuildingItemResource extends Resource
{
    protected static ?string $model = BuildingItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRocketLaunch;

    protected static string|UnitEnum|null $navigationGroup = 'Portfolio Content';

    protected static ?int $navigationSort = 6;

    public static function form(Schema $schema): Schema
    {
        return BuildingItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BuildingItemsTable::configure($table);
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
            'index' => ListBuildingItems::route('/'),
            'create' => CreateBuildingItem::route('/create'),
            'edit' => EditBuildingItem::route('/{record}/edit'),
        ];
    }
}

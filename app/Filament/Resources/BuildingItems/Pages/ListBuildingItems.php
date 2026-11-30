<?php

namespace App\Filament\Resources\BuildingItems\Pages;

use App\Filament\Resources\BuildingItems\BuildingItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBuildingItems extends ListRecords
{
    protected static string $resource = BuildingItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

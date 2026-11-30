<?php

namespace App\Filament\Resources\BuildingItems\Pages;

use App\Filament\Resources\BuildingItems\BuildingItemResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBuildingItem extends EditRecord
{
    protected static string $resource = BuildingItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

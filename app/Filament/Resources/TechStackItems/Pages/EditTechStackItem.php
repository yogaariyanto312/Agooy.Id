<?php

namespace App\Filament\Resources\TechStackItems\Pages;

use App\Filament\Resources\TechStackItems\TechStackItemResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTechStackItem extends EditRecord
{
    protected static string $resource = TechStackItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

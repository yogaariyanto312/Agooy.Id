<?php

namespace App\Filament\Resources\TechStackItems\Pages;

use App\Filament\Resources\TechStackItems\TechStackItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTechStackItems extends ListRecords
{
    protected static string $resource = TechStackItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

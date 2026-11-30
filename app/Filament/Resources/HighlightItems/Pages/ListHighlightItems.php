<?php

namespace App\Filament\Resources\HighlightItems\Pages;

use App\Filament\Resources\HighlightItems\HighlightItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHighlightItems extends ListRecords
{
    protected static string $resource = HighlightItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

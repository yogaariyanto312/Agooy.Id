<?php

namespace App\Filament\Resources\HighlightItems\Pages;

use App\Filament\Resources\HighlightItems\HighlightItemResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHighlightItem extends EditRecord
{
    protected static string $resource = HighlightItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

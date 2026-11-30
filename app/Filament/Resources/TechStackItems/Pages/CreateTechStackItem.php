<?php

namespace App\Filament\Resources\TechStackItems\Pages;

use App\Filament\Resources\TechStackItems\TechStackItemResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTechStackItem extends CreateRecord
{
    protected static string $resource = TechStackItemResource::class;
}

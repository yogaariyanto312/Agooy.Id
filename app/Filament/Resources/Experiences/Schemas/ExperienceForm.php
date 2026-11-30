<?php

namespace App\Filament\Resources\Experiences\Schemas;

use App\Support\RichTextEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ExperienceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                TextInput::make('organization')
                    ->required(),
                TextInput::make('period_label')
                    ->required(),
                TextInput::make('tag'),
                RichTextEditor::make()
                    ->required(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}

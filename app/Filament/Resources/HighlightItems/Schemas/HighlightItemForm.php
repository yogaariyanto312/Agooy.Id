<?php

namespace App\Filament\Resources\HighlightItems\Schemas;

use App\Support\RichTextEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class HighlightItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category')
                    ->options(['open_source' => 'Open source', 'certificate' => 'Certificate', 'learning' => 'Learning'])
                    ->required(),
                TextInput::make('title')
                    ->required(),
                RichTextEditor::make()
                    ->required(),
                TextInput::make('url')
                    ->url(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}

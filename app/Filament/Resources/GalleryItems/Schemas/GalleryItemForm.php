<?php

namespace App\Filament\Resources\GalleryItems\Schemas;

use App\Support\RichTextEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class GalleryItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image_path')
                    ->label('Photo')
                    ->required()
                    ->image()
                    ->imageEditor()
                    ->disk('public')
                    ->directory('gallery')
                    ->maxSize(5120)
                    ->helperText('Landscape photos look best — they are shown in a 4:3 frame. Up to 5 MB.')
                    ->columnSpanFull(),
                Grid::make(2)->components([
                    TextInput::make('title')
                        ->required()
                        ->maxLength(120),
                    TextInput::make('sort_order')
                        ->required()
                        ->numeric()
                        ->default(0)
                        ->helperText('Lower numbers come first.'),
                ]),
                RichTextEditor::make('caption')
                    ->helperText('Optional — shown under the title on the photo card.'),
            ]);
    }
}

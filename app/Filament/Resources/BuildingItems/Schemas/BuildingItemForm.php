<?php

namespace App\Filament\Resources\BuildingItems\Schemas;

use App\Support\IconOptions;
use App\Support\RichTextEditor;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class BuildingItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                RichTextEditor::make()
                    ->required(),
                Grid::make(2)->components([
                    Select::make('icon')
                        ->label('Icon')
                        ->options(IconOptions::grouped())
                        ->searchable()
                        ->required()
                        ->live(),
                    Placeholder::make('icon_preview')
                        ->label('Preview')
                        ->content(function (Get $get): HtmlString {
                            $icon = $get('icon');

                            if (blank($icon)) {
                                return new HtmlString('<span style="opacity:.5">Pick an icon to preview it</span>');
                            }

                            return new HtmlString(
                                '<iconify-icon icon="'.e($icon).'" style="font-size:2rem"></iconify-icon>'
                            );
                        }),
                ]),
                TextInput::make('progress_percent')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100)
                    ->suffix('%'),
                Select::make('state')
                    ->options(['in_progress' => 'In progress', 'planning' => 'Planning', 'concept' => 'Concept'])
                    ->default('in_progress')
                    ->required(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}

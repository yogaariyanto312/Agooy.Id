<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Support\IconOptions;
use App\Support\RichTextEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class ProjectForm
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
                    Select::make('cover_icon')
                        ->label('Cover icon')
                        ->options(IconOptions::grouped())
                        ->searchable()
                        ->helperText('Ignored if a cover image is uploaded below.')
                        ->live(),
                    Placeholder::make('cover_icon_preview')
                        ->label('Preview')
                        ->content(function (Get $get): HtmlString {
                            $icon = $get('cover_icon');

                            if (blank($icon)) {
                                return new HtmlString('<span style="opacity:.5">Pick an icon to preview it</span>');
                            }

                            return new HtmlString(
                                '<iconify-icon icon="'.e($icon).'" style="font-size:2rem"></iconify-icon>'
                            );
                        }),
                ]),
                FileUpload::make('cover_image_path')
                    ->image()
                    ->disk('public')
                    ->directory('projects'),
                TextInput::make('status_label')
                    ->required()
                    ->helperText('Badge text shown on the card, e.g. "Live", "Dashboard", "Game".'),
                Toggle::make('is_live')
                    ->label('Highlight as live')
                    ->helperText('Shows the badge in the green "live" style.'),
                TagsInput::make('tags')
                    ->required()
                    ->helperText('Press enter after each tag, e.g. Laravel, Tailwind, MySQL.'),
                TextInput::make('demo_url')
                    ->url(),
                TextInput::make('code_url')
                    ->url(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}

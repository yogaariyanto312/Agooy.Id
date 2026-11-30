<?php

namespace App\Filament\Resources\Skills\Schemas;

use App\Support\IconOptions;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class SkillForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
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
                TextInput::make('title')
                    ->required(),
                TextInput::make('meta')
                    ->required(),
                RichEditor::make('description')
                    ->required()
                    ->toolbarButtons([
                        ['bold', 'italic', 'underline'],
                        ['highlight'],
                        ['alignStart', 'alignCenter', 'alignEnd'],
                        ['bulletList', 'orderedList'],
                        ['link', 'clearFormatting'],
                    ])
                    /*
                     * No attach button, but the editor still accepts a pasted
                     * or dragged image. Without this the file would land on the
                     * private disk and 404 on the public site, so the setting
                     * stays even though nothing in the toolbar uses it.
                     */
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory('skills')
                    ->fileAttachmentsVisibility('public')
                    ->helperText('Select text to style it. Ctrl+Z undoes a change.')
                    ->columnSpanFull(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}

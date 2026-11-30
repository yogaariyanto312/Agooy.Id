<?php

namespace App\Filament\Resources\Documents\Schemas;

use App\Models\Document;
use App\Support\RichTextEditor;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class DocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)->components([
                    Select::make('category')
                        ->options(Document::categoryLabels())
                        ->default(Document::CATEGORY_CERTIFICATE)
                        ->required(),
                    TextInput::make('title')
                        ->required()
                        ->maxLength(255),
                ]),
                RichTextEditor::make()
                    ->maxLength(1000)
                    ->helperText('Shown under the title on the public documents page.'),
                FileUpload::make('file_path')
                    ->label('File')
                    ->required()
                    ->disk('public')
                    ->directory('documents')
                    ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(10240)
                    ->helperText('PDF or image, up to 10 MB. Visitors read it in the browser.')
                    ->columnSpanFull(),
                Grid::make(2)->components([
                    DatePicker::make('issued_at')
                        ->label('Issued')
                        ->helperText('Optional — mainly useful for certificates.'),
                    TextInput::make('sort_order')
                        ->required()
                        ->numeric()
                        ->default(0)
                        ->helperText('Lower numbers come first within a category.'),
                ]),
            ]);
    }
}

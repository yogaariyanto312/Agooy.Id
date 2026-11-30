<?php

namespace App\Filament\Resources\Documents\Tables;

use App\Models\Document;
use App\Models\VisitorLog;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DocumentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->withCount([
                'visitorLogs as opens_count' => fn (Builder $query): Builder => $query
                    ->where('type', VisitorLog::TYPE_DOCUMENT_OPEN),
            ]))
            ->columns([
                TextColumn::make('category')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Document::categoryLabels()[$state] ?? $state),
                TextColumn::make('title')
                    ->searchable(),
                TextColumn::make('issued_at')
                    ->label('Issued')
                    ->date('M Y')
                    ->placeholder('—')
                    ->sortable(),
                TextColumn::make('opens_count')
                    ->label('Opens')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->filters([
                SelectFilter::make('category')
                    ->options(Document::categoryLabels()),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

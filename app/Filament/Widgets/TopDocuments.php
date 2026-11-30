<?php

namespace App\Filament\Widgets;

use App\Models\Document;
use App\Models\VisitorLog;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class TopDocuments extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Most opened documents')
            ->description('How often each document has been opened from the public documents page.')
            ->query(
                Document::query()
                    ->withCount([
                        'visitorLogs as opens_count' => fn (Builder $query): Builder => $query
                            ->where('type', VisitorLog::TYPE_DOCUMENT_OPEN),
                    ])
                    // withCount() can't express COUNT(DISTINCT ...), so the
                    // "how many people" figure needs its own subquery.
                    ->addSelect(['unique_readers_count' => VisitorLog::query()
                        ->selectRaw('count(distinct visitor_hash)')
                        ->whereColumn('document_id', 'documents.id')
                        ->where('type', VisitorLog::TYPE_DOCUMENT_OPEN),
                    ])
            )
            ->columns([
                TextColumn::make('title')
                    ->searchable(),
                TextColumn::make('category')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Document::categoryLabels()[$state] ?? $state),
                TextColumn::make('opens_count')
                    ->label('Opens')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('unique_readers_count')
                    ->label('People')
                    ->numeric()
                    ->sortable(),
            ])
            ->defaultSort('opens_count', 'desc')
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5)
            ->emptyStateHeading('No documents opened yet');
    }
}

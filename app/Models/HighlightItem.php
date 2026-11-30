<?php

namespace App\Models;

use Database\Factories\HighlightItemFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HighlightItem extends Model
{
    /** @use HasFactory<HighlightItemFactory> */
    use HasFactory;

    protected $fillable = [
        'category',
        'title',
        'description',
        'url',
        'sort_order',
    ];

    /**
     * @param  Builder<HighlightItem>  $query
     * @return Builder<HighlightItem>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order');
    }
}

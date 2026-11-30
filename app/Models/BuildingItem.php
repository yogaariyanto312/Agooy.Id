<?php

namespace App\Models;

use Database\Factories\BuildingItemFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuildingItem extends Model
{
    /** @use HasFactory<BuildingItemFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'icon',
        'progress_percent',
        'state',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'progress_percent' => 'integer',
        ];
    }

    /**
     * @param  Builder<BuildingItem>  $query
     * @return Builder<BuildingItem>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order');
    }
}

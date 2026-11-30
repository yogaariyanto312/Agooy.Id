<?php

namespace App\Models;

use Database\Factories\TechStackItemFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TechStackItem extends Model
{
    /** @use HasFactory<TechStackItemFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'icon',
        'sort_order',
    ];

    /**
     * @param  Builder<TechStackItem>  $query
     * @return Builder<TechStackItem>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order');
    }
}

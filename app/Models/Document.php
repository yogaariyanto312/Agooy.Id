<?php

namespace App\Models;

use Database\Factories\DocumentFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Document extends Model
{
    /** @use HasFactory<DocumentFactory> */
    use HasFactory;

    public const CATEGORY_CV = 'cv';

    public const CATEGORY_COVER_LETTER = 'cover_letter';

    public const CATEGORY_CERTIFICATE = 'certificate';

    protected $fillable = [
        'category',
        'title',
        'description',
        'file_path',
        'issued_at',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'issued_at' => 'date',
        ];
    }

    /**
     * Admin-facing labels, in the order the public page lists the categories.
     *
     * @return array<string, string>
     */
    public static function categoryLabels(): array
    {
        return [
            self::CATEGORY_CV => 'CV',
            self::CATEGORY_COVER_LETTER => 'Cover letter',
            self::CATEGORY_CERTIFICATE => 'Certificate',
        ];
    }

    /**
     * @return HasMany<VisitorLog, $this>
     */
    public function visitorLogs(): HasMany
    {
        return $this->hasMany(VisitorLog::class);
    }

    /**
     * @param  Builder<Document>  $query
     * @return Builder<Document>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('issued_at');
    }
}

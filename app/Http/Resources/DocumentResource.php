<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class DocumentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category' => $this->category,
            'title' => $this->title,
            // Rich text: sanitised on the way out, because the editor's
            // value travels over Livewire and can be tampered with before
            // it is stored.
            'description' => Str::sanitizeHtml((string) $this->description),
            'issued_at' => $this->issued_at?->format('M Y'),
            'file_type' => strtoupper(pathinfo($this->file_path, PATHINFO_EXTENSION)),
            // Served through the app, never straight from storage, so each open
            // can be counted.
            'view_url' => route('documents.show', $this->resource, absolute: false),
        ];
    }
}

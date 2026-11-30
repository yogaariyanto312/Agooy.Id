<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class BuildingItemResource extends JsonResource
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
            'title' => $this->title,
            // Rich text: sanitised on the way out, because the editor's
            // value travels over Livewire and can be tampered with before
            // it is stored.
            'description' => Str::sanitizeHtml((string) $this->description),
            'icon' => $this->icon,
            'progress_percent' => $this->progress_percent,
            'state' => $this->state,
        ];
    }
}

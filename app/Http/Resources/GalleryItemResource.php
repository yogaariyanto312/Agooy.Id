<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GalleryItemResource extends JsonResource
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
            'image_url' => Storage::url($this->image_path),
            'title' => $this->title,
            // Rich text: sanitised on the way out, because the editor's
            // value travels over Livewire and can be tampered with before
            // it is stored.
            'caption' => $this->caption ? Str::sanitizeHtml((string) $this->caption) : null,
        ];
    }
}

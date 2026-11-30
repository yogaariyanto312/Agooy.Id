<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectResource extends JsonResource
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
            'cover_icon' => $this->cover_icon,
            'cover_image_url' => $this->cover_image_path ? Storage::url($this->cover_image_path) : null,
            'status_label' => $this->status_label,
            'is_live' => $this->is_live,
            'tags' => $this->tags,
            'demo_url' => $this->demo_url,
            'code_url' => $this->code_url,
        ];
    }
}

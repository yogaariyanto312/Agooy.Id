<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class SkillResource extends JsonResource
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
            'icon' => $this->icon,
            'title' => $this->title,
            'meta' => $this->meta,
            // Rich text, so it reaches the browser as HTML. Sanitised on the
            // way out because the editor's value travels over Livewire and can
            // be tampered with before it is stored — scripts and event handler
            // attributes are stripped, bold/italic/alignment survive.
            'description' => Str::sanitizeHtml((string) $this->description),
        ];
    }
}

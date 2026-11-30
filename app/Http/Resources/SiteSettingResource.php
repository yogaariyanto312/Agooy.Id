<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class SiteSettingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'role' => $this->role,
            'avatar_url' => $this->avatar_path
                ? Storage::url($this->avatar_path)
                : 'https://yogaariyanto.com/asset/profile/profile1.jpg',
            'hero' => [
                'eyebrow' => $this->hero_eyebrow,
                'title_line_1' => $this->hero_title_line_1,
                'title_line_2' => $this->hero_title_line_2,
                'title_highlight' => $this->hero_title_highlight,
                'lead' => $this->hero_lead,
            ],
            'stats' => [
                'years' => $this->years_count,
                'projects' => $this->projects_count,
                'tech' => $this->tech_count,
                'commitment_percent' => $this->commitment_percent,
            ],
            'profile' => [
                'quote' => $this->profile_quote,
            ],
            'about' => [
                'paragraph_1' => $this->about_paragraph_1,
                'paragraph_2' => $this->about_paragraph_2,
                'philosophy_quote' => $this->about_philosophy_quote,
                'soft_skills' => $this->about_soft_skills,
            ],
            'footer' => [
                'quote' => $this->footer_quote,
            ],
            'contact' => [
                'email' => $this->email,
                'github_url' => $this->github_url,
                'instagram_url' => $this->instagram_url,
                'linkedin_url' => $this->linkedin_url,
            ],
            'nav' => [
                'brand' => $this->nav_brand,
                'cta_label' => $this->nav_cta_label,
                'links' => [
                    ['href' => '#about', 'label' => $this->nav_link_about],
                    ['href' => '#experience', 'label' => $this->nav_link_experience],
                    ['href' => '#skills', 'label' => $this->nav_link_skills],
                    ['href' => '#projects', 'label' => $this->nav_link_projects],
                    ['href' => '#building', 'label' => $this->nav_link_building],
                    ['href' => '#contact', 'label' => $this->nav_link_contact],
                ],
            ],
        ];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'name',
        'role',
        'avatar_path',
        'hero_eyebrow',
        'hero_title_line_1',
        'hero_title_line_2',
        'hero_title_highlight',
        'hero_lead',
        'years_count',
        'projects_count',
        'tech_count',
        'commitment_percent',
        'profile_quote',
        'about_paragraph_1',
        'about_paragraph_2',
        'about_philosophy_quote',
        'about_soft_skills',
        'footer_quote',
        'email',
        'github_url',
        'instagram_url',
        'linkedin_url',
        'nav_brand',
        'nav_cta_label',
        'nav_link_about',
        'nav_link_experience',
        'nav_link_skills',
        'nav_link_projects',
        'nav_link_building',
        'nav_link_contact',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'about_soft_skills' => 'array',
            'years_count' => 'integer',
            'projects_count' => 'integer',
            'tech_count' => 'integer',
            'commitment_percent' => 'integer',
        ];
    }

    /**
     * Site settings are a singleton row (id 1). Fetch it, seeding a sane
     * default record the first time this is called on a fresh database.
     */
    public static function current(): self
    {
        return static::query()->firstOrCreate(['id' => 1], [
            'name' => 'Your Name',
            'role' => 'Your Role',
            'hero_eyebrow' => 'Available for select projects',
            'hero_title_line_1' => 'Precision-built',
            'hero_title_line_2' => 'digital',
            'hero_title_highlight' => 'experiences.',
            'hero_lead' => 'Update this from the admin panel.',
            'years_count' => 0,
            'projects_count' => 0,
            'tech_count' => 0,
            'commitment_percent' => 100,
            'profile_quote' => '',
            'about_paragraph_1' => '',
            'about_paragraph_2' => '',
            'about_philosophy_quote' => '',
            'about_soft_skills' => [],
            'footer_quote' => '',
            'nav_brand' => 'Agoy.id',
            'nav_cta_label' => "Let's talk",
            'nav_link_about' => 'About',
            'nav_link_experience' => 'Experience',
            'nav_link_skills' => 'Skills',
            'nav_link_projects' => 'Projects',
            'nav_link_building' => 'Building',
            'nav_link_contact' => 'Contact',
        ]);
    }
}

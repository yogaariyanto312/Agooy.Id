<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();

            // Identity
            $table->string('name');
            $table->string('role');
            $table->string('avatar_path')->nullable();
            $table->string('cv_path')->nullable();

            // Hero section
            $table->string('hero_eyebrow');
            $table->string('hero_title_line_1');
            $table->string('hero_title_line_2');
            $table->string('hero_title_highlight');
            $table->text('hero_lead');

            // Shared stats (drive both the hero meta row and the About stat cards)
            $table->unsignedSmallInteger('years_count');
            $table->unsignedSmallInteger('projects_count');
            $table->unsignedSmallInteger('tech_count');
            $table->unsignedTinyInteger('commitment_percent');

            // Profile card
            $table->string('profile_quote');

            // About section
            $table->text('about_paragraph_1');
            $table->text('about_paragraph_2');
            $table->text('about_philosophy_quote');
            $table->json('about_soft_skills');

            // Footer
            $table->string('footer_quote');

            // Contact / socials
            $table->string('email')->nullable();
            $table->string('github_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('linkedin_url')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};

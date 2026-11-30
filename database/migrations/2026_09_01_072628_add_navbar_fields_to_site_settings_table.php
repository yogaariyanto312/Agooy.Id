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
        Schema::table('site_settings', function (Blueprint $table) {
            // Defaults match what was hardcoded in Nav.tsx, so the existing
            // (already-seeded) row picks up sensible values automatically.
            $table->string('nav_brand')->default('Agoy.id');
            $table->string('nav_cta_label')->default("Let's talk");
            $table->string('nav_link_about')->default('About');
            $table->string('nav_link_experience')->default('Experience');
            $table->string('nav_link_skills')->default('Skills');
            $table->string('nav_link_projects')->default('Projects');
            $table->string('nav_link_building')->default('Building');
            $table->string('nav_link_contact')->default('Contact');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'nav_brand',
                'nav_cta_label',
                'nav_link_about',
                'nav_link_experience',
                'nav_link_skills',
                'nav_link_projects',
                'nav_link_building',
                'nav_link_contact',
            ]);
        });
    }
};

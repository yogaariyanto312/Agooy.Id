<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The CV used to be a single upload on the site settings singleton. It now
     * lives in `documents` alongside the cover letter and certificates, so the
     * public documents page has one source of truth.
     */
    public function up(): void
    {
        $cvPath = DB::table('site_settings')->where('id', 1)->value('cv_path');

        if (filled($cvPath)) {
            DB::table('documents')->insert([
                'category' => 'cv',
                'title' => 'Curriculum Vitae',
                'file_path' => $cvPath,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn('cv_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('cv_path')->nullable()->after('avatar_path');
        });

        $cvPath = DB::table('documents')->where('category', 'cv')->orderBy('id')->value('file_path');

        if (filled($cvPath)) {
            DB::table('site_settings')->where('id', 1)->update(['cv_path' => $cvPath]);
        }
    }
};

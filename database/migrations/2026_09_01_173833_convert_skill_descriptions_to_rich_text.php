<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Skill descriptions are edited as rich text now, so they are stored and
     * rendered as HTML. The existing rows hold plain sentences: escaped and
     * wrapped in a paragraph, they mean exactly the same thing, and characters
     * like "&" stop being at the mercy of the HTML parser.
     */
    public function up(): void
    {
        DB::table('skills')->orderBy('id')->each(function (object $skill): void {
            $description = trim((string) $skill->description);

            if (blank($description) || Str::startsWith($description, '<')) {
                return;
            }

            DB::table('skills')
                ->where('id', $skill->id)
                ->update(['description' => '<p>'.e($description).'</p>']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('skills')->orderBy('id')->each(function (object $skill): void {
            $description = (string) $skill->description;

            if (blank($description)) {
                return;
            }

            DB::table('skills')
                ->where('id', $skill->id)
                ->update(['description' => trim(html_entity_decode(strip_tags($description)))]);
        });
    }
};

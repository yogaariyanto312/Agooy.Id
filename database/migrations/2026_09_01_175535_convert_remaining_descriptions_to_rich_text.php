<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Every description in the panel is edited as rich text now, so the columns
     * hold HTML. The rows written before that hold plain sentences: escaped and
     * wrapped in a paragraph they read identically, and characters like "&"
     * stop being at the mercy of the HTML parser.
     *
     * @var array<int, string>
     */
    private const TABLES = ['experiences', 'projects', 'building_items', 'highlight_items', 'documents'];

    public function up(): void
    {
        foreach (self::TABLES as $table) {
            DB::table($table)->orderBy('id')->each(function (object $row) use ($table): void {
                $description = trim((string) ($row->description ?? ''));

                if (blank($description) || Str::startsWith($description, '<')) {
                    return;
                }

                DB::table($table)
                    ->where('id', $row->id)
                    ->update(['description' => '<p>'.e($description).'</p>']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (self::TABLES as $table) {
            DB::table($table)->orderBy('id')->each(function (object $row) use ($table): void {
                $description = (string) ($row->description ?? '');

                if (blank($description)) {
                    return;
                }

                DB::table($table)
                    ->where('id', $row->id)
                    ->update(['description' => trim(html_entity_decode(strip_tags($description)))]);
            });
        }
    }
};

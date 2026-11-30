<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Without any sender fingerprint there is no way to tell a flood of
     * messages from one abuser apart from genuine separate enquiries. The IP
     * is hashed rather than stored, the same way visitor logs handle it.
     */
    public function up(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->string('ip_hash', 64)->nullable()->after('message')->index();
            $table->string('user_agent', 512)->nullable()->after('ip_hash');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropIndex(['ip_hash']);
            $table->dropColumn(['ip_hash', 'user_agent']);
        });
    }
};

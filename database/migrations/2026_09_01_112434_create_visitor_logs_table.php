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
        Schema::create('visitor_logs', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['page_view', 'document_page_view', 'document_open']);
            $table->foreignId('document_id')->nullable()->constrained()->nullOnDelete();
            $table->string('visitor_hash', 64);
            $table->string('referrer')->nullable();
            $table->string('user_agent', 512)->nullable();
            $table->timestamps();

            $table->index(['type', 'created_at']);
            $table->index(['type', 'visitor_hash']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitor_logs');
    }
};

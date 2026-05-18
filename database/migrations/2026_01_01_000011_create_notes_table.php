<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // key is a string like 'calendar-notes-2026-04-08' or 'calendar-notes-2026-04'
            $table->string('key');
            $table->longText('content')->default('');
            $table->timestamps();

            // Each user can only have one note per key
            $table->unique(['user_id', 'key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('note_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('note_id')->constrained()->cascadeOnDelete();
            // task_key is the client-generated id (timestamp string) — preserved for frontend compat
            $table->string('task_key');
            $table->string('text');
            $table->text('description')->nullable();
            $table->boolean('completed')->default(false);
            $table->timestamps();

            $table->index('note_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('note_tasks');
    }
};

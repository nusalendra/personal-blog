<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 191)->unique();
            $table->string('name')->default('');
            $table->string('initials')->default('');
            $table->string('category')->default('');
            $table->string('role')->default('');
            $table->string('period')->default('');
            $table->text('description');
            $table->json('stack');
            $table->string('year')->default('');
            $table->string('theme')->default('');
            $table->text('challenge');
            $table->json('highlights');
            $table->boolean('is_published')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->index(['is_published', 'sort_order']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};

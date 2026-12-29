<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('talks', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 191)->unique();
            $table->string('title')->default('');
            $table->string('event')->default('');
            $table->string('format')->default('');
            $table->string('date')->default('');
            $table->string('date_time')->default('');
            $table->string('location')->default('');
            $table->json('paragraphs');
            $table->json('photos');
            $table->boolean('is_published')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->index(['is_published', 'sort_order']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('talks');
    }
};

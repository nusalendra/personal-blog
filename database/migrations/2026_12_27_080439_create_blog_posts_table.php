<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_posts', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 191)->unique();
            $table->string('title')->default('');
            $table->text('excerpt');
            $table->string('category')->default('');
            $table->string('date')->default('');
            $table->string('read_time')->default('');
            $table->boolean('is_example')->default(false);
            $table->json('cover')->nullable();
            $table->json('paragraphs');
            $table->json('sections');
            $table->json('photos');
            $table->text('source_url')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_published')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->index(['is_published', 'sort_order']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_posts');
    }
};

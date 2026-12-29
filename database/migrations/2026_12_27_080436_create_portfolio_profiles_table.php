<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolio_profiles', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->default('');
            $table->string('full_name')->default('');
            $table->string('role')->default('');
            $table->string('focus')->default('');
            $table->string('availability')->default('');
            $table->string('short_availability')->default('');
            $table->string('enthusiasm')->default('');
            $table->text('contact_url');
            $table->string('contact_label')->default('');
            $table->text('introduction');
            $table->json('skills');
            $table->json('about');
            $table->json('education');
            $table->string('site_name')->default('');
            $table->string('footer_text')->default('');
            $table->text('resume_url');
            $table->text('portrait');
            $table->json('banners');
            $table->json('social_links');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolio_profiles');
    }
};

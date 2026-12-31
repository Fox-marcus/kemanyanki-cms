<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seo_metadata', function (Blueprint $table) {
            $table->id();
            $table->morphs('seoable');
            $table->string('language_code', 5)->default('en');
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('canonical_url')->nullable();
            $table->string('og_title')->nullable();
            $table->text('og_description')->nullable();
            $table->string('og_image')->nullable();
            $table->string('twitter_card', 30)->nullable();
            $table->string('robots', 100)->nullable();
            $table->json('structured_data')->nullable();
            $table->timestamps();
            $table->unique(['seoable_type', 'seoable_id', 'language_code'], 'seo_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_metadata');
    }
};

<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('hse_content_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hse_content_id')->constrained('hse_contents')->cascadeOnDelete();
            $table->string('language_code', 5);
            $table->string('title');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->longText('content')->nullable();
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->timestamps();
            $table->unique(['hse_content_id', 'language_code']);
            $table->unique(['language_code', 'slug']);
        });
    }
    public function down(): void { Schema::dropIfExists('hse_content_translations'); }
};

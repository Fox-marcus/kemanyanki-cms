<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('quality_assurance_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quality_assurance_id')->constrained('quality_assurances')->cascadeOnDelete();
            $table->string('language_code', 5);
            $table->string('title');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->longText('content')->nullable();
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->timestamps();
            $table->unique(['quality_assurance_id', 'language_code'], 'qat_qa_lang_unique');
            $table->unique(['language_code', 'slug'], 'qat_lang_slug_unique');
        });
    }
    public function down(): void { Schema::dropIfExists('quality_assurance_translations'); }
};

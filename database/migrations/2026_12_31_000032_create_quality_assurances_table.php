<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('quality_assurances', function (Blueprint $table) {
            $table->id();
            $table->string('section_type', 50);
            $table->foreignId('featured_image_id')->nullable()->constrained('media')->nullOnDelete();
            $table->integer('display_order')->default(0);
            $table->string('workflow_status', 30)->default('draft');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['workflow_status', 'published_at']);
            $table->index('section_type');
            $table->index('display_order');
        });
    }
    public function down(): void { Schema::dropIfExists('quality_assurances'); }
};

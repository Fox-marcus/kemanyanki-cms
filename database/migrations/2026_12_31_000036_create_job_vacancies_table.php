<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('job_vacancies', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code', 50)->unique();
            $table->string('department', 100)->nullable();
            $table->string('location', 150)->nullable();
            $table->string('employment_type', 50)->default('full_time'); // full_time, part_time, contract, internship
            $table->date('application_deadline')->nullable();
            $table->integer('display_order')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->string('workflow_status', 30)->default('draft');
            $table->boolean('is_published')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['workflow_status', 'published_at']);
            $table->index(['is_published', 'application_deadline']);
            $table->index('display_order');
        });
    }
    public function down(): void { Schema::dropIfExists('job_vacancies'); }
};

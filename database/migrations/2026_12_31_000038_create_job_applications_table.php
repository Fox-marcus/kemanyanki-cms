<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_vacancy_id')->nullable()->constrained('job_vacancies')->nullOnDelete();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone', 30)->nullable();
            $table->string('address')->nullable();
            $table->text('cover_letter')->nullable();
            // Private CV storage (not a media_id — stored outside public disk)
            $table->string('cv_path');
            $table->string('cv_original_name');
            $table->string('cv_mime_type', 100)->nullable();
            $table->unsignedBigInteger('cv_size')->default(0);
            // Application tracking
            $table->string('status', 30)->default('submitted'); // submitted, under_review, shortlisted, interview, selected, rejected
            $table->timestamp('status_updated_at')->nullable();
            $table->foreignId('status_updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('reference_number', 50)->unique();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index('status');
            $table->index('email');
            $table->index(['job_vacancy_id', 'status']);
        });
    }
    public function down(): void { Schema::dropIfExists('job_applications'); }
};

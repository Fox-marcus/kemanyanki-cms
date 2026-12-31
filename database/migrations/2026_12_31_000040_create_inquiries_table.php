<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('company_name')->nullable();
            $table->string('email');
            $table->string('phone', 30)->nullable();
            $table->string('category', 100)->nullable(); // construction, manpower, general_supply, civil_engineering, mining_support, partnership, other
            $table->string('subject');
            $table->longText('message');
            $table->string('status', 30)->default('new'); // new, in_progress, responded, closed
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('responded_at')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index('status');
            $table->index('category');
            $table->index('email');
            $table->index(['status', 'assigned_to']);
        });
    }
    public function down(): void { Schema::dropIfExists('inquiries'); }
};

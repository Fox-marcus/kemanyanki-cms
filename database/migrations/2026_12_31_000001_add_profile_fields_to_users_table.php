<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 30)->nullable()->after('email');
            $table->string('avatar')->nullable()->after('phone');
            $table->string('department')->nullable()->after('avatar');
            $table->string('position')->nullable()->after('department');
            $table->text('bio')->nullable()->after('position');
            $table->string('status', 20)->default('active')->after('bio');
            $table->text('two_factor_secret')->nullable()->after('status');
            $table->text('two_factor_recovery_codes')->nullable()->after('two_factor_secret');
            $table->timestamp('two_factor_confirmed_at')->nullable()->after('two_factor_recovery_codes');
            $table->timestamp('last_login_at')->nullable()->after('two_factor_confirmed_at');
            $table->string('last_login_ip', 45)->nullable()->after('last_login_at');
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn([
                'phone','avatar','department','position','bio','status',
                'two_factor_secret','two_factor_recovery_codes','two_factor_confirmed_at',
                'last_login_at','last_login_ip',
            ]);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Adds AgriNova-specific columns to the existing Laravel users table.
     * Run AFTER the default Laravel users migration.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->constrained()->nullOnDelete()->after('id');
            $table->string('avatar')->nullable()->after('email');
            $table->string('two_factor_secret')->nullable()->after('avatar');
            $table->text('two_factor_recovery_codes')->nullable()->after('two_factor_secret');
            $table->timestamp('two_factor_confirmed_at')->nullable()->after('two_factor_recovery_codes');
            $table->boolean('is_active')->default(true)->after('two_factor_confirmed_at');
            $table->timestamp('last_login_at')->nullable()->after('is_active');
            $table->string('last_login_ip')->nullable()->after('last_login_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn([
                'role_id', 'avatar', 'two_factor_secret',
                'two_factor_recovery_codes', 'two_factor_confirmed_at',
                'is_active', 'last_login_at', 'last_login_ip',
            ]);
        });
    }
};

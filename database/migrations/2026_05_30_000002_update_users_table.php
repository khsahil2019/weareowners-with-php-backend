<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('tenant_id')->nullable()->after('id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('branch_id')->nullable()->after('tenant_id')->constrained('branches')->onDelete('cascade');
            $table->string('role')->default('customer')->after('email'); // super_admin, owner, manager, cashier, waiter, chef, kitchen_staff, delivery_staff, customer
            $table->string('phone')->nullable()->after('role');
            $table->string('status')->default('active')->after('phone'); // active, inactive
            $table->text('two_factor_secret')->nullable()->after('status');
            $table->text('two_factor_recovery_codes')->nullable()->after('two_factor_secret');
            $table->timestamp('two_factor_confirmed_at')->nullable()->after('two_factor_recovery_codes');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['branch_id']);
            $table->dropColumn([
                'tenant_id',
                'branch_id',
                'role',
                'phone',
                'status',
                'two_factor_secret',
                'two_factor_recovery_codes',
                'two_factor_confirmed_at'
            ]);
        });
    }
};

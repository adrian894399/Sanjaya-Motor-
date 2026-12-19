<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop dependent tables first to satisfy foreign key constraints
        Schema::dropIfExists('leasing_rule_logs');
        Schema::dropIfExists('leasing_rules');
        Schema::dropIfExists('leasing_tenors');
        Schema::dropIfExists('reference_prices');
        Schema::dropIfExists('price_deduction_rules');
        Schema::dropIfExists('rule_audit_logs');

        // Simplify users.role back to owner & admin only (MySQL)
        if (DB::getDriverName() === 'mysql' && Schema::hasTable('users')) {
            DB::table('users')
                ->whereNotIn('role', ['owner', 'admin'])
                ->update(['role' => 'admin']);

            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('owner', 'admin') NOT NULL DEFAULT 'admin'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql' && Schema::hasTable('users')) {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('owner', 'admin', 'finance', 'marketing') NOT NULL DEFAULT 'admin'");
        }
    }
};

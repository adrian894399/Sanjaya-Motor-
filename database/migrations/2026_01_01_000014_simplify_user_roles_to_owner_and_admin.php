<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('owner', 'marketing', 'finance', 'admin') NOT NULL DEFAULT 'admin'");
            DB::table('users')->whereIn('role', ['marketing', 'finance'])->update(['role' => 'admin']);
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('owner', 'admin') NOT NULL DEFAULT 'admin'");
        } else {
            DB::table('users')->whereIn('role', ['marketing', 'finance'])->update(['role' => 'admin']);
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('owner', 'marketing', 'finance', 'admin') NOT NULL DEFAULT 'marketing'");
            DB::table('users')->where('role', 'admin')->update(['role' => 'marketing']);
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('owner', 'marketing', 'finance') NOT NULL DEFAULT 'marketing'");
        }
    }
};

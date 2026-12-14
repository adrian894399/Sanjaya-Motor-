<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('factory_invoice_number', 80)->nullable()->after('bank_account_info');
            $table->string('bpkb_number', 80)->nullable()->after('factory_invoice_number');
            $table->string('bpkb_name', 120)->nullable()->after('bpkb_number');
            $table->string('stnk_date', 60)->nullable()->after('bpkb_name');
            $table->string('notes', 255)->nullable()->after('stnk_date');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn([
                'factory_invoice_number',
                'bpkb_number',
                'bpkb_name',
                'stnk_date',
                'notes',
            ]);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('whatsapp_admins', function (Blueprint $table): void {
            $table->boolean('handles_marketing')->default(true)->after('phone');
            $table->boolean('handles_trade_in')->default(false)->after('handles_marketing');
        });

        // Default existing contacts: all in Marketing & Sales; only Mike in Jual Beli & Tukar Tambah
        DB::table('whatsapp_admins')->update([
            'handles_marketing' => true,
            'handles_trade_in' => false,
        ]);

        DB::table('whatsapp_admins')
            ->whereRaw('LOWER(name) = ?', ['mike'])
            ->update(['handles_trade_in' => true]);
    }

    public function down(): void
    {
        Schema::table('whatsapp_admins', function (Blueprint $table): void {
            $table->dropColumn(['handles_marketing', 'handles_trade_in']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leasing_rule_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('leasing_rule_id')->nullable()->constrained('leasing_rules')->nullOnDelete();
            $table->string('nama_leasing_snapshot');
            $table->string('aksi', 40);
            $table->text('keterangan_perubahan');
            $table->json('data_lama')->nullable();
            $table->json('data_baru')->nullable();
            $table->timestamps();

            $table->index(['leasing_rule_id', 'created_at']);
            $table->index(['aksi', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leasing_rule_logs');
    }
};

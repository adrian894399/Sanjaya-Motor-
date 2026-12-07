<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leasing_rules', function (Blueprint $table): void {
            $table->id();
            $table->string('nama_leasing');
            $table->string('badge_promo')->nullable();
            $table->string('estimasi_acc')->default('1 - 2 Hari Kerja');
            $table->text('deskripsi')->nullable();
            $table->decimal('min_dp_persen', 5, 2)->default(15.00);
            $table->decimal('asuransi_persen', 5, 2)->default(2.50);
            $table->decimal('provisi_persen', 5, 2)->default(1.00);
            $table->unsignedBigInteger('biaya_admin')->default(750000);
            $table->boolean('biaya_masuk_tdp')->default(true);
            $table->unsignedTinyInteger('maks_usia_motor')->default(10);
            $table->json('skema_tenor');
            $table->json('kelebihan_utama');
            $table->json('dokumen_syarat');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leasing_rules');
    }
};

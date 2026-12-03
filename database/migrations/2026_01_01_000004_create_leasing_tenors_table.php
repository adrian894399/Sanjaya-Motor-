<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leasing_tenors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('leasing_id')->constrained('leasings')->cascadeOnDelete();
            $table->unsignedSmallInteger('tenor_months');
            $table->decimal('flat_interest_monthly', 6, 4);
            $table->unsignedBigInteger('admin_fee')->default(0);
            $table->unsignedBigInteger('insurance_fee')->default(0);
            $table->timestamps();

            $table->unique(['leasing_id', 'tenor_months']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leasing_tenors');
    }
};

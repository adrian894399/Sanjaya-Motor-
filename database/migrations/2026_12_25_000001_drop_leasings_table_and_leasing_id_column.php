<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('transactions') && Schema::hasColumn('transactions', 'leasing_id')) {
            Schema::table('transactions', function (Blueprint $table): void {
                $table->dropConstrainedForeignId('leasing_id');
            });
        }

        Schema::dropIfExists('leasings');
    }

    public function down(): void
    {
        if (! Schema::hasTable('leasings')) {
            Schema::create('leasings', function (Blueprint $table): void {
                $table->id();
                $table->string('name', 100);
                $table->string('code', 20)->unique();
                $table->string('logo_path')->nullable();
                $table->unsignedBigInteger('min_dp')->default(1000000);
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('transactions') && ! Schema::hasColumn('transactions', 'leasing_id')) {
            Schema::table('transactions', function (Blueprint $table): void {
                $table->foreignId('leasing_id')->nullable()->after('payment_method')->constrained('leasings')->nullOnDelete();
            });
        }
    }
};

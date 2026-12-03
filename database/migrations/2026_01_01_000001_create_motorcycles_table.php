<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('motorcycles', function (Blueprint $table) {
            $table->id();
            $table->string('brand', 60);
            $table->string('model', 120);
            $table->string('style', 50);
            $table->unsignedSmallInteger('year');
            $table->string('color', 60);
            $table->unsignedInteger('mileage')->default(0);
            $table->unsignedSmallInteger('engine_cc');
            $table->string('plate_number', 25)->nullable();
            $table->string('frame_number', 60)->nullable();
            $table->string('engine_number', 60)->nullable();
            $table->string('tax_status', 80);
            $table->unsignedBigInteger('price');
            $table->string('highlight_badge', 50)->nullable();
            $table->enum('status', ['ready', 'sold'])->default('ready');
            $table->text('description')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['status', 'brand']);
            $table->index(['style', 'year']);
            $table->index('price');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('motorcycles');
    }
};

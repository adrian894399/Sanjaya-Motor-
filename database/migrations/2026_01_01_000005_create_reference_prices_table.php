<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reference_prices', function (Blueprint $table) {
            $table->id();
            $table->string('brand', 60);
            $table->string('category', 50);
            $table->string('model_variant', 120);
            $table->unsignedSmallInteger('year');
            $table->unsignedBigInteger('min_price');
            $table->unsignedBigInteger('max_price');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['brand', 'category', 'year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reference_prices');
    }
};

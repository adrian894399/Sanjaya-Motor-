<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspection_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('motorcycle_id')->constrained('motorcycles')->cascadeOnDelete();
            $table->string('customer_name', 120);
            $table->string('customer_wa', 25);
            $table->date('visit_date');
            $table->string('visit_slot', 30);
            $table->text('notes')->nullable();
            $table->string('status', 30)->default('pending');
            $table->timestamps();

            $table->index(['visit_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspection_bookings');
    }
};

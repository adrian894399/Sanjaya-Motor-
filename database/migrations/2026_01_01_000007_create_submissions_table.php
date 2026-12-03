<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code', 32)->unique();
            $table->enum('type', ['sell', 'consignment', 'trade_in', 'credit']);
            $table->string('customer_name', 120);
            $table->string('customer_wa', 25);
            $table->string('customer_city', 80)->nullable();
            $table->foreignId('target_motorcycle_id')->nullable()->constrained('motorcycles')->nullOnDelete();
            $table->json('payload_json');
            $table->unsignedBigInteger('estimated_value')->nullable();
            $table->string('status', 40)->default('pending');
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['type', 'status']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};

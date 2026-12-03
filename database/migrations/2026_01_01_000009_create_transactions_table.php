<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number', 50)->unique();
            $table->enum('type', ['sale', 'purchase']);
            $table->foreignId('motorcycle_id')->nullable()->constrained('motorcycles')->nullOnDelete();
            $table->foreignId('submission_id')->nullable()->constrained('submissions')->nullOnDelete();
            $table->string('party_name', 120);
            $table->string('party_nik', 16);
            $table->string('party_wa', 25);
            $table->text('party_address');
            $table->string('payment_method', 40);
            $table->foreignId('leasing_id')->nullable()->constrained('leasings')->nullOnDelete();
            $table->unsignedBigInteger('dp_amount')->nullable();
            $table->unsignedSmallInteger('tenor_months')->nullable();
            $table->unsignedBigInteger('final_price');
            $table->string('bank_account_info')->nullable();
            $table->json('document_checklist_json')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('transaction_date');
            $table->timestamps();

            $table->index(['type', 'transaction_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};

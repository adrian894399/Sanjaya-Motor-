<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('whatsapp_admins', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('division', 80);
            $table->string('phone', 25);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('total_clicks')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('whatsapp_admins');
    }
};

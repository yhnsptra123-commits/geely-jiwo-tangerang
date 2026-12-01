<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('company_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('company_name')->default('Geely Jiwo Tangerang');
            $table->string('tagline')->nullable();
            $table->text('description')->nullable();
            $table->string('sales_name')->default('Yohan');
            $table->string('sales_title')->default('Senior Sales Executive');
            $table->text('sales_message')->nullable();
            $table->string('whatsapp')->nullable();
            $table->text('address')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_profiles');
    }
};
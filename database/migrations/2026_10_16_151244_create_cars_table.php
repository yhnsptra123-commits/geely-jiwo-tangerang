<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('name');          // Field 1: Nama Mobil
            $table->string('model_type');    // Field 2: Tipe/Kategori (SUV, EV, dll)
            $table->decimal('price', 15, 2); // Field 3: Harga
            $table->integer('battery_range');// Field 4: Kapasitas Jarak Baterai/Mesin
            $table->string('transmission');  // Field 5: Transmisi
            $table->text('description');     // Field 6: Deskripsi Singkat
            $table->string('image');         // Field 7: Path/URL Gambar
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};

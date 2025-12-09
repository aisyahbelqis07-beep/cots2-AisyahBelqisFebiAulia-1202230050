<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Struktur anonim kelas untuk migrasi
return new class extends Migration
{
    /**
     * Run the migrations.
     * Membuat tabel 'products'.
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // 1. name: string, wajib, unik, min 3 karakter
            $table->string('name')->unique();
            // 2. price: decimal/unsignedInteger, wajib, >= 0
            $table->unsignedDecimal('price', 8, 2); // Menggunakan decimal dengan 2 angka di belakang koma
            // 3. stock: integer, wajib, >= 0
            $table->unsignedInteger('stock');
            // 4. description: text, opsional
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     * Menghapus tabel 'products'.
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
};
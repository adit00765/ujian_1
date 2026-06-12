<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('alat_outdoors', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel kategori_alats (Foreign Key)
            $table->foreignId('kategori_id')->constrained('kategori_alats')->onDelete('cascade');
            $table->string('nama_alat');
            $table->integer('stok')->default(0);
            $table->decimal('harga_sewa', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('alat_outdoors');
    }
};
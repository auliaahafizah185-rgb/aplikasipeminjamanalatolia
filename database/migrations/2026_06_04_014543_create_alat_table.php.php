<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alat', function (Blueprint $table) {

            $table->id();

            $table->foreignId('kategori_id')
                  ->constrained('kategori')
                  ->cascadeOnDelete();

            $table->string('kode_alat')->unique();

            $table->string('nama_alat');

            $table->integer('stok')->default(0);

            $table->enum('kondisi', [
                'Baik',
                'Rusak'
            ])->default('Baik');

            $table->enum('status', [
                'Tersedia',
                'Dipinjam'
            ])->default('Tersedia');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alat');
    }
};
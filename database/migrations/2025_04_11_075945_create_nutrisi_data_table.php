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
        Schema::create('nutrisi_data', function (Blueprint $table) {
            $table->id();
            $table->integer('usia');
            $table->float('berat_badan');
            $table->float('tinggi_badan');
            $table->enum('jenis_kelamin', ['perempuan', 'laki-laki']);
            $table->enum('tujuan_diet', ['pertahankan', 'turun', 'naik'])->default('pertahankan');
            $table->enum('tingkat_aktivitas', ['jarang', 'sedikit', 'aktif', 'sangat_aktif'])->default('sedikit');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nutrisi_data');
    }
};
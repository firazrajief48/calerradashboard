<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('progress_bmis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('usia');
            $table->decimal('berat_badan', 5, 2);
            $table->decimal('tinggi_badan', 5, 2);
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->string('tujuan_diet');
            $table->string('tingkat_aktivitas');
            $table->decimal('bmi', 5, 2);
            $table->string('kategori');
            $table->timestamps(); // Ini akan otomatis mencatat waktu input
            
            // Index untuk optimasi query
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('progress_bmis');
    }
};
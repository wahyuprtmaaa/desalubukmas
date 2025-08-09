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
        Schema::create('penduduk_pindah', function (Blueprint $table) {
            $table->id('id_pindah');
            $table->unsignedBigInteger('id_penduduk');
            $table->date('tanggal_pindah');
            $table->text('alasan_pindah');
            $table->timestamps();

            $table->foreign('id_penduduk')->references('id_penduduk')->on('penduduks')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penduduk_pindah');
    }
};

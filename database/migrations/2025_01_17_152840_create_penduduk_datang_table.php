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
        Schema::create('penduduk_datang', function (Blueprint $table) {
            $table->id('id_datang');
            $table->string('nama_pendatang');
            $table->string('nik')->unique();
            $table->enum('kelamin', ['Laki-laki', 'Perempuan']);
            $table->date('tanggal');
            $table->string('pelapor');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penduduk_datang');
    }
};

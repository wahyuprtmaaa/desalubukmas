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
        Schema::create('kelahiran', function (Blueprint $table) {
            $table->id('id_lahir');
            $table->string('nama_anak');
            $table->date('tanggal_lahir');
            $table->enum('kelamin', ['Laki-laki', 'Perempuan']);
            $table->unsignedBigInteger('id_kk');
            $table->timestamps();

            $table->foreign('id_kk')->references('id_kk')->on('kartu_keluargas')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelahiran');
    }
};

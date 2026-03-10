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
        Schema::create('aktecerais', function (Blueprint $table) {

    $table->id();

    $table->string('nomor_akta')->nullable();
    $table->date('tanggal_pencatatan')->nullable();

    $table->string('nama_suami');
    $table->string('nama_istri');

    $table->date('tanggal_pernikahan')->nullable();
    $table->date('tanggal_perceraian');

    $table->string('nomor_putusan_pengadilan')->nullable();

    $table->string('desa')->nullable();
    $table->string('kecamatan')->nullable();
    $table->string('kabupaten')->nullable();
    $table->string('provinsi')->nullable();

    $table->timestamps();  });
    }

    public function down(): void
    {
        Schema::dropIfExists('aktecerais');
    }
};

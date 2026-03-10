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
      Schema::create('aktenikahs', function (Blueprint $table) {

    $table->id();

    $table->string('nomor_akta')->nullable();
    $table->date('tanggal_pencatatan')->nullable();

    $table->string('nik_suami');
    $table->string('nama_suami');
    $table->date('tanggal_lahir_suami')->nullable();
    $table->string('pekerjaan_suami')->nullable();

    $table->string('nik_istri');
    $table->string('nama_istri');
    $table->date('tanggal_lahir_istri')->nullable();
    $table->string('pekerjaan_istri')->nullable();

    $table->date('tanggal_pernikahan');
    $table->string('tempat_pernikahan')->nullable();

    $table->string('desa')->nullable();
    $table->string('kecamatan')->nullable();
    $table->string('kabupaten')->nullable();
    $table->string('provinsi')->nullable();

    // INDEXES FOR PERFORMANCE
    $table->index('nomor_akta');
    $table->index('nik_suami');
    $table->index('nik_istri');
    $table->index('tanggal_pernikahan');
    $table->index('updated_at');

    $table->timestamps(); });

    }
    public function down(): void
    {
        Schema::dropIfExists('aktenikahs');
    }
};

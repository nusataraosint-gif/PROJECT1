<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aktekematians', function (Blueprint $table) {

            $table->id();

            // DATA AKTA
            $table->string('nomor_akta')->nullable();
            $table->date('tanggal_pencatatan')->nullable();

            // DATA JENAZAH
            $table->string('nik');
            $table->string('nama_lengkap');
            $table->enum('jenis_kelamin',['Laki-laki','Perempuan']);
            $table->date('tanggal_lahir')->nullable();

            // DATA KEMATIAN
            $table->date('tanggal_kematian');
            $table->string('tempat_kematian')->nullable();
            $table->string('sebab_kematian')->nullable();

            // DATA PELAPOR
            $table->string('nama_pelapor')->nullable();
            $table->string('hubungan_pelapor')->nullable();
            $table->text('alamat_pelapor')->nullable();

            // ADMINISTRASI
            $table->string('desa')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('kabupaten')->nullable();
            $table->string('provinsi')->nullable();
            $table->string('kode_pos')->nullable();

            // INDEXES FOR PERFORMANCE
            $table->index('nomor_akta');
            $table->index('nik');
            $table->index('tanggal_kematian');
            $table->index('updated_at');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aktekematians');
    }
};
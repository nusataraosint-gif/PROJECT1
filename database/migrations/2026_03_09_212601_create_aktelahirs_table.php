<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aktelahirs', function (Blueprint $table) {

            $table->id();

            // DATA AKTA
            $table->string('nomor_akta')->nullable();
            $table->date('tanggal_pencatatan')->nullable();

            // DATA BAYI
            $table->string('nama_lengkap');
            $table->enum('jenis_kelamin',['Laki-laki','Perempuan']);
            $table->integer('anak_ke')->nullable();

            // DATA KELAHIRAN
            $table->enum('tempat_dilahirkan',[
                'Rumah',
                'Rumah Sakit',
                'Puskesmas',
                'Bidan',
                'Lainnya'
            ])->nullable();

            $table->date('tanggal_lahir');
            $table->integer('kelahiran_ke')->nullable();

            // DATA IBU
            $table->string('nik_ibu',16)->nullable();
            $table->string('nama_ibu');
            $table->date('tanggal_lahir_ibu')->nullable();
            $table->string('pekerjaan_ibu')->nullable();
            $table->text('alamat_ibu')->nullable();

            // DATA AYAH
            $table->string('nik_ayah',16)->nullable();
            $table->string('nama_ayah');
            $table->date('tanggal_lahir_ayah')->nullable();
            $table->string('pekerjaan_ayah')->nullable();
            $table->text('alamat_ayah')->nullable();

            // ADMINISTRASI
            $table->string('desa')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('kabupaten')->nullable();
            $table->string('provinsi')->nullable();
            $table->string('kode_pos',10)->nullable();

            // INDEXES FOR PERFORMANCE
            $table->index('nomor_akta');
            $table->index('tanggal_lahir');
            $table->index('nik_ibu');
            $table->index('nik_ayah');
            $table->index('updated_at');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aktelahirs');
    }
};
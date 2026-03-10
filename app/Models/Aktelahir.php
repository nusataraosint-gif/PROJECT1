<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aktelahir extends Model
{
    protected $table = 'aktelahirs';

    protected $fillable = [
        'nomor_akta',
        'tanggal_pencatatan',
        'nama_lengkap',
        'jenis_kelamin',
        'anak_ke',
        'tempat_dilahirkan',
        'tanggal_lahir',
        'kelahiran_ke',
        'nik_ibu',
        'nama_ibu',
        'tanggal_lahir_ibu',
        'pekerjaan_ibu',
        'alamat_ibu',
        'nik_ayah',
        'nama_ayah',
        'tanggal_lahir_ayah',
        'pekerjaan_ayah',
        'alamat_ayah',
        'desa',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'kode_pos'
    ];

    protected $casts = [
        'tanggal_pencatatan' => 'date',
        'tanggal_lahir' => 'date',
        'tanggal_lahir_ibu' => 'date',
        'tanggal_lahir_ayah' => 'date',
        'anak_ke' => 'integer',
    ];
}
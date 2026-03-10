<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aktekematian extends Model
{
    protected $table = 'aktekematians';

    protected $fillable = [
        'nomor_akta',
        'tanggal_pencatatan',
        'nik',
        'nama_lengkap',
        'jenis_kelamin',
        'tanggal_lahir',
        'tanggal_kematian',
        'tempat_kematian',
        'sebab_kematian',
        'nama_pelapor',
        'hubungan_pelapor',
        'alamat_pelapor',
        'desa',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'kode_pos'
    ];

    protected $casts = [
        'tanggal_pencatatan' => 'date',
        'tanggal_lahir' => 'date',
        'tanggal_kematian' => 'date',
    ];
}
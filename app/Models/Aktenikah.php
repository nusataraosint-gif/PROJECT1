<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aktenikah extends Model
{
    protected $table = 'aktenikahs';

    protected $fillable = [
        'nomor_akta',
        'tanggal_pencatatan',
        'nik_suami',
        'nama_suami',
        'tanggal_lahir_suami',
        'pekerjaan_suami',
        'nik_istri',
        'nama_istri',
        'tanggal_lahir_istri',
        'pekerjaan_istri',
        'tanggal_pernikahan',
        'tempat_pernikahan',
        'desa',
        'kecamatan',
        'kabupaten',
        'provinsi'
    ];

    protected $casts = [
        'tanggal_pencatatan' => 'date',
        'tanggal_lahir_suami' => 'date',
        'tanggal_lahir_istri' => 'date',
        'tanggal_pernikahan' => 'date',
    ];
}
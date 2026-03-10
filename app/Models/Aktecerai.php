<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aktecerai extends Model
{
    protected $table = 'aktecerais';

    protected $fillable = [
        'nomor_akta',
        'tanggal_pencatatan',
        'nama_suami',
        'nama_istri',
        'tanggal_pernikahan',
        'tanggal_perceraian',
        'nomor_putusan_pengadilan',
        'desa',
        'kecamatan',
        'kabupaten',
        'provinsi'
    ];

    protected $casts = [
        'tanggal_pencatatan' => 'date',
        'tanggal_pernikahan' => 'date',
        'tanggal_perceraian' => 'date',
    ];
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KartuKeluarga extends Model
{
    use HasFactory;

    protected $table = 'kartu_keluarga';

    protected $fillable = [
        'foto',
        'nomor_kk',
        'nama_kepala_keluarga',
        'alamat',
        'rt_rw',
        'kode_pos',
        'desa_kelurahan',
        'kecamatan',
        'kota_kabupaten',
        'provinsi',
    ];

    protected $casts = [
        'kode_pos' => 'integer',
    ];
}
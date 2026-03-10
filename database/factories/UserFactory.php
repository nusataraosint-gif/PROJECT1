<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\KartuKeluarga;

class KartuKeluargaFactory extends Factory
{
    protected $model = KartuKeluarga::class;

    public function definition(): array
    {
        return [
            'foto' => null,
            'nomor_kk' => $this->faker->numerify('################'),
            'nama_kepala_keluarga' => $this->faker->name(),
            'alamat' => 'Jl. '.$this->faker->streetName(),
            'rt_rw' => $this->faker->numerify('00#/00#'),
            'kode_pos' => $this->faker->postcode(),
            'desa_kelurahan' => $this->faker->citySuffix(),
            'kecamatan' => $this->faker->city(),
            'kota_kabupaten' => $this->faker->city(),
            'provinsi' => $this->faker->state(),
        ];
    }
}
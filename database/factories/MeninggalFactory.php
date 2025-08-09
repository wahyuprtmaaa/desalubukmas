<?php

namespace Database\Factories;

use App\Models\Meninggal;
use App\Models\Penduduk;
use Illuminate\Database\Eloquent\Factories\Factory;

class MeninggalFactory extends Factory
{
    protected $model = Meninggal::class;

    public function definition()
    {
        return [
            'id_penduduk' => Penduduk::inRandomOrder()->first()->id_penduduk,
            'tanggal_meninggal' => $this->faker->date(),
            'sebab' => $this->faker->sentence(),
        ];
    }
}

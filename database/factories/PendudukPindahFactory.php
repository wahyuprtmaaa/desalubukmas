<?php

namespace Database\Factories;

use App\Models\PendudukPindah;
use App\Models\Penduduk;
use Illuminate\Database\Eloquent\Factories\Factory;
use Faker\Provider\id_ID\Person;
use Faker\Provider\id_ID\Address;

class PendudukPindahFactory extends Factory
{
    protected $model = PendudukPindah::class;

    public function definition()
    {
        $faker = $this->faker;
        $faker->addProvider(new Person($faker));
        $faker->addProvider(new Address($faker));

        return [
            'id_penduduk' => Penduduk::factory(),
            'tanggal_pindah' => $faker->date(),
            'alasan_pindah' => $faker->sentence(),
        ];
    }
}

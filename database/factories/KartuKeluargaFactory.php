<?php

namespace Database\Factories;

use App\Models\KartuKeluarga;
use Illuminate\Database\Eloquent\Factories\Factory;
use Faker\Provider\id_ID\Person;
use Faker\Provider\id_ID\Address;

class KartuKeluargaFactory extends Factory
{
    protected $model = KartuKeluarga::class;

    public function definition()
    {
        $faker = $this->faker;
        $faker->addProvider(new Person($faker));
        $faker->addProvider(new Address($faker));

        return [
            'no_kk' => $faker->unique()->numerify('##############'),
            'kepala_keluarga' => $faker->name(),
            'desa' => $faker->streetName(),
            'kadus' => $faker->randomElement(['1', '2', '3']),
            'kecamatan' => $faker->city(),
            'kabupaten' => $faker->city(),
            'provinsi' => $faker->state(),
        ];
    }
}

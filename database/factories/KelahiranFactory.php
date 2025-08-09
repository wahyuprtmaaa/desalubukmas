<?php

namespace Database\Factories;

use App\Models\Kelahiran;
use App\Models\KartuKeluarga;
use Illuminate\Database\Eloquent\Factories\Factory;
use Faker\Provider\id_ID\Person;
use Faker\Provider\id_ID\Address;

class KelahiranFactory extends Factory
{
    protected $model = Kelahiran::class;

    public function definition()
    {
        $faker = $this->faker;
        $faker->addProvider(new Person($faker));
        $faker->addProvider(new Address($faker));

        return [
            'nama_anak' => $faker->name(),
            'tanggal_lahir' => $faker->date(),
            'kelamin' => $faker->randomElement(['Laki-laki', 'Perempuan']),
            'id_kk' => KartuKeluarga::factory(),
        ];
    }
}

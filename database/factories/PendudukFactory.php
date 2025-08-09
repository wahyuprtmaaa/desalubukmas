<?php

namespace Database\Factories;

use App\Models\Penduduk;
use Illuminate\Database\Eloquent\Factories\Factory;
use Faker\Provider\id_ID\Person;
use Faker\Provider\id_ID\Address;

class PendudukFactory extends Factory
{
    protected $model = Penduduk::class;

    public function definition()
    {
        $faker = $this->faker;
        $faker->addProvider(new Person($faker));
        $faker->addProvider(new Address($faker));

        return [
            'nik' => $faker->unique()->numerify('#############'),
            'nama' => $faker->name(),
            'tempat_lahir' => $faker->city(),
            'tanggal_lahir' => $faker->date('Y-m-d', '-18 years'),
            'kelamin' => $faker->randomElement(['Laki-laki', 'Perempuan']),
            'desa' => 'Lubuk Mas',
            'kadus' => $faker->randomElement(['1', '2', '3']),
            'agama' => $faker->randomElement(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu']),
            'status_perkawinan' => $faker->randomElement(['Belum Menikah', 'Menikah', 'Cerai Hidup', 'Cerai Mati']),
            'pekerjaan' => $faker->jobTitle(),
        ];
    }
}

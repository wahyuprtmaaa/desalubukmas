<?php

namespace Database\Factories;

use App\Models\PendudukDatang;
use Illuminate\Database\Eloquent\Factories\Factory;
use Faker\Provider\id_ID\Person;
use Faker\Provider\id_ID\Address;

class PendudukDatangFactory extends Factory
{
    protected $model = PendudukDatang::class;

    public function definition()
    {
        $faker = $this->faker;
        $faker->addProvider(new Person($faker));
        $faker->addProvider(new Address($faker));

        return [
            'nama_pendatang' => $faker->name(),
            'nik' => $faker->unique()->numerify('#############'),
            'kelamin' => $faker->randomElement(['Laki-laki', 'Perempuan']),
            'tanggal' => $faker->date(),
            'pelapor' => $faker->name(),
        ];
    }
}

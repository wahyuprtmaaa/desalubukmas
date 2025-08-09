<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Penduduk;
use App\Models\PendudukPindah;
use App\Models\PendudukDatang;
use App\Models\KartuKeluarga;
use App\Models\Kelahiran;
use App\Models\Meninggal;

class DatabaseSeeder extends Seeder
{

    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
        ]);

        Penduduk::factory(50)->create();

        PendudukPindah::factory(15)->create();

        PendudukDatang::factory(15)->create();

        KartuKeluarga::factory(15)->create();

        Kelahiran::factory(15)->create();
        Meninggal::factory(15)->create();
    }
}

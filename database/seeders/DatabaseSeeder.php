<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * InstallSeeder = data wajib (admin, meja, harga, setting).
     * DemoSeeder    = data contoh produk & paket (boleh diubah pemilik).
     */
    public function run(): void
    {
        $this->call([
            InstallSeeder::class,
            DemoSeeder::class,
        ]);
    }
}

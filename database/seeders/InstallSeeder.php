<?php

namespace Database\Seeders;

use App\Models\HargaRental;
use App\Models\Meja;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Data awal yang WAJIB ada agar aplikasi langsung bisa dipakai
 * pada instalasi baru (termasuk mode offline/SQLite di tablet).
 *
 * Idempotent: aman dijalankan ulang (pakai updateOrCreate / firstOrCreate),
 * tidak akan menduplikasi data yang sudah ada.
 */
class InstallSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun admin & kasir default
        User::updateOrCreate(
            ['email' => 'admin@billiard.test'],
            [
                'name'        => 'Admin',
                'password'    => Hash::make('admin123'),
                'role'        => 'admin',
                'menu_access' => null, // admin selalu lihat semua menu
            ]
        );

        User::updateOrCreate(
            ['email' => 'kasir@billiard.test'],
            [
                'name'        => 'Kasir',
                'password'    => Hash::make('kasir123'),
                'role'        => 'kasir',
                'menu_access' => null,
            ]
        );

        // 2. Meja billiard 1..10
        for ($nomor = 1; $nomor <= 10; $nomor++) {
            Meja::firstOrCreate(['nomor' => $nomor]);
        }

        // 3. Harga rental per menit
        HargaRental::updateOrCreate(
            ['jenis' => 'menit'],
            ['harga' => 1000]
        );

        // 4. Nama aplikasi/tempat
        Setting::put('app_name', 'Billiard POS');
    }
}

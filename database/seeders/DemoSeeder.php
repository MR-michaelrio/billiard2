<?php

namespace Database\Seeders;

use App\Models\Paket;
use App\Models\Produk;
use Illuminate\Database\Seeder;

/**
 * Data contoh (produk cafe & paket harga) agar tampilan tidak kosong saat
 * demo / baru dipasang. Boleh dihapus/diubah oleh pemilik usaha lewat menu.
 *
 * Idempotent: pakai updateOrCreate sehingga aman dijalankan ulang.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->produk() as $p) {
            Produk::updateOrCreate(
                ['id_produk' => $p['id_produk']],
                ['nama_produk' => $p['nama_produk'], 'harga' => $p['harga'], 'qty' => $p['qty']]
            );
        }

        foreach ($this->paket() as $p) {
            Paket::updateOrCreate(
                ['jam' => $p['jam']],
                ['nama' => $p['nama'], 'harga' => $p['harga']]
            );
        }
    }

    private function produk(): array
    {
        return [
            ['id_produk' => 'P177566196', 'nama_produk' => 'Air Mineral',       'harga' => 5000,  'qty' => 80],
            ['id_produk' => 'P105002763', 'nama_produk' => 'Cappuccino',        'harga' => 18000, 'qty' => 20],
            ['id_produk' => 'P320449374', 'nama_produk' => 'Coca Cola',         'harga' => 10000, 'qty' => 48],
            ['id_produk' => 'P293104102', 'nama_produk' => 'Es Jeruk',          'harga' => 10000, 'qty' => 12],
            ['id_produk' => 'P733458195', 'nama_produk' => 'Espresso',          'harga' => 15000, 'qty' => 18],
            ['id_produk' => 'P933619656', 'nama_produk' => 'Jus Alpukat',       'harga' => 18000, 'qty' => 15],
            ['id_produk' => 'P892377619', 'nama_produk' => 'Jus Mangga',        'harga' => 18000, 'qty' => 10],
            ['id_produk' => 'P724864570', 'nama_produk' => 'Kentang Goreng',    'harga' => 15000, 'qty' => 20],
            ['id_produk' => 'P971835887', 'nama_produk' => 'Kopi Hitam',        'harga' => 8000,  'qty' => 40],
            ['id_produk' => 'P932342031', 'nama_produk' => 'Kopi Susu',         'harga' => 12000, 'qty' => 35],
            ['id_produk' => 'P987801193', 'nama_produk' => 'Lemon Tea',         'harga' => 12000, 'qty' => 30],
            ['id_produk' => 'P687061548', 'nama_produk' => 'Mie Goreng',        'harga' => 15000, 'qty' => 20],
            ['id_produk' => 'P154420177', 'nama_produk' => 'Mie Rebus',         'harga' => 14000, 'qty' => 18],
            ['id_produk' => 'P344997536', 'nama_produk' => 'Milkshake Coklat',  'harga' => 20000, 'qty' => 10],
            ['id_produk' => 'P484953819', 'nama_produk' => 'Milkshake Vanila',  'harga' => 20000, 'qty' => 10],
            ['id_produk' => 'P878445979', 'nama_produk' => 'Nasi Goreng',       'harga' => 20000, 'qty' => 14],
            ['id_produk' => 'P692342862', 'nama_produk' => 'Nugget Ayam',       'harga' => 18000, 'qty' => 10],
            ['id_produk' => 'P933415830', 'nama_produk' => 'Pisang Goreng',     'harga' => 10000, 'qty' => 9],
            ['id_produk' => 'P471453811', 'nama_produk' => 'Pocari Sweat',      'harga' => 12000, 'qty' => 20],
            ['id_produk' => 'P193099925', 'nama_produk' => 'Popcorn',           'harga' => 8000,  'qty' => 30],
            ['id_produk' => 'P295314058', 'nama_produk' => 'Red Bull',          'harga' => 22000, 'qty' => 24],
            ['id_produk' => 'P226204433', 'nama_produk' => 'Roti Bakar',        'harga' => 12000, 'qty' => 16],
            ['id_produk' => 'P943059361', 'nama_produk' => 'Soda Gembira',      'harga' => 15000, 'qty' => 12],
            ['id_produk' => 'P844573761', 'nama_produk' => 'Soda Susu',         'harga' => 15000, 'qty' => 88],
            ['id_produk' => 'P947710879', 'nama_produk' => 'Sosis Bakar',       'harga' => 12000, 'qty' => 22],
            ['id_produk' => 'P571051226', 'nama_produk' => 'Teh Manis',         'harga' => 5000,  'qty' => 60],
            ['id_produk' => 'P143036745', 'nama_produk' => 'Teh Tarik',         'harga' => 10000, 'qty' => 25],
        ];
    }

    private function paket(): array
    {
        return [
            ['nama' => 'Paket Kilat 30 Menit',       'jam' => '00:30:00', 'harga' => 30000],
            ['nama' => 'Paket Hemat 1 Jam',          'jam' => '01:00:00', 'harga' => 55000],
            ['nama' => 'Paket Santai 1,5 Jam',       'jam' => '01:30:00', 'harga' => 50000],
            ['nama' => 'Paket Duo 2 Jam',            'jam' => '02:00:00', 'harga' => 100000],
            ['nama' => 'Paket 2,5 Jam',              'jam' => '02:30:00', 'harga' => 125000],
            ['nama' => 'Paket Nongkrong 3 Jam',      'jam' => '03:00:00', 'harga' => 150000],
            ['nama' => 'Paket Sore 4 Jam',           'jam' => '04:00:00', 'harga' => 190000],
            ['nama' => 'Paket 5 Jam',                'jam' => '05:00:00', 'harga' => 230000],
            ['nama' => 'Paket Setengah Hari 6 Jam',  'jam' => '06:00:00', 'harga' => 270000],
            ['nama' => 'Paket 8 Jam',                'jam' => '08:00:00', 'harga' => 350000],
            ['nama' => 'Paket 10 Jam',               'jam' => '10:00:00', 'harga' => 430000],
            ['nama' => 'Paket Sepuasnya 12 Jam',     'jam' => '12:00:00', 'harga' => 500000],
        ];
    }
}

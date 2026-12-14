<?php

/*
|--------------------------------------------------------------------------
| Daftar menu sidebar
|--------------------------------------------------------------------------
| Sumber tunggal untuk item menu. Dipakai oleh sidebar (layout.sidebar)
| dan halaman pengaturan akses menu (admin). Key dipakai untuk menyimpan
| izin per-user di kolom users.menu_access.
|
| Tiap item:
|   label    : teks menu
|   icon     : class icon (FontAwesome) atau nama material symbol
|   material : true jika 'icon' adalah Material Symbols (bukan FontAwesome)
|   route    : nama route Laravel  (pakai ini ATAU 'url')
|   url      : path relatif        (untuk route tanpa nama)
*/

return [
    'items' => [
        'billiard'      => ['label' => 'Meja',          'icon' => 'table_restaurant', 'material' => true, 'route' => 'bl.index'],
        'shopping'      => ['label' => 'Shopping',      'icon' => 'fas fa-shopping-cart', 'route' => 'produk.index'],
        'produk_stok'   => ['label' => 'Produk Stok',   'icon' => 'fas fa-list',          'route' => 'pr.stok'],
        'rekap_produk'  => ['label' => 'Rekap Produk',  'icon' => 'fas fa-file',          'route' => 'rekap.order'],
        'rekap_table'   => ['label' => 'Rekap Table',   'icon' => 'fas fa-file',          'url'   => 'rekaptable'],
        'rekap_seluruh' => ['label' => 'Rekap Seluruh', 'icon' => 'fas fa-file',          'route' => 'bl.rekap'],
        'member'        => ['label' => 'Member',        'icon' => 'fas fa-users',         'route' => 'member.index'],
        'paket'         => ['label' => 'Paket',         'icon' => 'fas fa-box',           'route' => 'paket.index'],
        'harga'         => ['label' => 'Harga',         'icon' => 'fas fa-dollar-sign',   'route' => 'harga.index'],
    ],
];

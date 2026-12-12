<?php

// Menu sidebar per role: [slug, label, ikon]
$menu = fn (array $rows) => array_map(fn ($r) => ['slug' => $r[0], 'label' => $r[1], 'icon' => $r[2]], [['dashboard', 'Dashboard', 'grid'], ...$rows]);

return [
    'menus' => [
        'customer' => $menu([['katalog-produk', 'Katalog Produk', 'box'], ['pesanan-saya', 'Pesanan Saya', 'list'], ['my-warranty', 'Garansi Saya', 'shield'], ['klaim-garansi', 'Klaim Garansi', 'file'], ['booking-servis', 'Booking Servis', 'cal'], ['lacak-servis', 'Lacak Servis', 'wrench']]),
        'admin' => $menu([['produk-stok', 'Produk & Stok', 'box'], ['kategori', 'Kategori', 'grid'], ['pesanan', 'Pesanan', 'list'], ['garansi-klaim', 'Garansi & Klaim', 'shield'], ['tiket-servis', 'Tiket Servis', 'wrench'], ['pengguna-role', 'Pengguna & Role', 'users'], ['laporan', 'Laporan', 'chart']]),
        'staff' => $menu([['jadwal-booking', 'Jadwal Booking', 'cal'], ['penerimaan-perangkat', 'Penerimaan Perangkat', 'box'], ['stok-toko', 'Stok Toko', 'list']]),
        'technician' => $menu([['tugas-saya', 'Tugas Saya', 'list'], ['diagnosis', 'Diagnosis', 'wrench']]),
    ],
    // menu yang sudah punya halaman sendiri
    'routes' => [
        'katalog-produk' => 'shop', 'pesanan-saya' => 'customer.orders.index',
        'produk-stok' => 'admin.products.index', 'kategori' => 'admin.categories.index',
    ],
    'icons' => [
        'grid' => '<path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/>',
        'box' => '<path d="M12 3l8 4.5v9L12 21l-8-4.5v-9zM4 7.5l8 4.5 8-4.5M12 12v9"/>',
        'shield' => '<path d="M12 3l8 3v6c0 5-4 8-8 9-4-1-8-4-8-9V6z"/>',
        'file' => '<path d="M6 3h9l4 4v14H6zM9 12h6M9 16h6"/>',
        'wrench' => '<path d="M15 4a5 5 0 0 0-5 6.5L4 17l3 3 6.500-6A5 5 0 0 0 20 9l-3 3-4-1-1-4z"/>',
        'cal' => '<path d="M5 5h14v15H5zM5 10h14M9 3v4M15 3v4"/>',
        'chart' => '<path d="M4 20h16M7 17v-6M12 17V6M17 17v-9"/>',
        'list' => '<path d="M9 6h11M9 12h11M9 18h11M4 6h1M4 12h1M4 18h1"/>',
        'users' => '<path d="M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM2 21a7 7 0 0 1 14 0M16 4a4 4 0 0 1 0 7M18 14a7 7 0 0 1 4 7"/>',
    ],
];

<?php

// Pengaturan tampilan: judul grup sidebar, tombol aksi cepat, dan ikon kartu statistik.
return [
    // Judul grup muncul tepat sebelum menu dengan slug tersebut.
    'groups' => [
        'customer' => ['dashboard' => 'Utama', 'katalog-produk' => 'Belanja', 'my-warranty' => 'Garansi', 'booking-servis' => 'Servis'],
        'admin' => ['dashboard' => 'Utama', 'produk-stok' => 'Katalog & Transaksi', 'garansi-klaim' => 'Garansi & Servis', 'pengguna-role' => 'Sistem'],
        'staff' => ['dashboard' => 'Utama', 'jadwal-booking' => 'Operasional'],
        'technician' => ['dashboard' => 'Utama', 'tugas-saya' => 'Pekerjaan'],
    ],

    // [label, slug, ikon]
    'quick' => [
        'customer' => [['Booking servis', 'booking-servis', 'cal'], ['Ajukan klaim', 'klaim-garansi', 'file'], ['Lacak servis', 'lacak-servis', 'wrench']],
        'admin' => [['Tiket servis', 'tiket-servis', 'wrench'], ['Garansi & klaim', 'garansi-klaim', 'shield'], ['Laporan', 'laporan', 'chart']],
        'staff' => [['Jadwal booking', 'jadwal-booking', 'cal'], ['Terima perangkat', 'penerimaan-perangkat', 'box']],
        'technician' => [['Tugas saya', 'tugas-saya', 'list'], ['Diagnosis', 'diagnosis', 'wrench']],
    ],

    'stat_icons' => [
        'customer' => ['box', 'shield', 'file', 'wrench'],
        'admin' => ['list', 'file', 'wrench', 'box'],
        'staff' => ['cal', 'box', 'file', 'wrench'],
        'technician' => ['list', 'wrench', 'file', 'chart'],
    ],
];

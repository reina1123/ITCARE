<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    // Data awal ITCARE. Semua akun demo memakai kata sandi: password
    public function run(): void
    {
        // Database sudah berisi data: cukup lengkapi akun demo, jangan sisipkan ulang.
        if (DB::table('roles')->exists()) {
            $this->call([DemoUserSeeder::class, ProductImageSeeder::class]);
            return;
        }

        $now = now();
        $ins = function (string $table, array $rows) use ($now) {
            // Samakan kolom antar baris (kolom yang tidak diisi menjadi NULL)
            $keys = array_keys(array_merge(...$rows));
            $rows = array_map(function ($r) use ($keys, $now) {
                $full = [];
                foreach ($keys as $k) {
                    $full[$k] = $r[$k] ?? null;
                }
                return $full + ['created_at' => $now, 'updated_at' => $now];
            }, $rows);
            DB::table($table)->insert($rows);
        };

        $ins('roles', [
            ['id' => 1, 'name' => 'customer', 'label' => 'Customer'],
            ['id' => 2, 'name' => 'admin', 'label' => 'Admin'],
            ['id' => 3, 'name' => 'staff', 'label' => 'Store Staff'],
            ['id' => 4, 'name' => 'technician', 'label' => 'Technician'],
        ]);

        $ins('stores', [
            ['id' => 1, 'name' => 'ITCARE Simpang Lima', 'address' => 'Jl. Pandanaran No. 10', 'city' => 'Semarang', 'phone' => '024-1234567', 'is_active' => 1],
            ['id' => 2, 'name' => 'ITCARE Banyumanik', 'address' => 'Jl. Setiabudi No. 55', 'city' => 'Semarang', 'phone' => '024-7654321', 'is_active' => 1],
        ]);

        $pw = Hash::make('password');
        $ins('users', [
            ['id' => 1, 'role_id' => 2, 'store_id' => null, 'name' => 'Admin ITCARE', 'email' => 'admin@itcare.test', 'phone' => null, 'password' => $pw],
            ['id' => 2, 'role_id' => 3, 'store_id' => 1, 'name' => 'Sari Petugas', 'email' => 'staff@itcare.test', 'phone' => null, 'password' => $pw],
            ['id' => 3, 'role_id' => 4, 'store_id' => 1, 'name' => 'Bima Teknisi', 'email' => 'teknisi@itcare.test', 'phone' => null, 'password' => $pw],
            ['id' => 4, 'role_id' => 1, 'store_id' => null, 'name' => 'Rina Putri', 'email' => 'rina@itcare.test', 'phone' => '081234567890', 'password' => $pw],
            ['id' => 5, 'role_id' => 1, 'store_id' => null, 'name' => 'Dimas Arya', 'email' => 'dimas@itcare.test', 'phone' => '081298765432', 'password' => $pw],
        ]);

        $ins('categories', array_map(fn ($i, $n) => ['id' => $i, 'name' => $n, 'slug' => \Illuminate\Support\Str::slug($n)],
            [1, 2, 3, 4, 5, 6], ['Laptop', 'PC & Komponen', 'Penyimpanan', 'Printer', 'Jaringan', 'Aksesori']));

        $products = [
            [1, 1, 'Laptop Zenbook 14', 'LPT-ZB14', 14500000, 24],
            [2, 3, 'SSD NVMe 1TB', 'SSD-NV1T', 1350000, 12],
            [3, 4, 'Printer LaserJet M111', 'PRN-LJ111', 1950000, 12],
            [4, 5, 'Router AX3000', 'NET-AX3K', 1250000, 36],
            [5, 2, 'RAM DDR5 16GB', 'RAM-D516', 980000, 12],
        ];
        $ins('products', array_map(fn ($p) => [
            'id' => $p[0], 'category_id' => $p[1], 'name' => $p[2], 'slug' => \Illuminate\Support\Str::slug($p[2]),
            'sku' => $p[3], 'description' => "{$p[2]} - garansi {$p[5]} bulan.", 'price' => $p[4], 'warranty_months' => $p[5], 'is_active' => 1,
        ], $products));

        $inv = [];
        foreach ($products as $p) {
            foreach ([1, 2] as $store) {
                $inv[] = ['product_id' => $p[0], 'store_id' => $store, 'stock' => ($p[0] === 5 && $store === 2) ? 3 : 12];
            }
        }
        $ins('inventories', $inv);

        // Contoh transaksi pelanggan Rina Putri
        $ins('orders', [
            ['id' => 1, 'order_number' => 'ITC-2026-0001', 'user_id' => 4, 'total' => 19050000, 'status' => 'completed'],
            ['id' => 2, 'order_number' => 'ITC-2026-0002', 'user_id' => 4, 'total' => 980000, 'status' => 'shipped'],
        ]);
        $ins('order_items', [
            ['id' => 1, 'order_id' => 1, 'product_id' => 1, 'quantity' => 1, 'price' => 14500000],
            ['id' => 2, 'order_id' => 1, 'product_id' => 2, 'quantity' => 1, 'price' => 1350000],
            ['id' => 3, 'order_id' => 1, 'product_id' => 3, 'quantity' => 1, 'price' => 1950000],
            ['id' => 4, 'order_id' => 1, 'product_id' => 4, 'quantity' => 1, 'price' => 1250000],
            ['id' => 5, 'order_id' => 2, 'product_id' => 5, 'quantity' => 1, 'price' => 980000],
        ]);
        $ins('payments', [
            ['order_id' => 1, 'method' => 'transfer', 'amount' => 19050000, 'status' => 'paid', 'paid_at' => $now->copy()->subMonths(2)],
            ['order_id' => 2, 'method' => 'transfer', 'amount' => 980000, 'status' => 'paid', 'paid_at' => $now->copy()->subDays(7)],
        ]);

        $units = [
            [1, 1, 1, 'SN-LPT-ZB14-99991', '2026-03-25', '2028-03-25', 'active'],
            [2, 2, 2, 'SN-SSD-NV1T-79402', '2025-12-25', '2026-12-25', 'active'],
            [3, 3, 3, 'SN-PRN-LJ111-29869', '2025-09-25', '2026-09-25', 'expired'],
            [4, 4, 4, 'SN-NET-AX3K-68708', '2026-09-25', '2029-09-25', 'active'],
        ];
        $ins('product_units', array_map(fn ($u) => ['id' => $u[0], 'product_id' => $u[1], 'order_item_id' => $u[2], 'owner_id' => 4,
            'serial_number' => $u[3], 'status' => $u[0] === 1 ? 'in_service' : 'sold', 'sold_at' => $u[4] . ' 12:00:00'], $units));
        $ins('warranties', array_map(fn ($u) => ['id' => $u[0], 'product_unit_id' => $u[0],
            'warranty_number' => 'WR-' . $u[0] . '-' . str_replace('-', '', $u[4]), 'start_date' => $u[4], 'end_date' => $u[5], 'status' => $u[6]], $units));

        $ins('warranty_claims', [['id' => 1, 'claim_number' => 'CLM-0001', 'warranty_id' => 1, 'user_id' => 4,
            'complaint' => 'Layar berkedip saat laptop dinyalakan.', 'status' => 'in_service', 'reviewed_by' => 1]]);
        $ins('warranty_claim_logs', [
            ['warranty_claim_id' => 1, 'status' => 'submitted', 'note' => 'Klaim diajukan pelanggan.', 'changed_by' => 4],
            ['warranty_claim_id' => 1, 'status' => 'approved', 'note' => 'Disetujui, silakan bawa perangkat ke store.', 'changed_by' => 1],
        ]);

        $ins('service_categories', [
            ['id' => 1, 'name' => 'Pembersihan perangkat', 'base_price' => 75000],
            ['id' => 2, 'name' => 'Instal ulang', 'base_price' => 100000],
            ['id' => 3, 'name' => 'Upgrade SSD/RAM', 'base_price' => 50000],
            ['id' => 4, 'name' => 'Perbaikan hardware', 'base_price' => 150000],
            ['id' => 5, 'name' => 'Klaim garansi', 'base_price' => 0],
        ]);
        $day = $now->copy()->startOfDay();
        $ins('service_bookings', [
            ['id' => 1, 'booking_number' => 'BK-0001', 'user_id' => 4, 'store_id' => 1, 'service_category_id' => 5, 'product_unit_id' => 1, 'scheduled_at' => $day->copy()->setHour(9), 'status' => 'arrived'],
            ['id' => 2, 'booking_number' => 'BK-0002', 'user_id' => 5, 'store_id' => 1, 'service_category_id' => 3, 'device_description' => 'PC rakitan', 'scheduled_at' => $day->copy()->setHour(13), 'status' => 'booked'],
            ['id' => 3, 'booking_number' => 'BK-0003', 'user_id' => 5, 'store_id' => 1, 'service_category_id' => 4, 'device_description' => 'Printer tidak menarik kertas', 'scheduled_at' => $day->copy()->setHour(10)->setMinute(30), 'status' => 'arrived'],
        ]);
        $ins('service_tickets', [
            ['id' => 1, 'ticket_number' => 'SRV-2026-0001', 'customer_id' => 4, 'store_id' => 1, 'service_booking_id' => 1, 'warranty_claim_id' => 1, 'product_unit_id' => 1,
                'device_name' => 'Laptop Zenbook 14', 'source' => 'warranty', 'technician_id' => 3, 'received_by' => 2, 'initial_condition' => 'Casing mulus, layar berkedip.', 'status' => 'diagnosing'],
            ['id' => 2, 'ticket_number' => 'SRV-2026-0002', 'customer_id' => 5, 'store_id' => 1, 'service_booking_id' => 3,
                'device_name' => 'Printer LaserJet M111', 'source' => 'paid', 'technician_id' => 3, 'received_by' => 2, 'estimated_cost' => 250000, 'estimated_days' => 3, 'status' => 'waiting_approval'],
        ]);
        $ins('service_status_logs', [
            ['service_ticket_id' => 1, 'status' => 'received', 'changed_by' => 2],
            ['service_ticket_id' => 1, 'status' => 'diagnosing', 'changed_by' => 3],
            ['service_ticket_id' => 2, 'status' => 'received', 'changed_by' => 2],
            ['service_ticket_id' => 2, 'status' => 'diagnosing', 'changed_by' => 3],
            ['service_ticket_id' => 2, 'status' => 'waiting_approval', 'changed_by' => 3],
        ]);
        $this->call(ProductImageSeeder::class);
    }
}

<?php

namespace Database\Seeders;

use App\Models\{Role, Store, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    // Aman diulang: akun yang sudah ada tidak diubah.
    public function run(): void
    {
        $store = Store::orderBy('id')->value('id');
        foreach ([
            ['admin', 'Admin', 'Admin ITCARE', 'admin@itcare.test', null],
            ['staff', 'Store Staff', 'Sari Petugas', 'staff@itcare.test', $store],
            ['technician', 'Technician', 'Bima Teknisi', 'teknisi@itcare.test', $store],
            ['customer', 'Customer', 'Rina Putri', 'rina@itcare.test', null],
        ] as [$name, $label, $full, $email, $storeId]) {
            $role = Role::firstOrCreate(['name' => $name], ['label' => $label]);
            if (! User::where('email', $email)->exists()) {
                (new User)->forceFill(['role_id' => $role->id, 'store_id' => $storeId, 'name' => $full,
                    'email' => $email, 'password' => Hash::make('password')])->save();
            }
        }
    }
}

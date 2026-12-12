<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ProductImageSeeder extends Seeder
{
    // Aman diulang. Hanya mengisi jika file benar-benar ada.
    public function run(): void
    {
        foreach ([
            'Laptop Zenbook 14' => 'products/laptop-zenbook-14.webp',
            'SSD NVMe 1TB' => 'products/ssd-nvme-1tb.webp',
            'Printer LaserJet M111' => 'products/printer-laserjet-m111.webp',
            'Router AX3000' => 'products/router-ax3000.webp',
            'RAM DDR5 16GB' => 'products/ram-ddr5-16gb.webp',
        ] as $name => $path) {
            $product = Product::where('name', $name)->first();
            if (! $product || ! Storage::disk('public')->exists($path)) continue;
            $product->images()->firstOrCreate(['path' => $path],
                ['is_primary' => ! $product->images()->where('is_primary', true)->exists()]);
        }
    }
}

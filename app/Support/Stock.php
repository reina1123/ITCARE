<?php

namespace App\Support;

use App\Models\{Inventory, StockMovement};
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Satu-satunya jalur perubahan stok, supaya setiap perubahan tercatat. */
class Stock
{
    public static function move(int $productId, int $storeId, int $delta, string $type, string $reason, ?int $userId, ?int $orderId = null): StockMovement
    {
        return DB::transaction(function () use ($productId, $storeId, $delta, $type, $reason, $userId, $orderId) {
            $inv = Inventory::where('product_id', $productId)->where('store_id', $storeId)->lockForUpdate()->first()
                ?? Inventory::create(['product_id' => $productId, 'store_id' => $storeId, 'stock' => 0]);
            $before = (int) $inv->stock;
            $after = $before + $delta;
            if ($after < 0) {
                throw ValidationException::withMessages(['quantity' => "Stok tidak cukup. Tersedia $before."]);
            }
            $inv->update(['stock' => $after]);

            return StockMovement::create(['product_id' => $productId, 'store_id' => $storeId, 'user_id' => $userId,
                'order_id' => $orderId, 'type' => $type, 'quantity' => $delta, 'stock_before' => $before,
                'stock_after' => $after, 'reason' => $reason]);
        });
    }
}

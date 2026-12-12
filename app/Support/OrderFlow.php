<?php

namespace App\Support;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Alur status pesanan dan pembayaran.
 * pending > paid > processing > shipped (kirim) > completed; ambil di toko: processing > completed.
 * Bayar di toko (cash): pending boleh langsung processing, harus lunas sebelum completed.
 */
class OrderFlow
{
    public static function nextStatuses(Order $o): array
    {
        $paid = $o->payment?->status === 'paid';
        $cash = $o->payment?->method === 'cash';
        $ready = $paid || $cash;

        return match ($o->status) {
            'pending' => array_merge($paid ? ['paid'] : [], $cash ? ['processing'] : [], ['cancelled']),
            'paid' => array_merge($ready ? ['processing'] : [], ['cancelled']),
            'processing' => array_merge($o->isPickup() ? ($paid ? ['completed'] : []) : ($ready ? ['shipped'] : []), ['cancelled']),
            'shipped' => $paid ? ['completed'] : [],
            default => [],
        };
    }

    public static function nextPayments(Order $o): array
    {
        if (! $o->payment) return [];
        if ($o->status === 'cancelled') return $o->payment->status === 'paid' ? ['refunded'] : [];

        return match ($o->payment->status) {
            'pending' => ['paid', 'failed'],
            'failed' => ['pending', 'paid'],
            default => [],
        };
    }

    public static function changeStatus(Order $order, string $to, ?string $note, int $actorId): void
    {
        self::locked($order, function (Order $o) use ($to, $note, $actorId) {
            if (! in_array($to, self::nextStatuses($o), true)) {
                self::fail("Status {$o->status} tidak bisa diubah ke $to. Periksa juga status pembayaran.");
            }
            $from = $o->status;
            $o->update(['status' => $to]);
            self::log($o, 'status', $from, $to, $note, $actorId);

            if ($to === 'cancelled') {
                if ($o->store_id) {
                    foreach ($o->items()->orderBy('product_id')->get() as $item) {
                        Stock::move($item->product_id, $o->store_id, $item->quantity, 'return', "Pembatalan {$o->order_number}", $actorId, $o->id);
                    }
                }
                if ($o->payment?->status === 'pending') {
                    $o->payment->update(['status' => 'failed']);
                    self::log($o, 'payment', 'pending', 'failed', 'Otomatis karena pesanan dibatalkan.', $actorId);
                }
            }
            self::notify($o, 'Status pesanan diperbarui', "Pesanan {$o->order_number} sekarang berstatus $to.", $note);
        });
    }

    public static function changePayment(Order $order, string $to, ?string $note, ?string $reference, int $actorId): void
    {
        self::locked($order, function (Order $o) use ($to, $note, $reference, $actorId) {
            if (! in_array($to, self::nextPayments($o), true)) {
                self::fail("Status pembayaran tidak bisa diubah ke $to.");
            }
            $from = $o->payment->status;
            $o->payment->update(['status' => $to, 'paid_at' => $to === 'paid' ? now() : $o->payment->paid_at]
                + ($reference ? ['reference' => $reference] : []));
            self::log($o, 'payment', $from, $to, $note, $actorId);
            $body = "Pembayaran pesanan {$o->order_number}: $to.";

            if ($to === 'paid' && $o->status === 'pending') {
                $o->update(['status' => 'paid']);
                self::log($o, 'status', 'pending', 'paid', 'Otomatis setelah pembayaran lunas.', $actorId);
                $body .= ' Status pesanan: paid.';
            }
            self::notify($o, 'Status pembayaran diperbarui', $body, $note);
        });
    }

    private static function locked(Order $order, callable $fn): void
    {
        DB::transaction(function () use ($order, $fn) {
            $o = Order::lockForUpdate()->findOrFail($order->id);
            $o->setRelation('payment', $o->payment()->lockForUpdate()->first());
            $fn($o);
        }, 3);
    }

    private static function log(Order $o, string $field, string $from, string $to, ?string $note, int $by): void
    {
        $o->statusLogs()->create(['field' => $field, 'from_value' => $from, 'to_value' => $to, 'note' => $note, 'changed_by' => $by]);
    }

    private static function notify(Order $o, string $title, string $body, ?string $note): void
    {
        $o->user?->notifications()->create(['title' => $title, 'type' => 'order', 'body' => $body . ($note ? " Catatan: $note" : '')]);
    }

    private static function fail(string $message): never
    {
        throw ValidationException::withMessages(['status' => $message]);
    }
}

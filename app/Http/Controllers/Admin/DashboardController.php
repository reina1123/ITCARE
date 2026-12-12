<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Inventory, Order, OrderStatusLog, Payment, Product, ServiceBooking, ServiceStatusLog, ServiceTicket, StockMovement, User};
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $r)
    {
        $days = in_array((int) $r->query('days'), [7, 30, 90], true) ? (int) $r->query('days') : 30;
        $limit = (int) config('itcare.low_stock');
        // Pendapatan = pembayaran lunas dari pesanan yang tidak dibatalkan
        $paid = fn () => Payment::where('status', 'paid')->whereHas('order', fn ($o) => $o->where('status', '!=', 'cancelled'));

        $since = today()->subDays($days - 1);
        $sales = $this->daily($since, $days, $paid()->where('paid_at', '>=', $since)->get(['amount', 'paid_at']), 'paid_at', 'amount');

        $from = today()->subDays(13);
        $bookings = $this->daily($from, 14, ServiceBooking::whereBetween('scheduled_at', [$from, now()->endOfDay()])->get(['scheduled_at']), 'scheduled_at');
        $tickets = $this->daily($from, 14, ServiceTicket::where('created_at', '>=', $from)->get(['created_at']), 'created_at');

        return $this->page('dashboards.admin', 'Dashboard', 'Ringkasan seluruh toko ITCARE.', [
            'stats' => [
                ['Pengguna', User::count(), 'semua akun'],
                ['Produk', Product::count(), Product::where('is_active', true)->count() . ' aktif'],
                ['Transaksi', Order::count(), 'semua status'],
                ['Pendapatan', 'Rp' . number_format((float) $paid()->sum('amount'), 0, ',', '.'), 'pembayaran lunas'],
            ],
            'days' => $days, 'sales' => $sales, 'salesTotal' => array_sum($sales['values']),
            'low' => Inventory::with('product', 'store')->where('stock', '<=', $limit)->orderBy('stock')->take(6)->get(),
            'lowCount' => Inventory::where('stock', '<=', $limit)->count(), 'limit' => $limit,
            'orders' => Order::with('user')->latest('id')->take(6)->get(),
            'service' => [
                'booked' => ServiceBooking::where('status', 'booked')->count(),
                'active' => ServiceTicket::whereNotIn('status', ['completed', 'cancelled'])->count(),
            ],
            'latestBookings' => ServiceBooking::with('user', 'store')->latest('id')->take(5)->get(),
            'latestTickets' => ServiceTicket::latest('id')->take(5)->get(),
            'serviceChart' => ['labels' => $bookings['labels'], 'bookings' => $bookings['values'], 'tickets' => $tickets['values']],
            'activity' => $this->activity(),
        ]);
    }

    /** Jumlahkan baris per hari; tanpa $sum berarti menghitung baris. */
    private function daily($since, int $days, $rows, string $date, ?string $sum = null): array
    {
        $map = [];
        for ($i = 0; $i < $days; $i++) $map[$since->copy()->addDays($i)->format('Y-m-d')] = 0;
        foreach ($rows as $row) {
            $key = $row->$date?->format('Y-m-d');
            if (isset($map[$key])) $map[$key] += $sum ? (float) $row->$sum : 1;
        }

        return ['labels' => array_map(fn ($d) => date('d M', strtotime($d)), array_keys($map)), 'values' => array_values($map)];
    }

    private function activity()
    {
        $orders = Order::with('user')->latest('id')->take(8)->get()
            ->map(fn ($o) => [$o->created_at, "Pesanan {$o->order_number} dibuat oleh " . ($o->user?->name ?? '-')]);
        $status = OrderStatusLog::with('order', 'actor')->whereNotNull('from_value')->latest('id')->take(8)->get()
            ->map(fn ($l) => [$l->created_at, ($l->field === 'payment' ? 'Pembayaran ' : 'Status ') . ($l->order?->order_number ?? '-')
                . " menjadi {$l->to_value} oleh " . ($l->actor?->name ?? '-')]);
        $stock = StockMovement::with('product', 'user')->latest('id')->take(8)->get()
            ->map(fn ($m) => [$m->created_at, 'Stok ' . ($m->product?->name ?? '-') . ' ' . ($m->quantity > 0 ? '+' : '') . $m->quantity
                . ' oleh ' . ($m->user?->name ?? '-')]);
        $users = User::latest('id')->take(8)->get()->map(fn ($u) => [$u->created_at, "Akun {$u->name} terdaftar"]);
        $service = ServiceStatusLog::latest('id')->take(8)->get()
            ->map(fn ($l) => [$l->created_at, "Tiket servis #{$l->service_ticket_id}: " . str_replace('_', ' ', $l->status)]);

        return collect([$orders, $status, $stock, $users, $service])->flatMap(fn ($c) => $c->all())
            ->filter(fn ($a) => $a[0])->sortByDesc(fn ($a) => $a[0]->timestamp)->take(8)->values();
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Support\OrderFlow;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $r)
    {
        $f = $r->validate([
            'q' => 'nullable|string|max:100',
            'status' => ['nullable', Rule::in(Order::STATUSES)],
            'payment' => 'nullable|in:pending,paid,failed,refunded',
            'from' => 'nullable|date_format:Y-m-d',
            'to' => ['nullable', 'date_format:Y-m-d', ...($r->filled('from') ? ['after_or_equal:from'] : [])],
        ], ['to.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.']);
        $q = trim($f['q'] ?? '');

        $orders = Order::with('user', 'payment', 'store')
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('order_number', 'like', "%$q%")
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%$q%")->orWhere('email', 'like', "%$q%"))))
            ->when($f['status'] ?? null, fn ($w, $v) => $w->where('status', $v))
            ->when($f['payment'] ?? null, fn ($w, $v) => $w->whereHas('payment', fn ($p) => $p->where('status', $v)))
            ->when($f['from'] ?? null, fn ($w, $v) => $w->whereDate('created_at', '>=', $v))
            ->when($f['to'] ?? null, fn ($w, $v) => $w->whereDate('created_at', '<=', $v))
            ->latest('id')->paginate(15)->withQueryString();

        return $this->page('admin.orders.index', 'Pesanan', 'Semua transaksi pelanggan.', compact('orders', 'f'));
    }

    public function show(Order $order)
    {
        $order->load('items.product.images', 'payment', 'address', 'user', 'store', 'statusLogs.actor');

        return $this->page('admin.orders.show', $order->order_number, 'Detail, status, dan riwayat transaksi.', [
            'order' => $order,
            'statuses' => OrderFlow::nextStatuses($order),
            'payments' => OrderFlow::nextPayments($order),
        ]);
    }

    public function status(Request $r, Order $order)
    {
        $d = $r->validate(['status' => ['required', Rule::in(Order::STATUSES)], 'note' => 'nullable|string|max:255']);
        OrderFlow::changeStatus($order, $d['status'], $d['note'] ?? null, $r->user()->id);

        return redirect()->route('admin.orders.show', $order)->with('success', 'Status pesanan diubah dan pelanggan diberi notifikasi.');
    }

    public function payment(Request $r, Order $order)
    {
        $d = $r->validate(['payment_status' => 'required|in:pending,paid,failed,refunded',
            'reference' => 'nullable|string|max:100', 'note' => 'nullable|string|max:255']);
        OrderFlow::changePayment($order, $d['payment_status'], $d['note'] ?? null, $d['reference'] ?? null, $r->user()->id);

        return redirect()->route('admin.orders.show', $order)->with('success', 'Status pembayaran diubah dan pelanggan diberi notifikasi.');
    }
}

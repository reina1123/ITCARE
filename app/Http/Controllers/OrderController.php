<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $r)
    {
        $status = in_array($r->query('status'), ['pending', 'paid', 'processing', 'shipped', 'completed', 'cancelled']) ? $r->query('status') : null;
        return $this->page('customer.orders.index', 'Pesanan Saya', 'Riwayat transaksi Anda.', [
            'status' => $status,
            'orders' => $r->user()->orders()->with('payment')->when($status, fn ($q) => $q->where('status', $status))
                ->latest('id')->paginate(10)->withQueryString(),
        ]);
    }

    public function show(Request $r, Order $order)
    {
        abort_unless((int) $order->user_id === (int) $r->user()->id, 403, 'Pesanan ini bukan milik Anda.');
        return $this->page('customer.orders.show', $order->order_number, 'Detail transaksi.', [
            'order' => $order->load('items.product.images', 'payment', 'address'),
        ]);
    }
}

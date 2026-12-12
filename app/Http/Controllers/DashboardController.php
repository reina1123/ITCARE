<?php

namespace App\Http\Controllers;

use App\Models\{Inventory, Order, ProductUnit, ServiceBooking, ServiceTicket, Warranty, WarrantyClaim};
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->user()->role?->name;
        abort_unless(in_array($role, ['admin', 'staff', 'technician', 'customer'], true), 403);
        return redirect()->route("$role.dashboard");
    }

    public function customer(Request $r)
    {
        $u = $r->user();
        $units = ProductUnit::where('owner_id', $u->id);
        $tickets = $u->customerTickets()->latest('id');
        $active = Warranty::whereHas('productUnit', fn ($q) => $q->where('owner_id', $u->id))->where('status', 'active')->whereDate('end_date', '>=', today());
        return $this->show('customer', 'Ringkasan perangkat, garansi, dan servis Anda.', [
            ['Perangkat', $units->count(), 'terdaftar'], ['Garansi aktif', $active->count(), 'masih berlaku'],
            ['Klaim', $u->warrantyClaims()->count(), 'total pengajuan'],
            ['Servis berjalan', (clone $tickets)->whereNotIn('status', ['completed', 'cancelled'])->count(), 'tiket'],
        ], 'Pesanan terbaru', ['Nomor', 'Total', 'Status'],
            $u->orders()->latest('id')->take(5)->get()->map(fn ($o) => [$o->order_number, $this->rp($o->total), $this->tag($o->status)]),
            $tickets->first());
    }

    public function admin()
    {
        return $this->show('admin', 'Ringkasan seluruh toko ITCARE.', [
            ['Pesanan', Order::count(), 'semua status'], ['Klaim baru', WarrantyClaim::where('status', 'submitted')->count(), 'menunggu tinjauan'],
            ['Servis aktif', ServiceTicket::whereNotIn('status', ['completed', 'cancelled'])->count(), 'tiket'],
            ['Stok menipis', Inventory::where('stock', '<=', 5)->count(), 'stok 5 atau kurang'],
        ], 'Pesanan terbaru', ['Nomor', 'Pelanggan', 'Total', 'Status'],
            Order::with('user')->latest('id')->take(5)->get()->map(fn ($o) => [$o->order_number, $o->user?->name ?? '-', $this->rp($o->total), $this->tag($o->status)]),
            ServiceTicket::latest('id')->first());
    }

    public function staff(Request $r)
    {
        $store = $r->user()->store_id;
        $book = ServiceBooking::where('store_id', $store);
        return $this->show('staff', 'Operasional ' . ($r->user()->store?->name ?? '(belum ditempatkan di toko)'), [
            ['Booking hari ini', (clone $book)->whereDate('scheduled_at', today())->count(), 'jadwal'],
            ['Stok menipis', Inventory::where('store_id', $store)->where('stock', '<=', 5)->count(), 'produk'],
            ['Siap diambil', ServiceTicket::where('store_id', $store)->where('status', 'ready_pickup')->count(), 'tiket'],
            ['Servis aktif', ServiceTicket::where('store_id', $store)->whereNotIn('status', ['completed', 'cancelled'])->count(), 'tiket'],
        ], 'Booking terbaru', ['Nomor', 'Pelanggan', 'Jadwal', 'Status'],
            $book->with('user')->latest('scheduled_at')->take(5)->get()->map(fn ($b) => [$b->booking_number, $b->user?->name ?? '-', $b->scheduled_at->format('d M H:i'), $this->tag($b->status)]),
            ServiceTicket::where('store_id', $store)->latest('id')->first());
    }

    public function technician(Request $r)
    {
        $t = ServiceTicket::where('technician_id', $r->user()->id);
        $n = fn (array $s) => (clone $t)->whereIn('status', $s)->count();
        return $this->show('technician', 'Daftar pekerjaan Anda.', [
            ['Tugas aktif', (clone $t)->whereNotIn('status', ['completed', 'cancelled'])->count(), 'tiket'],
            ['Diagnosis', $n(['received', 'diagnosing']), 'perlu dicek'], ['Menunggu persetujuan', $n(['waiting_approval']), 'pelanggan'],
            ['Selesai', $n(['completed']), 'total'],
        ], 'Tiket saya', ['Nomor', 'Perangkat', 'Status'],
            (clone $t)->latest('id')->take(8)->get()->map(fn ($x) => [$x->ticket_number, $x->device_name ?? '-', $this->tag($x->status)]),
            $t->latest('id')->first());
    }

    private function show(string $role, string $sub, array $stats, string $tableTitle, array $headers, $rows, ?ServiceTicket $ticket)
    {
        $steps = $ticket ? $ticket->statusLogs()->orderBy('id')->get()->values() : collect();
        $steps = $steps->map(fn ($l, $i) => [ucwords(str_replace('_', ' ', $l->status)), $l->created_at?->format('d M Y H:i'), $i === $steps->count() - 1 ? 'now' : 'done']);
        return $this->page("dashboards.$role", 'Dashboard', $sub, compact('stats', 'tableTitle', 'headers', 'rows', 'steps') + [
            'panelTitle' => $ticket ? 'Progres ' . $ticket->ticket_number : 'Progres servis', 'emptyText' => 'Belum ada riwayat servis.',
        ]);
    }

    private function rp($n): string { return 'Rp' . number_format((float) $n, 0, ',', '.'); }

    private function tag(string $s): array
    {
        $class = match (true) {
            in_array($s, ['completed', 'paid', 'approved', 'ready_pickup', 'arrived']) => 'g',
            in_array($s, ['cancelled', 'rejected', 'no_show', 'failed']) => 'b',
            in_array($s, ['pending', 'waiting_approval', 'need_info', 'submitted']) => 'w',
            default => '',
        };
        return [ucwords(str_replace('_', ' ', $s)), $class];
    }
}

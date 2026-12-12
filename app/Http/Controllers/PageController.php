<?php

namespace App\Http\Controllers;

use App\Models\{Notification, Product, ServiceTicket, Warranty};
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function show(Request $request, string $slug)
    {
        $menu = collect(config('itcare.menus.' . $request->user()->role->name));
        $item = $menu->firstWhere('slug', $slug);
        if (! $item) {
            // slug milik role lain ditolak, slug tak dikenal 404
            abort(collect(config('itcare.menus'))->flatten(1)->contains('slug', $slug) ? 403 : 404);
        }
        if ($route = config("itcare.routes.$slug")) {
            return redirect()->route($route);
        }
        return $this->page('placeholder', $item['label'], 'Fitur ini belum dibuat.');
    }

    public function search(Request $request)
    {
        $u = $request->user();
        $q = trim((string) ($request->validate(['q' => 'nullable|string|max:100'])['q'] ?? ''));
        $like = '%' . $q . '%';
        $role = $u->role->name;

        $products = Product::where('is_active', 1)->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('sku', 'like', $like))->orderBy('name');

        $tickets = ServiceTicket::where(fn ($w) => $w->where('ticket_number', 'like', $like)->orWhere('device_name', 'like', $like));
        $warranties = Warranty::with('productUnit.product')->where('warranty_number', 'like', $like);
        if ($role === 'customer') {
            $tickets->where('customer_id', $u->id);
            $warranties->whereHas('productUnit', fn ($w) => $w->where('owner_id', $u->id));
        } elseif ($role === 'technician') {
            $tickets->where('technician_id', $u->id);
            $warranties->whereRaw('1 = 0');
        } elseif ($role === 'staff') {
            $tickets->where('store_id', $u->store_id);
        }

        return $this->page('search', 'Pencarian', $q === '' ? 'Ketik kata kunci di kolom pencarian.' : "Hasil untuk \"$q\"", [
            'q' => $q,
            'products' => $products->paginate(10)->withQueryString(),
            'tickets' => $tickets->latest('id')->take(10)->get(),
            'warranties' => $warranties->take(10)->get(),
        ]);
    }

    public function notifications(Request $request)
    {
        return $this->page('notifications', 'Notifikasi', 'Pemberitahuan untuk akun Anda.', [
            'items' => $request->user()->notifications()->latest('id')->paginate(10),
        ]);
    }

    public function read(Request $request, Notification $notification)
    {
        abort_unless((int) $notification->user_id === (int) $request->user()->id, 403);
        $notification->update(['read_at' => now()]);
        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }
}

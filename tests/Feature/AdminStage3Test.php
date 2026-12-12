<?php

namespace Tests\Feature;

use App\Models\{Inventory, Notification, Order, Role, StockMovement, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminStage3Test extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function user(string $email): User { return User::where('email', $email)->firstOrFail(); }
    private function admin(): User { return $this->user('admin@itcare.test'); }
    private function stock(int $p = 1, int $s = 1): int { return (int) Inventory::where(['product_id' => $p, 'store_id' => $s])->value('stock'); }

    private function adjust(array $over = [])
    {
        return $this->actingAs($this->admin())->post('/admin/inventories', $over + [
            'token' => (string) Str::uuid(), 'product_id' => 1, 'store_id' => 1, 'type' => 'in', 'quantity' => 5, 'reason' => 'Barang masuk']);
    }

    private function checkout(string $delivery = 'pickup', string $method = 'transfer', int $qty = 2): Order
    {
        $this->actingAs($this->user('rina@itcare.test'))->withSession(['cart' => [1 => $qty], 'cart_store' => 1])->post('/checkout', [
            'token' => (string) Str::uuid(), 'store_id' => 1, 'delivery' => $delivery, 'method' => $method,
            'label' => 'Rumah', 'recipient' => 'Rina', 'phone' => '081234567890', 'address' => 'Jl. A', 'city' => 'Semarang', 'province' => 'Jateng',
        ])->assertSessionHasNoErrors();

        return Order::latest('id')->firstOrFail();
    }

    private function setStatus(Order $o, string $s) { return $this->actingAs($this->admin())->patch("/admin/orders/{$o->id}/status", ['status' => $s]); }
    private function setPayment(Order $o, string $s) { return $this->actingAs($this->admin())->patch("/admin/orders/{$o->id}/payment", ['payment_status' => $s]); }

    public function test_stock_in_out_is_logged(): void
    {
        $this->adjust()->assertSessionHasNoErrors();
        $this->assertSame(17, $this->stock());
        $this->adjust(['type' => 'out', 'quantity' => 7, 'reason' => 'Rusak'])->assertSessionHasNoErrors();
        $this->assertSame(10, $this->stock());
        $this->assertDatabaseHas('stock_movements', ['type' => 'out', 'quantity' => -7, 'stock_before' => 17, 'stock_after' => 10, 'reason' => 'Rusak']);
    }

    public function test_stock_validation_and_double_submit(): void
    {
        $this->adjust(['type' => 'out', 'quantity' => 999])->assertSessionHasErrors('quantity');
        $this->adjust(['reason' => ''])->assertSessionHasErrors('reason');
        $this->adjust(['quantity' => -3])->assertSessionHasErrors('quantity');
        $this->assertSame(12, $this->stock());
        $this->assertSame(0, StockMovement::count());
        $token = (string) Str::uuid();
        $this->adjust(['token' => $token]);
        $this->adjust(['token' => $token])->assertSessionHasErrors('token');
        $this->assertSame(17, $this->stock());
    }

    public function test_full_pickup_order_flow_with_notifications(): void
    {
        $o = $this->checkout();
        $this->assertSame(1, $o->store_id);
        $this->assertSame(10, $this->stock());
        $this->setStatus($o, 'completed')->assertSessionHasErrors('status');
        $this->setStatus($o, 'processing')->assertSessionHasErrors('status'); // transfer belum lunas
        $before = Notification::count();
        $this->setPayment($o, 'paid')->assertSessionHasNoErrors();
        $this->assertSame('paid', $o->fresh()->status);
        $this->setStatus($o, 'processing')->assertSessionHasNoErrors();
        $this->setStatus($o, 'shipped')->assertSessionHasErrors('status'); // ambil di toko
        $this->setStatus($o, 'completed')->assertSessionHasNoErrors();
        $this->assertSame($before + 3, Notification::count());
        $this->assertSame(5, $o->statusLogs()->count()); // dibuat, bayar, paid, processing, completed
        $this->setStatus($o, 'cancelled')->assertSessionHasErrors('status');
    }

    public function test_ship_and_cash_flows(): void
    {
        $ship = $this->checkout('ship');
        $this->setPayment($ship, 'paid');
        $this->setStatus($ship, 'processing');
        $this->setStatus($ship, 'completed')->assertSessionHasErrors('status');
        $this->setStatus($ship, 'shipped')->assertSessionHasNoErrors();
        $this->setStatus($ship, 'completed')->assertSessionHasNoErrors();

        $cash = $this->checkout('pickup', 'cash');
        $this->setStatus($cash, 'processing')->assertSessionHasNoErrors();
        $this->setStatus($cash, 'completed')->assertSessionHasErrors('status');
        $this->setPayment($cash, 'paid')->assertSessionHasNoErrors();
        $this->setStatus($cash, 'completed')->assertSessionHasNoErrors();
    }

    public function test_cancel_returns_stock_once_and_allows_refund(): void
    {
        $o = $this->checkout();
        $this->setPayment($o, 'paid');
        $this->setStatus($o, 'cancelled')->assertSessionHasNoErrors();
        $this->assertSame(12, $this->stock());
        $this->setStatus($o, 'cancelled')->assertSessionHasErrors('status');
        $this->assertSame(12, $this->stock());
        $this->setPayment($o, 'refunded')->assertSessionHasNoErrors();
        $this->assertSame('refunded', $o->fresh()->payment->status);

        $p = $this->checkout();
        $this->setStatus($p, 'cancelled');
        $this->assertSame('failed', $p->fresh()->payment->status);
        $this->setPayment($p, 'paid')->assertSessionHasErrors('status');
    }

    public function test_user_crud_role_and_store(): void
    {
        $this->actingAs($this->admin());
        $staff = Role::where('name', 'staff')->value('id');
        $data = ['name' => 'Baru', 'email' => 'baru@itcare.test', 'role_id' => $staff, 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123', 'is_active' => 1];
        $this->post('/admin/users', $data)->assertSessionHasErrors('store_id');
        $this->post('/admin/users', $data + ['store_id' => 2])->assertSessionHasNoErrors();
        $u = $this->user('baru@itcare.test');
        $this->assertSame(2, $u->store_id);
        $this->assertNotSame('rahasia123', $u->password);
        $this->assertTrue(password_verify('rahasia123', $u->password));
        $this->post('/admin/users', $data + ['store_id' => 2])->assertSessionHasErrors('email');

        $hash = $u->password;
        $customer = Role::where('name', 'customer')->value('id');
        $this->put("/admin/users/{$u->id}", ['name' => 'Ubah', 'email' => 'baru@itcare.test', 'role_id' => $customer, 'store_id' => 2, 'is_active' => 1])->assertSessionHasNoErrors();
        $u->refresh();
        $this->assertNull($u->store_id);
        $this->assertSame($hash, $u->password);
        $this->patch("/admin/users/{$u->id}/toggle");
        $this->assertTrue($u->fresh()->isInactive());
        $this->delete("/admin/users/{$u->id}");
        $this->assertNull(User::find($u->id));

        $rina = $this->user('rina@itcare.test');
        $this->delete("/admin/users/{$rina->id}");
        $this->assertTrue($rina->fresh()->isInactive());
    }

    public function test_admin_cannot_remove_or_disable_self(): void
    {
        $a = $this->admin();
        $this->actingAs($a)->delete("/admin/users/{$a->id}")->assertSessionHasErrors('user');
        $this->patch("/admin/users/{$a->id}/toggle")->assertSessionHasErrors('user');
        $this->put("/admin/users/{$a->id}", ['name' => 'A', 'email' => $a->email, 'role_id' => $a->role_id])->assertSessionHasErrors('role_id');
        $this->assertFalse($a->fresh()->isInactive());
    }

    public function test_non_admin_and_guest_are_rejected(): void
    {
        $o = Order::first();
        $urls = [['get', '/admin/dashboard'], ['get', '/admin/inventories'], ['post', '/admin/inventories'], ['get', '/admin/orders'],
            ['get', "/admin/orders/{$o->id}"], ['patch', "/admin/orders/{$o->id}/status"], ['patch', "/admin/orders/{$o->id}/payment"],
            ['get', '/admin/users'], ['get', '/admin/users/create'], ['post', '/admin/users'], ['get', '/admin/users/1/edit'],
            ['put', '/admin/users/1'], ['delete', '/admin/users/1'], ['patch', '/admin/users/1/toggle']];
        foreach (['staff@itcare.test', 'teknisi@itcare.test', 'rina@itcare.test'] as $email) {
            foreach ($urls as [$m, $url]) $this->actingAs($this->user($email))->$m($url)->assertForbidden();
        }
        auth()->logout();
        foreach ($urls as [$m, $url]) $this->$m($url)->assertRedirect('/login');
    }

    public function test_pages_render_with_filters_and_real_chart_data(): void
    {
        $o = $this->checkout();
        $this->setPayment($o, 'paid');
        $this->actingAs($this->admin());
        $res = $this->get('/admin/dashboard?days=7')->assertOk()->assertSee('salesChart')->assertSee('serviceChart');
        $this->assertEquals((float) $o->total, array_sum($res->viewData('sales')['values'])); // seed 7 hari lalu di luar rentang
        $this->assertEquals($o->total + 980000, array_sum($this->get('/admin/dashboard?days=30')->viewData('sales')['values']));
        $this->get('/admin/dashboard?days=90')->assertOk();
        foreach (['/admin/inventories', '/admin/inventories?q=SSD&store_id=1&low=1&product_id=2', '/admin/inventories?form_product=1&form_store=1',
            '/admin/orders', '/admin/orders?q=Rina&status=paid&payment=paid&from=2020-01-01&to=2030-01-01', "/admin/orders/{$o->id}", '/admin/orders/1',
            '/admin/users', '/admin/users?q=Rina&role_id=1&active=1', '/admin/users/create', '/admin/users/2/edit',
            '/admin/products', '/notifications', '/admin/categories'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/admin/orders?q=Rina&from=2020-01-01&to=2020-01-02')->assertSee('Tidak ada pesanan');
        $this->get('/app/pesanan')->assertRedirect('/admin/orders');
    }

    public function test_empty_dashboard_and_product_form_logs_stock(): void
    {
        \DB::table('service_status_logs')->delete();
        \DB::table('service_tickets')->delete();
        \DB::table('service_bookings')->delete();
        $this->actingAs($this->admin())->get('/admin/dashboard')->assertOk()->assertSee('0 booking')->assertSee('0 tiket');
        $this->put('/admin/products/1', ['name' => 'Laptop Zenbook 14', 'sku' => 'LPT-ZB14', 'category_id' => 1, 'price' => 14500000,
            'warranty_months' => 24, 'is_active' => 1, 'stock' => [1 => 20, 2 => 12], 'stock_old' => [1 => 12, 2 => 12]])->assertSessionHasNoErrors();
        $this->assertSame(20, $this->stock());
        $this->assertDatabaseHas('stock_movements', ['type' => 'adjust', 'quantity' => 8]);
    }
}

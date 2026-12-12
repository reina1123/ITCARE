<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{OrderStatusLog, Role, StockMovement, Store, User};
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Hash};
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    private const STORE_ROLES = ['staff', 'technician'];

    public function index(Request $r)
    {
        $f = $r->validate(['q' => 'nullable|string|max:100', 'role_id' => 'nullable|integer', 'active' => 'nullable|in:0,1']);
        $q = trim($f['q'] ?? '');
        $users = User::with('role', 'store')
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('name', 'like', "%$q%")->orWhere('email', 'like', "%$q%")->orWhere('phone', 'like', "%$q%")))
            ->when($f['role_id'] ?? null, fn ($w, $v) => $w->where('role_id', $v))
            ->when(isset($f['active']), fn ($w) => $w->where('is_active', $f['active']))
            ->latest('id')->paginate(15)->withQueryString();

        return $this->page('admin.users.index', 'Pengguna & Role', 'Akun, role, dan penempatan toko.',
            compact('users', 'f') + ['roles' => Role::orderBy('id')->get()]);
    }

    public function create() { return $this->form(new User); }
    public function edit(User $user) { return $this->form($user); }
    public function store(Request $r) { return $this->save($r, new User); }
    public function update(Request $r, User $user) { return $this->save($r, $user); }

    private function form(User $target)
    {
        return $this->page('admin.users.form', $target->exists ? 'Ubah pengguna' : 'Tambah pengguna', 'Data akun, role, dan toko.', [
            'target' => $target, 'roles' => Role::orderBy('id')->get(), 'stores' => Store::orderBy('name')->get(),
        ]);
    }

    private function save(Request $r, User $target)
    {
        $role = Role::find($r->integer('role_id'));
        $needsStore = in_array($role?->name, self::STORE_ROLES, true);
        $self = $target->exists && $target->is($r->user());

        $d = $r->validate([
            'name' => 'required|string|max:150',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($target->id)],
            'phone' => ['nullable', 'regex:/^[0-9+\- ]{8,20}$/'],
            'role_id' => 'required|exists:roles,id',
            'store_id' => [Rule::requiredIf($needsStore), 'nullable', 'exists:stores,id'],
            'password' => [$target->exists ? 'nullable' : 'required', 'confirmed', Password::min(8)],
        ], [
            'name.required' => 'Nama wajib diisi.', 'email.required' => 'Email wajib diisi.', 'email.unique' => 'Email sudah terdaftar.',
            'phone.regex' => 'Nomor telepon tidak valid.', 'store_id.required' => 'Staff dan teknisi wajib punya toko.',
            'password.required' => 'Kata sandi wajib diisi.', 'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
        ]);

        $active = $r->boolean('is_active');
        if ($self && ((int) $d['role_id'] !== (int) $target->role_id || ! $active)) {
            return back()->withInput()->withErrors(['role_id' => 'Anda tidak bisa mengubah role atau menonaktifkan akun sendiri.']);
        }

        $target->forceFill([
            'name' => $d['name'], 'email' => $d['email'], 'phone' => $d['phone'] ?? null, 'role_id' => $d['role_id'],
            'store_id' => $needsStore ? $d['store_id'] : null, 'is_active' => $active,
        ]);
        if (! empty($d['password'])) {
            $target->password = Hash::make($d['password']);
            if (! $self) $target->remember_token = null;
        }
        $target->save();

        return redirect()->route('admin.users.index')->with('success', 'Pengguna disimpan.');
    }

    public function toggle(Request $r, User $user)
    {
        if ($user->is($r->user())) {
            return back()->withErrors(['user' => 'Anda tidak bisa menonaktifkan akun sendiri.']);
        }
        $user->forceFill(['is_active' => $user->isInactive()])->save();

        return back()->with('success', $user->is_active ? 'Akun diaktifkan.' : 'Akun dinonaktifkan.');
    }

    public function destroy(Request $r, User $user)
    {
        if ($user->is($r->user())) {
            return back()->withErrors(['user' => 'Anda tidak bisa menghapus akun sendiri.']);
        }
        if (! $this->hasHistory($user)) {
            try {
                DB::transaction(fn () => $user->delete());
                return redirect()->route('admin.users.index')->with('success', 'Pengguna dihapus.');
            } catch (QueryException $e) {
                report($e); // masih direferensikan tabel lain
                $user->refresh();
            }
        }
        $user->forceFill(['is_active' => false])->save();

        return back()->with('success', 'Pengguna punya riwayat data, jadi dinonaktifkan (tidak dihapus).');
    }

    private function hasHistory(User $u): bool
    {
        foreach (['orders', 'reviews', 'warrantyClaims', 'serviceBookings', 'productUnits', 'customerTickets', 'assignedTickets'] as $rel) {
            if ($u->$rel()->exists()) return true;
        }
        foreach (['service_tickets' => 'received_by', 'service_status_logs' => 'changed_by', 'warranty_claims' => 'reviewed_by',
            'warranty_claim_logs' => 'changed_by'] as $table => $column) {
            if (DB::table($table)->where($column, $u->id)->exists()) return true;
        }

        return StockMovement::where('user_id', $u->id)->exists() || OrderStatusLog::where('changed_by', $u->id)->exists();
    }
}

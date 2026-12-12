<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function role() { return $this->belongsTo(Role::class); }
    public function store() { return $this->belongsTo(Store::class); }
    public function addresses() { return $this->hasMany(UserAddress::class, 'user_id'); }
    public function orders() { return $this->hasMany(Order::class, 'user_id'); }
    public function reviews() { return $this->hasMany(Review::class, 'user_id'); }
    public function notifications() { return $this->hasMany(Notification::class, 'user_id'); }
    public function warrantyClaims() { return $this->hasMany(WarrantyClaim::class, 'user_id'); }
    public function serviceBookings() { return $this->hasMany(ServiceBooking::class, 'user_id'); }
    public function productUnits() { return $this->hasMany(ProductUnit::class, 'owner_id'); }
    public function customerTickets() { return $this->hasMany(ServiceTicket::class, 'customer_id'); }
    public function assignedTickets() { return $this->hasMany(ServiceTicket::class, 'technician_id'); }

    public function hasRole(string ...$roles): bool { return in_array($this->role?->name, $roles, true); }
    // null = kolom belum dimigrasi, dianggap aktif
    public function isInactive(): bool { return $this->is_active !== null && ! $this->is_active; }
}

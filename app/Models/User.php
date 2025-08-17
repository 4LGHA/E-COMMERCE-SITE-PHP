<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * User role constants
     */
    const ROLE_ADMIN = 'admin';
    const ROLE_VENDOR = 'vendor';
    const ROLE_LOGISTICS = 'logistics_partner';
    const ROLE_FINANCE = 'finance_team';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'role',
        'status',
        'email_verified_at',
        'profile_image',
        'business_name',
        'business_registration',
        'tax_id',
        'stripe_customer_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'status' => 'boolean',
    ];

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'id';
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Check if user is vendor
     */
    public function isVendor(): bool
    {
        return $this->role === self::ROLE_VENDOR;
    }

    /**
     * Check if user is logistics partner
     */
    public function isLogistics(): bool
    {
        return $this->role === self::ROLE_LOGISTICS;
    }

    /**
     * Check if user is finance team member
     */
    public function isFinance(): bool
    {
        return $this->role === self::ROLE_FINANCE;
    }

    /**
     * Get the dashboard route based on user role
     */
    public function getDashboardRoute(): string
    {
        return match($this->role) {
            self::ROLE_ADMIN => 'admin.dashboard',
            self::ROLE_VENDOR => 'vendor.dashboard',
            self::ROLE_LOGISTICS => 'logistics.dashboard',
            self::ROLE_FINANCE => 'finance.dashboard',
            default => 'dashboard',
        };
    }

    /**
     * Vendor relationship - if user is a vendor
     */
    public function vendor()
    {
        return $this->hasOne(Vendor::class);
    }

    /**
     * Logistics partner relationship - if user is logistics partner
     */
    public function logisticsPartner()
    {
        return $this->hasOne(LogisticsPartner::class);
    }

    /**
     * Finance team member relationship - if user is finance team
     */
    public function financeTeamMember()
    {
        return $this->hasOne(FinanceTeamMember::class);
    }

    /**
     * Get user's subscription if they are a vendor
     */
    public function subscription()
    {
        return $this->hasOne(VendorSubscription::class);
    }

    /**
     * Get user's earnings if they are a vendor
     */
    public function earnings()
    {
        return $this->hasMany(VendorEarning::class);
    }

    /**
     * Get user's products if they are a vendor
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Get user's orders if they are logistics partner
     */
    public function assignedOrders()
    {
        return $this->hasMany(Order::class, 'logistics_partner_id');
    }

    /**
     * Scope to filter by role
     */
    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    /**
     * Scope to filter active users
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}

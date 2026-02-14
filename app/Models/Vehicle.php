<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id',
        'plate',
        'type',
        'brand',
        'model',
        'fuel_type',
        'qr_token',
        'pin_hash',
        'status',
        'daily_limit',
        'monthly_limit',
        'per_transaction_limit',
        'pin_locked_until',
        'pin_failed_attempts',
    ];

    protected $hidden = [
        'pin_hash',
    ];

    protected $casts = [
        'pin_locked_until' => 'datetime',
        'daily_limit' => 'integer',
        'monthly_limit' => 'integer',
        'per_transaction_limit' => 'integer',
    ];

    public const STATUS_ACTIVE = 'active';
    public const STATUS_SUSPENDED = 'suspended';
    public const STATUS_LOCKED = 'locked';

    public const FUEL_DIESEL = 'diesel';
    public const FUEL_PETROL = 'petrol';

    public static function fuelTypeOptions(): array
    {
        return [
            self::FUEL_PETROL => __('Petrol'),
            self::FUEL_DIESEL => __('Diesel'),
        ];
    }

    /**
     * Generate a unique 4-digit code (1000-9999) for qr_token.
     */
    public static function generateUniqueQrToken(): string
    {
        $maxAttempts = 500;
        for ($i = 0; $i < $maxAttempts; $i++) {
            $code = (string) random_int(1000, 9999);
            if (! static::where('qr_token', $code)->exists()) {
                return $code;
            }
        }
        throw new \RuntimeException('Could not generate unique 4-digit vehicle code.');
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    public function wallet(): MorphOne
    {
        return $this->morphOne(Wallet::class, 'walletable');
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(VehicleAllocation::class, 'vehicle_id');
    }

    public function fuelTransactions(): HasMany
    {
        return $this->hasMany(FuelTransaction::class, 'vehicle_id');
    }

    public function isPinLocked(): bool
    {
        return $this->pin_locked_until && $this->pin_locked_until->isFuture();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class FuelTransaction extends Model
{
    protected $fillable = [
        'station_id',
        'attendant_id',
        'shift_id',
        'vehicle_id',
        'amount',
        'liters',
        'price_per_liter',
        'status',
        'idempotency_key',
    ];

    protected $casts = [
        'amount' => 'integer',
        'price_per_liter' => 'integer',
    ];

    public const STATUS_COMPLETED = 'completed';
    public const STATUS_REFUNDED = 'refunded';
    public const STATUS_DISPUTED = 'disputed';

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class, 'station_id');
    }

    public function attendant(): BelongsTo
    {
        return $this->belongsTo(Attendant::class, 'attendant_id');
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class, 'shift_id');
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    public function dispute(): HasOne
    {
        return $this->hasOne(Dispute::class, 'fuel_transaction_id');
    }
}

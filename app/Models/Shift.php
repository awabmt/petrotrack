<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shift extends Model
{
    protected $fillable = [
        'station_id',
        'attendant_id',
        'opened_at',
        'closed_at',
        'total_amount',
        'transaction_count',
        'closed_by',
    ];

    protected $casts = [
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
        'total_amount' => 'integer',
    ];

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class, 'station_id');
    }

    public function attendant(): BelongsTo
    {
        return $this->belongsTo(Attendant::class, 'attendant_id');
    }

    public function closedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    public function fuelTransactions(): HasMany
    {
        return $this->hasMany(FuelTransaction::class, 'shift_id');
    }

    public function isOpen(): bool
    {
        return $this->closed_at === null;
    }
}

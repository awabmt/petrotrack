<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleAllocation extends Model
{
    protected $fillable = [
        'vehicle_id',
        'amount_total',
        'days',
        'policy',
        'daily_cap',
        'start_date',
        'end_date',
        'next_run_at',
        'remaining_amount',
        'last_run_date',
        'is_active',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'next_run_at' => 'datetime',
        'last_run_date' => 'date',
        'amount_total' => 'integer',
        'remaining_amount' => 'integer',
        'daily_cap' => 'integer',
        'is_active' => 'boolean',
    ];

    public const POLICY_CARRY_OVER = 'carry_over';
    public const POLICY_USE_IT_OR_LOSE_IT = 'use_it_or_lose_it';

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dispute extends Model
{
    protected $fillable = [
        'fuel_transaction_id',
        'reason',
        'status',
        'resolution',
        'refund_amount',
        'resolution_notes',
        'created_by',
        'resolved_by',
        'resolved_at',
    ];

    protected $casts = [
        'refund_amount' => 'integer',
        'resolved_at' => 'datetime',
    ];

    public const STATUS_OPEN = 'open';
    public const STATUS_UNDER_REVIEW = 'under_review';
    public const STATUS_RESOLVED = 'resolved';
    public const STATUS_REJECTED = 'rejected';

    public const RESOLUTION_REFUND = 'refund';
    public const RESOLUTION_PARTIAL_REFUND = 'partial_refund';
    public const RESOLUTION_NO_ACTION = 'no_action';

    public function fuelTransaction(): BelongsTo
    {
        return $this->belongsTo(FuelTransaction::class, 'fuel_transaction_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function resolvedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
}

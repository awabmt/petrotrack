<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StationRequest extends Model
{
    protected $fillable = [
        'order_number',
        'station_name',
        'station_name_ar',
        'email',
        'phone',
        'address',
        'city',
        'contact_name',
        'contact_name_ar',
        'terms_accepted_at',
        'status',
        'rejection_reason',
        'processed_by',
        'processed_at',
        'station_id',
    ];

    protected $casts = [
        'terms_accepted_at' => 'datetime',
        'processed_at' => 'datetime',
    ];

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    public function processedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}

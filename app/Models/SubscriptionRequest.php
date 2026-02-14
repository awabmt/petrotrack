<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubscriptionRequest extends Model
{
    protected $fillable = [
        'order_number',
        'subscription_plan_id',
        'requester_type',
        'requester_name',
        'requester_name_ar',
        'email',
        'phone',
        'address',
        'tax_id',
        'company_name',
        'company_name_ar',
        'amount_paid_sdg',
        'bank_reference',
        'proof_path',
        'transfer_notes',
        'status',
        'rejection_reason',
        'processed_by',
        'processed_at',
        'organization_id',
    ];

    protected $casts = [
        'processed_at' => 'datetime',
        'amount_paid_sdg' => 'integer',
    ];

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public function plan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlan::class, 'subscription_plan_id');
    }

    public function processedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }
}

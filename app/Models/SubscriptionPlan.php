<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubscriptionPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_ar',
        'slug',
        'duration_days',
        'price_sdg',
        'vehicle_limit',
        'user_limit',
        'is_active',
        'limits_metadata',
    ];

    protected $casts = [
        'limits_metadata' => 'array',
        'is_active' => 'boolean',
    ];

    public function subscriptionRequests(): HasMany
    {
        return $this->hasMany(SubscriptionRequest::class, 'subscription_plan_id');
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class, 'subscription_plan_id');
    }

    /** Maximum vehicles allowed (null = unlimited). */
    public function getVehicleLimit(): ?int
    {
        return $this->vehicle_limit;
    }

    /** Maximum users per organization (null = unlimited). */
    public function getUserLimit(): ?int
    {
        return $this->user_limit;
    }

    /** Check if plan allows a feature from limits_metadata. */
    public function allowsFeature(string $feature): bool
    {
        $meta = $this->limits_metadata ?? [];
        return (bool) ($meta[$feature] ?? false);
    }

    /** Human-readable privilege list for display. */
    public function getPrivilegesList(): array
    {
        $list = [];
        $v = $this->vehicle_limit;
        $list[] = $v === null ? __('Unlimited vehicles') : __('Up to :n vehicles', ['n' => $v]);
        $u = $this->user_limit;
        if ($u !== null) {
            $list[] = __('Up to :n users', ['n' => $u]);
        }
        $meta = $this->limits_metadata ?? [];
        if (!empty($meta['can_export_pdf'])) {
            $list[] = __('Export PDF reports');
        }
        if (!empty($meta['can_export_excel'])) {
            $list[] = __('Export Excel reports');
        }
        if (!empty($meta['api_access'])) {
            $list[] = __('API access');
        }
        if (!empty($meta['support_level']) && $meta['support_level'] !== 'email') {
            $list[] = __('Priority support');
        }
        return $list;
    }
}

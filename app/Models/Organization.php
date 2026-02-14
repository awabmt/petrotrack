<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Organization extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_code',
        'type',
        'name',
        'name_ar',
        'email',
        'phone',
        'address',
        'tax_id',
        'meta',
        'is_active',
    ];

    protected $casts = [
        'meta' => 'array',
        'is_active' => 'boolean',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'organization_id');
    }

    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class, 'organization_id');
    }

    public function wallet(): MorphOne
    {
        return $this->morphOne(Wallet::class, 'walletable');
    }

    public function subscriptionRequests(): HasMany
    {
        return $this->hasMany(SubscriptionRequest::class, 'organization_id');
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class, 'organization_id');
    }

    public function deposits(): HasMany
    {
        return $this->hasMany(Deposit::class, 'organization_id');
    }

    public function activeSubscription(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Subscription::class, 'organization_id')
            ->where('status', 'active')
            ->where('ends_at', '>', now());
    }

    /** Current active plan from subscription (null if no active subscription). */
    public function currentPlan(): ?SubscriptionPlan
    {
        $sub = $this->activeSubscription;
        return $sub ? $sub->plan : null;
    }

    /** Vehicle limit from current plan (0 if no plan, null = unlimited). */
    public function vehicleLimit(): ?int
    {
        $plan = $this->currentPlan();
        if (!$plan) {
            return 0;
        }
        return $plan->getVehicleLimit();
    }

    /** Whether the organization can add more vehicles under plan limit. */
    public function canAddVehicle(): bool
    {
        $limit = $this->vehicleLimit();
        if ($limit === 0) {
            return false;
        }
        if ($limit === null) {
            return true; // unlimited
        }
        return $this->vehicles()->count() < $limit;
    }

    /** Current vehicle count. */
    public function vehiclesCount(): int
    {
        return $this->vehicles()->count();
    }

    /** Whether current plan allows a feature (e.g. can_export_pdf, api_access). */
    public function planAllowsFeature(string $feature): bool
    {
        $plan = $this->currentPlan();
        return $plan ? $plan->allowsFeature($feature) : false;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Station extends Model
{
    use HasFactory;

    protected $fillable = [
        'station_code',
        'name',
        'name_ar',
        'email',
        'phone',
        'address',
        'city',
        'bank_accounts',
        'is_active',
    ];

    protected $casts = [
        'bank_accounts' => 'array',
        'is_active' => 'boolean',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'station_id');
    }

    public function attendants(): HasMany
    {
        return $this->hasMany(Attendant::class, 'station_id');
    }

    public function wallet(): MorphOne
    {
        return $this->morphOne(Wallet::class, 'walletable');
    }

    public function shifts(): HasMany
    {
        return $this->hasMany(Shift::class, 'station_id');
    }

    public function fuelTransactions(): HasMany
    {
        return $this->hasMany(FuelTransaction::class, 'station_id');
    }

    public function settlementRequests(): HasMany
    {
        return $this->hasMany(SettlementRequest::class, 'station_id');
    }
}

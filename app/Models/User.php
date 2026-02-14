<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasRoles, Notifiable;

    protected $fillable = [
        'name',
        'name_ar',
        'email',
        'phone',
        'password',
        'organization_id',
        'station_id',
        'locale',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    public function organization(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    public function station(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Station::class, 'station_id');
    }

    public function attendant(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Attendant::class, 'user_id');
    }

    public function isCustomer(): bool
    {
        return $this->organization_id !== null;
    }

    public function isStationUser(): bool
    {
        return $this->station_id !== null;
    }

    public function isAttendant(): bool
    {
        return $this->attendant()->exists();
    }
}

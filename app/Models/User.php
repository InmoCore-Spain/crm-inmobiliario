<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, BelongsToTenant;

    protected $guarded = ['id'];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function properties(): HasMany
    {
        return $this->hasMany(Property::class, 'agent_id');
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class, 'assigned_agent_id');
    }

    public function deals(): HasMany
    {
        return $this->hasMany(Deal::class, 'assigned_agent_id');
    }

    public function propertyVisits(): HasMany
    {
        return $this->hasMany(PropertyVisit::class, 'agent_id');
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function isAgencyDirector(): bool
    {
        return $this->role === 'agency_director' || $this->role === 'superadmin';
    }

    public function isAgent(): bool
    {
        return in_array($this->role, ['agent', 'agency_director', 'superadmin']);
    }

    public function isCoordinator(): bool
    {
        return $this->role === 'coordinator';
    }
}

<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Property extends Model
{
    use HasFactory, SoftDeletes, BelongsToTenant;

    protected $guarded = ['id'];

    protected $casts = [
        'price' => 'decimal:2',
        'original_price' => 'decimal:2',
        'community_fee_monthly' => 'decimal:2',
        'ibi_annual' => 'decimal:2',
        'agency_fee_percentage' => 'decimal:2',
        'agency_fee_fixed' => 'decimal:2',
        'energy_emissions' => 'decimal:2',
        'energy_consumption' => 'decimal:2',
        'is_exclusive' => 'boolean',
        'exclusive_expires_at' => 'date',
        'has_elevator' => 'boolean',
        'has_terrace' => 'boolean',
        'has_parking' => 'boolean',
        'has_storage_room' => 'boolean',
        'has_swimming_pool' => 'boolean',
        'has_air_conditioning' => 'boolean',
        'is_featured' => 'boolean',
        'is_public' => 'boolean',
    ];

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class)->orderBy('order', 'asc');
    }

    public function mainImage(): HasOne
    {
        return $this->hasOne(PropertyImage::class)->ofMany([
            'is_main' => 'max',
            'order' => 'min',
            'id' => 'min',
        ]);
    }

    public function features(): HasMany
    {
        return $this->hasMany(PropertyFeature::class);
    }

    public function visits(): HasMany
    {
        return $this->hasMany(PropertyVisit::class);
    }

    public function deals(): HasMany
    {
        return $this->hasMany(Deal::class);
    }

    // Accessors
    public function getFormattedPriceAttribute(): string
    {
        return number_format($this->price, 0, ',', '.') . ' €';
    }

    public function getPricePerMeterAttribute(): string
    {
        if ($this->built_meters > 0) {
            $ppm = $this->price / $this->built_meters;
            return number_format($ppm, 0, ',', '.') . ' €/m²';
        }
        return '—';
    }

    public function getCatastroUrlAttribute(): ?string
    {
        if (! $this->cadastral_reference) {
            return null;
        }

        return "https://www1.sedecatastro.gob.es/CYCElectronico/OVCConsultaNumeroFinca.aspx?refcat=" . urlencode($this->cadastral_reference);
    }

    // Scopes
    public function scopePublicVisible(Builder $query): Builder
    {
        return $query->where('is_public', true)
                     ->whereIn('status', ['disponible', 'reservado', 'arras']);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }
}


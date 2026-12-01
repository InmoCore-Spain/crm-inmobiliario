<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Demand extends Model
{
    use HasFactory, BelongsToTenant;

    protected $guarded = ['id'];

    protected $casts = [
        'property_types' => 'array',
        'preferred_locations' => 'array',
        'min_price' => 'decimal:2',
        'max_price' => 'decimal:2',
        'requires_elevator' => 'boolean',
        'requires_terrace' => 'boolean',
        'requires_parking' => 'boolean',
    ];

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_agent_id');
    }

    /**
     * Builds the query to match properties that fit this demand
     */
    public function matchPropertiesQuery(): Builder
    {
        $query = Property::query()->publicVisible();

        if ($this->operation_type) {
            $query->where('operation_type', $this->operation_type);
        }

        if (! empty($this->property_types)) {
            $query->whereIn('property_type', $this->property_types);
        }

        if ($this->min_price) {
            $query->where('price', '>=', $this->min_price);
        }

        if ($this->max_price) {
            $query->where('price', '<=', $this->max_price);
        }

        if ($this->min_bedrooms) {
            $query->where('bedrooms', '>=', $this->min_bedrooms);
        }

        if ($this->min_bathrooms) {
            $query->where('bathrooms', '>=', $this->min_bathrooms);
        }

        if ($this->min_meters) {
            $query->where('built_meters', '>=', $this->min_meters);
        }

        if ($this->requires_elevator) {
            $query->where('has_elevator', true);
        }

        if ($this->requires_terrace) {
            $query->where('has_terrace', true);
        }

        if ($this->requires_parking) {
            $query->where('has_parking', true);
        }

        if (! empty($this->preferred_locations)) {
            $query->where(function ($sub) {
                foreach ($this->preferred_locations as $loc) {
                    $sub->orWhere('neighborhood', 'LIKE', "%{$loc}%")
                        ->orWhere('district', 'LIKE', "%{$loc}%")
                        ->orWhere('city', 'LIKE', "%{$loc}%");
                }
            });
        }

        return $query;
    }
}


<?php

namespace App\Livewire\Backoffice;

use App\Models\Demand;
use App\Models\Property;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class PropertyManager extends Component
{
    use WithPagination;

    // Filtros de búsqueda
    public string $search = '';
    public string $typeFilter = '';
    public string $operationFilter = '';
    public string $neighborhoodFilter = '';
    public string $priceRangeFilter = '';
    public string $bedroomsFilter = '';
    public string $energyRatingFilter = '';
    public string $statusFilter = '';
    public bool $onlyMatchingFilter = false;

    // Modo de vista: 'grid' o 'list'
    public string $viewMode = 'grid';

    // Modal de Alta Rápida de Inmueble
    public bool $showCreateModal = false;
    // Modal de Edición de Inmueble (CRUD Update)
    public bool $showEditModal = false;
    public ?int $editingPropertyId = null;
    public string $edit_reference = '';
    public string $edit_cadastral_reference = '';
    public string $edit_title = '';
    public string $edit_description = '';
    public string $edit_property_type = 'piso';
    public string $edit_operation_type = 'venta';
    public string $edit_status = 'disponible';
    public ?float $edit_price = null;
    public ?int $edit_built_meters = null;
    public int $edit_bedrooms = 3;
    public int $edit_bathrooms = 2;
    public string $edit_neighborhood = '';
    public string $edit_city = 'Madrid';
    public ?float $edit_ibi_annual = null;
    public ?float $edit_community_fee_monthly = null;
    public string $edit_energy_certificate_rating = 'B';
    public bool $edit_is_exclusive = true;
    public bool $edit_is_featured = false;
    public ?string $edit_main_image_url = null;

    // Modal de Borrado de Inmueble (CRUD Delete)
    public bool $showDeleteModal = false;
    public ?int $deletingPropertyId = null;
    public ?string $deletingPropertyTitle = null;
    public ?string $deletingPropertyRef = null;

    public string $reference = '';
    public string $cadastral_reference = '';
    public string $title = '';
    public string $property_type = 'piso';
    public string $operation_type = 'venta';
    public string $status = 'disponible';
    public ?float $price = null;
    public ?int $built_meters = null;
    public int $bedrooms = 3;
    public int $bathrooms = 2;
    public string $neighborhood = '';
    public string $city = 'Madrid';
    public ?float $ibi_annual = null;
    public ?float $community_fee_monthly = null;
    public string $energy_certificate_rating = 'B';
    public bool $is_exclusive = true;

    protected $rules = [
        'reference' => 'required|string|max:50',
        'title' => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
        'built_meters' => 'required|integer|min:1',
        'property_type' => 'required|string',
        'operation_type' => 'required|string',
    ];

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingTypeFilter(): void { $this->resetPage(); }
    public function updatingOperationFilter(): void { $this->resetPage(); }
    public function updatingNeighborhoodFilter(): void { $this->resetPage(); }
    public function updatingPriceRangeFilter(): void { $this->resetPage(); }
    public function updatingBedroomsFilter(): void { $this->resetPage(); }
    public function updatingEnergyRatingFilter(): void { $this->resetPage(); }
    public function updatingStatusFilter(): void { $this->resetPage(); }

    public function toggleMatchingFilter(): void
    {
        $this->onlyMatchingFilter = ! $this->onlyMatchingFilter;
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset([
            'search',
            'typeFilter',
            'operationFilter',
            'neighborhoodFilter',
            'priceRangeFilter',
            'bedroomsFilter',
            'energyRatingFilter',
            'statusFilter',
            'onlyMatchingFilter',
        ]);
        $this->resetPage();
    }

    public function setViewMode(string $mode): void
    {
        $this->viewMode = $mode;
    }

    public function openCreateModal(): void
    {
        $this->reference = 'REF-' . rand(300, 999);
        $this->reset(['title', 'price', 'built_meters', 'cadastral_reference', 'ibi_annual', 'community_fee_monthly']);
        $this->city = auth()->user()?->agency?->city ?: 'Madrid';
        $this->showCreateModal = true;
    }

    public function saveProperty(): void
    {
        $this->validate();

        $agent = User::where('role', 'agent')->first() ?? auth()->user();

        Property::create([
            'agency_id' => auth()->user()?->agency_id,
            'agent_id' => $agent?->id,
            'reference' => $this->reference,
            'cadastral_reference' => $this->cadastral_reference ?: null,
            'title' => $this->title,
            'slug' => Str::slug($this->title) . '-' . rand(100, 999),
            'description' => null,
            'property_type' => $this->property_type,
            'operation_type' => $this->operation_type,
            'status' => $this->status,
            'price' => $this->price,
            'built_meters' => $this->built_meters,
            'bedrooms' => $this->bedrooms,
            'bathrooms' => $this->bathrooms,
            'neighborhood' => $this->neighborhood ?: null,
            'city' => $this->city,
            'province' => auth()->user()?->agency?->province ?: $this->city,
            'ibi_annual' => $this->ibi_annual,
            'community_fee_monthly' => $this->community_fee_monthly,
            'energy_certificate_rating' => $this->energy_certificate_rating,
            'is_exclusive' => $this->is_exclusive,
            'is_public' => true,
        ]);

        $this->showCreateModal = false;
        session()->flash('success', 'Inmueble dado de alta con éxito en el catálogo.');
    }

    // ==========================================
    // CRUD: EDITAR / MODIFICAR INMUEBLE (UPDATE)
    // ==========================================
    public function openEditModal(int $id): void
    {
        $prop = Property::with('mainImage')->findOrFail($id);

        $this->editingPropertyId = $prop->id;
        $this->edit_reference = $prop->reference;
        $this->edit_cadastral_reference = $prop->cadastral_reference ?? '';
        $this->edit_title = $prop->title;
        $this->edit_description = $prop->description ?? '';
        $this->edit_property_type = $prop->property_type;
        $this->edit_operation_type = $prop->operation_type;
        $this->edit_status = $prop->status;
        $this->edit_price = (float) $prop->price;
        $this->edit_built_meters = (int) $prop->built_meters;
        $this->edit_bedrooms = (int) $prop->bedrooms;
        $this->edit_bathrooms = (int) $prop->bathrooms;
        $this->edit_neighborhood = $prop->neighborhood ?? '';
        $this->edit_city = $prop->city ?? 'Madrid';
        $this->edit_ibi_annual = $prop->ibi_annual ? (float) $prop->ibi_annual : null;
        $this->edit_community_fee_monthly = $prop->community_fee_monthly ? (float) $prop->community_fee_monthly : null;
        $this->edit_energy_certificate_rating = $prop->energy_certificate_rating ?? 'en_tramite';
        $this->edit_is_exclusive = (bool) $prop->is_exclusive;
        $this->edit_is_featured = (bool) $prop->is_featured;
        $this->edit_main_image_url = $prop->mainImage?->url ?? '';

        $this->showEditModal = true;
    }

    public function updateProperty(): void
    {
        $this->validate([
            'edit_reference' => 'required|string|max:50',
            'edit_title' => 'required|string|max:255',
            'edit_price' => 'required|numeric|min:0',
            'edit_built_meters' => 'required|integer|min:1',
            'edit_property_type' => 'required|string',
            'edit_operation_type' => 'required|string',
        ]);

        $prop = Property::findOrFail($this->editingPropertyId);

        $prop->update([
            'reference' => $this->edit_reference,
            'cadastral_reference' => $this->edit_cadastral_reference ?: null,
            'title' => $this->edit_title,
            'description' => $this->edit_description ?: $prop->description,
            'property_type' => $this->edit_property_type,
            'operation_type' => $this->edit_operation_type,
            'status' => $this->edit_status,
            'price' => $this->edit_price,
            'built_meters' => $this->edit_built_meters,
            'bedrooms' => $this->edit_bedrooms,
            'bathrooms' => $this->edit_bathrooms,
            'neighborhood' => $this->edit_neighborhood ?: $prop->neighborhood,
            'city' => $this->edit_city,
            'ibi_annual' => $this->edit_ibi_annual,
            'community_fee_monthly' => $this->edit_community_fee_monthly,
            'energy_certificate_rating' => $this->edit_energy_certificate_rating,
            'is_exclusive' => $this->edit_is_exclusive,
            'is_featured' => $this->edit_is_featured,
        ]);

        if (! empty($this->edit_main_image_url)) {
            $mainImg = $prop->mainImage;
            if ($mainImg) {
                $mainImg->update(['url' => $this->edit_main_image_url]);
            } else {
                $prop->images()->create([
                    'url' => $this->edit_main_image_url,
                    'is_main' => true,
                    'order' => 0,
                ]);
            }
        }

        $this->showEditModal = false;
        session()->flash('success', "Inmueble {$prop->reference} actualizado con éxito.");
    }

    // ==========================================
    // CRUD: ELIMINAR / BORRAR INMUEBLE (DELETE)
    // ==========================================
    public function confirmDelete(int $id): void
    {
        $prop = Property::findOrFail($id);
        $this->deletingPropertyId = $prop->id;
        $this->deletingPropertyTitle = $prop->title;
        $this->deletingPropertyRef = $prop->reference;
        $this->showDeleteModal = true;
    }

    public function deleteProperty(): void
    {
        if ($this->deletingPropertyId) {
            $prop = Property::findOrFail($this->deletingPropertyId);
            $ref = $prop->reference;
            $prop->delete();

            $this->showDeleteModal = false;
            $this->deletingPropertyId = null;
            session()->flash('success', "Inmueble {$ref} eliminado con éxito de la cartera.");
        }
    }

    // ==========================================
    // ACCIÓN DIRECTA: DESTACAR EN PORTADA
    // ==========================================
    public function toggleFeatured(int $id): void
    {
        $prop = Property::findOrFail($id);
        $prop->is_featured = ! $prop->is_featured;
        $prop->save();

        session()->flash('success', $prop->is_featured
            ? "Inmueble {$prop->reference} marcado como DESTACADO en la portada del portal."
            : "Inmueble {$prop->reference} retirado de destacados de portada.");
    }

    public function render()
    {
        // Métricas reales de la cartera general
        $totalPortfolioCount = Property::count();
        $totalPortfolioValue = (float) Property::sum('price');
        $saleCount = Property::where('operation_type', 'venta')->count();
        $rentCount = Property::where('operation_type', 'alquiler')->count();
        $exclusiveCount = Property::where('is_exclusive', true)->count();

        $validatedLegalCount = Property::whereNotNull('energy_certificate_rating')
            ->whereNotIn('energy_certificate_rating', ['', 'en_tramite'])
            ->whereNotNull('registry_number')
            ->where('registry_number', '!=', '')
            ->count();

        $ceePendingCount = Property::where(function ($q) {
            $q->whereNull('energy_certificate_rating')
                ->orWhere('energy_certificate_rating', '')
                ->orWhere('energy_certificate_rating', 'en_tramite');
        })->count();

        $activeDemands = Demand::where('status', 'activa')->get();
        $activeDemandsCount = $activeDemands->count();

        $availableNeighborhoods = Property::whereNotNull('neighborhood')
            ->where('neighborhood', '!=', '')
            ->distinct()
            ->orderBy('neighborhood')
            ->pluck('neighborhood');

        // Consulta filtrada
        $query = Property::query()->with(['agent', 'mainImage']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'LIKE', "%{$this->search}%")
                    ->orWhere('reference', 'LIKE', "%{$this->search}%")
                    ->orWhere('cadastral_reference', 'LIKE', "%{$this->search}%")
                    ->orWhere('address', 'LIKE', "%{$this->search}%")
                    ->orWhere('neighborhood', 'LIKE', "%{$this->search}%");
            });
        }

        if ($this->typeFilter) {
            $query->where('property_type', $this->typeFilter);
        }

        if ($this->operationFilter) {
            $query->where('operation_type', $this->operationFilter);
        }

        if ($this->neighborhoodFilter) {
            $query->where('neighborhood', 'LIKE', "%{$this->neighborhoodFilter}%");
        }

        if ($this->bedroomsFilter) {
            $query->where('bedrooms', '>=', (int) $this->bedroomsFilter);
        }

        if ($this->energyRatingFilter) {
            if ($this->energyRatingFilter === 'E') {
                $query->whereIn('energy_certificate_rating', ['E', 'F', 'G']);
            } else {
                $query->where('energy_certificate_rating', $this->energyRatingFilter);
            }
        }

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        if ($this->priceRangeFilter) {
            if ($this->priceRangeFilter === 'under_500k') {
                $query->where('price', '<', 500000);
            } elseif ($this->priceRangeFilter === '500k_1m') {
                $query->whereBetween('price', [500000, 1000000]);
            } elseif ($this->priceRangeFilter === '1m_2.5m') {
                $query->whereBetween('price', [1000000, 2500000]);
            } elseif ($this->priceRangeFilter === 'above_2.5m') {
                $query->where('price', '>', 2500000);
            }
        }

        if ($this->onlyMatchingFilter) {
            $matchingIds = (clone $query)->get()->filter(
                fn (Property $p) => $this->countMatchingDemands($p, $activeDemands) > 0
            )->pluck('id');
            $query->whereIn('id', $matchingIds);
        }

        $properties = $query->latest()->paginate(6);

        $matchingCounts = [];
        foreach ($properties as $prop) {
            $matchingCounts[$prop->id] = $this->countMatchingDemands($prop, $activeDemands);
        }

        $hasActiveFilters = (bool) ($this->search || $this->typeFilter || $this->operationFilter
            || $this->neighborhoodFilter || $this->priceRangeFilter || $this->bedroomsFilter
            || $this->energyRatingFilter || $this->statusFilter || $this->onlyMatchingFilter);

        return view('livewire.backoffice.property-manager', [
            'properties' => $properties,
            'matchingCounts' => $matchingCounts,
            'totalPortfolioCount' => $totalPortfolioCount,
            'totalPortfolioValue' => $totalPortfolioValue,
            'saleCount' => $saleCount,
            'rentCount' => $rentCount,
            'exclusiveCount' => $exclusiveCount,
            'validatedLegalCount' => $validatedLegalCount,
            'ceePendingCount' => $ceePendingCount,
            'activeDemandsCount' => $activeDemandsCount,
            'availableNeighborhoods' => $availableNeighborhoods,
            'hasActiveFilters' => $hasActiveFilters,
        ])->layout('layouts.backoffice');
    }

    private function countMatchingDemands(Property $property, Collection $activeDemands): int
    {
        $count = 0;

        foreach ($activeDemands as $demand) {
            if ($demand->operation_type && $demand->operation_type !== $property->operation_type) {
                continue;
            }
            if (! empty($demand->property_types) && ! in_array($property->property_type, $demand->property_types, true)) {
                continue;
            }
            if ($demand->min_price && (float) $property->price < (float) $demand->min_price) {
                continue;
            }
            if ($demand->max_price && (float) $property->price > (float) $demand->max_price) {
                continue;
            }
            if ($demand->min_bedrooms && (int) $property->bedrooms < (int) $demand->min_bedrooms) {
                continue;
            }
            if ($demand->min_bathrooms && (int) $property->bathrooms < (int) $demand->min_bathrooms) {
                continue;
            }
            if ($demand->min_meters && (int) $property->built_meters < (int) $demand->min_meters) {
                continue;
            }
            if ($demand->requires_elevator && ! $property->has_elevator) {
                continue;
            }
            if ($demand->requires_terrace && ! $property->has_terrace) {
                continue;
            }
            if ($demand->requires_parking && ! $property->has_parking) {
                continue;
            }
            if (! empty($demand->preferred_locations)) {
                $haystack = mb_strtolower(trim("{$property->neighborhood} {$property->district} {$property->city}"));
                $matched = false;
                foreach ($demand->preferred_locations as $loc) {
                    if ($loc && str_contains($haystack, mb_strtolower((string) $loc))) {
                        $matched = true;
                        break;
                    }
                }
                if (! $matched) {
                    continue;
                }
            }

            $count++;
        }

        return $count;
    }
}

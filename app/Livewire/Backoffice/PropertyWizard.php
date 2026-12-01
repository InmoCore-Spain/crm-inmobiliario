<?php

namespace App\Livewire\Backoffice;

use App\Models\Property;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class PropertyWizard extends Component
{
    use WithFileUploads;

    public int $currentStep = 1;

    // Paso 1: Localización, Catastro y Clasificación
    public string $reference = '';
    public string $cadastral_reference = '';
    public string $title = '';
    public string $property_type = 'piso';
    public string $operation_type = 'venta';
    public string $address = '';
    public string $street_number = '';
    public string $postal_code = '';
    public string $neighborhood = '';
    public string $district = '';
    public string $city = 'Madrid';
    public string $province = 'Madrid';
    public ?float $latitude = null;
    public ?float $longitude = null;

    // Paso 2: Características Técnicas
    public ?int $built_meters = null;
    public ?int $usable_meters = null;
    public ?int $plot_meters = null;
    public int $bedrooms = 3;
    public int $bathrooms = 2;
    public string $floor = '';
    public ?int $year_built = null;
    public string $conservation_status = 'buen_estado';
    public bool $has_elevator = false;
    public bool $has_terrace = false;
    public bool $has_parking = false;
    public bool $has_storage_room = false;
    public bool $has_swimming_pool = false;
    public bool $has_air_conditioning = false;

    // Paso 3: Condiciones Económicas
    public ?float $price = null;
    public ?float $original_price = null;
    public ?float $agency_fee_percentage = 4.00;
    public ?float $agency_fee_fixed = null;
    public ?float $ibi_annual = null;
    public ?float $community_fee_monthly = null;
    public bool $is_exclusive = true;
    public ?string $exclusive_expires_at = null;
    public string $status = 'disponible';

    // Paso 4: Expediente Legal & CEE
    public string $energy_certificate_rating = 'en_tramite';
    public ?float $energy_consumption = null;
    public ?float $energy_emissions = null;
    public string $registry_number = '';
    public string $description = '';

    // Paso 5: Multimedia & Portales
    public array $uploadedImages = [];
    public string $mainImageUrl = '';
    public bool $is_public = true;
    public bool $is_featured = false;

    public function mount(): void
    {
        $agency = auth()->user()?->agency;
        $this->reference = 'REF-' . strtoupper(Str::random(5));
        if ($agency?->city) {
            $this->city = $agency->city;
        }
        if ($agency?->province) {
            $this->province = $agency->province;
        }
        if ($agency?->default_commission_percentage) {
            $this->agency_fee_percentage = (float) $agency->default_commission_percentage;
        }
        $this->exclusive_expires_at = now()->addMonths(6)->format('Y-m-d');
    }

    public function validateCatastro(): void
    {
        $clean = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $this->cadastral_reference));
        $this->cadastral_reference = $clean;

        if (strlen($clean) === 20) {
            session()->flash('success', "Referencia catastral {$clean} con formato oficial válido (20 caracteres). Puedes abrirla directamente en la Sede del Catastro.");
        } elseif (strlen($clean) > 0) {
            $this->addError('cadastral_reference', 'La referencia catastral oficial en España debe tener exactamente 20 caracteres alfanuméricos.');
        } else {
            $this->addError('cadastral_reference', 'Introduce una referencia catastral para validarla.');
        }
    }

    public function setStep(int $step): void
    {
        if ($step >= 1 && $step <= 5) {
            $this->currentStep = $step;
        }
    }

    public function nextStep(): void
    {
        if ($this->currentStep === 1) {
            $this->validate([
                'reference' => 'required|string|max:50',
                'property_type' => 'required|in:piso,atico,duplex,chalet,villa,finca,oficina,local,edificio',
                'operation_type' => 'required|in:venta,alquiler,traspaso',
                'city' => 'required|string|max:100',
            ]);
        } elseif ($this->currentStep === 2) {
            $this->validate([
                'built_meters' => 'required|integer|min:1',
                'bedrooms' => 'required|integer|min:0',
                'bathrooms' => 'required|integer|min:0',
            ]);
        } elseif ($this->currentStep === 3) {
            $this->validate([
                'price' => 'required|numeric|min:1',
            ]);
        }

        if ($this->currentStep < 5) {
            $this->currentStep++;
        } else {
            $this->saveProperty();
        }
    }

    public function previousStep(): void
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function saveDraft()
    {
        return $this->persistProperty(asDraft: true);
    }

    public function saveProperty()
    {
        $this->validate([
            'reference' => 'required|string|max:50',
            'property_type' => 'required|in:piso,atico,duplex,chalet,villa,finca,oficina,local,edificio',
            'operation_type' => 'required|in:venta,alquiler,traspaso',
            'city' => 'required|string|max:100',
            'built_meters' => 'required|integer|min:1',
            'price' => 'required|numeric|min:1',
            'uploadedImages.*' => 'nullable|image|max:5120',
        ]);

        return $this->persistProperty(asDraft: false);
    }

    private function persistProperty(bool $asDraft)
    {
        $resolvedTitle = trim($this->title);
        if ($resolvedTitle === '') {
            $zone = $this->neighborhood ?: ($this->district ?: $this->city);
            $resolvedTitle = ucfirst($this->property_type) . ' en ' . $zone;
        }

        $property = Property::create([
            'agency_id' => auth()->user()?->agency_id ?? 1,
            'agent_id' => auth()->id(),
            'reference' => trim($this->reference) ?: ('REF-' . strtoupper(Str::random(5))),
            'cadastral_reference' => $this->cadastral_reference ? strtoupper(trim($this->cadastral_reference)) : null,
            'title' => $resolvedTitle,
            'slug' => Str::slug($resolvedTitle) . '-' . strtolower(Str::random(4)),
            'description' => $this->description ?: null,
            'property_type' => $this->property_type,
            'operation_type' => $this->operation_type,
            'status' => $this->status,
            'price' => $this->price ?? 0,
            'original_price' => $this->original_price,
            'community_fee_monthly' => $this->community_fee_monthly,
            'ibi_annual' => $this->ibi_annual,
            'agency_fee_percentage' => $this->agency_fee_percentage,
            'agency_fee_fixed' => $this->agency_fee_fixed,
            'energy_certificate_rating' => $this->energy_certificate_rating,
            'energy_consumption' => $this->energy_consumption,
            'energy_emissions' => $this->energy_emissions,
            'is_exclusive' => $this->is_exclusive,
            'exclusive_expires_at' => $this->is_exclusive && $this->exclusive_expires_at ? $this->exclusive_expires_at : null,
            'registry_number' => $this->registry_number ?: null,
            'built_meters' => $this->built_meters ?? 1,
            'usable_meters' => $this->usable_meters,
            'plot_meters' => $this->plot_meters,
            'bedrooms' => $this->bedrooms,
            'bathrooms' => $this->bathrooms,
            'floor' => $this->floor ?: null,
            'has_elevator' => $this->has_elevator,
            'has_terrace' => $this->has_terrace,
            'has_parking' => $this->has_parking,
            'has_storage_room' => $this->has_storage_room,
            'has_swimming_pool' => $this->has_swimming_pool,
            'has_air_conditioning' => $this->has_air_conditioning,
            'year_built' => $this->year_built,
            'conservation_status' => $this->conservation_status,
            'address' => $this->address ?: null,
            'street_number' => $this->street_number ?: null,
            'neighborhood' => $this->neighborhood ?: null,
            'district' => $this->district ?: null,
            'city' => $this->city ?: 'Madrid',
            'province' => $this->province ?: ($this->city ?: 'Madrid'),
            'postal_code' => $this->postal_code ?: null,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'is_featured' => $asDraft ? false : $this->is_featured,
            'is_public' => $asDraft ? false : $this->is_public,
        ]);

        $order = 0;
        foreach ($this->uploadedImages as $file) {
            $path = $file->store('properties', 'public');
            $property->images()->create([
                'url' => asset('storage/' . $path),
                'title' => $property->title,
                'order' => $order,
                'is_main' => $order === 0,
            ]);
            $order++;
        }

        if ($order === 0 && trim($this->mainImageUrl) !== '') {
            $property->images()->create([
                'url' => trim($this->mainImageUrl),
                'title' => $property->title,
                'order' => 0,
                'is_main' => true,
            ]);
        }

        session()->flash(
            'success',
            $asDraft
                ? "Borrador {$property->reference} guardado (oculto del portal público)."
                : "Inmueble {$property->reference} dado de alta y publicado correctamente."
        );

        return redirect()->route('admin.properties.show', $property->id);
    }

    public function getStepCompletionProperty(): array
    {
        $step1 = ($this->reference !== '' && $this->city !== '' && ($this->address !== '' || $this->neighborhood !== '')) ? 100 : 50;
        $step2 = ($this->built_meters && $this->built_meters > 0) ? 100 : 0;
        $step3 = ($this->price && $this->price > 0) ? 100 : 0;
        $step4 = ($this->energy_certificate_rating !== 'en_tramite' || $this->registry_number !== '' || $this->description !== '') ? 100 : 0;
        $step5 = (count($this->uploadedImages) > 0 || trim($this->mainImageUrl) !== '') ? 100 : 0;

        $total = (int) round(($step1 + $step2 + $step3 + $step4 + $step5) / 5);

        return [
            1 => $step1,
            2 => $step2,
            3 => $step3,
            4 => $step4,
            5 => $step5,
            'total' => $total,
        ];
    }

    public function render()
    {
        return view('livewire.backoffice.property-wizard', [
            'completion' => $this->stepCompletion,
        ])->layout('layouts.backoffice');
    }
}

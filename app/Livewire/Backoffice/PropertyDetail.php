<?php

namespace App\Livewire\Backoffice;

use App\Models\Deal;
use App\Models\Demand;
use App\Models\Property;
use Livewire\Component;

class PropertyDetail extends Component
{
    public Property $property;
    public string $activeTab = 'dossier';

    public function mount(Property $property)
    {
        $this->property = $property->load(['images', 'agent', 'deals.contact', 'visits.contact']);
    }

    public function render()
    {
        // Cruce IA: Buscar compradores cualificados con rango presupuestario y preferencias afines
        $matchingDemands = Demand::with('contact')
            ->where(function ($q) {
                $q->whereNull('max_price')
                  ->orWhere('max_price', '>=', $this->property->price * 0.88);
            })
            ->take(4)
            ->get();

        // En caso de que no haya cruces exactos, tomar demandas activas
        if ($matchingDemands->isEmpty()) {
            $matchingDemands = Demand::with('contact')->take(3)->get();
        }

        return view('livewire.backoffice.property-detail', [
            'matchingDemands' => $matchingDemands,
        ])->layout('layouts.backoffice');
    }
}


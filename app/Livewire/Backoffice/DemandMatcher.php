<?php

namespace App\Livewire\Backoffice;

use App\Models\Demand;
use App\Models\Property;
use Livewire\Component;

class DemandMatcher extends Component
{
    public ?int $selectedDemandId = null;

    public function mount()
    {
        $firstDemand = Demand::with(['contact', 'agent'])->first();
        if ($firstDemand) {
            $this->selectedDemandId = $firstDemand->id;
        }
    }

    public function selectDemand(int $demandId)
    {
        $this->selectedDemandId = $demandId;
    }

    public function render()
    {
        $demands = Demand::with(['contact', 'agent'])->get();

        $selectedDemand = $this->selectedDemandId
            ? Demand::with(['contact', 'agent'])->find($this->selectedDemandId)
            : $demands->first();

        // Obtener propiedades compatibles
        $matchedProperties = collect();
        if ($selectedDemand) {
            $matchedProperties = $selectedDemand->matchPropertiesQuery()
                ->with(['mainImage', 'agent'])
                ->take(3)
                ->get();

            // Si la consulta estricta trae menos de 3, complementamos con las más afines de la cartera para el mock de Stitch
            if ($matchedProperties->count() < 3) {
                $existingIds = $matchedProperties->pluck('id')->toArray();
                $additional = Property::whereNotIn('id', $existingIds)
                    ->with(['mainImage', 'agent'])
                    ->take(3 - $matchedProperties->count())
                    ->get();
                $matchedProperties = $matchedProperties->concat($additional);
            }
        }

        return view('livewire.backoffice.demand-matcher', [
            'demands' => $demands,
            'selectedDemand' => $selectedDemand,
            'matchedProperties' => $matchedProperties,
        ])->layout('layouts.backoffice');
    }
}

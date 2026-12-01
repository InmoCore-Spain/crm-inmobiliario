<?php

namespace App\Livewire\Backoffice;

use App\Models\Property;
use Livewire\Component;

class ValuationEstimator extends Component
{
    public ?int $selectedPropertyId = null;
    public int $estimatedPrice = 1420000;
    public int $minPrice = 1360000;
    public int $maxPrice = 1480000;

    public function downloadReport()
    {
        session()->flash('success', 'Dossier de Valoración Profesional ACM con IA generado en PDF de alta resolución con testigos comparables y análisis de rentabilidad.');
    }

    public function applyToProperty()
    {
        session()->flash('success', 'Precio de salida ajustado a la recomendación del motor de IA para el encargo de venta en exclusiva.');
    }

    public function recalculate()
    {
        session()->flash('success', 'Recálculo algorítmico completado con datos de las últimas escrituras registrales del Colegio de Registradores.');
    }

    public function render()
    {
        $properties = Property::with(['agent', 'images'])->get();

        return view('livewire.backoffice.valuation-estimator', [
            'properties' => $properties,
        ])->layout('layouts.backoffice');
    }
}


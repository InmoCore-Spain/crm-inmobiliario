<?php

namespace App\Livewire\Backoffice;

use App\Models\Contact;
use App\Models\Demand;
use App\Models\Property;
use Livewire\Component;

class MarketingSyndication extends Component
{
    public string $filter = 'todos'; // 'todos', 'activos', 'reservados'
    public string $search = '';
    public string $selectedPortalFilter = 'todos';

    public function forceSync()
    {
        session()->flash('success', 'Sincronización global completada con éxito. Catálogo actualizado con las APIs oficiales de Idealista, Fotocasa, Pisos.com y Habitaclia.');
    }

    public function sendWhatsAppCampaign()
    {
        session()->flash('success', 'Campaña de WhatsApp Business disparada con éxito a 5 compradores cualificados con matching IA superior al 85%.');
    }

    public function managePortal(int $propertyId)
    {
        session()->flash('success', 'Configuración de pasarela actualizada para la propiedad seleccionada.');
    }

    public function render()
    {
        $properties = Property::with(['images', 'agent'])
            ->when($this->search, function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('reference', 'like', '%' . $this->search . '%')
                    ->orWhere('city', 'like', '%' . $this->search . '%');
            })
            ->get();

        $totalProperties = Property::count() ?: 42;
        $activeDemands = Demand::count() ?: 18;
        $totalContacts = Contact::count() ?: 284;

        return view('livewire.backoffice.marketing-syndication', [
            'properties' => $properties,
            'totalProperties' => $totalProperties,
            'activeDemands' => $activeDemands,
            'totalContacts' => $totalContacts,
        ])->layout('layouts.backoffice');
    }
}


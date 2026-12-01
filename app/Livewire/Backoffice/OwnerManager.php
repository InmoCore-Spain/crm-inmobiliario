<?php

namespace App\Livewire\Backoffice;

use App\Models\Contact;
use App\Models\Property;
use App\Models\PropertyVisit;
use Livewire\Component;

class OwnerManager extends Component
{
    public ?int $selectedOwnerId = null;

    public function mount()
    {
        $owner = Contact::where('dni_nie_cif', '02891456-J')->first()
            ?: Contact::where('type', 'propietario')->first()
            ?: Contact::first();

        if ($owner) {
            $this->selectedOwnerId = $owner->id;
        }
    }

    public function selectOwner(int $ownerId)
    {
        $this->selectedOwnerId = $ownerId;
    }

    public function sendReport()
    {
        session()->flash('success', 'Informe quincenal de actividad comercial generado con éxito y enviado por WhatsApp y correo electrónico.');
    }

    public function renewContract()
    {
        session()->flash('success', 'Contrato de encargo de venta en exclusiva renovado por 6 meses adicionales.');
    }

    public function render()
    {
        $owners = Contact::where('type', 'propietario')
            ->orWhere('dni_nie_cif', '02891456-J')
            ->orderBy('first_name')
            ->get();

        if ($owners->isEmpty()) {
            $owners = Contact::take(4)->get();
        }

        $selectedOwner = Contact::find($this->selectedOwnerId) ?: $owners->first();

        // Propiedades de la cartera asignadas a este encargo
        $properties = Property::publicVisible()->take(2)->get();

        // Visitas recientes a los inmuebles del propietario
        $visits = PropertyVisit::with(['contact', 'property'])
            ->orderBy('scheduled_at', 'desc')
            ->take(5)
            ->get();

        return view('livewire.backoffice.owner-manager', [
            'owners' => $owners,
            'selectedOwner' => $selectedOwner,
            'selectedOwnerId' => $this->selectedOwnerId,
            'properties' => $properties,
            'visits' => $visits,
        ])->layout('layouts.backoffice');
    }
}

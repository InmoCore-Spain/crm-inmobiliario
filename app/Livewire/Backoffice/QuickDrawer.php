<?php

namespace App\Livewire\Backoffice;

use App\Models\Contact;
use App\Models\Deal;
use App\Models\Property;
use Livewire\Attributes\On;
use Livewire\Component;

class QuickDrawer extends Component
{
    public bool $isOpen = false;
    public string $activeTab = 'arras'; // 'arras', 'nota', 'catastro'

    // Arras Express
    public ?int $selectedPropertyId = null;
    public float $offerPrice = 1420000;
    public float $arrasPercent = 10;
    public float $arrasAmount = 142000;
    public string $signingDeadline = '30 días naturales';

    // Nota Rápida
    public string $contactName = '';
    public string $contactPhone = '';
    public string $noteContent = '';

    // Catastro
    public string $catastralRef = '8492014VK4789B0001';

    #[On('open-quick-drawer')]
    public function openDrawer()
    {
        $this->isOpen = true;
    }

    public function closeDrawer()
    {
        $this->isOpen = false;
    }

    public function updatedOfferPrice()
    {
        $this->arrasAmount = ($this->offerPrice * $this->arrasPercent) / 100;
    }

    public function saveQuickDeal()
    {
        session()->flash('drawer_success', 'Propuesta vinculada con éxito. Se ha generado la pre-reserva con cálculo de arras del 10% (€' . number_format($this->arrasAmount, 0, ',', '.') . ').');
        $this->isOpen = false;
    }

    public function saveQuickNote()
    {
        session()->flash('drawer_success', 'Apunte comercial registrado en el CRM.');
        $this->isOpen = false;
    }

    public function render()
    {
        $properties = Property::take(5)->get();
        $contacts = Contact::take(5)->get();

        return view('livewire.backoffice.quick-drawer', [
            'properties' => $properties,
            'contacts' => $contacts,
        ]);
    }
}


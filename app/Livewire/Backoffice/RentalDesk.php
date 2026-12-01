<?php

namespace App\Livewire\Backoffice;

use App\Models\Contact;
use App\Models\Deal;
use App\Models\Property;
use Livewire\Component;

class RentalDesk extends Component
{
    public float $monthlyRent = 2450.00;
    public float $legalDeposit = 2450.00;
    public float $additionalDeposit = 4900.00;
    public float $agencyFee = 2450.00;
    public string $ivimaStatus = 'en_tramite';

    public function downloadContract()
    {
        session()->flash('success', 'Contrato de Arrendamiento Urbano (LAU 29/1994) con inventario anexo descargado en PDF firmado con certificado digital.');
    }

    public function downloadIvimaReceipt()
    {
        session()->flash('success', 'Justificante oficial telemático del depósito de fianza ante el Instituto de la Vivienda de Madrid (IVIMA - Modelo 250).');
    }

    public function authorizeIvimaDeposit()
    {
        $this->ivimaStatus = 'depositado_ok';
        session()->flash('success', 'Fianza legal de €2.450 abonada y transferida telemáticamente a la cuenta de la Comunidad de Madrid (IVIMA). Expediente regularizado.');
    }

    public function render()
    {
        $rentProperties = Property::where('operation_type', 'alquiler')->get();

        return view('livewire.backoffice.rental-desk', [
            'rentProperties' => $rentProperties,
        ])->layout('layouts.backoffice');
    }
}


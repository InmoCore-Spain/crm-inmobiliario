<?php

namespace App\Livewire\Backoffice;

use App\Models\Deal;
use App\Models\Property;
use App\Models\User;
use Livewire\Component;

class FinanceManager extends Component
{
    public string $fiscalYear = '2026';
    public string $quarter = '4T 2026';
    public ?int $selectedInvoiceId = null;

    public function downloadBook()
    {
        session()->flash('success', 'Libro Oficial de Facturas y Registro de IVA generado en formato AEAT / FacturaE.');
    }

    public function liquidateCommissions()
    {
        session()->flash('success', 'Propuesta de liquidación de comisiones comerciales para el 4T 2026 cerrada y enviada para abono bancario.');
    }

    public function createInvoice()
    {
        session()->flash('success', 'Asistente de emisión de factura proforma de honorarios abierto para su cumplimentación con retención IRPF y 21% IVA.');
    }

    public function render()
    {
        $deals = Deal::with(['contact', 'property', 'agent'])
            ->whereIn('stage', ['contrato_arras', 'firma_notarial', 'cerrado_ganado'])
            ->get();

        $agents = User::take(3)->get();

        return view('livewire.backoffice.finance-manager', [
            'deals' => $deals,
            'agents' => $agents,
        ])->layout('layouts.backoffice');
    }
}


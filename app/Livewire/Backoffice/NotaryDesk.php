<?php

namespace App\Livewire\Backoffice;

use App\Models\Deal;
use App\Models\Property;
use Livewire\Attributes\Url;
use Livewire\Component;

class NotaryDesk extends Component
{
    #[Url(as: 'tab')]
    public string $activeTab = 'notaria'; // 'notaria', 'arras', 'integral'

    public ?int $selectedDealId = null;

    public function mount()
    {
        if (request()->routeIs('admin.arras') || request('tab') === 'arras') {
            $this->activeTab = 'arras';
        } elseif (request('tab') === 'integral') {
            $this->activeTab = 'integral';
        } else {
            $this->activeTab = request('tab', 'notaria');
        }

        $firstDeal = Deal::with(['contact', 'property', 'agent'])
            ->whereIn('stage', ['contrato_arras', 'firma_notarial', 'propuesta_reserva', 'calificado'])
            ->first();

        if ($firstDeal) {
            $this->selectedDealId = $firstDeal->id;
        }
    }

    public function setTab(string $tab)
    {
        if (in_array($tab, ['notaria', 'arras', 'integral'])) {
            $this->activeTab = $tab;
        }
    }

    public function selectDeal(int $dealId)
    {
        $this->selectedDealId = $dealId;
    }

    public function confirmSignature()
    {
        if ($this->selectedDealId) {
            $deal = Deal::findOrFail($this->selectedDealId);
            $deal->update([
                'stage' => 'firma_notarial',
            ]);
        }

        session()->flash('success', 'Escritura pública autorizada ante Notario. La operación ha sido cerrada con éxito conforme al protocolo notarial colegiado.');
    }

    public function downloadMinuta()
    {
        session()->flash('success', 'Minuta notarial en borrador generada para su cotejo con la oficialía.');
    }

    public function render()
    {
        $deals = Deal::with(['contact', 'property', 'agent'])
            ->orderBy('id', 'asc')
            ->get();

        if ($deals->isNotEmpty() && !$this->selectedDealId) {
            $this->selectedDealId = $deals->first()->id;
        }

        $selectedDeal = $deals->firstWhere('id', $this->selectedDealId) ?: $deals->first();

        $salePrice = $selectedDeal?->estimated_value ?? 1420000;
        $arrasAmount = $selectedDeal?->deposit_amount ?: ($salePrice * 0.10);
        $pendingAmount = $salePrice - $arrasAmount;
        $agencyFeeBase = $salePrice * 0.035;
        $agencyFeeIva = $agencyFeeBase * 0.21;
        $agencyFeeTotal = $agencyFeeBase + $agencyFeeIva;

        return view('livewire.backoffice.notary-desk', [
            'activeTab' => $this->activeTab,
            'deals' => $deals,
            'selectedDeal' => $selectedDeal,
            'selectedDealId' => $this->selectedDealId,
            'salePrice' => $salePrice,
            'arrasAmount' => $arrasAmount,
            'pendingAmount' => $pendingAmount,
            'agencyFeeBase' => $agencyFeeBase,
            'agencyFeeIva' => $agencyFeeIva,
            'agencyFeeTotal' => $agencyFeeTotal,
        ])->layout('layouts.backoffice');
    }
}

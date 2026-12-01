<?php

namespace App\Livewire\Backoffice;

use App\Models\Contact;
use App\Models\Deal;
use App\Models\Property;
use App\Models\User;
use Livewire\Component;

class KanbanPipeline extends Component
{
    // Modos de visualización y filtros
    public string $viewMode = 'kanban'; // 'kanban' o 'list'
    public string $operationType = 'venta'; // 'venta' o 'alquiler'
    public string $agentFilter = '';
    public string $search = '';

    // Modal de Nueva Operación
    public bool $showCreateModal = false;
    public string $title = '';
    public ?int $contact_id = null;
    public ?int $property_id = null;
    public ?float $estimated_value = null;
    public string $stage = 'calificado';

    // Definición de las 5 columnas notariales según especificación Stitch
    public static array $kanbanColumns = [
        'calificado' => [
            'id' => 'calificado',
            'title' => '1. Lead Cualificado',
            'dot_color' => 'bg-slate-400',
            'border_style' => 'border border-outline-variant bg-surface-container-low',
            'header_style' => 'border-b border-outline-variant/60',
            'is_highlight' => false,
            'stages' => ['nueva_solicitud', 'contactado', 'calificado'],
            'next_stage' => 'visita_concertada',
            'prev_stage' => null,
        ],
        'visita_concertada' => [
            'id' => 'visita_concertada',
            'title' => '2. Visita Realizada',
            'dot_color' => 'bg-blue-500',
            'border_style' => 'border border-outline-variant bg-surface-container-low',
            'header_style' => 'border-b border-outline-variant/60',
            'is_highlight' => false,
            'stages' => ['visita_concertada'],
            'next_stage' => 'propuesta_reserva',
            'prev_stage' => 'calificado',
        ],
        'propuesta_reserva' => [
            'id' => 'propuesta_reserva',
            'title' => '3. Oferta y Negociación',
            'dot_color' => 'bg-indigo-500',
            'border_style' => 'border border-outline-variant bg-surface-container-low',
            'header_style' => 'border-b border-outline-variant/60',
            'is_highlight' => false,
            'stages' => ['propuesta_reserva'],
            'next_stage' => 'contrato_arras',
            'prev_stage' => 'visita_concertada',
        ],
        'contrato_arras' => [
            'id' => 'contrato_arras',
            'title' => '4. Arras Penitenciales CC 1454',
            'dot_color' => 'bg-amber-500',
            'border_style' => 'border-2 border-amber-300 bg-amber-50/50 shadow-xs',
            'header_style' => 'border-b border-amber-200',
            'is_highlight' => 'amber',
            'stages' => ['contrato_arras'],
            'next_stage' => 'firma_notarial',
            'prev_stage' => 'propuesta_reserva',
        ],
        'firma_notarial' => [
            'id' => 'firma_notarial',
            'title' => '5. Notaría / Escritura Pública',
            'dot_color' => 'bg-emerald-600',
            'border_style' => 'border-2 border-emerald-300 bg-emerald-50/40 shadow-xs',
            'header_style' => 'border-b border-emerald-200',
            'is_highlight' => 'emerald',
            'stages' => ['firma_notarial', 'cerrado_ganado'],
            'next_stage' => null,
            'prev_stage' => 'contrato_arras',
        ],
    ];

    public function openCreateModal()
    {
        $this->reset(['title', 'contact_id', 'property_id', 'estimated_value']);
        $this->stage = 'calificado';
        $this->showCreateModal = true;
    }

    public function createDeal()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'contact_id' => 'required|exists:contacts,id',
            'estimated_value' => 'required|numeric|min:0',
        ]);

        $commission = $this->estimated_value ? ($this->estimated_value * 0.035) : null;

        Deal::create([
            'agency_id' => auth()->user()?->agency_id ?? 1,
            'assigned_agent_id' => auth()->id() ?? 1,
            'contact_id' => $this->contact_id,
            'property_id' => $this->property_id ?: null,
            'title' => $this->title,
            'stage' => $this->stage,
            'estimated_value' => $this->estimated_value,
            'estimated_commission' => $commission,
            'deposit_amount' => in_array($this->stage, ['contrato_arras', 'firma_notarial']) ? ($this->estimated_value * 0.10) : null,
            'expected_close_date' => now()->addDays(45),
        ]);

        $this->showCreateModal = false;
        session()->flash('success', 'Operación incorporada exitosamente al embudo comercial.');
    }

    public function moveStage(int $dealId, string $newStage)
    {
        $deal = Deal::findOrFail($dealId);
        $deal->update([
            'stage' => $newStage,
            'deposit_amount' => in_array($newStage, ['contrato_arras', 'firma_notarial']) && !$deal->deposit_amount
                ? ($deal->estimated_value * 0.10)
                : $deal->deposit_amount,
        ]);

        session()->flash('success', "Expediente '{$deal->title}' actualizado.");
    }

    public function render()
    {
        $query = Deal::with(['contact', 'property', 'agent']);

        if (!empty($this->agentFilter)) {
            $query->where('assigned_agent_id', $this->agentFilter);
        }

        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('title', 'like', "%{$this->search}%")
                    ->orWhereHas('contact', function ($cq) {
                        $cq->where('first_name', 'like', "%{$this->search}%")
                            ->orWhere('last_name', 'like', "%{$this->search}%");
                    });
            });
        }

        $deals = $query->get();

        // Si hay pocas operaciones en DB de prueba, aseguramos valores representativos para las métricas
        $totalVolume = $deals->sum('estimated_value');
        $totalCommission = $deals->sum('estimated_commission') ?: ($totalVolume * 0.035);
        $criticalDealsCount = $deals->whereIn('stage', ['contrato_arras', 'firma_notarial'])->count();
        $criticalVolume = $deals->whereIn('stage', ['contrato_arras', 'firma_notarial'])->sum('estimated_value');

        $contacts = Contact::orderBy('first_name')->get();
        $properties = Property::publicVisible()->get();
        $agents = User::all();

        return view('livewire.backoffice.kanban-pipeline', [
            'deals' => $deals,
            'columns' => self::$kanbanColumns,
            'totalVolume' => $totalVolume,
            'totalCommission' => $totalCommission,
            'criticalDealsCount' => $criticalDealsCount,
            'criticalVolume' => $criticalVolume,
            'contacts' => $contacts,
            'properties' => $properties,
            'agents' => $agents,
            'viewMode' => $this->viewMode,
            'operationType' => $this->operationType,
            'showCreateModal' => $this->showCreateModal,
        ])->layout('layouts.backoffice');
    }
}

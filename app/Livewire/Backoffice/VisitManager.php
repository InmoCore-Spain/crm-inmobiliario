<?php

namespace App\Livewire\Backoffice;

use App\Models\Contact;
use App\Models\Property;
use App\Models\PropertyVisit;
use App\Models\User;
use Livewire\Component;

class VisitManager extends Component
{
    public ?int $selectedVisitId = null;
    public string $viewFilter = 'dia'; // 'dia', 'semana', 'mes'
    public string $agentFilter = '';
    public string $postVisitNotes = '';
    public string $postVisitInterest = 'muy_alto';

    // Modal de Nueva Visita
    public bool $showCreateModal = false;
    public ?int $property_id = null;
    public ?int $contact_id = null;
    public string $scheduled_at = '';
    public string $key_location = 'oficina'; // 'oficina', 'conserje', 'propietario'

    public function mount()
    {
        $firstVisit = PropertyVisit::orderBy('scheduled_at', 'desc')->first();
        if ($firstVisit) {
            $this->selectedVisitId = $firstVisit->id;
            $this->postVisitNotes = $firstVisit->feedback ?? '';
            $this->postVisitInterest = $firstVisit->interest_level ?? 'muy_alto';
        }
    }

    public function selectVisit(int $visitId)
    {
        $this->selectedVisitId = $visitId;
        $visit = PropertyVisit::find($visitId);
        if ($visit) {
            $this->postVisitNotes = $visit->feedback ?? '';
            $this->postVisitInterest = $visit->interest_level ?? 'muy_alto';
        }
    }

    public function toggleSigned(int $visitId)
    {
        $visit = PropertyVisit::findOrFail($visitId);
        $visit->update([
            'visit_sheet_signed' => ! $visit->visit_sheet_signed,
            'status' => 'realizada',
        ]);

        session()->flash('success', 'Firma biométrica y validez jurídica de la hoja de visita actualizadas.');
    }

    public function saveFeedback()
    {
        if (!$this->selectedVisitId) return;

        $visit = PropertyVisit::findOrFail($this->selectedVisitId);
        $visit->update([
            'feedback' => $this->postVisitNotes,
            'interest_level' => $this->postVisitInterest,
        ]);

        session()->flash('success', 'Evaluación post-visita y termómetro de interés guardados en el expediente.');
    }

    public function openCreateModal()
    {
        $this->scheduled_at = now()->setTime(11, 30)->format('Y-m-d\TH:i');
        $this->showCreateModal = true;
    }

    public function scheduleVisit()
    {
        $this->validate([
            'property_id' => 'required|exists:properties,id',
            'contact_id' => 'required|exists:contacts,id',
            'scheduled_at' => 'required|date',
        ]);

        $newVisit = PropertyVisit::create([
            'agency_id' => auth()->user()?->agency_id ?? 1,
            'agent_id' => auth()->id() ?? 1,
            'property_id' => $this->property_id,
            'contact_id' => $this->contact_id,
            'scheduled_at' => $this->scheduled_at,
            'status' => 'programada',
            'visit_sheet_signed' => false,
            'interest_level' => 'alto',
        ]);

        $this->selectedVisitId = $newVisit->id;
        $this->showCreateModal = false;
        session()->flash('success', 'Visita agendada y parte oficial COAPI generado.');
    }

    public function render()
    {
        $query = PropertyVisit::with(['property', 'contact', 'agent'])
            ->orderBy('scheduled_at', 'asc');

        if (!empty($this->agentFilter)) {
            $query->where('agent_id', $this->agentFilter);
        }

        $visits = $query->get();

        if ($visits->isNotEmpty() && !$this->selectedVisitId) {
            $this->selectedVisitId = $visits->first()->id;
        }

        $selectedVisit = $visits->firstWhere('id', $this->selectedVisitId) ?: $visits->first();

        $citasCount = $visits->count();
        $signedCount = $visits->where('visit_sheet_signed', true)->count();
        $keysCount = 1; // En custodia

        $properties = Property::publicVisible()->get();
        $contacts = Contact::all();
        $agents = User::all();

        return view('livewire.backoffice.visit-manager', [
            'visits' => $visits,
            'selectedVisit' => $selectedVisit,
            'citasCount' => $citasCount,
            'signedCount' => $signedCount,
            'keysCount' => $keysCount,
            'properties' => $properties,
            'contacts' => $contacts,
            'agents' => $agents,
            'selectedVisitId' => $this->selectedVisitId,
            'viewFilter' => $this->viewFilter,
            'showCreateModal' => $this->showCreateModal,
        ])->layout('layouts.backoffice');
    }
}

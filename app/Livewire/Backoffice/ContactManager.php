<?php

namespace App\Livewire\Backoffice;

use App\Models\Contact;
use Livewire\Component;
use Livewire\WithPagination;

class ContactManager extends Component
{
    use WithPagination;

    public string $search = '';
    public string $typeFilter = '';

    public bool $showCreateModal = false;
    public string $first_name = '';
    public string $last_name = '';
    public string $email = '';
    public string $phone = '';
    public string $type = 'comprador';
    public ?float $budget_max = null;

    public function openCreateModal()
    {
        $this->reset(['first_name', 'last_name', 'email', 'phone', 'budget_max']);
        $this->showCreateModal = true;
    }

    public function createContact()
    {
        $this->validate([
            'first_name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
        ]);

        Contact::create([
            'agency_id' => auth()->user()?->agency_id,
            'assigned_agent_id' => auth()->id(),
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'type' => $this->type,
            'budget_max' => $this->budget_max,
        ]);

        $this->showCreateModal = false;
        session()->flash('success', 'Contacto registrado satisfactoriamente.');
    }

    public function render()
    {
        $query = Contact::query()->with(['demands', 'deals', 'agent']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('first_name', 'LIKE', "%{$this->search}%")
                  ->orWhere('last_name', 'LIKE', "%{$this->search}%")
                  ->orWhere('email', 'LIKE', "%{$this->search}%")
                  ->orWhere('phone', 'LIKE', "%{$this->search}%");
            });
        }

        if ($this->typeFilter) {
            $query->where('type', $this->typeFilter);
        }

        $contacts = $query->latest()->paginate(10);

        return view('livewire.backoffice.contact-manager', [
            'contacts' => $contacts,
        ])->layout('layouts.backoffice');
    }
}


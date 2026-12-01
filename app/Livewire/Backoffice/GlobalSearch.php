<?php

namespace App\Livewire\Backoffice;

use App\Models\Contact;
use App\Models\Deal;
use App\Models\Property;
use Livewire\Component;

class GlobalSearch extends Component
{
    public string $query = '';

    public function render()
    {
        $term = trim($this->query);
        $properties = collect();
        $contacts = collect();
        $deals = collect();

        if (mb_strlen($term) >= 2) {
            $like = "%{$term}%";

            $properties = Property::query()
                ->where(function ($q) use ($like) {
                    $q->where('title', 'LIKE', $like)
                        ->orWhere('reference', 'LIKE', $like)
                        ->orWhere('cadastral_reference', 'LIKE', $like)
                        ->orWhere('address', 'LIKE', $like)
                        ->orWhere('neighborhood', 'LIKE', $like);
                })
                ->take(4)
                ->get(['id', 'title', 'reference', 'neighborhood', 'price']);

            $contacts = Contact::query()
                ->where(function ($q) use ($like) {
                    $q->where('first_name', 'LIKE', $like)
                        ->orWhere('last_name', 'LIKE', $like)
                        ->orWhere('dni_nie_cif', 'LIKE', $like)
                        ->orWhere('email', 'LIKE', $like)
                        ->orWhere('phone', 'LIKE', $like);
                })
                ->take(4)
                ->get(['id', 'first_name', 'last_name', 'type', 'dni_nie_cif', 'phone']);

            $deals = Deal::query()
                ->where('title', 'LIKE', $like)
                ->take(3)
                ->get(['id', 'title', 'stage', 'estimated_value']);
        }

        return view('livewire.backoffice.global-search', [
            'term' => $term,
            'properties' => $properties,
            'contacts' => $contacts,
            'deals' => $deals,
        ]);
    }
}

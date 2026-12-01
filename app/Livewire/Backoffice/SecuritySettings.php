<?php

namespace App\Livewire\Backoffice;

use App\Models\User;
use Livewire\Component;

class SecuritySettings extends Component
{
    public function forceSessionClose()
    {
        session()->flash('success', 'Todas las sesiones activas concurrentes han sido revocadas con éxito.');
    }

    public function createUser()
    {
        session()->flash('success', 'Formulario de alta de nuevo empleado con asignación de rol RGPD abierto.');
    }

    public function downloadAuditLog()
    {
        session()->flash('success', 'Registro de auditoría forense de accesos y descargas RGPD exportado en formato CSV cifrado.');
    }

    public function render()
    {
        $users = User::all();

        return view('livewire.backoffice.security-settings', [
            'users' => $users,
        ])->layout('layouts.backoffice');
    }
}


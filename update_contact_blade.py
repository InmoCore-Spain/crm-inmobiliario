# -*- coding: utf-8 -*-

contact_blade = """@extends('layouts.portal')

@section('title', 'Contacto & Reserva de Cita VIP | ' . ($currentAgency->commercial_name ?? 'Salamanca Luxury Real Estate'))

@section('content')

@php
    $sections = $themeSetting?->getSectionsForPage('contact') ?? \\App\\Models\\ThemeSetting::defaultSectionsForPage('contact');
@endphp

@foreach($sections as $sec)
    @php
        $secId = $sec['id'];
        $baseType = preg_replace('/(_copy_\\d+|_copy|_copy_[a-zA-Z0-9]+|_[a-zA-Z0-9]{13})$/', '', $secId);
        $s = $sec['settings'] ?? [];
        $isEnabled = $sec['enabled'] ?? true;
    @endphp

    @if($baseType === 'contact_hero')
        @php
            $contactBadge = $s['badge'] ?? 'Atención Personalizada';
            $contactTitle = $s['title'] ?? 'Contacto & Cita VIP';
            $contactSubtitle = $s['subtitle'] ?? 'Póngase en contacto con nuestro equipo de asesores patrimoniales para una consulta confidencial o visite nuestra sede en el Barrio de Salamanca.';
        @endphp
        <div id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}" style="{{ $isEnabled ? '' : 'display: none;' }}" class="bg-brand-soft border-b border-slate-200 py-16 px-4 sm:px-6 lg:px-8 text-center">
            <div class="max-w-3xl mx-auto space-y-4">
                <span data-editable="badge" class="text-xs uppercase tracking-widest text-brand-accent font-bold">{{ $contactBadge }}</span>
                <h1 data-editable="title" class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading text-slate-900">
                    {{ $contactTitle }}
                </h1>
                <p data-editable="subtitle" class="text-sm sm:text-base text-slate-600">
                    {{ $contactSubtitle }}
                </p>
            </div>
        </div>

    @elseif($baseType === 'contact_form')
        <div id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}" style="{{ $isEnabled ? '' : 'display: none;' }}" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Formulario de Contacto -->
                <div class="bg-white rounded-xl border border-slate-200 p-8 shadow-lg">
                    <h2 class="text-xl font-bold font-heading text-slate-900 mb-2">Envíenos su Consulta</h2>
                    <p class="text-xs text-slate-500 mb-6">Le responderemos en menos de 2 horas hábiles.</p>

                    @if(session('success'))
                        <div class="p-3 mb-6 rounded bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('portal.submit_lead') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="origin" value="pagina_contacto">

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Nombre completo *</label>
                            <input type="text" name="name" required class="w-full bg-slate-50 border border-slate-200 rounded px-3 py-2 text-xs focus:outline-hidden focus:border-brand-accent">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Correo electrónico *</label>
                                <input type="email" name="email" required class="w-full bg-slate-50 border border-slate-200 rounded px-3 py-2 text-xs focus:outline-hidden focus:border-brand-accent">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Teléfono móvil *</label>
                                <input type="tel" name="phone" required class="w-full bg-slate-50 border border-slate-200 rounded px-3 py-2 text-xs focus:outline-hidden focus:border-brand-accent">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Motivo de la consulta</label>
                            <select class="w-full bg-slate-50 border border-slate-200 rounded px-3 py-2 text-xs text-slate-700">
                                <option>Deseo comprar un inmueble prime</option>
                                <option>Deseo vender mi propiedad</option>
                                <option>Inversión patrimonial o activos en rentabilidad</option>
                                <option>Asesoría fiscal o Golden Visa</option>
                                <option>Otro motivo</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Mensaje o comentarios</label>
                            <textarea name="message" rows="4" class="w-full bg-slate-50 border border-slate-200 rounded px-3 py-2 text-xs focus:outline-hidden focus:border-brand-accent" placeholder="Describa brevemente sus requisitos..."></textarea>
                        </div>

                        <button type="submit" class="w-full py-3 rounded bg-brand-primary hover:bg-brand-accent text-white font-semibold text-xs uppercase tracking-wider transition duration-300 shadow-md cursor-pointer">
                            Solicitar Cita Confidencial
                        </button>
                    </form>
                </div>

                <!-- Datos de la Sede y Horarios -->
                <div id="section-contact_location" data-section-id="contact_location" data-section-name="Sede y Datos Colegiales" class="space-y-8">
                    <div class="bg-slate-900 text-white rounded-xl p-8 space-y-6">
                        <h3 class="text-xl font-bold font-heading">Sede Central Madrid</h3>
                        <div class="space-y-4 text-xs text-slate-300">
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-brand-accent shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                <div>
                                    <strong class="text-white block text-sm">{{ $currentAgency->name ?? 'Salamanca Luxury Real Estate' }}</strong>
                                    <span>{{ $currentAgency->address ?? 'Calle Velázquez 45, 1º Izquierda' }}</span>
                                    <span class="block">{{ $currentAgency->postal_code ?? '28001' }} {{ $currentAgency->city ?? 'Madrid' }}, España</span>
                                </div>
                            </div>

                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-brand-accent shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <span>{{ $currentAgency->phone ?? '+34 915 780 120' }}</span>
                            </div>

                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-brand-accent shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                <span>{{ $currentAgency->email ?? 'info@salamancaluxury.es' }}</span>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-800 text-xs text-slate-400">
                            <strong class="text-white block mb-1">Horario de Atención:</strong>
                            <p>Lunes a Viernes: 09:30 - 20:00 h</p>
                            <p>Sábados: 10:00 - 14:00 h (Previa Cita)</p>
                        </div>
                    </div>

                    <!-- Garantías y Colegiación -->
                    <div class="p-6 rounded-xl border border-slate-200 bg-white space-y-3">
                        <h4 class="text-sm font-bold font-heading text-slate-900">Garantía Colegial y Seguros</h4>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Póliza de Responsabilidad Civil Profesional vigente suscrita con aseguradora de primer nivel por importe de 1.500.000 € y seguro de caución para depósitos y cantidades entregadas a cuenta en concepto de arras o señal.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endforeach

@endsection
"""

with open('resources/views/portal/contact.blade.php', 'w', encoding='utf-8') as f:
    f.write(contact_blade)

print('contact.blade.php updated successfully!')


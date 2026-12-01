@extends('layouts.portal')

@section('title', 'La Agencia & Equipo Profesional | ' . ($currentAgency->commercial_name ?? 'Salamanca Luxury Real Estate'))

@section('content')

    <div class="bg-brand-soft border-b border-slate-200 py-16 px-4 sm:px-6 lg:px-8 text-center">
        <div class="max-w-3xl mx-auto space-y-4">
            <span class="text-xs uppercase tracking-widest text-brand-accent font-bold">Trayectoria & Confidencialidad</span>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading text-slate-900">
                La Agencia
            </h1>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                Más de dos décadas intermediando las propiedades más singulares de España con el máximo rigor jurídico, discreción absoluta y vocación de servicio.
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div class="space-y-5 text-sm text-slate-700 leading-relaxed">
                <h2 class="text-2xl sm:text-3xl font-bold font-heading text-slate-900">
                    Compromiso con la Excelencia Inmobiliaria
                </h2>
                <p>
                    Fundada en el corazón del Barrio de Salamanca, nuestra firma nació con el propósito de ofrecer a propietarios, compradores e inversores un servicio a medida, alejado de las prácticas masivas de las agencias tradicionales.
                </p>
                <p>
                    Cada finca comercializada cuenta con un exhaustivo dossier notarial: verificación de titularidad registral, ausencia de cargas, legalidad urbanística y análisis fiscal de impacto en plusvalía municipal e IRPF.
                </p>
                <div class="grid grid-cols-3 gap-4 pt-4 border-t border-slate-200 text-center">
                    <div>
                        <strong class="text-3xl font-bold font-heading text-brand-accent">+25</strong>
                        <span class="block text-xs text-slate-500">Años de experiencia</span>
                    </div>
                    <div>
                        <strong class="text-3xl font-bold font-heading text-brand-accent">98%</strong>
                        <span class="block text-xs text-slate-500">Exclusivas vendidas</span>
                    </div>
                    <div>
                        <strong class="text-3xl font-bold font-heading text-brand-accent">2.481</strong>
                        <span class="block text-xs text-slate-500">Colegiado Oficial API</span>
                    </div>
                </div>
            </div>

            <div class="aspect-4/3 rounded-lg overflow-hidden shadow-xl bg-slate-900">
                <img src="https://images.unsplash.com/photo-1543783207-ec64e4d95325?auto=format&fit=crop&w=1200&q=80" alt="Sede Central" class="w-full h-full object-cover">
            </div>
        </div>

        <!-- Equipo Humano -->
        <div class="border-t border-slate-200 pt-16">
            <div class="text-center max-w-2xl mx-auto mb-12 space-y-2">
                <span class="text-xs uppercase tracking-widest text-brand-accent font-bold">Nuestros Asesores</span>
                <h2 class="text-3xl font-bold font-heading text-slate-900">Equipo Directivo & Comercial</h2>
                <p class="text-xs text-slate-500">Especialistas formados en derecho inmobiliario y finanzas patrimoniales.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
                @foreach($team as $member)
                    <div class="bg-white rounded-lg border border-slate-200 p-6 text-center space-y-3 shadow-xs hover:shadow-md transition">
                        <div class="w-20 h-20 rounded-full bg-slate-200 mx-auto flex items-center justify-center font-bold text-xl text-slate-700">
                            {{ substr($member->name, 0, 2) }}
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900">{{ $member->name }}</h3>
                            <span class="text-xs text-brand-accent font-medium uppercase tracking-wider block">
                                {{ ucfirst(str_replace('_', ' ', $member->role)) }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500">{{ $member->email }}</p>
                        @if($member->phone)
                            <a href="tel:{{ $member->phone }}" class="inline-block text-xs font-semibold text-brand-primary hover:underline">
                                {{ $member->phone }}
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @php
        $sections = $themeSetting?->getSectionsForPage('agency') ?? \App\Models\ThemeSetting::defaultSectionsForPage('agency');
    @endphp
    @foreach($sections as $sec)
        @php
            $secId = $sec['id'];
            $baseType = preg_replace('/(_copy_\d+|_copy|_copy_[a-zA-Z0-9]+|_[a-zA-Z0-9]{13})$/', '', $secId);
            $s = $sec['settings'] ?? [];
            $isEnabled = $sec['enabled'] ?? true;
        @endphp
        @include('portal.partials.general-sections')
    @endforeach

@endsection


@extends('layouts.portal')

@section('title', $property->title . ' | ' . ($currentAgency->commercial_name ?? 'Salamanca Luxury Real Estate'))
@section('meta_description', Str::limit(strip_tags($property->description), 150))

@section('content')

@php
    $sections = $themeSetting?->getSectionsForPage('property') ?? \App\Models\ThemeSetting::defaultSectionsForPage('property');
@endphp

    {{-- 1. Cabeceras Full-Width de Propiedad --}}
    @foreach($sections as $sec)
        @php
            $secId = $sec['id'];
            $baseType = preg_replace('/(_copy_\d+|_copy|_copy_[a-zA-Z0-9]+|_[a-zA-Z0-9]{13})$/', '', $secId);
            $isEnabled = $sec['enabled'] ?? true;
        @endphp
        @if($baseType === 'property_header')
            @php
                $s = $sec['settings'] ?? [];
                $phNote = $s['subtitle'] ?? 'Impuestos y gastos notariales no incluidos';
                $phPadding = $s['padding'] ?? 'standard';
                $phBg = $s['bg_style'] ?? 'soft_surface';
                $phPadClass = match($phPadding) { 'compact' => 'py-4', 'generous' => 'py-10', default => 'py-6' };
                $phBgClass = match($phBg) {
                    'dark' => 'bg-slate-950 text-white border-b border-slate-800',
                    'white' => 'bg-white text-slate-900 border-b border-slate-200',
                    'transparent' => 'bg-transparent text-slate-900 border-b border-slate-200/70',
                    default => 'bg-brand-soft text-slate-900 border-b border-slate-200'
                };
                $phIsDark = $phBg === 'dark';
            @endphp
            <div id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}" style="{{ $isEnabled ? '' : 'display: none;' }}" class="{{ $phBgClass }} {{ $phPadClass }} px-4 sm:px-6 lg:px-8">
                <div class="max-w-7xl mx-auto">
                    <nav class="text-xs {{ $phIsDark ? 'text-slate-400' : 'text-slate-500' }} mb-3 flex items-center space-x-2">
                        <a href="{{ route('portal.home') }}" class="hover:underline">Inicio</a>
                        <span>&gt;</span>
                        <a href="{{ route('portal.catalog') }}" class="hover:underline">Inmuebles</a>
                        <span>&gt;</span>
                        <span class="{{ $phIsDark ? 'text-slate-200' : 'text-slate-800' }} font-medium truncate">{{ $property->title }}</span>
                    </nav>

                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div>
                            <div class="flex items-center space-x-2 mb-1.5">
                                <span class="bg-slate-900 text-white text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded border border-slate-700">
                                    Ref: {{ $property->reference }}
                                </span>
                                @if($property->is_exclusive)
                                    <span class="bg-amber-500 text-slate-950 text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded">
                                        Contrato en Exclusiva
                                    </span>
                                @endif
                                <span class="text-xs {{ $phIsDark ? 'text-slate-300' : 'text-slate-500' }} font-medium">
                                    {{ $property->neighborhood ?? $property->district }}, {{ $property->city }}
                                </span>
                            </div>
                            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold font-heading {{ $phIsDark ? 'text-white' : 'text-slate-900' }}">
                                {{ $property->title }}
                            </h1>
                        </div>

                        <div class="flex flex-col lg:items-end">
                            <span class="text-3xl sm:text-4xl font-bold font-heading {{ $phIsDark ? 'text-white' : 'text-slate-900' }}">
                                {{ $property->formatted_price }}
                            </span>
                            <span class="text-xs {{ $phIsDark ? 'text-slate-400' : 'text-slate-500' }}">
                                {{ $property->price_per_meter }} &bull; <span data-editable="subtitle">{{ $phNote }}</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endforeach

    {{-- 2. Contenido Principal en Cuadrícula --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="{ 
        activeImg: '{{ $property->mainImage?->url ?? $property->images->first()?->url ?? '' }}' 
    }">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            {{-- Columna Izquierda: Galería y Ficha Técnica (2 Columnas) --}}
            <div class="lg:col-span-2 space-y-10">
                @foreach($sections as $sec)
                    @php
                        $secId = $sec['id'];
                        $baseType = preg_replace('/(_copy_\d+|_copy|_copy_[a-zA-Z0-9]+|_[a-zA-Z0-9]{13})$/', '', $secId);
                        $isEnabled = $sec['enabled'] ?? true;
                    @endphp

                    @if($baseType === 'property_gallery')
                        <div id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}" style="{{ $isEnabled ? '' : 'display: none;' }}"
                             class="space-y-3" x-data="{ lightbox: false, photos: @js($property->images->pluck('url')->values()), currentIdx: 0 }"
                             @keydown.escape.window="lightbox = false"
                             @keydown.arrow-right.window="if(lightbox && photos.length) { currentIdx = (currentIdx + 1) % photos.length; activeImg = photos[currentIdx]; }"
                             @keydown.arrow-left.window="if(lightbox && photos.length) { currentIdx = (currentIdx - 1 + photos.length) % photos.length; activeImg = photos[currentIdx]; }">
                            <div class="aspect-16/10 rounded-lg overflow-hidden bg-slate-900 border border-slate-200 shadow-md relative group cursor-pointer" @click="lightbox = true">
                                <img :src="activeImg" alt="{{ $property->title }}" class="w-full h-full object-cover object-center transition-all duration-300 group-hover:scale-[1.01]">
                                @if($property->images->count() > 0)
                                    <div class="absolute bottom-3 right-3 px-2.5 py-1 rounded bg-slate-950/80 backdrop-blur-xs text-white text-[11px] font-semibold flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[14px]">photo_camera</span>
                                        <span x-text="(currentIdx + 1) + ' / ' + Math.max(1, photos.length)">1 / {{ $property->images->count() }}</span>
                                    </div>
                                @endif
                            </div>

                            @if($property->images->count() > 1)
                                <div class="grid grid-cols-5 sm:grid-cols-6 gap-2">
                                    @foreach($property->images as $imgIdx => $img)
                                        <button type="button" 
                                                @click="activeImg = '{{ $img->url }}'; currentIdx = {{ $imgIdx }}"
                                                class="aspect-4/3 rounded overflow-hidden border-2 transition hover:opacity-100 cursor-pointer"
                                                :class="activeImg === '{{ $img->url }}' ? 'border-[var(--color-accent)] ring-2 ring-[var(--color-accent)]/20 opacity-100' : 'border-transparent opacity-70'">
                                            <img src="{{ $img->url }}" alt="{{ $img->caption ?? $property->title }}" class="w-full h-full object-cover">
                                        </button>
                                    @endforeach
                                </div>
                            @endif

                            <!-- Lightbox Fullscreen -->
                            <div x-show="lightbox" x-cloak class="fixed inset-0 z-50 bg-slate-950/95 flex items-center justify-center p-4">
                                <button type="button" @click="lightbox = false" class="absolute top-5 right-5 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer">
                                    <span class="material-symbols-outlined">close</span>
                                </button>
                                <button type="button" x-show="photos.length > 1" @click="currentIdx = (currentIdx - 1 + photos.length) % photos.length; activeImg = photos[currentIdx]" class="absolute left-4 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer">
                                    <span class="material-symbols-outlined">chevron_left</span>
                                </button>
                                <img :src="activeImg" alt="{{ $property->title }}" class="max-h-[85vh] max-w-[90vw] object-contain rounded-lg shadow-2xl">
                                <button type="button" x-show="photos.length > 1" @click="currentIdx = (currentIdx + 1) % photos.length; activeImg = photos[currentIdx]" class="absolute right-4 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer">
                                    <span class="material-symbols-outlined">chevron_right</span>
                                </button>
                            </div>
                        </div>

                    @elseif($baseType === 'property_specs')
                        @php
                            $psShowCalc = filter_var($themeSetting->property_show_calculator ?? true, FILTER_VALIDATE_BOOLEAN);
                            $psShowDossier = filter_var($themeSetting->property_show_pdf_dossier ?? true, FILTER_VALIDATE_BOOLEAN);
                            $psTitle = $sec['settings']['title'] ?? 'Memoria Descriptiva & Distribución';
                        @endphp
                        <div id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}" style="{{ $isEnabled ? '' : 'display: none;' }}" class="space-y-8">
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 p-6 bg-slate-50 rounded-lg border border-slate-200 text-center">
                                <div>
                                    <span class="text-xs text-slate-400 block uppercase tracking-wider font-semibold">Dormitorios</span>
                                    <strong class="text-xl font-bold font-heading text-slate-900">{{ $property->bedrooms ?? '-' }}</strong>
                                </div>
                                <div>
                                    <span class="text-xs text-slate-400 block uppercase tracking-wider font-semibold">Baños</span>
                                    <strong class="text-xl font-bold font-heading text-slate-900">{{ $property->bathrooms ?? '-' }}</strong>
                                </div>
                                <div>
                                    <span class="text-xs text-slate-400 block uppercase tracking-wider font-semibold">Superficie Const.</span>
                                    <strong class="text-xl font-bold font-heading text-slate-900">{{ $property->built_meters ? $property->built_meters . ' m²' : '-' }}</strong>
                                </div>
                                <div>
                                    <span class="text-xs text-slate-400 block uppercase tracking-wider font-semibold">Calificación CEE</span>
                                    <span class="inline-block px-2.5 py-0.5 rounded text-xs font-bold bg-amber-500/20 text-amber-700">
                                        Clase {{ $property->energy_certificate_rating ?? 'En trámite' }}
                                    </span>
                                </div>
                            </div>

                            <div class="prose max-w-none text-slate-700 leading-relaxed text-sm space-y-4">
                                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 pb-3">
                                    <h2 data-editable="title" class="text-xl font-bold font-heading text-slate-900 m-0">{{ $psTitle }}</h2>
                                    @if($psShowDossier)
                                        <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold shadow-2xs cursor-pointer">
                                            <span class="material-symbols-outlined text-[15px] text-brand-accent">picture_as_pdf</span>
                                            <span>Imprimir Dossier</span>
                                        </button>
                                    @endif
                                </div>
                                <div>
                                    {!! nl2br(e($property->description)) !!}
                                </div>
                            </div>

                            @if($property->features->isNotEmpty())
                                <div class="pt-6 border-t border-slate-200 space-y-4">
                                    <h3 class="text-base font-bold font-heading text-slate-900">
                                        Equipamiento & Calidades Singulares
                                    </h3>
                                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                        @foreach($property->features as $feat)
                                            <div class="flex items-center space-x-2 text-xs text-slate-600 bg-slate-50 p-2.5 rounded border border-slate-100">
                                                <svg class="w-4 h-4 text-brand-accent shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                <span>{{ $feat->name }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if($psShowCalc && $property->price > 0 && $property->operation_type !== 'alquiler')
                                <div class="p-6 rounded-xl bg-slate-50 border border-slate-200 space-y-4"
                                     x-data="{
                                        price: {{ (float)$property->price }},
                                        downPct: 20,
                                        years: 30,
                                        rate: 3.2,
                                        get monthly() {
                                            const principal = this.price * (1 - this.downPct / 100);
                                            const r = (this.rate / 100) / 12;
                                            const n = this.years * 12;
                                            if (r === 0) return principal / n;
                                            return (principal * r * Math.pow(1 + r, n)) / (Math.pow(1 + r, n) - 1);
                                        }
                                     }">
                                    <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                                        <div>
                                            <h3 class="text-base font-bold font-heading text-slate-900">Simulador Hipotecario Estimado</h3>
                                            <p class="text-[11px] text-slate-500">Cálculo orientativo según financiación bancaria estándar.</p>
                                        </div>
                                        <div class="text-right">
                                            <span class="text-[10px] uppercase tracking-wider text-slate-400 font-bold block">Cuota mensual</span>
                                            <strong class="text-xl font-bold font-heading text-brand-primary" x-text="new Intl.NumberFormat('es-ES', { style: 'currency', currency: 'EUR', maximumFractionDigits: 0 }).format(monthly) + '/mes'"></strong>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                                        <div>
                                            <div class="flex justify-between mb-1"><span class="text-slate-600 font-semibold">Entrada</span><strong x-text="downPct + '%'"></strong></div>
                                            <input type="range" min="10" max="60" step="5" x-model="downPct" class="w-full accent-amber-500 cursor-pointer">
                                        </div>
                                        <div>
                                            <div class="flex justify-between mb-1"><span class="text-slate-600 font-semibold">Plazo</span><strong x-text="years + ' años'"></strong></div>
                                            <input type="range" min="10" max="35" step="5" x-model="years" class="w-full accent-amber-500 cursor-pointer">
                                        </div>
                                        <div>
                                            <div class="flex justify-between mb-1"><span class="text-slate-600 font-semibold">Interés TIN</span><strong x-text="rate + '%'"></strong></div>
                                            <input type="range" min="1.5" max="6.0" step="0.1" x-model="rate" class="w-full accent-amber-500 cursor-pointer">
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif
                @endforeach
            </div>

            {{-- Columna Derecha: Tarjeta de Agente VIP (1 Columna Sticky) --}}
            <div class="space-y-6">
                @foreach($sections as $sec)
                    @php
                        $secId = $sec['id'];
                        $baseType = preg_replace('/(_copy_\d+|_copy|_copy_[a-zA-Z0-9]+|_[a-zA-Z0-9]{13})$/', '', $secId);
                        $isEnabled = $sec['enabled'] ?? true;
                    @endphp

                    @if($baseType === 'property_agent')
                        @php
                            $s = $sec['settings'] ?? [];
                            $paBadge = $s['badge'] ?? 'Atención Privada';
                            $paShowBadge = filter_var($s['show_badge'] ?? true, FILTER_VALIDATE_BOOLEAN);
                            $paTitle = $s['title'] ?? 'Solicitar Visita & Cuaderno';
                            $paSubtitle = $s['subtitle'] ?? 'Un asesor patrimonial le facilitará el cuaderno de venta completo.';
                            $paButton = $s['button_text'] ?? 'Concertar Visita Privada';
                            $rawWa = trim((string) ($property->agent?->phone ?? $themeSetting->whatsapp_number ?? $currentAgency->whatsapp_number ?? $currentAgency->phone ?? ''));
                            $cleanWa = preg_replace('/[^0-9]/', '', $rawWa);
                            if (in_array($cleanWa, ['34600112233', '600112233', ''])) {
                                $cleanWa = '';
                            } elseif (strlen($cleanWa) === 9) {
                                $cleanWa = '34' . $cleanWa;
                            }
                        @endphp
                        <div id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}" style="{{ $isEnabled ? '' : 'display: none;' }}" class="bg-white rounded-lg border border-slate-200 p-6 shadow-lg sticky top-24">
                            <div data-editable="badge_wrapper" style="{{ $paShowBadge ? '' : 'display: none !important;' }}" class="{{ $paShowBadge ? '' : '!hidden hidden' }} mb-1">
                                <span data-editable="badge" class="text-xs uppercase tracking-widest text-brand-accent font-bold block">{{ $paBadge }}</span>
                            </div>
                            <h3 data-editable="title" class="text-lg font-bold font-heading text-slate-900 mb-2">{{ $paTitle }}</h3>
                            <p data-editable="subtitle" class="text-xs text-slate-500 mb-4">{{ $paSubtitle }}</p>

                            @if(session('success'))
                                <div class="p-3 mb-4 rounded bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <form action="{{ route('portal.submit_lead') }}" method="POST" class="space-y-3">
                                @csrf
                                <input type="hidden" name="property_id" value="{{ $property->id }}">
                                <input type="hidden" name="origin" value="ficha_inmueble_{{ $property->reference }}">

                                <div>
                                    <label class="block text-[11px] font-bold uppercase text-slate-600 mb-1">Nombre completo *</label>
                                    <input type="text" name="name" required class="w-full bg-slate-50 border border-slate-200 rounded px-3 py-2 text-xs focus:outline-hidden focus:border-[var(--color-accent)]">
                                </div>

                                <div>
                                    <label class="block text-[11px] font-bold uppercase text-slate-600 mb-1">Correo electrónico *</label>
                                    <input type="email" name="email" required class="w-full bg-slate-50 border border-slate-200 rounded px-3 py-2 text-xs focus:outline-hidden focus:border-[var(--color-accent)]">
                                </div>

                                <div>
                                    <label class="block text-[11px] font-bold uppercase text-slate-600 mb-1">Teléfono móvil *</label>
                                    <input type="tel" name="phone" required class="w-full bg-slate-50 border border-slate-200 rounded px-3 py-2 text-xs focus:outline-hidden focus:border-[var(--color-accent)]">
                                </div>

                                <div>
                                    <label class="block text-[11px] font-bold uppercase text-slate-600 mb-1">Mensaje o fecha preferente</label>
                                    <textarea name="message" rows="3" class="w-full bg-slate-50 border border-slate-200 rounded px-3 py-2 text-xs focus:outline-hidden focus:border-[var(--color-accent)]">Deseo concertar una visita privada para la referencia {{ $property->reference }}.</textarea>
                                </div>

                                <button type="submit" class="w-full py-3 rounded bg-brand-primary hover:bg-brand-accent text-white font-semibold text-xs uppercase tracking-wider transition duration-300 shadow-md cursor-pointer">
                                    <span data-editable="button_text">{{ $paButton }}</span>
                                </button>
                            </form>

                            @if($property->agent)
                                <div class="mt-6 pt-6 border-t border-slate-100 flex items-center space-x-3">
                                    <div class="w-11 h-11 rounded-full bg-slate-200 flex items-center justify-center font-bold text-slate-700 text-sm overflow-hidden shrink-0">
                                        {{ substr($property->agent->name, 0, 2) }}
                                    </div>
                                    <div class="text-xs">
                                        <span class="text-slate-400 block">Agente responsable:</span>
                                        <strong class="text-slate-900 block font-semibold">{{ $property->agent->name }}</strong>
                                        <a href="tel:{{ $property->agent->phone ?? $currentAgency->phone }}" class="text-brand-accent hover:underline font-medium">
                                            {{ $property->agent->phone ?? $currentAgency->phone }}
                                        </a>
                                    </div>
                                </div>
                            @endif

                            @if(!empty($cleanWa))
                                <div class="mt-4">
                                    <a href="https://wa.me/{{ $cleanWa }}?text={{ urlencode('Hola, deseo más información sobre el inmueble ' . $property->title . ' (Ref: ' . $property->reference . ')') }}" 
                                       target="_blank" rel="noopener noreferrer"
                                       class="w-full py-2.5 rounded bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs flex items-center justify-center space-x-2 transition">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                                        <span>Consultar por WhatsApp</span>
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    {{-- 3. Secciones Adicionales del Catálogo de Bloques al Pie de Propiedad --}}
    @foreach($sections as $sec)
        @php
            $secId = $sec['id'];
            $baseType = preg_replace('/(_copy_\d+|_copy|_copy_[a-zA-Z0-9]+|_[a-zA-Z0-9]{13})$/', '', $secId);
            $s = $sec['settings'] ?? [];
            $isEnabled = $sec['enabled'] ?? true;
        @endphp
        @if(!in_array($baseType, ['property_header', 'property_gallery', 'property_specs', 'property_agent']))
            @include('portal.partials.general-sections')
        @endif
    @endforeach

@endsection

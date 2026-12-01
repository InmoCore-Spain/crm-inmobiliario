@extends('layouts.portal')

@section('title', 'Zonas Prime & Guía de Distritos Exclusivos | ' . ($currentAgency->commercial_name ?? 'Salamanca Luxury Real Estate'))

@section('content')

    @php
        $sections = $themeSetting?->getSectionsForPage('neighborhoods') ?? \App\Models\ThemeSetting::defaultSectionsForPage('neighborhoods');
    @endphp

    @foreach($sections as $sec)
        @php
            $secId = $sec['id'];
            $baseType = preg_replace('/(_copy_\d+|_copy|_copy_[a-zA-Z0-9]+|_[a-zA-Z0-9]{13})$/', '', $secId);
            $s = $sec['settings'] ?? [];
            $isEnabled = $sec['enabled'] ?? true;
        @endphp

        @if($baseType === 'neighborhoods_hero')
            @php
                $nhBadge = $s['badge'] ?? 'Guía de Inversión y Distritos';
                $nhShowBadge = filter_var($s['show_badge'] ?? true, FILTER_VALIDATE_BOOLEAN);
                $nhTitle = $s['title'] ?? 'Zonas Prime de Madrid';
                $nhSubtitle = $s['subtitle'] ?? 'Análisis urbanístico, precios por metro cuadrado y rentabilidad en las áreas de mayor prestigio residencial.';
                $nhAlign = $s['alignment'] ?? 'center';
                $nhPadding = $s['padding'] ?? 'standard';
                $nhBg = $s['bg_style'] ?? 'soft_surface';
                $nhPadClass = match($nhPadding) { 'compact' => 'py-10', 'generous' => 'py-24', default => 'py-16' };
                $nhBgClass = match($nhBg) {
                    'dark' => 'bg-slate-950 text-white border-b border-slate-800',
                    'white' => 'bg-white text-slate-900 border-b border-slate-200',
                    'transparent' => 'bg-transparent text-slate-900 border-b border-slate-200/70',
                    default => 'bg-brand-soft text-slate-900 border-b border-slate-200'
                };
                $nhIsDark = $nhBg === 'dark';
            @endphp
            <div id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}"
                style="{{ $isEnabled ? '' : 'display: none;' }}"
                class="{{ $nhBgClass }} {{ $nhPadClass }} px-4 sm:px-6 lg:px-8 {{ $nhAlign === 'left' ? 'text-left' : 'text-center' }}">
                <div class="max-w-3xl {{ $nhAlign === 'left' ? '' : 'mx-auto' }} space-y-4">
                    <div data-editable="badge_wrapper" style="{{ $nhShowBadge ? '' : 'display: none !important;' }}" class="{{ $nhShowBadge ? '' : '!hidden hidden' }}">
                        <span data-editable="badge"
                            class="text-xs uppercase tracking-widest text-brand-accent font-bold">{{ $nhBadge }}</span>
                    </div>
                    <h1 data-editable="title" class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading {{ $nhIsDark ? 'text-white' : 'text-slate-900' }}">
                        {{ $nhTitle }}
                    </h1>
                    <p data-editable="subtitle" class="text-sm sm:text-base {{ $nhIsDark ? 'text-slate-300' : 'text-slate-600' }}">
                        {{ $nhSubtitle }}
                    </p>
                </div>
            </div>

        @elseif($baseType === 'neighborhoods_grid')
            @php
                $distItems = $s['items'] ?? [
                    ['name' => $s['dist_1_name'] ?? 'Barrio de Salamanca', 'badge' => $s['dist_1_badge'] ?? 'Milla de Oro & Embajadas', 'desc' => $s['dist_1_desc'] ?? 'Diseñado en la segunda mitad del siglo XIX por el Marqués de Salamanca, este distrito representa el cénit del mercado inmobiliario español.', 'price' => $s['dist_1_price'] ?? '10.200 €/m²', 'yield' => $s['dist_1_yield'] ?? '3.8% - 4.5%', 'image' => $s['dist_1_image'] ?? 'https://images.unsplash.com/photo-1539037116277-4db20889f2d4?auto=format&fit=crop&w=800&q=80'],
                    ['name' => $s['dist_2_name'] ?? 'Almagro & Chamberí', 'badge' => $s['dist_2_badge'] ?? 'Aristocracia & Cultura', 'desc' => $s['dist_2_desc'] ?? 'Conocido por sus antiguos palacetes y bulevares tranquilos, Almagro es una de las áreas más demandadas por familias de élite.', 'price' => $s['dist_2_price'] ?? '8.800 €/m²', 'yield' => $s['dist_2_yield'] ?? '4.1% - 4.9%', 'image' => $s['dist_2_image'] ?? 'https://images.unsplash.com/photo-1543783207-ec64e4d95325?auto=format&fit=crop&w=800&q=80'],
                ];
                $dCols = (int) ($s['columns'] ?? 2);
                $dCardStyle = $s['card_style'] ?? 'card_split';
                $dAlign = $s['alignment'] ?? 'left';
                $dBg = $s['bg_style'] ?? 'transparent';
                $dPadding = $s['padding'] ?? 'standard';
                $dMaxWidth = ($s['max_width'] ?? 'standard') === 'narrow' ? 'max-w-5xl' : 'max-w-7xl';
                $dPadClass = match ($dPadding) { 'compact' => 'py-8', 'generous' => 'py-24', default => 'py-16'};
                $dBgClass = match($dBg) {
                    'dark' => 'bg-slate-950 text-white',
                    'soft_surface' => 'bg-slate-50',
                    'white' => 'bg-white',
                    'gradient_warm' => 'bg-gradient-to-br from-amber-50/60 via-white to-slate-50',
                    default => ''
                };
                $dGridClass = match($dCols) {
                    3 => 'grid-cols-1 md:grid-cols-3',
                    4 => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-4',
                    default => 'grid-cols-1 md:grid-cols-2'
                };
            @endphp
            <section id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}"
                style="{{ $isEnabled ? '' : 'display: none;' }}" class="{{ $dBgClass }} {{ $dPadClass }}">
            <div class="{{ $dMaxWidth }} mx-auto px-4 sm:px-6 lg:px-8">
                @if($dCols >= 2)
                    <div class="grid {{ $dGridClass }} gap-8">
                        @foreach($distItems as $idx => $d)
                            @if($dCardStyle === 'card_overlay')
                                <a href="{{ route('portal.catalog', ['location' => $d['name'] ?? '']) }}" class="block relative rounded-xl overflow-hidden h-96 group shadow-lg">
                                    <img data-editable="dist_{{ $idx + 1 }}_image" src="{{ $d['image'] ?? 'https://images.unsplash.com/photo-1539037116277-4db20889f2d4?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $d['name'] ?? '' }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/95 via-slate-950/50 to-transparent"></div>
                                    <div class="absolute bottom-5 left-5 right-5 text-white {{ $dAlign === 'center' ? 'text-center' : 'text-left' }} space-y-1.5">
                                        <span data-editable="dist_{{ $idx + 1 }}_badge" class="text-amber-400 text-[10px] font-bold uppercase tracking-wider">{{ $d['badge'] ?? 'Distrito Exclusivo' }}</span>
                                        <h2 data-editable="dist_{{ $idx + 1 }}_name" class="text-xl font-bold font-heading">{{ $d['name'] ?? 'Nombre Distrito' }}</h2>
                                        <p data-editable="dist_{{ $idx + 1 }}_desc" class="text-xs text-slate-300 line-clamp-2">{{ $d['desc'] ?? '' }}</p>
                                        <div class="flex items-center {{ $dAlign === 'center' ? 'justify-center' : 'justify-between' }} gap-4 text-[11px] text-slate-200 pt-2 border-t border-white/15">
                                            <span>Precio: <strong data-editable="dist_{{ $idx + 1 }}_price">{{ $d['price'] ?? '-' }}</strong></span>
                                            <span>Yield: <strong data-editable="dist_{{ $idx + 1 }}_yield">{{ $d['yield'] ?? '-' }}</strong></span>
                                        </div>
                                    </div>
                                </a>
                            @else
                                <div
                                    class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-md flex flex-col justify-between group hover:shadow-xl transition">
                                    <div class="h-56 overflow-hidden relative">
                                        <img data-editable="dist_{{ $idx + 1 }}_image"
                                            src="{{ $d['image'] ?? 'https://images.unsplash.com/photo-1539037116277-4db20889f2d4?auto=format&fit=crop&w=800&q=80' }}"
                                            alt="{{ $d['name'] ?? '' }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                        <span data-editable="dist_{{ $idx + 1 }}_badge"
                                            class="absolute top-3 left-3 bg-slate-950/80 text-amber-400 text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded backdrop-blur-xs">{{ $d['badge'] ?? 'Distrito Exclusivo' }}</span>
                                    </div>
                                    <div
                                        class="p-6 space-y-3 flex-1 flex flex-col justify-between {{ $dAlign === 'center' ? 'text-center' : 'text-left' }}">
                                        <div>
                                            <h2 data-editable="dist_{{ $idx + 1 }}_name" class="text-xl font-bold font-heading text-slate-900">
                                                {{ $d['name'] ?? 'Nombre Distrito' }}</h2>
                                            <p data-editable="dist_{{ $idx + 1 }}_desc"
                                                class="text-xs text-slate-600 leading-relaxed mt-1 line-clamp-3">{{ $d['desc'] ?? '' }}</p>
                                        </div>
                                        <div>
                                            <div
                                                class="flex items-center justify-between text-xs text-slate-700 py-2 border-t border-slate-100">
                                                <span>Precio: <strong data-editable="dist_{{ $idx + 1 }}_price"
                                                        class="text-slate-900">{{ $d['price'] ?? '-' }}</strong></span>
                                                <span>Yield: <strong data-editable="dist_{{ $idx + 1 }}_yield"
                                                        class="text-slate-900">{{ $d['yield'] ?? '-' }}</strong></span>
                                            </div>
                                            <a href="{{ route('portal.catalog', ['location' => $d['name'] ?? '']) }}"
                                                class="mt-2 block w-full py-2 text-center rounded bg-brand-primary text-white text-xs font-semibold hover:bg-brand-accent hover:text-slate-950 transition">
                                                Ver Inmuebles en {{ $d['name'] ?? 'este distrito' }} &rarr;
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @else
                    <div class="space-y-12">
                        @foreach($distItems as $idx => $d)
                            <div
                                class="bg-white rounded-lg border border-slate-200 p-8 grid grid-cols-1 md:grid-cols-2 gap-8 items-center shadow-xs">
                                <div class="space-y-4 {{ $dAlign === 'center' ? 'text-center' : 'text-left' }}">
                                    <span data-editable="dist_{{ $idx + 1 }}_badge"
                                        class="text-xs font-bold uppercase tracking-wider text-brand-accent">{{ $d['badge'] ?? 'Distrito Exclusivo' }}</span>
                                    <h2 data-editable="dist_{{ $idx + 1 }}_name"
                                        class="text-2xl sm:text-3xl font-bold font-heading text-slate-900">
                                        {{ $d['name'] ?? 'Nombre Distrito' }}</h2>
                                    <p data-editable="dist_{{ $idx + 1 }}_desc" class="text-xs text-slate-600 leading-relaxed">
                                        {{ $d['desc'] ?? '' }}</p>
                                    <div
                                        class="flex items-center space-x-6 text-xs text-slate-700 pt-2 border-t border-slate-100 {{ $dAlign === 'center' ? 'justify-center' : '' }}">
                                        <div>
                                            <span class="block text-slate-400">Precio Medio:</span>
                                            <strong data-editable="dist_{{ $idx + 1 }}_price"
                                                class="text-base font-bold text-slate-900">{{ $d['price'] ?? '-' }}</strong>
                                        </div>
                                        <div>
                                            <span class="block text-slate-400">Yield Alquiler:</span>
                                            <strong data-editable="dist_{{ $idx + 1 }}_yield"
                                                class="text-base font-bold text-slate-900">{{ $d['yield'] ?? '-' }}</strong>
                                        </div>
                                    </div>
                                    <a href="{{ route('portal.catalog', ['location' => $d['name'] ?? '']) }}"
                                        class="inline-block px-4 py-2 rounded bg-brand-primary text-white text-xs font-semibold hover:bg-brand-accent hover:text-slate-950 transition">
                                        Ver Inmuebles en {{ $d['name'] ?? 'este distrito' }} &rarr;
                                    </a>
                                </div>
                                <div class="aspect-4/3 rounded-lg overflow-hidden bg-slate-900">
                                    <img data-editable="dist_{{ $idx + 1 }}_image"
                                        src="{{ $d['image'] ?? 'https://images.unsplash.com/photo-1539037116277-4db20889f2d4?auto=format&fit=crop&w=800&q=80' }}"
                                        alt="{{ $d['name'] ?? '' }}" class="w-full h-full object-cover">
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
            </section>

        @else
            @include('portal.partials.general-sections')
        @endif
    @endforeach

@endsection
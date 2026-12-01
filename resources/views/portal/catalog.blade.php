@extends('layouts.portal')

@section('title', 'Cartera de Inmuebles Exclusivos | ' . ($currentAgency->commercial_name ?? 'Salamanca Luxury Real Estate'))

@section('content')

@php
    $sections = $themeSetting?->getSectionsForPage('catalog') ?? \App\Models\ThemeSetting::defaultSectionsForPage('catalog');
@endphp

@foreach($sections as $sec)
    @php
        $secId = $sec['id'];
        $baseType = preg_replace('/(_copy_\d+|_copy|_copy_[a-zA-Z0-9]+|_[a-zA-Z0-9]{13})$/', '', $secId);
        $s = $sec['settings'] ?? [];
        $isEnabled = $sec['enabled'] ?? true;
    @endphp

    @if($baseType === 'catalog_header')
        @php
            $catBadge = $s['badge'] ?? 'Cartera Exclusiva';
            $catShowBadge = filter_var($s['show_badge'] ?? false, FILTER_VALIDATE_BOOLEAN);
            $catTitle = $s['title'] ?? 'Cartera Residencial & Inversión';
            $catSubtitle = $s['subtitle'] ?? ('Mostrando ' . $properties->total() . ' inmuebles verificados con expediente y auditoría técnica.');
            $catAlign = $s['alignment'] ?? 'left';
            $catPadding = $s['padding'] ?? 'standard';
            $catBg = $s['bg_style'] ?? 'soft_surface';
            $catPadClass = match($catPadding) { 'compact' => 'py-6', 'generous' => 'py-16', default => 'py-10' };
            $catBgClass = match($catBg) {
                'dark' => 'bg-slate-950 text-white border-b border-slate-800',
                'white' => 'bg-white text-slate-900 border-b border-slate-200',
                'transparent' => 'bg-transparent text-slate-900 border-b border-slate-200/70',
                default => 'bg-brand-soft text-slate-900 border-b border-slate-200'
            };
            $catIsDark = $catBg === 'dark';
        @endphp
        <div id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}" style="{{ $isEnabled ? '' : 'display: none;' }}" class="{{ $catBgClass }} {{ $catPadClass }} px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto flex flex-col md:flex-row md:items-center justify-between gap-4 {{ $catAlign === 'center' ? 'md:flex-col text-center' : '' }}">
                <div>
                    <nav class="text-xs {{ $catIsDark ? 'text-slate-400' : 'text-slate-500' }} mb-2 {{ $catAlign === 'center' ? 'flex justify-center gap-1.5' : '' }}">
                        <a href="{{ route('portal.home') }}" class="hover:underline">Inicio</a> &gt; 
                        <span class="{{ $catIsDark ? 'text-slate-200' : 'text-slate-800' }} font-medium">Cartera de Inmuebles</span>
                    </nav>
                    <div data-editable="badge_wrapper" style="{{ $catShowBadge ? '' : 'display: none !important;' }}" class="{{ $catShowBadge ? '' : '!hidden hidden' }} mb-1">
                        <span data-editable="badge" class="text-xs uppercase tracking-widest text-brand-accent font-bold">{{ $catBadge }}</span>
                    </div>
                    <h1 data-editable="title" class="text-3xl font-bold font-heading {{ $catIsDark ? 'text-white' : 'text-slate-900' }}">{{ $catTitle }}</h1>
                    <p data-editable="subtitle" class="text-xs {{ $catIsDark ? 'text-slate-400' : 'text-slate-500' }} mt-1">{{ $catSubtitle }}</p>
                </div>
                
                <div class="flex items-center space-x-3 text-xs shrink-0">
                    <span class="{{ $catIsDark ? 'text-slate-400' : 'text-slate-500' }}">Ordenar por:</span>
                    <form action="{{ route('portal.catalog') }}" method="GET" class="inline">
                        @foreach(request()->except('sort') as $k => $v)
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                        @endforeach
                        <select name="sort" onchange="this.form.submit()" class="bg-white border border-slate-300 rounded px-3 py-1.5 text-slate-700 font-medium focus:outline-hidden">
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Precio: mayor a menor</option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Precio: menor a mayor</option>
                            <option value="meters_desc" {{ request('sort') == 'meters_desc' ? 'selected' : '' }}>Superficie (m²)</option>
                        </select>
                    </form>
                </div>
            </div>
        </div>

    @elseif($baseType === 'catalog_grid')
        @php
            $cgCols = (int)($s['columns'] ?? 3);
            $cgCardStyle = $s['card_style'] ?? 'white_clean';
            $cgPadding = $s['padding'] ?? 'standard';
            $cgMaxWidth = ($s['max_width'] ?? 'standard') === 'narrow' ? 'max-w-5xl' : 'max-w-7xl';
            $cgPadClass = match($cgPadding) { 'compact' => 'py-4', 'generous' => 'py-16', default => 'py-8' };
            $cgGridClass = match($cgCols) {
                2 => 'grid-cols-1 md:grid-cols-2',
                4 => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-4',
                default => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3'
            };
            $cgCardClass = match($cgCardStyle) {
                'dark_luxury' => 'bg-slate-900 border-slate-800 text-white shadow-xl',
                'glass' => 'bg-white/75 backdrop-blur-md border-slate-200/70 text-slate-900 shadow-md',
                default => 'bg-white border-slate-200 text-slate-900 shadow-xs'
            };
            $cgIsDarkCard = $cgCardStyle === 'dark_luxury';
            $mapMarkers = $properties->getCollection()->map(function ($p) {
                return [
                    'title' => $p->title,
                    'price' => $p->formatted_price,
                    'zone' => trim(($p->neighborhood ?? $p->district ?? '') . ', ' . ($p->city ?? ''), ', '),
                    'url' => route('portal.property', $p->slug),
                    'lat' => $p->latitude ? (float)$p->latitude : null,
                    'lng' => $p->longitude ? (float)$p->longitude : null,
                ];
            })->values();
        @endphp
        <div id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}" style="{{ $isEnabled ? '' : 'display: none;' }}" class="{{ $cgMaxWidth }} mx-auto px-4 sm:px-6 lg:px-8 {{ $cgPadClass }}"
             x-data="{
                showMap: false,
                mapInstance: null,
                markers: @js($mapMarkers),
                toggleMap() {
                    this.showMap = !this.showMap;
                    if (this.showMap) {
                        this.$nextTick(() => this.initMap());
                    }
                },
                initMap() {
                    if (this.mapInstance) {
                        setTimeout(() => this.mapInstance.invalidateSize(), 120);
                        return;
                    }
                    const loadLeaflet = () => {
                        if (!document.getElementById('leaflet-css')) {
                            const link = document.createElement('link');
                            link.id = 'leaflet-css';
                            link.rel = 'stylesheet';
                            link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
                            document.head.appendChild(link);
                        }
                        if (window.L) {
                            this.renderLeaflet();
                        } else {
                            const s = document.createElement('script');
                            s.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
                            s.onload = () => this.renderLeaflet();
                            document.head.appendChild(s);
                        }
                    };
                    loadLeaflet();
                },
                renderLeaflet() {
                    const container = this.$refs.leafletMap;
                    if (!container || this.mapInstance) return;
                    const valid = this.markers.filter(m => m.lat && m.lng);
                    const center = valid.length ? [valid[0].lat, valid[0].lng] : [40.429, -3.686];
                    this.mapInstance = L.map(container).setView(center, valid.length ? 13 : 12);
                    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                        attribution: '&copy; OpenStreetMap &copy; CARTO',
                        maxZoom: 19
                    }).addTo(this.mapInstance);
                    const bounds = [];
                    this.markers.forEach((m, i) => {
                        const lat = m.lat || (40.425 + ((i % 5) - 2) * 0.006);
                        const lng = m.lng || (-3.685 + ((i % 4) - 1.5) * 0.008);
                        bounds.push([lat, lng]);
                        const marker = L.marker([lat, lng]).addTo(this.mapInstance);
                        marker.bindPopup(`<div style='min-width:170px'><strong style='font-size:12px;display:block'>${m.title}</strong><span style='color:#d97706;font-weight:700;font-size:13px'>${m.price}</span><br><small style='color:#64748b'>${m.zone}</small><br><a href='${m.url}' style='display:inline-block;margin-top:6px;font-size:11px;font-weight:700;color:#0f172a;text-decoration:underline'>Ver Ficha &rarr;</a></div>`);
                    });
                    if (bounds.length > 1) {
                        this.mapInstance.fitBounds(bounds, { padding: [30, 30] });
                    }
                }
             }">
            <div class="flex items-center justify-between mb-6">
                <span class="text-xs text-slate-500">Mostrando {{ $properties->count() }} de {{ $properties->total() }} inmuebles en {{ $currentAgency->city ?? 'zonas prime' }}</span>
                <button type="button" @click="toggleMap()" class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded border border-slate-300 text-xs font-semibold text-slate-700 bg-white hover:bg-slate-50 shadow-xs cursor-pointer">
                    <svg class="w-4 h-4 text-brand-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                    <span x-text="showMap ? 'Ocultar Mapa' : 'Ver en Mapa Interactivo'">Ver en Mapa Interactivo</span>
                </button>
            </div>

            <div x-show="showMap" x-cloak class="mb-8 rounded-xl overflow-hidden border border-slate-200 bg-slate-100 shadow-md">
                <div x-ref="leafletMap" class="h-80 w-full z-10"></div>
            </div>

            <div class="grid {{ $cgGridClass }} gap-8">
                @forelse($properties as $prop)
                    <article class="group rounded-md border overflow-hidden hover:shadow-xl transition-all duration-300 flex flex-col {{ $cgCardClass }}">
                        <div class="relative aspect-4/3 overflow-hidden bg-slate-100">
                            <img src="{{ $prop->mainImage?->url ?? 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80' }}" 
                                 alt="{{ $prop->title }}" 
                                 class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700">
                            
                            <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                                @if($prop->is_exclusive)
                                    <span class="bg-amber-500 text-slate-950 font-bold text-[10px] uppercase tracking-wider px-2 py-0.5 rounded shadow-sm">
                                        Exclusiva
                                    </span>
                                @endif
                                <span class="bg-slate-900/80 backdrop-blur-xs text-white text-[10px] uppercase tracking-wider px-2 py-0.5 rounded">
                                    {{ ucfirst($prop->property_type) }}
                                </span>
                            </div>

                            <div class="absolute top-3 right-3">
                                <span class="w-6 h-6 rounded-full bg-emerald-600 text-white font-bold text-xs flex items-center justify-center shadow-md" title="Certificado CEE: {{ $prop->energy_certificate_rating }}">
                                    {{ $prop->energy_certificate_rating ?? 'C' }}
                                </span>
                            </div>

                            <div class="absolute bottom-3 left-3 bg-slate-950/85 backdrop-blur-md px-3 py-1.5 rounded text-white shadow-md">
                                <span class="text-lg font-bold font-heading">{{ $prop->formatted_price }}</span>
                                <span class="text-[10px] text-slate-300 ml-1">({{ $prop->price_per_meter }})</span>
                            </div>
                        </div>

                        <div class="p-5 flex-grow flex flex-col justify-between">
                            <div>
                                <div class="text-[11px] font-semibold text-brand-accent uppercase tracking-wider mb-1">
                                    Ref: {{ $prop->reference }} &bull; {{ $prop->neighborhood ?? $prop->district }}, {{ $prop->city }}
                                </div>
                                <h3 class="text-base font-bold group-hover:text-brand-accent transition line-clamp-2 {{ $cgIsDarkCard ? 'text-white' : 'text-slate-900' }}">
                                    <a href="{{ route('portal.property', $prop->slug) }}">
                                        {{ $prop->title }}
                                    </a>
                                </h3>
                            </div>

                            <div class="mt-4 pt-4 border-t {{ $cgIsDarkCard ? 'border-slate-800' : 'border-slate-100' }}">
                                <div class="flex items-center justify-between text-xs {{ $cgIsDarkCard ? 'text-slate-300' : 'text-slate-600' }} mb-3">
                                    <span><strong class="{{ $cgIsDarkCard ? 'text-white' : 'text-slate-800' }}">{{ $prop->bedrooms }}</strong> dorms</span>
                                    <span><strong class="{{ $cgIsDarkCard ? 'text-white' : 'text-slate-800' }}">{{ $prop->bathrooms }}</strong> baños</span>
                                    <span><strong class="{{ $cgIsDarkCard ? 'text-white' : 'text-slate-800' }}">{{ $prop->built_meters }}</strong> m²</span>
                                </div>

                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('portal.property', $prop->slug) }}" class="flex-1 py-2 text-center text-xs font-semibold rounded transition {{ $cgIsDarkCard ? 'bg-amber-500 text-slate-950 hover:bg-amber-400' : 'bg-brand-primary text-white hover:bg-brand-accent hover:text-slate-950' }}">
                                        Ver Ficha Técnica
                                    </a>
                                    @if($prop->cadastral_reference)
                                        <a href="{{ $prop->catastro_url }}" target="_blank" rel="noopener noreferrer" class="p-2 rounded border {{ $cgIsDarkCard ? 'border-slate-700 text-slate-300 hover:text-amber-400 hover:border-amber-400' : 'border-slate-300 text-slate-600 hover:text-brand-accent hover:border-brand-accent' }} transition" title="Ver en Sede del Catastro">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full text-center py-16 bg-slate-50 rounded-lg border border-slate-200">
                        <p class="text-slate-600 font-medium">No se han encontrado inmuebles que coincidan con los criterios seleccionados.</p>
                        <a href="{{ route('portal.catalog') }}" class="mt-3 inline-block text-xs font-semibold text-brand-accent hover:underline">Restablecer todos los filtros</a>
                    </div>
                @endforelse
            </div>

            <div class="mt-10">
                {{ $properties->links() }}
            </div>
        </div>

    @else
        @include('portal.partials.general-sections')
    @endif
@endforeach

@endsection

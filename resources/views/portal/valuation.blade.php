@extends('layouts.portal')

@section('title', 'Valoración Inmobiliaria Online con Inteligencia Artificial | ' . ($currentAgency->commercial_name ?? 'Salamanca Luxury Real Estate'))

@section('content')

    @php
        $sections = $themeSetting?->getSectionsForPage('valuation') ?? \App\Models\ThemeSetting::defaultSectionsForPage('valuation');
    @endphp

    @foreach($sections as $sec)
        @php
            $secId = $sec['id'];
            $baseType = preg_replace('/(_copy_\d+|_copy|_copy_[a-zA-Z0-9]+|_[a-zA-Z0-9]{13})$/', '', $secId);
            $s = $sec['settings'] ?? [];
            $isEnabled = $sec['enabled'] ?? true;
        @endphp

        @if($baseType === 'valuation_hero')
            @php
                $valBadge = $s['badge'] ?? 'Algoritmo de Tasación Inmobiliaria';
                $valShowBadge = filter_var($s['show_badge'] ?? true, FILTER_VALIDATE_BOOLEAN);
                $valTitle = $s['title'] ?? 'Valoración Online con IA & Testigos Registrales';
                $valSubtitle = $s['subtitle'] ?? 'Calcule una estimación precisa del precio de venta o alquiler de su inmueble basada en transacciones notariales recientes, Catastro y demandas activas.';
                $valAlign = $s['alignment'] ?? 'center';
                $valPadding = $s['padding'] ?? 'standard';
                $valBg = $s['bg_style'] ?? 'soft_surface';
                $valPadClass = match($valPadding) { 'compact' => 'py-8', 'generous' => 'py-20', default => 'py-12' };
                $valBgClass = match($valBg) {
                    'dark' => 'bg-slate-950 text-white border-b border-slate-800',
                    'white' => 'bg-white text-slate-900 border-b border-slate-200',
                    'transparent' => 'bg-transparent text-slate-900 border-b border-slate-200/70',
                    default => 'bg-brand-soft text-slate-900 border-b border-slate-200'
                };
                $valIsDark = $valBg === 'dark';
            @endphp
            <div id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}"
                style="{{ $isEnabled ? '' : 'display: none;' }}"
                class="{{ $valBgClass }} {{ $valPadClass }} px-4 sm:px-6 lg:px-8 {{ $valAlign === 'left' ? 'text-left' : 'text-center' }}">
                <div class="max-w-3xl {{ $valAlign === 'left' ? '' : 'mx-auto' }} space-y-3">
                    <div data-editable="badge_wrapper" style="{{ $valShowBadge ? '' : 'display: none !important;' }}" class="{{ $valShowBadge ? '' : '!hidden hidden' }}">
                        <span data-editable="badge"
                            class="text-xs uppercase tracking-widest text-brand-accent font-bold">{{ $valBadge }}</span>
                    </div>
                    <h1 data-editable="title" class="text-3xl sm:text-4xl font-bold font-heading {{ $valIsDark ? 'text-white' : 'text-slate-900' }}">
                        {{ $valTitle }}
                    </h1>
                    <p data-editable="subtitle" class="text-sm {{ $valIsDark ? 'text-slate-300' : 'text-slate-600' }}">
                        {{ $valSubtitle }}
                    </p>
                </div>
            </div>

        @elseif($baseType === 'valuation_form')
            @php
                $vfBadge = $s['badge'] ?? 'Tasación Oficial';
                $vfShowBadge = filter_var($s['show_badge'] ?? false, FILTER_VALIDATE_BOOLEAN);
                $vfTitle = $s['title'] ?? 'Solicite su Valoración Gratuita';
                $vfSubtitle = $s['subtitle'] ?? 'Complete las características del inmueble para recibir su informe ACM.';
                $vfButton = $s['button_text'] ?? 'Calcular Valoración Inmobiliaria Gratuita';
                $vfAlign = $s['alignment'] ?? 'left';
                $vfCardStyle = $s['card_style'] ?? 'white_clean';
                $vfPadding = $s['padding'] ?? 'standard';
                $vfPadClass = match ($vfPadding) { 'compact' => 'py-6', 'generous' => 'py-20', default => 'py-12'};
                $vfCardClass = match ($vfCardStyle) {
                    'dark_luxury' => 'bg-slate-900 border border-slate-800 text-white shadow-2xl',
                    'glass' => 'bg-white/60 backdrop-blur-md border border-white/60 text-slate-900 shadow-lg',
                    default => 'bg-white border border-slate-200 text-slate-900 shadow-xl'
                };
                $vfIsDark = $vfCardStyle === 'dark_luxury';
            @endphp
            <div id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}"
                style="{{ $isEnabled ? '' : 'display: none;' }}" class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 {{ $vfPadClass }}">
                <div class="{{ $vfCardClass }} rounded-xl p-8">
                    <div class="{{ $vfAlign === 'center' ? 'text-center' : 'text-left' }} mb-6 space-y-1.5">
                        <div data-editable="badge_wrapper" style="{{ $vfShowBadge ? '' : 'display: none !important;' }}"
                            class="{{ $vfShowBadge ? '' : '!hidden hidden' }}">
                            <span data-editable="badge"
                                class="inline-block px-3 py-1 rounded-full bg-amber-500/15 text-amber-600 border border-amber-500/25 text-[10px] font-bold uppercase tracking-wider">{{ $vfBadge }}</span>
                        </div>
                        <h2 data-editable="title"
                            class="text-xl font-bold font-heading {{ $vfIsDark ? 'text-white' : 'text-slate-900' }}">{{ $vfTitle }}
                        </h2>
                        <p data-editable="subtitle" class="text-xs {{ $vfIsDark ? 'text-slate-300' : 'text-slate-500' }}">
                            {{ $vfSubtitle }}</p>
                    </div>

                    @if(session('success'))
                        <div class="p-4 mb-6 rounded bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('portal.submit_lead') }}" method="POST" class="space-y-6">
                        @csrf
                        <input type="hidden" name="origin" value="formulario_valoracion_ia">

                        <div class="border-b {{ $vfIsDark ? 'border-slate-800' : 'border-slate-100' }} pb-6">
                            <h3 class="text-base font-bold font-heading {{ $vfIsDark ? 'text-white' : 'text-slate-900' }} mb-4">1.
                                Datos del Inmueble</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="sm:col-span-2">
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-wider {{ $vfIsDark ? 'text-slate-300' : 'text-slate-600' }} mb-1">Dirección
                                        completa o Referencia Catastral (20 dígitos)</label>
                                    <input type="text" name="message" required
                                        placeholder="Ej: Calle Serrano 52 o 9872023VH5797S0001WX"
                                        class="w-full {{ $vfIsDark ? 'bg-slate-950 border-slate-700 text-white' : 'bg-slate-50 border-slate-200 text-slate-900' }} border rounded px-3 py-2 text-sm focus:outline-hidden focus:border-brand-accent">
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-wider {{ $vfIsDark ? 'text-slate-300' : 'text-slate-600' }} mb-1">Tipología</label>
                                    <select name="property_type"
                                        class="w-full {{ $vfIsDark ? 'bg-slate-950 border-slate-700 text-white' : 'bg-slate-50 border-slate-200 text-slate-900' }} border rounded px-3 py-2 text-sm">
                                        <option value="Piso Señorial">Piso Señorial</option>
                                        <option value="Ático con Terraza">Ático con Terraza</option>
                                        <option value="Chalet / Villa Independiente">Chalet / Villa Independiente</option>
                                        <option value="Dúplex">Dúplex</option>
                                        <option value="Finca / Cortijo Rústico">Finca / Cortijo Rústico</option>
                                    </select>
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-wider {{ $vfIsDark ? 'text-slate-300' : 'text-slate-600' }} mb-1">Superficie
                                        aproximada (m²)</label>
                                    <input type="number" name="built_meters" min="1" placeholder="Ej. 180"
                                        class="w-full {{ $vfIsDark ? 'bg-slate-950 border-slate-700 text-white' : 'bg-slate-50 border-slate-200 text-slate-900' }} border rounded px-3 py-2 text-sm">
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-wider {{ $vfIsDark ? 'text-slate-300' : 'text-slate-600' }} mb-1">Número
                                        de Dormitorios</label>
                                    <select name="bedrooms"
                                        class="w-full {{ $vfIsDark ? 'bg-slate-950 border-slate-700 text-white' : 'bg-slate-50 border-slate-200 text-slate-900' }} border rounded px-3 py-2 text-sm">
                                        <option value="1 dormitorio">1 dormitorio</option>
                                        <option value="2 dormitorios">2 dormitorios</option>
                                        <option value="3 dormitorios" selected>3 dormitorios</option>
                                        <option value="4 dormitorios">4 dormitorios</option>
                                        <option value="5 o más dormitorios">5 o más dormitorios</option>
                                    </select>
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-wider {{ $vfIsDark ? 'text-slate-300' : 'text-slate-600' }} mb-1">Estado
                                        de la vivienda</label>
                                    <select name="condition"
                                        class="w-full {{ $vfIsDark ? 'bg-slate-950 border-slate-700 text-white' : 'bg-slate-50 border-slate-200 text-slate-900' }} border rounded px-3 py-2 text-sm">
                                        <option value="A reformar">A reformar</option>
                                        <option value="Buen estado" selected>Buen estado</option>
                                        <option value="Reformado de lujo">Reformado de lujo</option>
                                        <option value="Obra nueva / A estrenar">Obra nueva / A estrenar</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-base font-bold font-heading {{ $vfIsDark ? 'text-white' : 'text-slate-900' }} mb-4">2.
                                Datos de Envío del Informe ACM</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-wider {{ $vfIsDark ? 'text-slate-300' : 'text-slate-600' }} mb-1">Nombre
                                        completo *</label>
                                    <input type="text" name="name" required
                                        class="w-full {{ $vfIsDark ? 'bg-slate-950 border-slate-700 text-white' : 'bg-slate-50 border-slate-200 text-slate-900' }} border rounded px-3 py-2 text-sm focus:outline-hidden focus:border-brand-accent">
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-wider {{ $vfIsDark ? 'text-slate-300' : 'text-slate-600' }} mb-1">Teléfono
                                        móvil *</label>
                                    <input type="tel" name="phone" required
                                        class="w-full {{ $vfIsDark ? 'bg-slate-950 border-slate-700 text-white' : 'bg-slate-50 border-slate-200 text-slate-900' }} border rounded px-3 py-2 text-sm focus:outline-hidden focus:border-brand-accent">
                                </div>
                                <div class="sm:col-span-2">
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-wider {{ $vfIsDark ? 'text-slate-300' : 'text-slate-600' }} mb-1">Correo
                                        electrónico *</label>
                                    <input type="email" name="email" required placeholder="recibirá su informe en este email..."
                                        class="w-full {{ $vfIsDark ? 'bg-slate-950 border-slate-700 text-white' : 'bg-slate-50 border-slate-200 text-slate-900' }} border rounded px-3 py-2 text-sm focus:outline-hidden focus:border-brand-accent">
                                </div>
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full py-3.5 rounded bg-brand-primary hover:bg-brand-accent text-white font-bold text-xs uppercase tracking-wider transition duration-300 shadow-lg cursor-pointer">
                            <span data-editable="button_text">{{ $vfButton }}</span>
                        </button>
                    </form>
                </div>
            </div>

        @elseif($baseType === 'valuation_guarantees')
            @php
                $guarItems = $s['items'] ?? [
                    ['title' => $s['guar_1_title'] ?? 'Cruce Notarial Oficial', 'desc' => $s['guar_1_desc'] ?? 'Algoritmo auditado contra precios reales de escrituración.', 'icon' => 'verified'],
                    ['title' => $s['guar_2_title'] ?? '100% Confidencial', 'desc' => $s['guar_2_desc'] ?? 'Sin llamadas comerciales intrusivas ni publicación de datos.', 'icon' => 'lock'],
                    ['title' => $s['guar_3_title'] ?? 'Asesor Colegiado COAPI', 'desc' => $s['guar_3_desc'] ?? 'Revisión presencial opcional por perito judicial inmobiliario.', 'icon' => 'support_agent'],
                ];
                $gAlign = $s['alignment'] ?? 'center';
                $gCols = (int) ($s['columns'] ?? 3);
                $gBg = $s['bg_style'] ?? 'transparent';
                $gPadding = $s['padding'] ?? 'standard';
                $gMaxWidth = ($s['max_width'] ?? 'standard') === 'narrow' ? 'max-w-3xl' : 'max-w-4xl';
                $gPadClass = match($gPadding) { 'compact' => 'pb-6 pt-2', 'generous' => 'py-16', default => 'pb-12 pt-4' };
                $gBgClass = match($gBg) {
                    'dark' => 'bg-slate-950',
                    'soft_surface' => 'bg-slate-50',
                    'white' => 'bg-white',
                    default => ''
                };
                $gridGuar = match ($gCols) {
                    1 => 'grid-cols-1 max-w-sm mx-auto',
                    2 => 'grid-cols-1 sm:grid-cols-2 max-w-2xl mx-auto',
                    4 => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4',
                    default => 'grid-cols-1 sm:grid-cols-3'
                };
                $gCardStyle = $s['card_style'] ?? 'card_white';
                $gCardClass = match ($gCardStyle) {
                    'card_soft' => 'bg-slate-50 border border-slate-200/80',
                    'card_transparent' => 'bg-transparent border-0 shadow-none',
                    default => 'bg-white border border-slate-200 shadow-xs'
                };
            @endphp
            <section id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}"
                style="{{ $isEnabled ? '' : 'display: none;' }}" class="{{ $gBgClass }} {{ $gPadClass }}">
                <div class="{{ $gMaxWidth }} mx-auto px-4 sm:px-6 lg:px-8">
                    <div
                        class="p-6 rounded-xl {{ $gCardClass }} grid {{ $gridGuar }} gap-6 {{ $gAlign === 'left' ? 'text-left' : 'text-center' }}">
                        @foreach($guarItems as $idx => $g)
                            <div>
                                <span class="material-symbols-outlined text-amber-500 text-3xl">{{ $g['icon'] ?? 'verified' }}</span>
                                <h4 data-editable="guar_{{ $idx + 1 }}_title" class="text-sm font-bold text-slate-900 mt-2">
                                    {{ $g['title'] ?? '' }}</h4>
                                <p data-editable="guar_{{ $idx + 1 }}_desc" class="text-xs text-slate-500 mt-1">{{ $g['desc'] ?? '' }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @else
            @include('portal.partials.general-sections')
        @endif
    @endforeach

@endsection
@extends('layouts.portal')

@php
    $portalTitle = (!empty($themeSetting?->seo_title) ? $themeSetting->seo_title : (!empty($theme?->seo_title) ? $theme->seo_title : null));
    if (!$portalTitle) {
        $agencyName = $currentAgency->commercial_name ?? ($agency->commercial_name ?? 'Salamanca Luxury Real Estate');
        $portalTitle = $agencyName . ' | Propiedades Exclusivas en España';
    }
@endphp

@section('title', $portalTitle)

@section('content')

@php
    $pageSecs = $themeSetting?->getSectionsForPage('home');
    $sections = is_array($pageSecs) ? $pageSecs : \App\Models\ThemeSetting::defaultSections();
@endphp

@if(empty($sections) && request()->has('customizer'))
    <div class="py-24 px-4 text-center">
        <div class="max-w-md mx-auto p-8 border-2 border-dashed border-slate-300 dark:border-slate-700 rounded-2xl bg-white/60 dark:bg-slate-900/60 backdrop-blur-sm">
            <span class="material-symbols-outlined text-4xl text-amber-500 mb-2">dashboard_customize</span>
            <h3 class="text-base font-bold text-slate-800 dark:text-slate-200">Página de Inicio sin Bloques</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Has eliminado todos los bloques de la portada. Puedes añadir nuevos bloques desde la pestaña "Capas" del personalizador.</p>
        </div>
    </div>
@endif

@foreach($sections as $sec)
    @php
        $secId = $sec['id'];
        $baseType = preg_replace('/(_copy_\d+|_copy|_copy_[a-zA-Z0-9]+|_[a-zA-Z0-9]{13})$/', '', $secId);
        $s = $sec['settings'] ?? [];
        $isEnabled = $sec['enabled'] ?? true;
    @endphp

    @if($baseType === 'hero_search')
        @php
            $heroBadge = $s['badge'] ?? 'Colección Residencial Exclusiva • Milla de Oro';
            $heroShowBadge = filter_var($s['show_badge'] ?? true, FILTER_VALIDATE_BOOLEAN);
            $heroTitle = $s['title'] ?? 'El Arte de Vivir en las Direcciones Más Codiciadas';
            $heroSubtitle = $s['subtitle'] ?? 'Selección curada de áticos con terraza, fincas señoriales y residencias singulares en los barrios más emblemáticos de España.';
            $heroBg = $s['bg_image'] ?? 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=2000&q=85';
            $heroOverlay = $s['overlay_opacity'] ?? 60;
            $heroButton = $s['button_text'] ?? 'Explorar Cartera';
            $heroAlign = $s['alignment'] ?? 'center';

            $heroMinHClass = match($s['height'] ?? 'monumental') {
                'fullscreen' => 'min-h-screen',
                'monumental' => 'min-h-[720px]',
                'standard' => 'min-h-[560px]',
                'compact' => 'min-h-[440px]',
                default => 'min-h-[640px]',
            };

            $heroPadClass = match($s['padding'] ?? 'standard') {
                'compact' => 'py-12',
                'generous' => 'py-28 lg:py-36',
                default => 'py-20 lg:py-24',
            };

            $heroMaxWidthClass = match($s['max_width'] ?? 'standard') {
                'narrow' => 'max-w-4xl',
                'full' => 'max-w-7xl',
                default => 'max-w-6xl',
            };

            $heroBoxClass = match($s['box_style'] ?? 'classic_white') {
                'glassmorphism' => 'bg-slate-900/40 backdrop-blur-xl text-white border border-white/20',
                'minimal_dark' => 'bg-slate-950/85 backdrop-blur-md text-white border border-amber-500/30',
                default => 'bg-white/95 backdrop-blur-md text-slate-800 border border-white/20',
            };

            $heroRadiusClass = match($s['border_radius'] ?? 'rounded') {
                'none' => 'rounded-none',
                'subtle' => 'rounded-md',
                'pill' => 'rounded-3xl',
                default => 'rounded-xl',
            };

            $heroInputRadius = match($s['border_radius'] ?? 'rounded') {
                'none' => 'rounded-none',
                'subtle' => 'rounded',
                'pill' => 'rounded-full px-4',
                default => 'rounded-md',
            };

            $heroShadowClass = match($s['box_shadow'] ?? 'deep') {
                'none' => 'shadow-none',
                'subtle' => 'shadow-md',
                default => 'shadow-2xl',
            };

            $heroTintClass = match($s['overlay_tint'] ?? 'slate') {
                'navy' => 'overlay-tint-navy',
                'sepia' => 'overlay-tint-sepia',
                'emerald' => 'overlay-tint-emerald',
                default => 'overlay-tint-slate',
            };

            $isDarkBox = ($s['box_style'] ?? 'classic_white') !== 'classic_white';
        @endphp
        <section id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}" style="{{ $isEnabled ? '' : 'display: none;' }}" class="relative {{ $heroMinHClass }} {{ $heroPadClass }} flex items-center justify-center bg-slate-900 text-white overflow-hidden px-4 sm:px-6 lg:px-8 transition-all duration-300">
            <div class="absolute inset-0 z-0">
                <img data-editable="bg_image" 
                     src="{{ $heroBg }}" 
                     alt="Propiedades Exclusivas" 
                     class="w-full h-full object-cover object-center transform scale-105 transition-all duration-700">
                <div data-editable="overlay" 
                     class="absolute inset-0 {{ $heroTintClass }} transition-all duration-300"
                     style="opacity: {{ $heroOverlay / 100 }};"></div>
            </div>

            <div class="relative z-10 {{ $heroMaxWidthClass }} w-full mx-auto space-y-8 {{ $heroAlign === 'left' ? 'text-left' : 'text-center' }}" data-editable="container">
                <div data-editable="badge_wrapper" style="{{ $heroShowBadge ? '' : 'display: none !important;' }}" class="inline-flex items-center space-x-2 px-3 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-xs tracking-wider uppercase text-[var(--color-accent)] font-semibold shadow-xs {{ $heroShowBadge ? '' : '!hidden hidden' }}">
                    <span data-editable="badge">{{ $heroBadge }}</span>
                </div>

                <h1 data-editable="title" class="text-4xl sm:text-5xl lg:text-6xl font-bold font-heading tracking-tight text-white leading-tight">
                    {!! $heroTitle !!}
                </h1>

                <p data-editable="subtitle" class="max-w-2xl text-base sm:text-lg text-slate-200/90 font-light leading-relaxed {{ $heroAlign === 'left' ? '' : 'mx-auto' }}">
                    {{ $heroSubtitle }}
                </p>

                <div data-editable="search_box" class="max-w-4xl {{ $heroBoxClass }} {{ $heroRadiusClass }} {{ $heroShadowClass }} p-3.5 sm:p-5 transition-all duration-300 {{ $heroAlign === 'left' ? '' : 'mx-auto' }}">
                    <form action="{{ route('portal.catalog') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-left">
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider {{ $isDarkBox ? 'text-slate-300' : 'text-slate-500' }} mb-1">Operación</label>
                            <select name="operation" class="w-full {{ $heroInputRadius }} {{ $isDarkBox ? 'bg-slate-900/80 text-white border-slate-700' : 'bg-slate-50 text-slate-800 border-slate-200' }} border px-3 py-2 text-sm focus:outline-hidden focus:border-[var(--color-accent)]">
                                <option value="" class="text-slate-800">Comprar / Alquilar</option>
                                <option value="venta" selected class="text-slate-800">Comprar (Venta)</option>
                                <option value="alquiler" class="text-slate-800">Alquiler Residencial</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider {{ $isDarkBox ? 'text-slate-300' : 'text-slate-500' }} mb-1">Tipología</label>
                            <select name="type" class="w-full {{ $heroInputRadius }} {{ $isDarkBox ? 'bg-slate-900/80 text-white border-slate-700' : 'bg-slate-50 text-slate-800 border-slate-200' }} border px-3 py-2 text-sm focus:outline-hidden focus:border-[var(--color-accent)]">
                                <option value="" class="text-slate-800">Todos los tipos</option>
                                <option value="atico" class="text-slate-800">Ático con Terraza</option>
                                <option value="piso" class="text-slate-800">Piso Señorial</option>
                                <option value="chalet" class="text-slate-800">Villa / Chalet</option>
                                <option value="duplex" class="text-slate-800">Dúplex</option>
                                <option value="edificio" class="text-slate-800">Edificio en Rentabilidad</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider {{ $isDarkBox ? 'text-slate-300' : 'text-slate-500' }} mb-1">Zona o Barrio</label>
                            <input type="text" name="location" placeholder="Salamanca, Chamberí..." class="w-full {{ $heroInputRadius }} {{ $isDarkBox ? 'bg-slate-900/80 text-white placeholder-slate-400 border-slate-700' : 'bg-slate-50 text-slate-800 placeholder-slate-400 border-slate-200' }} border px-3 py-2 text-sm focus:outline-hidden focus:border-[var(--color-accent)]">
                        </div>

                        <div class="flex items-end">
                            <button type="submit" data-editable="search_button" class="w-full {{ $heroInputRadius }} bg-brand-primary hover:bg-brand-accent text-white font-semibold py-2 px-4 text-sm transition-all duration-300 shadow-md flex items-center justify-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                <span data-editable="button_text">{{ $heroButton }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

    @elseif($baseType === 'ai_valuation')
        @php
            $aiBadge = $s['badge'] ?? 'Algoritmo Hipotecario & Catastral';
            $aiShowBadge = filter_var($s['show_badge'] ?? true, FILTER_VALIDATE_BOOLEAN);
            $aiTitle = $s['title'] ?? 'Valoración Inmediata con Inteligencia Artificial';
            $aiSubtitle = $s['subtitle'] ?? 'Tasación instantánea cruzando datos de la Dirección General del Catastro y transacciones notariales reales.';
            $aiButton = $s['button_text'] ?? 'Calcular Valor de Mercado';
            $aiBg = $s['bg_image'] ?? 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1200&q=80';
            $aiOverlay = $s['overlay_opacity'] ?? 50;

            // Form Labels & Placeholders
            $aiField1Label = $s['field_1_label'] ?? 'Dirección o Referencia Catastral';
            $aiField1Ph = $s['field_1_placeholder'] ?? 'Ej. Calle Velázquez 45 o 9872023VH5797S...';
            $aiField2Label = $s['field_2_label'] ?? 'Nombre Completo';
            $aiField2Ph = $s['field_2_placeholder'] ?? 'Su nombre';
            $aiField3Label = $s['field_3_label'] ?? 'Teléfono Móvil';
            $aiField3Ph = $s['field_3_placeholder'] ?? '+34 600...';
            $aiField4Label = $s['field_4_label'] ?? 'Correo Electrónico';
            $aiField4Ph = $s['field_4_placeholder'] ?? 'para recibir el informe PDF...';

            // Trust Guarantees (Checks)
            $aiGuarantees = $s['guarantees'] ?? [
                '100% Gratuito y Confidencial',
                'Basado en Testigos Registrales'
            ];

            // Layout & Spacing
            $aiPadClass = match($s['padding'] ?? 'standard') {
                'compact' => 'py-12',
                'generous' => 'py-28',
                default => 'py-20',
            };

            $aiMaxWidth = match($s['max_width'] ?? 'standard') {
                'narrow' => 'max-w-5xl',
                default => 'max-w-7xl',
            };

            $aiLayoutOrder = ($s['layout_order'] ?? 'direct') === 'reverse' ? 'lg:flex-row-reverse' : 'lg:flex-row';

            // Estilos PRO
            $aiOuterBgClass = match($s['bg_style'] ?? 'soft_surface') {
                'dark' => 'bg-slate-950 text-white border-y border-slate-800',
                'white' => 'bg-white text-slate-900 border-y border-slate-200',
                'transparent' => 'bg-transparent',
                default => 'bg-brand-soft border-y border-slate-200/80',
            };

            $aiCardTheme = match($s['card_style'] ?? 'card_dark') {
                'card_glass' => 'bg-slate-900/70 backdrop-blur-2xl text-white border border-white/20 shadow-2xl',
                'card_white' => 'bg-white text-slate-900 border border-slate-200/90 shadow-2xl',
                default => 'bg-slate-950 text-white border border-amber-500/25 shadow-2xl',
            };

            $aiRadiusClass = match($s['border_radius'] ?? 'rounded') {
                'none' => 'rounded-none',
                'subtle' => 'rounded-md',
                'pill' => 'rounded-3xl',
                default => 'rounded-2xl',
            };

            $aiInputRadius = match($s['border_radius'] ?? 'rounded') {
                'none' => 'rounded-none',
                'subtle' => 'rounded',
                'pill' => 'rounded-full px-4',
                default => 'rounded-md',
            };

            $aiShowGlow = filter_var($s['show_glow'] ?? true, FILTER_VALIDATE_BOOLEAN);
            $isWhiteCard = ($s['card_style'] ?? 'card_dark') === 'card_white';
        @endphp
        <section id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}" style="{{ $isEnabled ? '' : 'display: none;' }}" class="{{ $aiOuterBgClass }} {{ $aiPadClass }} transition-all duration-300">
            <div class="{{ $aiMaxWidth }} mx-auto px-4 sm:px-6 lg:px-8" data-editable="container">
                <div class="{{ $aiCardTheme }} {{ $aiRadiusClass }} p-8 sm:p-12 relative overflow-hidden transition-all duration-300">
                    <div class="absolute inset-0 z-0 opacity-20 pointer-events-none">
                        <img data-editable="bg_image" src="{{ $aiBg }}" alt="Valoración IA" class="w-full h-full object-cover">
                    </div>
                    @if($aiShowGlow)
                    <div class="absolute -right-20 -bottom-20 w-96 h-96 rounded-full bg-[var(--color-accent)]/15 blur-3xl pointer-events-none"></div>
                    @endif

                    <div class="relative z-10 flex flex-col {{ $aiLayoutOrder }} gap-10 lg:gap-14 items-center">
                        <div class="space-y-5 flex-1">
                            <div data-editable="badge_wrapper" style="{{ $aiShowBadge ? '' : 'display: none !important;' }}" class="inline-block {{ $aiShowBadge ? '' : '!hidden hidden' }}">
                                <span data-editable="badge" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full {{ $isWhiteCard ? 'bg-amber-500/15 text-amber-700 border border-amber-500/30' : 'bg-amber-500/20 text-amber-300 border border-amber-400/30' }} text-xs font-bold uppercase tracking-wider shadow-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    <span>{{ $aiBadge }}</span>
                                    </span>
                            </div>

                            <h2 data-editable="title" class="text-3xl sm:text-4xl font-bold font-heading {{ $isWhiteCard ? 'text-slate-900' : 'text-white' }} leading-tight">
                                {!! $aiTitle !!}
                            </h2>

                            <p data-editable="subtitle" class="{{ $isWhiteCard ? 'text-slate-600' : 'text-slate-300' }} text-sm sm:text-base leading-relaxed">
                                {{ $aiSubtitle }}
                            </p>

                            <div class="flex flex-wrap items-center gap-4 text-xs {{ $isWhiteCard ? 'text-slate-600' : 'text-slate-400' }} pt-2" data-editable="guarantees_wrapper">
                                @foreach($aiGuarantees as $gIdx => $gItem)
                                    @php $gText = is_array($gItem) ? ($gItem['text'] ?? '') : $gItem; @endphp
                                    @if(!empty($gText))
                                    <span class="inline-flex items-center space-x-1.5 font-medium" data-guarantee-item="{{ $gIdx }}">
                                        <svg class="w-4 h-4 {{ $isWhiteCard ? 'text-emerald-600' : 'text-emerald-400' }} shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <span data-guarantee-text="{{ $gIdx }}">{{ $gText }}</span>
                                        </span>
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        <div class="w-full lg:w-1/2 max-w-lg {{ $isWhiteCard ? 'bg-slate-50 border border-slate-200' : 'bg-white/10 backdrop-blur-md border border-white/15' }} p-6 sm:p-8 {{ $aiRadiusClass }} shadow-lg transition-all duration-300">
                            <form x-data="{
                                    submitting: false,
                                    submittedRecently: false,
                                    handleSubmit(e) {
                                        this.submitting = true;
                                        const form = e.target;
                                        const formData = new FormData(form);
                                        fetch(form.action, {
                                            method: 'POST',
                                            body: formData,
                                            headers: {
                                                'Accept': 'application/json',
                                                'X-Requested-With': 'XMLHttpRequest'
                                            }
                                        })
                                        .then(res => {
                                            if (!res.ok) throw new Error('Error al enviar');
                                            return res.json();
                                        })
                                        .then(data => {
                                            this.submitting = false;
                                            if (data.success) {
                                                this.submittedRecently = true;
                                                form.reset();
                                                (window.showPortalToast ? window.showPortalToast({ type: 'success', title: '¡Solicitud Enviada con Éxito!', message: data.message || 'Un asesor patrimonial de nuestro equipo se pondrá en contacto con usted a la mayor brevedad.' }) : window.dispatchEvent(new CustomEvent('portal-toast', { detail: { type: 'success', title: '¡Solicitud Enviada con Éxito!', message: data.message || 'Un asesor patrimonial de nuestro equipo se pondrá en contacto con usted a la mayor brevedad.' } })));
                                                setTimeout(() => { this.submittedRecently = false; }, 4000);
                                            } else {
                                                window.dispatchEvent(new CustomEvent('portal-toast', {
                                                    detail: {
                                                        type: 'error',
                                                        title: 'Error al enviar',
                                                        message: data.message || 'No se pudo procesar la solicitud.'
                                                    }
                                                }));
                                            }
                                        })
                                        .catch(err => {
                                            this.submitting = false;
                                            form.submit();
                                        });
                                    }
                                }" 
                                @submit.prevent="handleSubmit($event)" action="{{ route('portal.submit_lead') }}" method="POST" class="space-y-4">
                                @csrf
                                <input type="hidden" name="origin" value="valoracion_ia_home">
                                <div>
                                    <label data-editable="field_1_label" class="block text-xs font-semibold uppercase tracking-wider {{ $isWhiteCard ? 'text-slate-700' : 'text-slate-300' }} mb-1">{{ $aiField1Label }}</label>
                                    <input data-editable-placeholder="field_1_placeholder" type="text" name="message" required placeholder="{{ $aiField1Ph }}" class="w-full {{ $aiInputRadius }} {{ $isWhiteCard ? 'bg-white border-slate-300 text-slate-800 placeholder-slate-400 focus:border-amber-500' : 'bg-slate-900/80 border-slate-700 text-white placeholder-slate-400 focus:border-amber-400' }} border px-3 py-2.5 text-sm focus:outline-hidden transition shadow-2xs">
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label data-editable="field_2_label" class="block text-xs font-semibold uppercase tracking-wider {{ $isWhiteCard ? 'text-slate-700' : 'text-slate-300' }} mb-1">{{ $aiField2Label }}</label>
                                        <input data-editable-placeholder="field_2_placeholder" type="text" name="name" required placeholder="{{ $aiField2Ph }}" class="w-full {{ $aiInputRadius }} {{ $isWhiteCard ? 'bg-white border-slate-300 text-slate-800 placeholder-slate-400 focus:border-amber-500' : 'bg-slate-900/80 border-slate-700 text-white placeholder-slate-400 focus:border-amber-400' }} border px-3 py-2 text-sm focus:outline-hidden transition shadow-2xs">
                                    </div>
                                    <div>
                                        <label data-editable="field_3_label" class="block text-xs font-semibold uppercase tracking-wider {{ $isWhiteCard ? 'text-slate-700' : 'text-slate-300' }} mb-1">{{ $aiField3Label }}</label>
                                        <input data-editable-placeholder="field_3_placeholder" type="tel" name="phone" required placeholder="{{ $aiField3Ph }}" class="w-full {{ $aiInputRadius }} {{ $isWhiteCard ? 'bg-white border-slate-300 text-slate-800 placeholder-slate-400 focus:border-amber-500' : 'bg-slate-900/80 border-slate-700 text-white placeholder-slate-400 focus:border-amber-400' }} border px-3 py-2 text-sm focus:outline-hidden transition shadow-2xs">
                                    </div>
                                </div>
                                <div>
                                    <label data-editable="field_4_label" class="block text-xs font-semibold uppercase tracking-wider {{ $isWhiteCard ? 'text-slate-700' : 'text-slate-300' }} mb-1">{{ $aiField4Label }}</label>
                                    <input data-editable-placeholder="field_4_placeholder" type="email" name="email" required placeholder="{{ $aiField4Ph }}" class="w-full {{ $aiInputRadius }} {{ $isWhiteCard ? 'bg-white border-slate-300 text-slate-800 placeholder-slate-400 focus:border-amber-500' : 'bg-slate-900/80 border-slate-700 text-white placeholder-slate-400 focus:border-amber-400' }} border px-3 py-2 text-sm focus:outline-hidden transition shadow-2xs">
                                </div>
                                <button type="submit" :disabled="submitting" class="w-full {{ $aiInputRadius }} bg-brand-accent hover:bg-amber-400 hover:brightness-105 active:scale-[0.98] hover:shadow-xl hover:shadow-amber-500/20 text-slate-950 font-bold py-3.5 px-5 text-sm uppercase tracking-wider transition-all duration-300 shadow-lg cursor-pointer flex items-center justify-center gap-2 disabled:opacity-60 disabled:cursor-not-allowed">
                                    <span x-show="!submitting && !submittedRecently" class="inline-flex items-center gap-2">
                                        <svg class="w-4 h-4 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                        <span data-editable="button_text">{{ $aiButton }}</span>
                                        </span>
                                    <span x-show="submitting" style="display: none;" class="inline-flex items-center gap-2">
                                        <svg class="animate-spin h-4 w-4 text-slate-950" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                        </svg>
                                        <span>Procesando Valoración...</span>
                                        </span>
                                    <span x-show="submittedRecently" style="display: none;" class="inline-flex items-center gap-2 text-emerald-950 font-extrabold">
                                        <svg class="w-4 h-4 text-emerald-950" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        <span>¡Solicitud Enviada!</span>
                                        </span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    @elseif($baseType === 'agency_team')
        @php
            $agencyBadge = $s['badge'] ?? 'Autoridad Inmobiliaria Colegiada';
            $agencyShowBadge = filter_var($s['show_badge'] ?? true, FILTER_VALIDATE_BOOLEAN);
            $agencyTitle = $s['title'] ?? 'Líderes en Asesoramiento Patrimonial';
            $agencySubtitle = $s['subtitle'] ?? 'Más de dos décadas conectando a propietarios exigentes con inversores privados e institucionales.';
            $agencyYears = $s['years_exp'] ?? '25+';
            $agencyVol = $s['volume_managed'] ?? '450M€+';
            $agencyClients = $s['satisfied_clients'] ?? '1.200+';
            $agencyImg = $s['team_image'] ?? 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=800&q=80';
            
            // Tarjeta Flotante Compromiso
            $showFloatingCard = filter_var($s['show_floating_card'] ?? true, FILTER_VALIDATE_BOOLEAN);
            $floatingTitle = $s['floating_card_title'] ?? 'Compromiso Notarial';
            $floatingDesc = $s['floating_card_desc'] ?? 'Todas nuestras operaciones cuentan con garantía de asesoría fiscal colegiada y protocolo contra el blanqueo de capitales.';
            $floatingStyle = $s['floating_card_style'] ?? 'dark_luxury';
            $floatingCardClass = match($floatingStyle) {
                'white_clean' => 'bg-white text-slate-900 border border-slate-200 shadow-2xl',
                'glass' => 'bg-slate-950/80 backdrop-blur-md text-white border border-white/20 shadow-2xl',
                'gold_accent' => 'bg-amber-950/90 text-white border border-amber-500/40 shadow-2xl',
                default => 'bg-slate-900 text-white shadow-xl'
            };

            // Estilos de Fondo y Ambiente
            $teamBg = $s['bg_style'] ?? 'soft_surface';
            $teamBgClass = match($teamBg) {
                'dark' => 'bg-slate-950 text-white border-t border-slate-900',
                'white' => 'bg-white text-slate-900 border-t border-slate-100',
                'transparent' => 'bg-transparent text-slate-900 dark:text-white',
                default => 'bg-slate-50 dark:bg-slate-900/60 text-slate-900 dark:text-white border-t border-slate-200/80 dark:border-slate-800'
            };
            $isDarkBg = ($teamBg === 'dark');

            // Disposición y Geometría
            $teamPadding = $s['padding'] ?? 'standard';
            $teamPadClass = match($teamPadding) {
                'compact' => 'py-12',
                'generous' => 'py-28',
                default => 'py-20'
            };
            $teamMaxWidth = ($s['max_width'] ?? 'standard') === 'narrow' ? 'max-w-5xl' : 'max-w-7xl';
            $teamAlignment = $s['alignment'] ?? 'left';
            $alignClass = ($teamAlignment === 'center') ? 'text-center' : 'text-left';
            $metricsAlignClass = ($teamAlignment === 'center') ? 'justify-center' : 'justify-start';

            // Orientación de Columnas (layout_order o layout_orientation)
            $teamOrder = $s['layout_order'] ?? ($s['layout_orientation'] ?? 'direct');
            $textOrderClass = ($teamOrder === 'reverse' || $teamOrder === 'image_left') ? 'lg:order-2' : 'lg:order-1';
            $imgOrderClass = ($teamOrder === 'reverse' || $teamOrder === 'image_left') ? 'lg:order-1' : 'lg:order-2';

            // Marco y Composición de la Foto
            $teamFrame = $s['image_frame'] ?? 'rounded_luxury';
            $frameClass = match($teamFrame) {
                'bordered_frame' => 'rounded-2xl border-4 border-amber-500 shadow-2xl',
                'clean' => 'rounded-lg shadow-md',
                default => 'rounded-2xl shadow-2xl'
            };

            // Estilo de KPIs
            $kpiStyle = $s['kpi_style'] ?? 'standard';
            $kpiBoxClass = match($kpiStyle) {
                'boxed' => ($isDarkBg ? 'bg-slate-900/90 border border-slate-800' : 'bg-white dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/80') . ' p-4 rounded-xl shadow-xs',
                'gold' => ($isDarkBg ? 'bg-amber-950/30 border border-amber-500/30' : 'bg-amber-500/10 border border-amber-500/30') . ' p-4 rounded-xl shadow-xs',
                default => 'p-2'
            };
        @endphp
        <section id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}" style="{{ $isEnabled ? '' : 'display: none;' }}" class="{{ $teamBgClass }} {{ $teamPadClass }} px-4 sm:px-6 lg:px-8 transition-colors duration-300">
            <div data-editable="container" class="{{ $teamMaxWidth }} mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div class="space-y-6 {{ $textOrderClass }} {{ $alignClass }}">
                        <div data-editable="badge_wrapper" style="{{ $agencyShowBadge ? '' : 'display: none !important;' }}" class="{{ $agencyShowBadge ? '' : '!hidden hidden' }}">
                            <span data-editable="badge" class="inline-block text-xs uppercase tracking-widest text-amber-500 font-bold bg-amber-500/10 px-3 py-1 rounded-full border border-amber-500/20">{{ $agencyBadge }}</span>
                        </div>
                        <h2 data-editable="title" class="text-3xl sm:text-4xl font-bold font-heading leading-tight {{ $isDarkBg ? 'text-white' : 'text-slate-900 dark:text-white' }}">{{ $agencyTitle }}</h2>
                        <p data-editable="subtitle" class="text-base leading-relaxed {{ $isDarkBg ? 'text-slate-300' : 'text-slate-600 dark:text-slate-400' }}">{{ $agencySubtitle }}</p>
                        @php
                            $yLabel = $s['years_label'] ?? 'Años de Trayectoria';
                            $vLabel = $s['volume_label'] ?? 'Volumen Gestionado';
                            $cLabel = $s['clients_label'] ?? 'Clientes Satisfechos';
                        @endphp
                        <div class="grid grid-cols-3 gap-4 pt-6 border-t {{ $isDarkBg ? 'border-slate-800' : 'border-slate-200 dark:border-slate-800' }} text-center">
                            <div class="{{ $kpiBoxClass }}">
                                <p data-editable="years_exp" class="text-3xl font-bold font-heading text-amber-500">{{ $agencyYears }}</p>
                                <p data-editable="years_label" class="text-xs {{ $isDarkBg ? 'text-slate-400' : 'text-slate-500 dark:text-slate-400' }} font-medium uppercase tracking-wider mt-1">{{ $yLabel }}</p>
                            </div>
                            <div class="{{ $kpiBoxClass }}">
                                <p data-editable="volume_managed" class="text-3xl font-bold font-heading text-amber-500">{{ $agencyVol }}</p>
                                <p data-editable="volume_label" class="text-xs {{ $isDarkBg ? 'text-slate-400' : 'text-slate-500 dark:text-slate-400' }} font-medium uppercase tracking-wider mt-1">{{ $vLabel }}</p>
                            </div>
                            <div class="{{ $kpiBoxClass }}">
                                <p data-editable="satisfied_clients" class="text-3xl font-bold font-heading text-amber-500">{{ $agencyClients }}</p>
                                <p data-editable="clients_label" class="text-xs {{ $isDarkBg ? 'text-slate-400' : 'text-slate-500 dark:text-slate-400' }} font-medium uppercase tracking-wider mt-1">{{ $cLabel }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="relative {{ $imgOrderClass }}">
                        <div class="aspect-4/3 overflow-hidden {{ $frameClass }}">
                            <img data-editable="team_image" src="{{ $agencyImg }}" alt="Equipo Directivo" class="w-full h-full object-cover">
                        </div>
                        <div data-editable="floating_card" style="{{ $showFloatingCard ? '' : 'display: none !important;' }}" class="absolute -bottom-6 -left-6 p-6 rounded-xl {{ $floatingCardClass }} max-w-xs hidden sm:block transition-all duration-300">
                            <p data-editable="floating_card_title" class="text-xs font-bold text-amber-400 uppercase tracking-wider">{{ $floatingTitle }}</p>
                            <p data-editable="floating_card_desc" class="text-xs {{ $floatingStyle === 'white_clean' ? 'text-slate-600' : 'text-slate-300' }} mt-1 leading-relaxed">{{ $floatingDesc }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    @elseif($baseType === 'testimonials_reviews')
        @php
            $testiBadge = $s['badge'] ?? 'Testimonios Auditados';
            $testiShowBadge = filter_var($s['show_badge'] ?? true, FILTER_VALIDATE_BOOLEAN);
            $testiTitle = $s['title'] ?? 'La Confianza de Nuestros Clientes';
            $testiSubtitle = $s['subtitle'] ?? 'Opiniones y experiencias reales de compradores y vendedores en operaciones prime.';
            
            // Insignia PRO de Calificación / Google Reviews
            $showTrustBadge = filter_var($s['show_trust_badge'] ?? true, FILTER_VALIDATE_BOOLEAN);
            $trustBadgeText = $s['trust_badge_text'] ?? 'Valoración 4.9/5 en Google Reviews & Testigos Notariales';

            $tAlign = $s['alignment'] ?? 'center';
            $tBg = $s['bg_style'] ?? 'soft_surface';
            $tCardStyle = $s['card_style'] ?? 'white_shadow';
            $tStarsColor = $s['stars_color'] ?? 'amber';
            $showStars = filter_var($s['show_stars'] ?? true, FILTER_VALIDATE_BOOLEAN);
            $avatarStyle = $s['avatar_style'] ?? 'gold';
            $quoteDecoration = $s['quote_decoration'] ?? 'none';
            $layoutVariant = $s['layout_variant'] ?? 'grid';
            $tPadding = $s['padding'] ?? 'standard';
            $tCols = (int)($s['columns'] ?? 3);
            $tMaxWidth = ($s['max_width'] ?? 'standard') === 'narrow' ? 'max-w-5xl' : 'max-w-7xl';
            $tLayoutMode = $s['layout_mode'] ?? 'grid';
            
            $tPadClass = match($tPadding) { 'compact' => 'py-16 sm:py-20', 'generous' => 'py-32 sm:py-40', default => 'py-24 sm:py-32' };
            
            // 4 Ambientes diferenciados de fondo
            $tBgClass = match($tBg) {
                'dark' => 'bg-slate-950 text-white border-t border-slate-900',
                'gradient_warm' => 'bg-gradient-to-b from-amber-50/50 via-slate-50 to-white dark:from-slate-900 dark:via-slate-950 dark:to-slate-950 text-slate-900 dark:text-white border-t border-amber-100 dark:border-slate-800',
                'white' => 'bg-white text-slate-900 dark:bg-slate-950 dark:text-white border-t border-slate-100 dark:border-slate-900',
                default => 'bg-slate-50 dark:bg-slate-900/60 text-slate-900 dark:text-white border-t border-slate-200/80 dark:border-slate-800'
            };
            $isDarkBg = ($tBg === 'dark');
            
            $tCardClass = match($tCardStyle) {
                'dark_luxury' => 'bg-slate-900/90 border border-slate-800 text-white shadow-xl',
                'soft_surface' => 'bg-white/80 dark:bg-slate-800/80 border border-slate-200/80 dark:border-slate-700 text-slate-900 dark:text-white shadow-xs',
                'glass' => 'bg-white/60 dark:bg-slate-900/60 backdrop-blur-md border border-white/40 dark:border-slate-800 text-slate-900 dark:text-white shadow-lg',
                'gold_bordered' => ($isDarkBg ? 'bg-slate-900' : 'bg-white') . ' border-2 border-amber-500/50 shadow-xl',
                default => 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-xl'
            };
            
            $starColorClass = match($tStarsColor) {
                'emerald' => 'text-emerald-500',
                'blue' => 'text-blue-500',
                'silver' => 'text-slate-400',
                default => 'text-amber-400'
            };
            
            // Items: Respeta array vacío cuando el usuario los borra todos
            $hasExplicitItems = isset($s['items']) && is_array($s['items']);
            $testiItems = $hasExplicitItems ? $s['items'] : [
                ['quote' => $s['testi_1_quote'] ?? 'Vendieron nuestro ático en Recoletos en menos de 45 días sin publicar fotos comprometedoras en portales. Máxima discreción.', 'author' => $s['testi_1_author'] ?? 'Familia Ruiz-Mateos', 'role' => $s['testi_1_role'] ?? 'Vendedores en Barrio Salamanca', 'stars' => 5],
                ['quote' => $s['testi_2_quote'] ?? 'Su asesoría jurídica nos ahorró semanas de trámites con la Golden Visa y el registro. El equipo es de un nivel excelente.', 'author' => $s['testi_2_author'] ?? 'Dr. Alejandro Lozano', 'role' => $s['testi_2_role'] ?? 'Comprador Internacional en El Viso', 'stars' => 5],
                ['quote' => $s['testi_3_quote'] ?? 'La valoración IA fue sorprendentemente precisa comparada con la tasación de la entidad bancaria. Muy recomendables.', 'author' => $s['testi_3_author'] ?? 'Carmen Gómez de la Serna', 'role' => $s['testi_3_role'] ?? 'Propietaria en Chamberí', 'stars' => 5],
            ];
            
            $countTestis = count($testiItems);
            $gridTesti = match(true) {
                $layoutVariant === 'spotlight' => 'grid-cols-1 max-w-3xl mx-auto',
                $countTestis === 1 => 'grid-cols-1 max-w-2xl mx-auto',
                $countTestis === 2 && $tCols >= 2 => 'grid-cols-1 md:grid-cols-2 max-w-4xl mx-auto',
                $tCols === 1 => 'grid-cols-1 max-w-2xl mx-auto',
                $tCols === 2 => 'grid-cols-1 md:grid-cols-2 max-w-4xl mx-auto',
                $tCols === 4 => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-4',
                default => 'grid-cols-1 md:grid-cols-3'
            };
        @endphp
        <section id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}" style="{{ $isEnabled ? '' : 'display: none;' }}" class="{{ $tPadClass }} px-4 sm:px-6 lg:px-8 {{ $tMaxWidth }} mx-auto {{ $tBgClass }} transition-colors duration-300">
            <div data-editable="container" class="{{ $tAlign === 'left' ? 'text-left max-w-3xl' : 'text-center max-w-3xl mx-auto' }} mb-16 sm:mb-20 space-y-4">
                <div data-editable="badge_wrapper" style="{{ $testiShowBadge ? '' : 'display: none !important;' }}" class="{{ $testiShowBadge ? '' : '!hidden hidden' }}">
                    <span data-editable="badge" class="inline-block text-xs uppercase tracking-widest text-amber-500 font-bold bg-amber-500/10 px-3.5 py-1 rounded-full border border-amber-500/20">{{ $testiBadge }}</span>
                </div>
                <h2 data-editable="title" class="text-3xl sm:text-4xl font-bold font-heading {{ $isDarkBg ? 'text-white' : 'text-slate-900 dark:text-white' }} leading-tight">{{ $testiTitle }}</h2>
                <p data-editable="subtitle" class="text-sm sm:text-base {{ $isDarkBg ? 'text-slate-400' : 'text-slate-600 dark:text-slate-400' }} leading-relaxed">{{ $testiSubtitle }}</p>

                <div data-editable="trust_badge" style="{{ $showTrustBadge ? '' : 'display: none !important;' }}" class="{{ $showTrustBadge ? '' : '!hidden hidden' }} pt-5 sm:pt-6 pb-2">
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-semibold {{ $isDarkBg ? 'bg-slate-900 border border-slate-800 text-amber-400' : 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-200 shadow-sm' }}">
                        <span class="text-amber-500 font-bold tracking-wider">★★★★★</span>
                        <span data-editable="trust_badge_text">{{ $trustBadgeText }}</span>
                    </span>
                </div>
            </div>

            @if(empty($testiItems) && request()->has('customizer'))
                <div class="p-12 text-center border-2 border-dashed border-slate-300 dark:border-slate-700 rounded-2xl bg-white/40 dark:bg-slate-900/40">
                    <span class="material-symbols-outlined text-3xl text-amber-500 mb-1">rate_review</span>
                    <h4 class="text-sm font-bold text-slate-800 dark:text-slate-200">No hay testimonios configurados</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Haz clic en "+ Añadir Reseña" en el panel lateral para incorporar testimonios de tus clientes.</p>
                </div>
            @else
                <div class="grid {{ $gridTesti }} gap-8 lg:gap-10 mt-8 sm:mt-12">
                    @foreach($testiItems as $idx => $t)
                        <div class="relative rounded-2xl {{ $tCardClass }} {{ $layoutVariant === 'spotlight' ? 'text-center p-8 sm:p-12' : ($tAlign === 'left' ? 'text-left p-6 sm:p-8' : 'text-center p-6 sm:p-8') }} flex flex-col justify-between transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl h-full">
                            
                            <!-- Parte superior: Decoración, Estrellas y Cita -->
                            <div class="space-y-4">
                                @if($quoteDecoration === 'gold_quote')
                                    <div class="text-amber-500/80 flex {{ $layoutVariant === 'spotlight' || $tAlign !== 'left' ? 'justify-center' : 'justify-start' }}">
                                        <span class="material-symbols-outlined text-3xl leading-none">format_quote</span>
                                    </div>
                                @elseif($quoteDecoration === 'verified_pill')
                                    <div class="flex {{ $layoutVariant === 'spotlight' || $tAlign !== 'left' ? 'justify-center' : 'justify-start' }}">
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400 bg-amber-500/10 px-2.5 py-0.5 rounded-full border border-amber-500/20">
                                            <span class="material-symbols-outlined text-[13px]">verified</span>
                                            <span>Operación Verificada</span>
                                        </span>
                                    </div>
                                @endif

                                <div data-editable="testi_{{ $idx + 1 }}_stars_wrapper" style="{{ $showStars ? '' : 'display: none !important;' }}" class="{{ $showStars ? '' : '!hidden hidden' }}">
                                    <div data-editable="testi_{{ $idx + 1 }}_stars" class="flex {{ $layoutVariant === 'spotlight' || $tAlign !== 'left' ? 'justify-center' : 'justify-start' }} {{ $starColorClass }} {{ $layoutVariant === 'spotlight' ? 'text-xl' : 'text-base' }} tracking-widest select-none">
                                        {{ str_repeat('★', (int)($t['stars'] ?? 5)) }}
                                    </div>
                                </div>
                                <p class="{{ $layoutVariant === 'spotlight' ? 'text-base sm:text-lg' : 'text-sm sm:text-base' }} leading-relaxed italic break-words {{ $isDarkBg || $tCardStyle === 'dark_luxury' ? 'text-slate-300' : 'text-slate-600 dark:text-slate-300' }}">
                                    <span data-editable="testi_{{ $idx + 1 }}_quote">{{ $t['quote'] ?? '' }}</span>
                                </p>
                            </div>

                            <!-- Parte inferior: Avatar y Autor -->
                            @if($tAlign === 'left' && $layoutVariant !== 'spotlight')
                                <div class="pt-6 mt-6 flex items-center justify-start space-x-3.5 pb-2">
                                    @if($avatarStyle !== 'none')
                                    <div data-editable="testi_{{ $idx + 1 }}_avatar" class="w-11 h-11 rounded-full {{ $avatarStyle === 'dark_gold' ? 'bg-slate-900 border-2 border-amber-500 text-amber-400' : 'bg-amber-500 text-slate-950' }} flex items-center justify-center font-bold text-sm shadow-sm shrink-0 select-none">
                                        {{ substr($t['author'] ?? 'C', 0, 1) }}
                                    </div>
                                    @endif
                                    <div class="text-left min-w-0 flex-1">
                                        <p data-editable="testi_{{ $idx + 1 }}_author" class="text-sm font-bold {{ $isDarkBg || $tCardStyle === 'dark_luxury' ? 'text-white' : 'text-slate-900 dark:text-white' }} leading-tight break-words">{{ $t['author'] ?? 'Cliente' }}</p>
                                        <p data-editable="testi_{{ $idx + 1 }}_role" class="text-xs text-slate-400 mt-1 break-words">{{ $t['role'] ?? 'Cliente Satisfecho' }}</p>
                                    </div>
                                </div>
                            @else
                                <div class="pt-6 mt-6 flex flex-col items-center text-center space-y-2 pb-2">
                                    @if($avatarStyle !== 'none')
                                    <div data-editable="testi_{{ $idx + 1 }}_avatar" class="w-12 h-12 rounded-full {{ $avatarStyle === 'dark_gold' ? 'bg-slate-900 border-2 border-amber-500 text-amber-400' : 'bg-amber-500 text-slate-950' }} flex items-center justify-center font-bold text-base shadow-sm shrink-0 select-none">
                                        {{ substr($t['author'] ?? 'C', 0, 1) }}
                                    </div>
                                    @endif
                                    <div class="min-w-0 w-full">
                                        <p data-editable="testi_{{ $idx + 1 }}_author" class="text-sm font-bold {{ $isDarkBg || $tCardStyle === 'dark_luxury' ? 'text-white' : 'text-slate-900 dark:text-white' }} leading-tight break-words">{{ $t['author'] ?? 'Cliente' }}</p>
                                        <p data-editable="testi_{{ $idx + 1 }}_role" class="text-xs text-slate-400 mt-0.5 break-words">{{ $t['role'] ?? 'Cliente Satisfecho' }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

    @else
        @include('portal.partials.general-sections')
    @endif
@endforeach

@endsection

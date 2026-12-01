<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($themeSetting->seo_title ?? null) ?: (($currentAgency->commercial_name ?? 'Inmobiliaria Prime') . ' | Propiedades Exclusivas en España'))</title>
    <meta name="description" content="@yield('meta_description', ($themeSetting->seo_description ?? null) ?: 'Portal inmobiliario líder en propiedades exclusivas, áticos, villas y activos en rentabilidad.')">
    @if(!empty($themeSetting->favicon))
        <link rel="icon" href="{{ $themeSetting->favicon }}">
    @endif
    <meta property="og:title" content="@yield('title', ($themeSetting->seo_title ?? null) ?: ($currentAgency->commercial_name ?? 'Inmobiliaria Prime'))">
    <meta property="og:description" content="@yield('meta_description', ($themeSetting->seo_description ?? null) ?: 'Portal inmobiliario líder en propiedades exclusivas.')">
    @if(!empty($themeSetting->og_image))
        <meta property="og:image" content="{{ $themeSetting->og_image }}">
    @endif

    <!-- Google Fonts Multi-Theme Collection -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600;700&family=Lora:ital,wght@0,400;0,500;0,600;1,400&family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Material Symbols Outlined -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    <!-- Dynamic CSS Variables from Theme Settings -->
    <style>
        .material-symbols-outlined {
            font-family: 'Material Symbols Outlined' !important;
            font-weight: normal;
            font-style: normal;
            font-size: 24px;
            line-height: 1;
            letter-spacing: normal;
            text-transform: none;
            display: inline-block;
            white-space: nowrap;
            word-wrap: normal;
            direction: ltr;
            -webkit-font-feature-settings: 'liga';
            -webkit-font-smoothing: antialiased;
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
        :root {
            --color-primary: {{ $themeSetting->color_primary ?? '#0F172A' }};
            --color-secondary: {{ $themeSetting->color_secondary ?? '#334155' }};
            --color-accent: {{ $themeSetting->color_accent ?? '#C5A059' }};
            --color-surface: {{ $themeSetting->color_surface ?? '#FFFFFF' }};
            --color-surface-soft: {{ $themeSetting->color_surface_soft ?? '#FBFBFA' }};
            --font-heading: '{{ $themeSetting->font_heading ?? 'Playfair Display' }}', Georgia, serif;
            --font-body: '{{ $themeSetting->font_body ?? 'Plus Jakarta Sans' }}', ui-sans-serif, system-ui, sans-serif;
            --btn-radius: {{ match($themeSetting->button_radius ?? 'rounded') { 'none' => '0px', 'subtle' => '4px', 'pill' => '9999px', default => '8px' } }};
        }

        body {
            font-family: var(--font-body);
            background-color: var(--color-surface);
            color: var(--color-primary);
        }

        h1, h2, h3, h4, .font-heading {
            font-family: var(--font-heading);
        }

        .bg-brand-primary { background-color: var(--color-primary); }
        .text-brand-primary { color: var(--color-primary); }
        .border-brand-primary { border-color: var(--color-primary); }

        .bg-brand-accent { background-color: var(--color-accent); }
        .text-brand-accent { color: var(--color-accent); }
        .border-brand-accent { border-color: var(--color-accent); }

        .bg-brand-soft { background-color: var(--color-surface-soft); }

        /* Overlay Tints for Hero & Media Banners */
        .overlay-tint-slate { background-color: #020617 !important; }
        .overlay-tint-navy { background-color: #051937 !important; }
        .overlay-tint-sepia { background-color: #3b1d0c !important; }
        .overlay-tint-emerald { background-color: #022c22 !important; }

        button[type="submit"], .btn-action, .btn-themed {
            border-radius: var(--btn-radius, 8px);
        }

        /* Scrollbar elegante y minimalista para el portal e iframe */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--color-accent, #94a3b8);
        }
        html {
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 #f1f5f9;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style id="crm-custom-css">
        {!! $themeSetting->custom_css ?? '' !!}
    </style>
</head>
<body class="antialiased min-h-screen flex flex-col selection:bg-[var(--color-accent)] selection:text-white" x-data="{ mobileMenu: false }">



    <!-- Navegación Principal -->
    @php
        $isSticky = $themeSetting->header_sticky ?? true;
        $menuItems = $themeSetting ? $themeSetting->getMenuItems() : \App\Models\ThemeSetting::defaultMenuItems();
        $ctaAction = $themeSetting->header_cta_action ?? 'valuation';

        $agencyId = $themeSetting->agency_id ?? ($currentAgency?->id ?? 1);
        $headerShowPhone = (bool) ($themeSetting->header_show_phone ?? true);
        $headerPhone = $themeSetting->header_phone ?? $currentAgency->phone ?? '+34 915 780 120';

        if (\App\Models\ThemeSetting::isDraftContext($agencyId)) {
            $draft = cache()->get("customizer_draft_{$agencyId}");
            if ($draft && is_array($draft)) {
                if (array_key_exists('header_show_phone', $draft)) {
                    $headerShowPhone = (bool) $draft['header_show_phone'];
                }
                if (!empty($draft['header_phone'])) {
                    $headerPhone = $draft['header_phone'];
                }
            }
        }
        $headerPhoneClean = preg_replace('/[^0-9+]/', '', $headerPhone);

        $ctaRoute = \App\Models\ThemeSetting::resolveCtaUrl(
            $ctaAction,
            $themeSetting->whatsapp_number ?? null,
            $headerPhone
        );
        $ctaIsExternal = str_starts_with($ctaAction, 'url:') || $ctaAction === 'whatsapp';
    @endphp
    <header data-header="container" class="{{ $isSticky ? 'sticky top-0' : 'relative' }} z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80 transition-all shadow-xs">
        <div class="w-full px-4 sm:px-6 lg:px-10 xl:px-12 h-20 flex items-center justify-between gap-4">
            <!-- Brand Logo / Name -->
            <a href="{{ route('portal.home') }}" class="flex items-center space-x-3 group shrink-0" data-brand="logo_link">
                @if(($themeSetting->logo_mode ?? 'typography') === 'image' && !empty($themeSetting->logo_dark))
                    <img data-brand="logo_img" src="{{ $themeSetting->logo_dark }}" alt="{{ $currentAgency->commercial_name ?? 'Inmobiliaria' }}" style="height: {{ $themeSetting->logo_height ?? 40 }}px;" class="w-auto object-contain">
                @else
                    <div data-brand="monogram" class="w-10 h-10 rounded-sm bg-brand-primary flex items-center justify-center text-white font-bold text-xl font-heading shadow-xs">
                        {{ substr($currentAgency->commercial_name ?? $currentAgency->name ?? 'I', 0, 1) }}
                    </div>
                    <div data-brand="text_wrapper">
                        <span data-brand="commercial_name" class="block text-xl font-bold font-heading tracking-tight leading-none text-brand-primary group-hover:text-brand-accent transition-colors">
                            {{ $currentAgency->commercial_name ?? 'Inmobiliaria Prime' }}
                        </span>
                        <span data-brand="tagline" class="block text-[10px] uppercase tracking-widest text-slate-400 font-medium">
                            {{ $themeSetting->brand_tagline ?? (($currentAgency->city ?? 'España') . ' • Luxury Real Estate') }}
                        </span>
                    </div>
                @endif
            </a>

            <!-- Desktop Menu Dinámico PRO (Soporta Submenús, Badges, Filtros, Páginas Custom y URLs) -->
            <nav class="hidden md:flex items-center space-x-6 lg:space-x-7 font-medium text-sm text-slate-700" data-nav-menu="desktop">
                @foreach($menuItems as $mIdx => $item)
                    @php
                        $itemEnabled = filter_var($item['enabled'] ?? true, FILTER_VALIDATE_BOOLEAN);
                        $itemUrl = \App\Models\ThemeSetting::resolveMenuItemUrl($item);
                        $children = array_values(array_filter($item['children'] ?? [], fn($c) => filter_var($c['enabled'] ?? true, FILTER_VALIDATE_BOOLEAN)));
                        $hasChildren = count($children) > 0;
                        $currentFullUrl = request()->fullUrl();
                        $isCurrentActive = ($itemUrl === request()->url()) || ($itemUrl === $currentFullUrl);
                        $itemBadge = trim($item['badge'] ?? '');
                        $openBlank = filter_var($item['target_blank'] ?? false, FILTER_VALIDATE_BOOLEAN);
                    @endphp

                    @if($hasChildren)
                        <div class="relative group"
                             x-data="{ openDrop: false }"
                             @mouseenter="openDrop = true"
                             @mouseleave="openDrop = false"
                             data-nav-item="{{ $mIdx }}"
                             data-nav-item-id="{{ $item['id'] ?? $mIdx }}"
                             style="{{ $itemEnabled ? '' : 'display:none;' }}">
                            <a href="{{ $itemUrl }}"
                               data-nav-item-link="{{ $mIdx }}"
                               @if($openBlank) target="_blank" rel="noopener noreferrer" @endif
                               class="inline-flex items-center gap-1.5 py-2 hover:text-[var(--color-accent)] transition-colors {{ $isCurrentActive ? 'text-brand-accent font-semibold' : '' }}">
                                <span data-nav-item-label="{{ $mIdx }}">{{ $item['label'] ?? 'Enlace' }}</span>
                                <span data-nav-item-badge="{{ $mIdx }}"
                                      style="{{ $itemBadge !== '' ? '' : 'display:none;' }}"
                                      class="px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wider rounded bg-brand-accent/15 text-brand-accent border border-brand-accent/30 leading-none">
                                    {{ $itemBadge }}
                                </span>
                                <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-[var(--color-accent)] transition-transform duration-200" :class="openDrop ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </a>

                            <!-- Submenú Desplegable -->
                            <div x-show="openDrop"
                                 x-cloak
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                 x-transition:leave="transition ease-in duration-100"
                                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                 x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                                 class="absolute left-0 top-full pt-1 w-64 z-50">
                                <div class="bg-white rounded-xl border border-slate-200/90 shadow-xl py-2 px-1.5 space-y-0.5">
                                    @foreach($children as $cIdx => $child)
                                        @php
                                            $childUrl = \App\Models\ThemeSetting::resolveMenuItemUrl($child);
                                            $childBadge = trim($child['badge'] ?? '');
                                            $childBlank = filter_var($child['target_blank'] ?? false, FILTER_VALIDATE_BOOLEAN);
                                        @endphp
                                        <a href="{{ $childUrl }}"
                                           data-nav-subitem-link="{{ $mIdx }}-{{ $cIdx }}"
                                           @if($childBlank) target="_blank" rel="noopener noreferrer" @endif
                                           class="flex items-center justify-between px-3 py-2 rounded-lg text-xs font-medium text-slate-700 hover:bg-slate-50 hover:text-[var(--color-accent)] transition group/sub">
                                            <span class="truncate" data-nav-subitem-label="{{ $mIdx }}-{{ $cIdx }}">{{ $child['label'] ?? 'Sub-enlace' }}</span>
                                            <div class="flex items-center gap-1.5 shrink-0">
                                                @if($childBadge !== '')
                                                    <span class="px-1.5 py-0.5 text-[9px] font-bold uppercase rounded bg-brand-accent/15 text-brand-accent border border-brand-accent/30 leading-none">
                                                        {{ $childBadge }}
                                                    </span>
                                                @endif
                                                <svg class="w-3.5 h-3.5 text-slate-300 group-hover/sub:text-[var(--color-accent)] group-hover/sub:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                </svg>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ $itemUrl }}"
                           @if($openBlank) target="_blank" rel="noopener noreferrer" @endif
                           data-nav-item="{{ $mIdx }}"
                           data-nav-item-id="{{ $item['id'] ?? $mIdx }}"
                           data-nav-item-link="{{ $mIdx }}"
                           style="{{ $itemEnabled ? '' : 'display:none;' }}"
                           class="inline-flex items-center gap-1.5 py-2 hover:text-[var(--color-accent)] transition-colors {{ $isCurrentActive ? 'text-brand-accent font-semibold' : '' }}">
                            <span data-nav-item-label="{{ $mIdx }}">{{ $item['label'] ?? 'Enlace' }}</span>
                            <span data-nav-item-badge="{{ $mIdx }}"
                                  style="{{ $itemBadge !== '' ? '' : 'display:none;' }}"
                                  class="px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wider rounded bg-brand-accent/15 text-brand-accent border border-brand-accent/30 leading-none">
                                {{ $itemBadge }}
                            </span>
                        </a>
                    @endif
                @endforeach
            </nav>

            <!-- CTA Desktop -->
            <div class="hidden lg:flex items-center space-x-4 shrink-0">
                <a href="tel:{{ $headerPhoneClean }}" 
                   data-header-phone-container
                   style="{{ $headerShowPhone ? '' : 'display: none !important;' }}"
                   class="text-xs font-semibold text-slate-600 hover:text-brand-primary flex items-center space-x-1.5 transition">
                    <svg class="w-4 h-4 text-brand-accent shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <span data-header-phone-text>{{ $headerPhone }}</span>
                </a>
                <a href="{{ $ctaRoute }}"
                   @if($ctaIsExternal) target="_blank" rel="noopener noreferrer" @endif
                   data-header-cta
                   class="btn-action px-5 py-2.5 rounded-sm bg-brand-primary text-white text-xs font-semibold uppercase tracking-wider hover:bg-brand-accent transition-all duration-300 shadow-sm"
                   style="border-radius: var(--btn-radius, 8px);">
                    <span data-header-cta-text>{{ $themeSetting->header_cta_text ?? 'Vender Inmueble' }}</span>
                </a>
            </div>

            <!-- Hamburger Button -->
            <div class="md:hidden flex items-center">
                <button @click="mobileMenu = !mobileMenu" class="p-2 text-slate-700 hover:text-brand-primary focus:outline-hidden">
                    <svg x-show="!mobileMenu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="mobileMenu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Dropdown Sincronizado -->
        <div x-show="mobileMenu" x-cloak class="md:hidden bg-white border-b border-slate-200 px-4 pt-3 pb-6 space-y-1.5">
            @foreach($menuItems as $mIdx => $item)
                @php
                    $itemEnabled = filter_var($item['enabled'] ?? true, FILTER_VALIDATE_BOOLEAN);
                    $itemUrl = \App\Models\ThemeSetting::resolveMenuItemUrl($item);
                    $children = array_values(array_filter($item['children'] ?? [], fn($c) => filter_var($c['enabled'] ?? true, FILTER_VALIDATE_BOOLEAN)));
                    $hasChildren = count($children) > 0;
                    $itemBadge = trim($item['badge'] ?? '');
                    $openBlank = filter_var($item['target_blank'] ?? false, FILTER_VALIDATE_BOOLEAN);
                @endphp

                <div data-mobile-nav-item="{{ $mIdx }}" style="{{ $itemEnabled ? '' : 'display:none;' }}" x-data="{ subOpen: false }">
                    @if($hasChildren)
                        <div class="flex items-center justify-between py-2 border-b border-slate-100">
                            <a href="{{ $itemUrl }}"
                               data-mobile-nav-item-link="{{ $mIdx }}"
                               @if($openBlank) target="_blank" rel="noopener noreferrer" @endif
                               class="text-base font-medium text-slate-800 flex items-center gap-2">
                                <span data-mobile-nav-item-label="{{ $mIdx }}">{{ $item['label'] ?? 'Enlace' }}</span>
                                @if($itemBadge !== '')
                                    <span class="px-1.5 py-0.5 text-[9px] font-bold uppercase rounded bg-brand-accent/15 text-brand-accent border border-brand-accent/30">
                                        {{ $itemBadge }}
                                    </span>
                                @endif
                            </a>
                            <button type="button" @click="subOpen = !subOpen" class="p-1.5 rounded-md bg-slate-100 text-slate-600">
                                <svg class="w-4 h-4 transition-transform duration-200" :class="subOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                        </div>
                        <div x-show="subOpen" class="pl-4 py-1.5 space-y-1 bg-slate-50/70 rounded-lg mt-1">
                            @foreach($children as $cIdx => $child)
                                @php
                                    $childUrl = \App\Models\ThemeSetting::resolveMenuItemUrl($child);
                                    $childBadge = trim($child['badge'] ?? '');
                                    $childBlank = filter_var($child['target_blank'] ?? false, FILTER_VALIDATE_BOOLEAN);
                                @endphp
                                <a href="{{ $childUrl }}"
                                   @if($childBlank) target="_blank" rel="noopener noreferrer" @endif
                                   class="flex items-center justify-between py-1.5 px-2 text-sm text-slate-600 hover:text-brand-accent">
                                    <span>{{ $child['label'] ?? 'Sub-enlace' }}</span>
                                    @if($childBadge !== '')
                                        <span class="px-1.5 py-0.5 text-[9px] font-bold uppercase rounded bg-brand-accent/15 text-brand-accent">
                                            {{ $childBadge }}
                                        </span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    @else
                        <a href="{{ $itemUrl }}"
                           data-mobile-nav-item-link="{{ $mIdx }}"
                           @if($openBlank) target="_blank" rel="noopener noreferrer" @endif
                           class="flex items-center justify-between py-2 text-base font-medium text-slate-800 border-b border-slate-100">
                            <span data-mobile-nav-item-label="{{ $mIdx }}">{{ $item['label'] ?? 'Enlace' }}</span>
                            @if($itemBadge !== '')
                                <span class="px-1.5 py-0.5 text-[9px] font-bold uppercase rounded bg-brand-accent/15 text-brand-accent border border-brand-accent/30">
                                    {{ $itemBadge }}
                                </span>
                            @endif
                        </a>
                    @endif
                </div>
            @endforeach

            <div class="pt-3">
                <a href="{{ $ctaRoute }}"
                   @if($ctaIsExternal) target="_blank" rel="noopener noreferrer" @endif
                   class="block w-full py-3 text-center bg-brand-primary text-white rounded font-medium text-sm"
                   style="border-radius: var(--btn-radius, 8px);">
                    <span data-mobile-header-cta-text>{{ $themeSetting->header_cta_text ?? 'Vender Inmueble' }}</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Body Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer Modular & Pro -->
    <div id="portal-footer-wrapper" data-footer="wrapper">
        @include('portal.partials.footer')
    </div>

    <!-- Barra Móvil Fija de Conversión (Sticky Mobile Bar 390px) -->
    <div class="md:hidden fixed bottom-0 left-0 right-0 z-40 bg-white/95 backdrop-blur-md border-t border-slate-200 px-3 py-2 flex items-center justify-between shadow-lg">
        <a href="tel:{{ $headerPhoneClean }}" data-mobile-phone-link class="flex-1 text-center py-2 text-xs font-semibold text-slate-800 flex items-center justify-center space-x-1.5 border-r border-slate-200">
            <svg class="w-4 h-4 text-brand-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            <span>Llamar</span>
        </a>
        <a href="https://wa.me/34600112233?text=Hola,%20solicito%20información%20sobre%20sus%20inmuebles" target="_blank" class="flex-1 text-center py-2 text-xs font-semibold text-emerald-600 flex items-center justify-center space-x-1.5 border-r border-slate-200">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
            <span>WhatsApp</span>
        </a>
        <a href="{{ route('portal.catalog') }}" class="flex-1 text-center py-2 text-xs font-semibold text-brand-primary flex items-center justify-center space-x-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <span>Catálogo</span>
        </a>
    </div>


    <!-- POINT & CLICK BRIDGE PARA LIVE SITE CUSTOMIZER -->
    <script>
        if (window.self !== window.top || window.location.search.includes('customizer=1')) {
            // Preservar posición de scroll entre recargas del iframe dentro del Customizer
            try {
                window.addEventListener('beforeunload', () => {
                    sessionStorage.setItem('portal_customizer_scroll_y', String(window.scrollY));
                });
                const savedScroll = sessionStorage.getItem('portal_customizer_scroll_y');
                if (savedScroll !== null) {
                    window.addEventListener('DOMContentLoaded', () => {
                        setTimeout(() => {
                            window.scrollTo({ top: parseInt(savedScroll), behavior: 'instant' });
                        }, 60);
                    });
                }
            } catch(e) {}

            document.addEventListener('DOMContentLoaded', () => {
                const sections = document.querySelectorAll('[data-section-id]');
                
                sections.forEach(sec => {
                    sec.style.transition = 'outline 0.2s ease, box-shadow 0.2s ease';
                    sec.style.position = 'relative';

                    // Hover indicator
                    sec.addEventListener('mouseenter', () => {
                        if (sec.dataset.selected !== 'true') {
                            sec.style.outline = '2px dashed #f59e0b';
                            sec.style.outlineOffset = '-2px';
                            sec.style.cursor = 'pointer';
                        }
                    });

                    sec.addEventListener('mouseleave', () => {
                        if (sec.dataset.selected !== 'true') {
                            sec.style.outline = 'none';
                        }
                    });

                    // Click to inspect
                    sec.addEventListener('click', (e) => {
                        if (e.target.tagName !== 'INPUT' && e.target.tagName !== 'SELECT') {
                            const sectionId = sec.getAttribute('data-section-id');
                            window.parent.postMessage({
                                type: 'crm-customizer:select-section',
                                sectionId: sectionId
                            }, '*');
                        }
                    });
                });

                // Sincronizar navegación de enlaces con el Customizer padre (delegación en document para que funcione tras morphs)
                document.addEventListener('click', (e) => {
                    const a = e.target.closest('a');
                    if (!a) return;

                    const href = a.getAttribute('href');
                    if (!href || href.startsWith('javascript:') || href.startsWith('tel:') || href.startsWith('mailto:')) {
                        return;
                    }

                    if (href.startsWith('#')) {
                        const anchorEl = document.querySelector(href);
                        if (anchorEl) {
                            e.preventDefault();
                            anchorEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        }
                        return;
                    }

                    try {
                        const parsedUrl = new URL(href, window.location.origin);

                        if (parsedUrl.origin !== window.location.origin) {
                            e.preventDefault();
                            window.open(parsedUrl.toString(), '_blank', 'noopener,noreferrer');
                            return;
                        }

                        const path = parsedUrl.pathname.replace(/\/+$/, '') || '/';

                        // Si es un ancla a una sección de portada y ya estamos en la portada
                        if (path === '/' && parsedUrl.hash && (window.location.pathname === '/' || window.location.pathname === '')) {
                            const anchorEl = document.querySelector(parsedUrl.hash);
                            if (anchorEl) {
                                e.preventDefault();
                                anchorEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                                return;
                            }
                        }

                        let targetPage = null;
                        const customMatch = path.match(/^\/p\/([a-zA-Z0-9_-]+)/);
                        if (customMatch && customMatch[1]) targetPage = 'custom_' + customMatch[1];
                        else if (path === '/propiedades') targetPage = 'catalog';
                        else if (path.startsWith('/propiedad/')) targetPage = 'property';
                        else if (path === '/vender-valoracion-ia') targetPage = 'valuation';
                        else if (path === '/zonas-prime') targetPage = 'neighborhoods';
                        else if (path === '/servicios') targetPage = 'services';
                        else if (path === '/la-agencia') targetPage = 'agency';
                        else if (path === '/contacto') targetPage = 'contact';
                        else if (path === '/') targetPage = 'home';

                        if (targetPage) {
                            window.parent.postMessage({
                                type: 'crm-customizer:navigate-page',
                                page: targetPage
                            }, '*');
                        }

                        // Navegar siempre el iframe a la ruta destino preservando ?customizer=1
                        e.preventDefault();
                        parsedUrl.searchParams.set('customizer', '1');
                        window.location.href = parsedUrl.toString();
                    } catch (err) {
                        // Ignore malformed URLs
                    }
                });

                // Listen for messages from Customizer Studio
                window.addEventListener('message', (e) => {
                    if (!e.data || typeof e.data !== 'object') return;

                    // Update Theme Tokens in Real-Time (Colors & Typography)
                    if (e.data.type === 'crm-customizer:update-header-footer') {
                        const hf = e.data.data;
                        const headerEl = document.querySelector('[data-header="container"]');
                        if (headerEl && hf.header_sticky !== undefined) {
                            if (hf.header_sticky) {
                                headerEl.classList.add('sticky', 'top-0');
                                headerEl.classList.remove('relative');
                            } else {
                                headerEl.classList.remove('sticky', 'top-0');
                                headerEl.classList.add('relative');
                            }
                        }

                        if (hf.header_cta_text !== undefined) {
                            const ctaText = document.querySelector('[data-header-cta-text]');
                            if (ctaText) ctaText.innerText = hf.header_cta_text;
                            const mobCtaText = document.querySelector('[data-mobile-header-cta-text]');
                            if (mobCtaText) mobCtaText.innerText = hf.header_cta_text;
                        }

                        if (hf.header_phone !== undefined) {
                            const phoneText = document.querySelector('[data-header-phone-text]');
                            if (phoneText) phoneText.innerText = hf.header_phone || '';
                            const clean = (hf.header_phone || '').replace(/[^0-9+]/g, '');
                            const phoneContainer = document.querySelector('[data-header-phone-container]');
                            if (phoneContainer) phoneContainer.setAttribute('href', 'tel:' + clean);
                            const mobPhone = document.querySelector('[data-mobile-phone-link]');
                            if (mobPhone) mobPhone.setAttribute('href', 'tel:' + clean);
                        }

                        if (hf.header_show_phone !== undefined) {
                            const phoneContainer = document.querySelector('[data-header-phone-container]');
                            if (phoneContainer) {
                                phoneContainer.style.setProperty('display', hf.header_show_phone ? '' : 'none', 'important');
                            }
                        }

                        if (hf.nav_item_update) {
                            const u = hf.nav_item_update;
                            const idx = u.index;
                            if (u.label !== undefined) {
                                const lblEl = document.querySelector(`[data-nav-item-label="${idx}"]`);
                                if (lblEl) lblEl.innerText = u.label || 'Enlace';
                                const mobLblEl = document.querySelector(`[data-mobile-nav-item-label="${idx}"]`);
                                if (mobLblEl) mobLblEl.innerText = u.label || 'Enlace';
                            }
                            if (u.badge !== undefined) {
                                const bdgEl = document.querySelector(`[data-nav-item-badge="${idx}"]`);
                                if (bdgEl) {
                                    bdgEl.innerText = u.badge || '';
                                    bdgEl.style.display = (u.badge && u.badge.trim() !== '') ? '' : 'none';
                                }
                            }
                            if (u.enabled !== undefined) {
                                const itemEl = document.querySelector(`[data-nav-item="${idx}"]`);
                                if (itemEl) itemEl.style.display = u.enabled ? '' : 'none';
                                const mobItemEl = document.querySelector(`[data-mobile-nav-item="${idx}"]`);
                                if (mobItemEl) mobItemEl.style.display = u.enabled ? '' : 'none';
                            }
                            if (u.href !== undefined) {
                                const linkEl = document.querySelector(`[data-nav-item-link="${idx}"]`);
                                if (linkEl) linkEl.setAttribute('href', u.href);
                                const mobLinkEl = document.querySelector(`[data-mobile-nav-item-link="${idx}"]`);
                                if (mobLinkEl) mobLinkEl.setAttribute('href', u.href);
                            }
                        }

                        if (hf.nav_subitem_update) {
                            const su = hf.nav_subitem_update;
                            const subEl = document.querySelector(`[data-nav-subitem-label="${su.parentIndex}-${su.childIndex}"]`);
                            if (subEl && su.label !== undefined) {
                                subEl.innerText = su.label || 'Sub-enlace';
                            }
                            if (su.href !== undefined) {
                                const subLinkEl = document.querySelector(`[data-nav-subitem-link="${su.parentIndex}-${su.childIndex}"]`);
                                if (subLinkEl) subLinkEl.setAttribute('href', su.href);
                            }
                        }

                        if (hf.footer_custom_copyright !== undefined) {
                            const cpEl = document.querySelector('[data-footer-copyright]');
                            if (cpEl) {
                                const text = hf.footer_custom_copyright ? hf.footer_custom_copyright : ('{{ addslashes($currentAgency->commercial_name ?? "Inmobiliaria Prime") }}' + '. Todos los derechos reservados. Desarrollado en plataforma CRM Inmobiliario SaaS España.');
                                cpEl.innerHTML = '&copy; {{ date("Y") }} ' + text;
                            }
                        }

                        if (hf.footer_legal_links) {
                            for (const [key, val] of Object.entries(hf.footer_legal_links)) {
                                const el = document.querySelector(`[data-legal-link="${key}"]`);
                                if (el) {
                                    if (typeof val === 'boolean') {
                                        el.style.display = val ? '' : 'none';
                                    } else if (typeof val === 'object' && val !== null) {
                                        if (val.enabled !== undefined) el.style.display = val.enabled ? '' : 'none';
                                        if (val.label !== undefined) el.innerText = val.label;
                                        if (val.url !== undefined) el.setAttribute('href', val.url);
                                    }
                                }
                            }
                        }

                        if (hf.footer_divider_enabled !== undefined || hf.footer_divider_color !== undefined) {
                            const divEl = document.querySelector('[data-footer-divider]');
                            if (divEl) {
                                if (hf.footer_divider_enabled !== undefined) {
                                    divEl.style.display = hf.footer_divider_enabled ? 'block' : 'none';
                                }
                                if (hf.footer_divider_color) {
                                    divEl.style.borderColor = hf.footer_divider_color;
                                    divEl.style.borderBottomColor = hf.footer_divider_color;
                                }
                            }
                        }

                        if (hf.footer_bg_style !== undefined) {
                            const footerEl = document.querySelector('[data-footer="container"]');
                            if (footerEl) {
                                const bgMap = {
                                    'navy_corporate': { bg: '#0c1e38', border: '#16335c' },
                                    'soft_white': { bg: '#f8fafc', border: '#e2e8f0' },
                                    'brand_primary': { bg: 'var(--color-primary, #0f172a)', border: 'rgba(255,255,255,0.1)' },
                                    'obsidian_dark': { bg: '#020617', border: '#0f172a' }
                                };
                                const conf = bgMap[hf.footer_bg_style] || bgMap['obsidian_dark'];
                                footerEl.style.setProperty('background-color', conf.bg, 'important');
                                footerEl.style.borderTopColor = conf.border;
                            }
                        }

                        if (hf.footer_show_watermark !== undefined) {
                            const wmEl = document.querySelector('[data-footer-watermark]');
                            if (wmEl) wmEl.style.display = hf.footer_show_watermark ? '' : 'none';
                        }

                        if (hf.footer_watermark_text !== undefined) {
                            const wmEl = document.querySelector('[data-footer-watermark]');
                            if (wmEl) wmEl.innerText = hf.footer_watermark_text ? ('· ' + hf.footer_watermark_text) : '';
                        }

                        if (hf.footer_editorial_text !== undefined) {
                            const edEl = document.querySelector('[data-footer-editorial-text]');
                            if (edEl) edEl.innerText = hf.footer_editorial_text;
                        }

                        if (hf.footer_editorial_badge !== undefined) {
                            const edBadge = document.querySelector('[data-footer-editorial-badge]');
                            if (edBadge) edBadge.innerText = hf.footer_editorial_badge;
                        }
                    }

                    if (e.data.type === 'crm-customizer:update-footer-html') {
                        const wrapper = document.getElementById('portal-footer-wrapper');
                        if (wrapper && e.data.html) {
                            wrapper.innerHTML = e.data.html;
                        }
                    }

                    if (e.data.type === 'crm-customizer:scroll-to-footer') {
                        const wrapper = document.getElementById('portal-footer-wrapper') || document.querySelector('[data-footer="container"]');
                        if (wrapper) {
                            wrapper.scrollIntoView({ behavior: 'smooth', block: 'end' });
                        }
                    }

                    const applyBrandUpdate = (b) => {
                        if (!b) return;
                        const logoLink = document.querySelector('[data-brand="logo_link"]');
                        const commercialName = b.commercial_name !== undefined ? (b.commercial_name || 'Inmobiliaria Prime') : (document.querySelector('[data-brand="commercial_name"]')?.innerText || 'Inmobiliaria Prime');
                        const tagline = b.brand_tagline !== undefined ? b.brand_tagline : (document.querySelector('[data-brand="tagline"]')?.innerText || '');
                        const firstChar = commercialName.trim().length > 0 ? commercialName.trim().charAt(0).toUpperCase() : 'I';

                        if (logoLink) {
                            if (b.logo_mode === 'image' && b.logo_dark) {
                                const height = b.logo_height || 40;
                                logoLink.innerHTML = `<img data-brand="logo_img" src="${b.logo_dark}" alt="${commercialName}" style="height: ${height}px;" class="w-auto object-contain">`;
                            } else if (b.logo_mode === 'typography' || (b.logo_mode === 'image' && !b.logo_dark)) {
                                logoLink.innerHTML = `
                                    <div data-brand="monogram" class="w-10 h-10 rounded-sm bg-brand-primary flex items-center justify-center text-white font-bold text-xl font-heading shadow-xs">
                                        ${firstChar}
                                    </div>
                                    <div data-brand="text_wrapper">
                                        <span data-brand="commercial_name" class="block text-xl font-bold font-heading tracking-tight leading-none text-brand-primary group-hover:text-brand-accent transition-colors">
                                            ${commercialName}
                                        </span>
                                        <span data-brand="tagline" class="block text-[10px] uppercase tracking-widest text-slate-400 font-medium">
                                            ${tagline}
                                        </span>
                                    </div>
                                `;
                            } else {
                                const imgEl = logoLink.querySelector('[data-brand="logo_img"]');
                                if (imgEl) {
                                    if (b.logo_dark) imgEl.src = b.logo_dark;
                                    if (b.logo_height) imgEl.style.height = b.logo_height + 'px';
                                }
                                const nameEl = logoLink.querySelector('[data-brand="commercial_name"]');
                                if (nameEl && b.commercial_name !== undefined) nameEl.innerText = commercialName;
                                const monoEl = logoLink.querySelector('[data-brand="monogram"]');
                                if (monoEl && b.commercial_name !== undefined) monoEl.innerText = firstChar;
                                const tagEl = logoLink.querySelector('[data-brand="tagline"]');
                                if (tagEl && b.brand_tagline !== undefined) tagEl.innerText = tagline;
                            }
                        }

                        if (b.seo_title !== undefined) {
                            document.title = b.seo_title ? b.seo_title : (commercialName + ' | Propiedades Exclusivas en España');
                        }
                        if (b.favicon !== undefined) {
                            let favLink = document.querySelector('link[rel="icon"]');
                            if (b.favicon) {
                                if (!favLink) {
                                    favLink = document.createElement('link');
                                    favLink.rel = 'icon';
                                    document.head.appendChild(favLink);
                                }
                                favLink.href = b.favicon;
                            } else if (favLink) {
                                favLink.remove();
                            }
                        }
                    };

                    try {
                        const brandBc = new BroadcastChannel('crm-customizer-sync');
                        brandBc.onmessage = (ev) => {
                            if (ev.data && ev.data.type === 'crm-customizer:update-brand') {
                                applyBrandUpdate(ev.data.brand);
                            }
                        };
                    } catch (e) {}

                    if (e.data.type === 'crm-customizer:update-brand') {
                        applyBrandUpdate(e.data.brand);
                    }

                    if (e.data.type === 'crm-customizer:update-custom-css') {
                        let el = document.getElementById('crm-custom-css');
                        if (!el) {
                            el = document.createElement('style');
                            el.id = 'crm-custom-css';
                            document.head.appendChild(el);
                        }
                        el.textContent = e.data.css || '';
                    }

                    if (e.data.type === 'crm-customizer:update-theme') {
                        const t = e.data.tokens;
                        const root = document.documentElement;
                        if (t.color_primary) root.style.setProperty('--color-primary', t.color_primary);
                        if (t.color_secondary) root.style.setProperty('--color-secondary', t.color_secondary);
                        if (t.color_accent) root.style.setProperty('--color-accent', t.color_accent);
                        if (t.color_surface) root.style.setProperty('--color-surface', t.color_surface);
                        if (t.color_surface_soft) root.style.setProperty('--color-surface-soft', t.color_surface_soft);
                        if (t.font_heading) root.style.setProperty('--font-heading', `'${t.font_heading}', Georgia, serif`);
                        if (t.font_body) root.style.setProperty('--font-body', `'${t.font_body}', ui-sans-serif, system-ui, sans-serif`);
                        if (t.button_radius) {
                            const map = { 'none': '0px', 'subtle': '4px', 'pill': '9999px', 'rounded': '8px' };
                            const r = map[t.button_radius] || '8px';
                            root.style.setProperty('--btn-radius', r);
                            document.querySelectorAll('button[type="submit"], a.btn-themed, .btn-action').forEach(b => {
                                b.style.borderRadius = r;
                            });
                        }
                    }

                    // Reorder Sections Live in DOM
                    if (e.data.type === 'crm-customizer:reorder-sections') {
                        const order = e.data.order;
                        if (Array.isArray(order)) {
                            order.forEach(id => {
                                const el = document.querySelector('[data-section-id="' + id + '"]');
                                if (el && el.parentNode) {
                                    el.parentNode.appendChild(el);
                                }
                            });
                        }
                    }

                    // Remove Section Live from DOM
                    if (e.data.type === 'crm-customizer:remove-section') {
                        const target = document.querySelector(`[data-section-id="${e.data.sectionId}"]`);
                        if (target) {
                            target.style.transition = 'all 0.25s ease-out';
                            target.style.opacity = '0';
                            target.style.transform = 'scale(0.98)';
                            setTimeout(() => {
                                target.remove();
                            }, 250);
                        }
                    }

                    // Toggle Visibility
                    if (e.data.type === 'crm-customizer:toggle-visibility') {
                        const target = document.querySelector(`[data-section-id="${e.data.sectionId}"]`);
                        if (target) {
                            if (e.data.enabled) {
                                target.style.display = '';
                                target.style.opacity = '1';
                            } else {
                                target.style.display = 'none';
                            }
                        }
                    }

                    // Real-Time Content & Style Update (Elementor style live editing)
                                        if (e.data.type === 'crm-customizer:add-guarantee') {
                        const target = document.querySelector(`[data-section-id="${e.data.sectionId}"]`) || document.querySelector('[data-section-id*="ai_valuation"]');
                        if (target) {
                            const wrapper = target.querySelector('[data-editable="guarantees_wrapper"]');
                            if (wrapper) {
                                const count = wrapper.querySelectorAll('span[data-guarantee-text]').length;
                                const spanItem = document.createElement('span');
                                spanItem.className = 'inline-flex items-center space-x-1.5 font-medium';
                                spanItem.setAttribute('data-guarantee-item', count);
                                spanItem.innerHTML = `<svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg><span data-guarantee-text="${count}">${e.data.value}</span>`;
                                wrapper.appendChild(spanItem);
                            }
                        }
                    }

                    if (e.data.type === 'crm-customizer:update-guarantee') {
                        const target = document.querySelector(`[data-section-id="${e.data.sectionId}"]`) || document.querySelector('[data-section-id*="ai_valuation"]');
                        if (target) {
                            let textEl = target.querySelector(`[data-guarantee-text="${e.data.index}"]`);
                            if (!textEl) {
                                const wrapper = target.querySelector('[data-editable="guarantees_wrapper"]');
                                if (wrapper) {
                                    const spans = wrapper.querySelectorAll('span[data-guarantee-text]');
                                    if (spans && spans[e.data.index]) {
                                        textEl = spans[e.data.index];
                                    }
                                }
                            }
                            if (textEl) {
                                textEl.innerText = e.data.value;
                            } else {
                                const wrapper = target.querySelector('[data-editable="guarantees_wrapper"]');
                                if (wrapper) {
                                    const spanItem = document.createElement('span');
                                    spanItem.className = 'inline-flex items-center space-x-1.5 font-medium';
                                    spanItem.setAttribute('data-guarantee-item', e.data.index);
                                    spanItem.innerHTML = `<svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg><span data-guarantee-text="${e.data.index}">${e.data.value}</span>`;
                                    wrapper.appendChild(spanItem);
                                }
                            }
                        }
                    }

                    if (e.data.type === 'crm-customizer:remove-guarantee') {
                        const target = document.querySelector(`[data-section-id="${e.data.sectionId}"]`) || document.querySelector('[data-section-id*="ai_valuation"]');
                        if (target) {
                            let itemEl = target.querySelector(`[data-guarantee-item="${e.data.index}"]`);
                            if (!itemEl) {
                                const wrapper = target.querySelector('[data-editable="guarantees_wrapper"]');
                                if (wrapper) {
                                    const spans = wrapper.querySelectorAll('[data-guarantee-item]');
                                    if (spans && spans[e.data.index]) itemEl = spans[e.data.index];
                                }
                            }
                            if (itemEl) itemEl.remove();
                        }
                    }

                    if (e.data.type === 'crm-customizer:update-content' || e.data.type === 'crm-customizer:update-style') {
                        const target = document.querySelector(`[data-section-id="${e.data.sectionId}"]`);
                        if (target) {
                            const k = e.data.key;
                            const v = e.data.value;

                            if (k === 'title') {
                                const el = target.querySelector('[data-editable="title"]');
                                if (el) el.innerHTML = v;
                            } else if (k === 'subtitle') {
                                const el = target.querySelector('[data-editable="subtitle"]');
                                if (el) el.innerText = v;
                            } else if (k === 'badge') {
                                const el = target.querySelector('[data-editable="badge"]');
                                if (el) el.innerText = v;
                            } else if (k === 'show_badge') {
                                const wrapper = target.querySelector('[data-editable="badge_wrapper"]');
                                const badgeEl = target.querySelector('[data-editable="badge"]');
                                const el = wrapper || badgeEl;
                                if (el) {
                                    const isVis = (v === true || v === 'true' || v === 1 || v === '1');
                                    if (!isVis) {
                                        el.style.setProperty('display', 'none', 'important');
                                        el.classList.add('hidden', '!hidden');
                                        if (badgeEl && wrapper) badgeEl.style.setProperty('display', 'none', 'important');
                                    } else {
                                        el.style.removeProperty('display');
                                        el.style.display = wrapper ? 'inline-block' : '';
                                        if (badgeEl && wrapper) badgeEl.style.removeProperty('display');
                                        el.classList.remove('hidden', '!hidden');
                                    }
                                }
                            } else if (k === 'show_trust_badge') {
                                const el = target.querySelector('[data-editable="trust_badge"]');
                                if (el) {
                                    const isVis = (v === true || v === 'true' || v === 1 || v === '1');
                                    if (isVis) {
                                        el.style.removeProperty('display');
                                        el.classList.remove('hidden', '!hidden');
                                    } else {
                                        el.style.setProperty('display', 'none', 'important');
                                        el.classList.add('hidden', '!hidden');
                                    }
                                }
                            } else if (k === 'show_stars') {
                                const isVis = (v === true || v === 'true' || v === 1 || v === '1');
                                target.querySelectorAll('[data-editable$="_stars_wrapper"]').forEach(el => {
                                    el.style.display = isVis ? '' : 'none';
                                });
                            } else if (k === 'stars_color') {
                                target.querySelectorAll('[data-editable$="_stars"]').forEach(el => {
                                    el.classList.remove('text-amber-400', 'text-amber-500', 'text-emerald-500', 'text-blue-500', 'text-slate-400');
                                    if (v === 'emerald') el.classList.add('text-emerald-500');
                                    else if (v === 'blue') el.classList.add('text-blue-500');
                                    else if (v === 'silver') el.classList.add('text-slate-400');
                                    else el.classList.add('text-amber-400');
                                });
                            } else if (k === 'button_text') {
                                const el = target.querySelector('[data-editable="button_text"]');
                                if (el) el.innerText = v;
                            } else if (k === 'bg_image') {
                                const el = target.querySelector('[data-editable="bg_image"]');
                                if (el) el.src = v;
                            } else if (k === 'overlay_opacity') {
                                const el = target.querySelector('[data-editable="overlay"]');
                                if (el) el.style.opacity = (parseFloat(v) / 100);
                            } else if (k === 'overlay_tint') {
                                const el = target.querySelector('[data-editable="overlay"]');
                                if (el) {
                                    el.classList.remove('overlay-tint-slate', 'overlay-tint-navy', 'overlay-tint-sepia', 'overlay-tint-emerald', 'bg-slate-950', 'bg-blue-950', 'bg-amber-950', 'bg-emerald-950');
                                    if (v === 'navy') el.classList.add('overlay-tint-navy');
                                    else if (v === 'sepia') el.classList.add('overlay-tint-sepia');
                                    else if (v === 'emerald') el.classList.add('overlay-tint-emerald');
                                    else el.classList.add('overlay-tint-slate');
                                }
                            } else if (k === 'height') {
                                target.classList.remove('min-h-screen', 'min-h-[720px]', 'min-h-[560px]', 'min-h-[440px]', 'min-h-[640px]');
                                if (v === 'fullscreen') target.classList.add('min-h-screen');
                                else if (v === 'monumental') target.classList.add('min-h-[720px]');
                                else if (v === 'standard') target.classList.add('min-h-[560px]');
                                else if (v === 'compact') target.classList.add('min-h-[440px]');
                                else target.classList.add('min-h-[640px]');
                            } else if (k === 'padding') {
                                target.classList.remove('py-12', 'py-16', 'py-20', 'py-24', 'py-28', 'py-32', 'py-36', 'lg:py-24', 'lg:py-36');
                                if (v === 'compact') target.classList.add('py-12');
                                else if (v === 'generous') target.classList.add('py-28', 'lg:py-36');
                                else target.classList.add('py-20', 'lg:py-24');
                            } else if (k === 'max_width') {
                                const container = target.querySelector('[data-editable="container"]');
                                if (container) {
                                    container.classList.remove('max-w-4xl', 'max-w-5xl', 'max-w-6xl', 'max-w-7xl');
                                    if (v === 'narrow') container.classList.add('max-w-4xl');
                                    else if (v === 'full') container.classList.add('max-w-7xl');
                                    else container.classList.add('max-w-6xl');
                                }
                            } else if (k === 'box_style') {
                                const box = target.querySelector('[data-editable="search_box"]');
                                if (box) {
                                    box.classList.remove('bg-white/95', 'text-slate-800', 'bg-slate-900/40', 'backdrop-blur-xl', 'text-white', 'border-white/20', 'bg-slate-950/85', 'backdrop-blur-md', 'border-amber-500/30');
                                    if (v === 'glassmorphism') {
                                        box.classList.add('bg-slate-900/40', 'backdrop-blur-xl', 'text-white', 'border', 'border-white/20');
                                    } else if (v === 'minimal_dark') {
                                        box.classList.add('bg-slate-950/85', 'backdrop-blur-md', 'text-white', 'border', 'border-amber-500/30');
                                    } else {
                                        box.classList.add('bg-white/95', 'backdrop-blur-md', 'text-slate-800', 'border', 'border-white/20');
                                    }
                                }
                            } else if (k === 'border_radius') {
                                const box = target.querySelector('[data-editable="search_box"]');
                                if (box) {
                                    box.classList.remove('rounded-none', 'rounded-md', 'rounded-xl', 'rounded-3xl');
                                    if (v === 'none') box.classList.add('rounded-none');
                                    else if (v === 'subtle') box.classList.add('rounded-md');
                                    else if (v === 'pill') box.classList.add('rounded-3xl');
                                    else box.classList.add('rounded-xl');
                                }
                            } else if (k === 'box_shadow') {
                                const box = target.querySelector('[data-editable="search_box"]');
                                if (box) {
                                    box.classList.remove('shadow-none', 'shadow-md', 'shadow-2xl');
                                    if (v === 'none') box.classList.add('shadow-none');
                                    else if (v === 'subtle') box.classList.add('shadow-md');
                                    else box.classList.add('shadow-2xl');
                                }
                            } else if (k === 'alignment') {
                                const container = target.querySelector('[data-editable="container"]');
                                const box = target.querySelector('[data-editable="search_box"]');
                                const subtitle = target.querySelector('[data-editable="subtitle"]');
                                if (container) {
                                    container.classList.remove('text-left', 'text-center');
                                    container.classList.add(v === 'left' ? 'text-left' : 'text-center');
                                }
                                if (box) {
                                    box.classList.remove('mx-auto');
                                    if (v !== 'left') box.classList.add('mx-auto');
                                }
                                if (subtitle) {
                                    subtitle.classList.remove('mx-auto');
                                    if (v !== 'left') subtitle.classList.add('mx-auto');
                                }
                            }

                            // Fallback genérico para cualquier clave data-editable
                            const genericEl = target.querySelector(`[data-editable="${k}"]`);
                            if (genericEl) {
                                if (genericEl.tagName === 'IMG') genericEl.src = v;
                                else genericEl.innerText = v;
                            }
                            const genericPh = target.querySelector(`[data-editable-placeholder="${k}"]`);
                            if (genericPh) {
                                genericPh.placeholder = v;
                            }
                        }
                    }

                    // Scroll to section
                    if (e.data.type === 'crm-customizer:scroll-to') {
                        const target = document.querySelector(`[data-section-id="${e.data.sectionId}"]`);
                        if (target) {
                            sections.forEach(s => {
                                s.dataset.selected = 'false';
                                s.style.outline = 'none';
                            });
                            target.dataset.selected = 'true';
                            target.style.outline = '3px solid #f59e0b';
                            target.style.outlineOffset = '-3px';
                            target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                    }
                });
            });
        }
    </script>
    <!-- Global Luxury Toast Notification (Dynamic Light & Dark Mode) -->
    <div id="portal-toast" x-data="{
            show: {{ session('success') || session('error') ? 'true' : 'false' }},
            type: '{{ session('error') ? 'error' : 'success' }}',
            title: '{{ session('error') ? 'Error al enviar' : '¡Solicitud Enviada con Éxito!' }}',
            message: '{{ session('success') ? addslashes(session('success')) : (session('error') ? addslashes(session('error')) : '') }}',
            timeout: null,
            trigger(data) {
                this.type = data.type || 'success';
                this.title = data.title || (this.type === 'error' ? 'Error' : '¡Solicitud Enviada con Éxito!');
                this.message = data.message || '';
                this.show = true;
                clearTimeout(this.timeout);
                this.timeout = setTimeout(() => { this.show = false; }, 5000);
            }
        }"
        @portal-toast.window="trigger($event.detail)"
        x-init="if (show) { timeout = setTimeout(() => { show = false; }, 5000); }"
        class="fixed bottom-6 right-6 z-[999999] max-w-sm w-[calc(100%-3rem)] pointer-events-none"
        style="{{ session('success') || session('error') ? '' : 'display: none;' }}"
        x-show="show"
        x-transition:enter="transition ease-out duration-300 transform"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200 transform"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 scale-95">

        <div class="pointer-events-auto p-4 rounded-2xl backdrop-blur-xl border shadow-2xl transition-all duration-300 flex items-start gap-3
                    bg-white/95 border-slate-200/90 shadow-slate-900/10 text-slate-800
                    dark:bg-slate-900/95 dark:border-slate-800 dark:shadow-black/60 dark:text-slate-100">
            <!-- Icono Esmeralda (Éxito) o Rojo (Error) -->
            <template x-if="type === 'success'">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0
                            bg-emerald-50 text-emerald-600 border border-emerald-200/70
                            dark:bg-emerald-500/15 dark:text-emerald-400 dark:border-emerald-500/30">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                </div>
            </template>
            <template x-if="type === 'error'">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0
                            bg-red-50 text-red-600 border border-red-200/70
                            dark:bg-red-500/15 dark:text-red-400 dark:border-red-500/30">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </div>
            </template>

            <!-- Contenido del Mensaje -->
            <div class="flex-1 min-w-0 pt-0.5">
                <h4 class="text-xs font-bold font-heading text-slate-900 dark:text-white leading-snug tracking-tight" x-text="title"></h4>
                <p class="text-[11px] text-slate-600 dark:text-slate-300 mt-0.5 leading-relaxed" x-text="message"></p>
            </div>

            <!-- Botón Cerrar (X) -->
            <button type="button" @click="show = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-white p-1 rounded-md transition cursor-pointer shrink-0">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    <script>
        window.showPortalToast = function(options) {
            window.dispatchEvent(new CustomEvent('portal-toast', { detail: options || {} }));
            if (window.parent && window.parent !== window) {
                try {
                    window.parent.dispatchEvent(new CustomEvent('portal-toast', { detail: options || {} }));
                } catch(e) {}
            }
        };
    </script>
</body>
</html>

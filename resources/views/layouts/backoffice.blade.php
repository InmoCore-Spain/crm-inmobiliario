<!DOCTYPE html>
<html lang="es" class="h-full bg-background text-on-surface antialiased">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CRM Inmobiliario España · Dashboard Integral')</title>

    <!-- Material Symbols Outlined -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />

    <!-- Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="" />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap"
        rel="stylesheet" />

    <!-- Tailwind CSS v3 Engine matching Stitch Exactly -->
    <script src="{{ asset('vendor/tailwindcss-3.4.js') }}"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-tertiary-fixed": "#2f1500",
                        "on-surface": "#1a1c1b",
                        "on-tertiary-container": "#c76c00",
                        "on-background": "#1a1c1b",
                        "error-container": "#ffdad6",
                        "surface-container": "#eeeeeb",
                        "surface-container-high": "#e8e8e5",
                        "tertiary-container": "#2f1500",
                        "error": "#ba1a1a",
                        "outline-variant": "#c6c6cd",
                        "secondary-container": "#d5e0f8",
                        "surface-dim": "#dadad7",
                        "outline": "#76777d",
                        "primary": "#000000",
                        "tertiary-fixed": "#ffdcc3",
                        "secondary-fixed": "#d8e3fb",
                        "on-secondary-fixed": "#111c2d",
                        "on-secondary": "#ffffff",
                        "on-tertiary": "#ffffff",
                        "surface-container-highest": "#e2e3e0",
                        "secondary": "#545f73",
                        "on-tertiary-fixed-variant": "#6e3900",
                        "on-error-container": "#93000a",
                        "on-secondary-container": "#586377",
                        "primary-fixed-dim": "#bec6e0",
                        "background": "#f9f9f6",
                        "surface-bright": "#f9f9f6",
                        "on-primary": "#ffffff",
                        "inverse-on-surface": "#f1f1ee",
                        "surface-tint": "#565e74",
                        "on-primary-fixed-variant": "#3f465c",
                        "tertiary": "#000000",
                        "on-secondary-fixed-variant": "#3c475a",
                        "inverse-surface": "#2f312f",
                        "on-error": "#ffffff",
                        "primary-container": "#131b2e",
                        "tertiary-fixed-dim": "#ffb77d",
                        "surface-variant": "#e2e3e0",
                        "secondary-fixed-dim": "#bcc7de",
                        "surface-container-lowest": "#ffffff",
                        "inverse-primary": "#bec6e0",
                        "surface": "#f9f9f6",
                        "on-surface-variant": "#45464d",
                        "surface-container-low": "#f4f4f1",
                        "on-primary-container": "#7c839b",
                        "primary-fixed": "#dae2fd",
                        "on-primary-fixed": "#131b2e"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "space-xs": "0.25rem",
                        "space-sm": "0.5rem",
                        "margin-desktop": "2rem",
                        "space-xl": "2rem",
                        "space-lg": "1.5rem",
                        "space-md": "1rem",
                        "margin": "1rem",
                        "gutter-desktop": "1.5rem",
                        "gutter": "1rem"
                    },
                    "fontFamily": {
                        "headline-md": ["Plus Jakarta Sans"],
                        "label-md": ["Inter"],
                        "headline-sm": ["Plus Jakarta Sans"],
                        "tabular-sm": ["Inter"],
                        "headline-lg-mobile": ["Plus Jakarta Sans"],
                        "tabular-md": ["Inter"],
                        "body-sm": ["Inter"],
                        "label-sm": ["Inter"],
                        "headline-xl": ["Plus Jakarta Sans"],
                        "headline-lg": ["Plus Jakarta Sans"],
                        "body-lg": ["Inter"],
                        "body-md": ["Inter"],
                        "headline-xl-mobile": ["Plus Jakarta Sans"]
                    },
                    "fontSize": {
                        "headline-md": ["20px", { "lineHeight": "28px", "letterSpacing": "-0.01em", "fontWeight": "600" }],
                        "label-md": ["13px", { "lineHeight": "18px", "letterSpacing": "0.01em", "fontWeight": "600" }],
                        "headline-sm": ["16px", { "lineHeight": "24px", "fontWeight": "600" }],
                        "tabular-sm": ["12px", { "lineHeight": "16px", "fontWeight": "500" }],
                        "headline-lg-mobile": ["22px", { "lineHeight": "30px", "letterSpacing": "-0.01em", "fontWeight": "600" }],
                        "tabular-md": ["14px", { "lineHeight": "20px", "fontWeight": "500" }],
                        "body-sm": ["12px", { "lineHeight": "16px", "fontWeight": "400" }],
                        "label-sm": ["11px", { "lineHeight": "14px", "letterSpacing": "0.04em", "fontWeight": "600" }],
                        "headline-xl": ["36px", { "lineHeight": "44px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "headline-lg": ["28px", { "lineHeight": "36px", "letterSpacing": "-0.02em", "fontWeight": "600" }],
                        "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }],
                        "headline-xl-mobile": ["28px", { "lineHeight": "36px", "letterSpacing": "-0.01em", "fontWeight": "700" }]
                    }
                },
            },
        }
    </script>

    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 20;
            line-height: 1;
            display: inline-block;
            vertical-align: middle;
        }

        .custom-scroll::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scroll::-webkit-scrollbar-thumb {
            background: #c6c6cd;
            border-radius: 4px;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>

    @vite(['resources/js/app.js'])
    @livewireStyles
    <script>
        function initQuickDrawerStore() {
            if (window.Alpine) {
                if (!Alpine.store('drawer')) {
                    Alpine.store('drawer', {
                        open: false,
                        show() { this.open = true; },
                        close() { this.open = false; },
                        toggle() { this.open = !this.open; }
                    });
                }
            }
        }
        document.addEventListener('alpine:init', initQuickDrawerStore);
        document.addEventListener('DOMContentLoaded', initQuickDrawerStore);
        window.addEventListener('open-quick-drawer', () => {
            if (window.Alpine && Alpine.store('drawer')) {
                Alpine.store('drawer').show();
            }
        });
        window.addEventListener('close-quick-drawer', () => {
            if (window.Alpine && Alpine.store('drawer')) {
                Alpine.store('drawer').close();
            }
        });
    </script>
</head>

<body
    class="bg-background text-on-surface min-h-screen relative overflow-x-hidden selection:bg-secondary-fixed selection:text-on-secondary-fixed">

    <!-- ========================================================================= -->
    <!-- 1. FIXED TOP NAVBAR (Continuous full width, zero clutter, fixed top-0)     -->
    <!-- ========================================================================= -->
    @php
        $headerAgency = Auth::user()?->agency;
        $exclusivePropertiesCount = \App\Models\Property::publicVisible()->where('is_exclusive', true)->count();
        $todayScheduledVisitsCount = \App\Models\PropertyVisit::whereDate('scheduled_at', today())->where('status', 'programada')->count();
        $newLeadsCount = \App\Models\Lead::where('status', 'nuevo')->count();
        $pendingCeeCount = \App\Models\Property::publicVisible()->where(function ($q) {
            $q->whereNull('energy_certificate_rating')->orWhere('energy_certificate_rating', '')->orWhere('energy_certificate_rating', 'en_tramite');
        })->count();
        $totalNotificationsCount = $todayScheduledVisitsCount + $newLeadsCount + $pendingCeeCount;
    @endphp
    <header
        class="fixed top-0 left-0 right-0 w-full h-16 bg-surface border-b border-outline-variant flex items-center justify-between px-6 z-40 shadow-sm">
        <!-- Brand Crest & Identity -->
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 shrink-0">
            <div class="w-9 h-9 bg-primary text-on-primary rounded flex items-center justify-center shadow">
                <span class="material-symbols-outlined text-[20px]">account_balance</span>
            </div>
            <div class="flex flex-col">
                <span class="text-headline-sm font-headline-sm text-primary tracking-tight leading-none">{{ $headerAgency?->commercial_name ?: ($headerAgency?->name ?: 'CRM Inmobiliario') }}</span>
                <span class="text-body-sm font-body-sm text-secondary leading-tight mt-0.5">Backoffice · {{ $headerAgency?->city ?: 'España' }}</span>
            </div>
        </a>

        <!-- Centered Search + Legal Procedures Menu -->
        <div class="flex items-center gap-3 flex-1 max-w-2xl mx-8">
            @livewire('backoffice.global-search')

            <!-- Single Dropdown Menu: Trámites Legales (STRICT 3 OPTIONS) -->
            <div class="relative shrink-0 group" x-data="{ open: false }">
                <button @click="open = !open" @click.outside="open = false"
                    class="h-9 px-3 bg-surface-container-lowest hover:bg-surface-container border border-outline-variant text-on-surface rounded text-label-md font-label-md flex items-center gap-1.5 transition-colors shadow-sm">
                    <span>🏛️ Trámites Legales</span>
                    <span class="material-symbols-outlined text-[16px] text-secondary">expand_more</span>
                </button>
                <div x-show="open" x-cloak
                    class="absolute right-0 top-full mt-1 w-56 bg-surface-container-lowest border border-outline-variant rounded shadow-lg py-1 z-50">
                    <a class="px-4 py-2.5 text-label-md font-label-md text-on-surface hover:bg-surface-container-low flex items-center gap-2.5 transition-colors"
                        href="{{ route('admin.notary', ['tab' => 'notaria']) }}">
                        <span class="material-symbols-outlined text-[18px] text-secondary">history_edu</span>
                        <span>Mesa Notarial</span>
                    </a>
                    <a class="px-4 py-2.5 text-label-md font-label-md text-on-surface hover:bg-surface-container-low flex items-center gap-2.5 transition-colors"
                        href="{{ route('admin.arras') }}">
                        <span class="material-symbols-outlined text-[18px] text-secondary">gavel</span>
                        <span>Contratos de Arras CC 1454</span>
                    </a>
                    <a class="px-4 py-2.5 text-label-md font-label-md text-on-surface hover:bg-surface-container-low flex items-center gap-2.5 transition-colors"
                        href="https://www.registradores.org/" target="_blank">
                        <span class="material-symbols-outlined text-[18px] text-secondary">map</span>
                        <span>Registro de la Propiedad</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Header Right Cluster -->
        <div class="flex items-center gap-3 shrink-0">
            <!-- Exclusives status badge -->
            <a href="{{ route('admin.properties') }}"
                class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-surface-container hover:bg-surface-container-high border border-outline-variant rounded text-label-sm font-label-sm text-on-surface transition-colors">
                <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
                <span>Exclusivas: {{ $exclusivePropertiesCount }} activas</span>
            </a>

            <!-- Notification button -->
            <div class="relative" x-data="{ notifOpen: false }">
                <button type="button" @click="notifOpen = !notifOpen" @click.outside="notifOpen = false"
                    class="relative p-2 text-secondary hover:text-primary hover:bg-surface-container rounded transition-colors cursor-pointer"
                    title="Notificaciones activas">
                    <span class="material-symbols-outlined text-[20px]">notifications</span>
                    @if($totalNotificationsCount > 0)
                        <span
                            class="absolute top-1 right-1 min-w-4 h-4 px-1 bg-error text-on-error text-label-sm font-label-sm rounded-full flex items-center justify-center leading-none">{{ $totalNotificationsCount }}</span>
                    @endif
                </button>
                <div x-show="notifOpen" x-cloak
                    class="absolute right-0 top-full mt-2 w-72 bg-surface-container-lowest border border-outline-variant rounded-lg shadow-xl py-2 z-50 divide-y divide-outline-variant">
                    <div class="px-3.5 py-2 flex items-center justify-between">
                        <span class="text-label-md font-label-md text-primary">Avisos del Día</span>
                        <span class="text-label-sm text-secondary">{{ $totalNotificationsCount }} activos</span>
                    </div>
                    <div class="py-1">
                        <a href="{{ route('admin.visits') }}" class="px-3.5 py-2.5 hover:bg-surface-container-low flex items-center justify-between text-body-sm transition-colors">
                            <span class="flex items-center gap-2 text-on-surface">
                                <span class="material-symbols-outlined text-[16px] text-primary">calendar_today</span>
                                <span>Visitas programadas hoy</span>
                            </span>
                            <span class="font-semibold text-primary tabular-nums">{{ $todayScheduledVisitsCount }}</span>
                        </a>
                        <a href="{{ route('admin.pipeline') }}" class="px-3.5 py-2.5 hover:bg-surface-container-low flex items-center justify-between text-body-sm transition-colors">
                            <span class="flex items-center gap-2 text-on-surface">
                                <span class="material-symbols-outlined text-[16px] text-blue-700">person_add</span>
                                <span>Leads nuevos sin atender</span>
                            </span>
                            <span class="font-semibold text-blue-700 tabular-nums">{{ $newLeadsCount }}</span>
                        </a>
                        <a href="{{ route('admin.properties') }}" class="px-3.5 py-2.5 hover:bg-surface-container-low flex items-center justify-between text-body-sm transition-colors">
                            <span class="flex items-center gap-2 text-on-surface">
                                <span class="material-symbols-outlined text-[16px] text-amber-700">bolt</span>
                                <span>Inmuebles con CEE pendiente</span>
                            </span>
                            <span class="font-semibold text-amber-700 tabular-nums">{{ $pendingCeeCount }}</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Quick Drawer Trigger Button (Plantilla 15 Stitch) -->
            <button type="button"
                id="btn-panel-express"
                x-data
                @click="$store.drawer.show()"
                onclick="if (window.Alpine && Alpine.store('drawer')) { Alpine.store('drawer').show(); } else { window.dispatchEvent(new CustomEvent('open-quick-drawer')); }"
                class="cursor-pointer h-9 px-3 bg-surface-container-lowest hover:bg-surface-container border border-outline-variant text-on-surface rounded text-label-md font-label-md flex items-center gap-1.5 transition-colors shadow-sm"
                title="Panel Rápido Deslizable">
                <span class="material-symbols-outlined text-[18px] text-amber-600">bolt</span>
                <span>Panel Express</span>
            </button>

            <!-- Outline: Ver Portal -->
            <a href="{{ route('portal.home') }}" target="_blank"
                class="h-9 px-3.5 bg-surface-container-lowest hover:bg-surface-container border border-outline-variant text-on-surface rounded text-label-md font-label-md flex items-center gap-1.5 transition-colors shadow-sm">
                <span class="material-symbols-outlined text-[18px] text-secondary">public</span>
                <span>Ver Portal</span>
            </a>

            <!-- User Profile Pill -->
            <div class="flex items-center gap-2.5 pl-2 border-l border-outline-variant relative"
                x-data="{ userMenu: false }">
                <button @click="userMenu = !userMenu" @click.outside="userMenu = false"
                    class="flex items-center gap-2.5 text-left focus:outline-none">
                    <div
                        class="w-9 h-9 rounded bg-primary text-on-primary font-bold flex items-center justify-center border border-outline-variant text-sm">
                        {{ substr(Auth::user()->name ?? 'C', 0, 2) }}
                    </div>
                    <div class="flex flex-col text-left">
                        <span
                            class="text-label-md font-label-md text-on-surface leading-none">{{ Auth::user()->name ?? 'Carlos Mendoza' }}</span>
                        <span class="text-label-sm font-label-sm text-secondary leading-tight mt-0.5">
                            @if($headerAgency?->cif_nif)CIF {{ $headerAgency->cif_nif }} · @endif{{ ucfirst(str_replace('_', ' ', Auth::user()->role ?? 'Director')) }}
                        </span>
                    </div>
                </button>

                <div x-show="userMenu" x-cloak
                    class="absolute right-0 top-full mt-2 w-48 bg-surface-container-lowest border border-outline-variant rounded shadow-lg py-1 z-50">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="w-full px-4 py-2 text-left text-xs text-error hover:bg-error-container flex items-center gap-2">
                            <span class="material-symbols-outlined text-sm">logout</span>
                            <span>Cerrar Sesión</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- ========================================================================= -->
    <!-- 2. FIXED LEFT SIDEBAR (w-72, fixed top-16 bottom-0)                       -->
    <!-- ========================================================================= -->
    <aside
        class="w-72 bg-surface border-r border-outline-variant fixed left-0 top-16 bottom-0 z-30 overflow-y-auto py-5 px-4 flex flex-col justify-between custom-scroll">
        <div class="space-y-5">
            <!-- Primary Top CTA -->
            <a href="{{ route('admin.properties.create') }}"
                class="w-full h-10 bg-primary hover:bg-neutral-800 text-on-primary rounded text-label-md font-label-md flex items-center justify-center gap-2 transition-all shadow">
                <span class="material-symbols-outlined text-[18px]">add_business</span>
                <span>+ Alta de Inmueble</span>
            </a>

            <!-- Nav Section 1: OPERACIONES INMOBILIARIAS -->
            <div>
                <span
                    class="text-label-sm font-label-sm tracking-wider text-secondary uppercase px-2 mb-2 block font-semibold">Operaciones
                    Inmobiliarias</span>
                <nav class="space-y-0.5">
                    <!-- Active: Panel de Control -->
                    <a href="{{ route('admin.dashboard') }}"
                        class="rounded flex items-center justify-between px-3 py-2 text-label-md font-label-md transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-surface-container text-primary font-semibold border-l-2 border-primary' : 'text-secondary hover:text-primary hover:bg-surface-container-low' }}">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[18px]">dashboard</span>
                            <span>Panel de Control</span>
                        </div>
                        @if(request()->routeIs('admin.dashboard'))
                            <span class="w-2 h-2 rounded-full bg-primary"></span>
                        @endif
                    </a>

                    <!-- Cartera de Inmuebles -->
                    <a href="{{ route('admin.properties') }}"
                        class="rounded flex items-center justify-between px-3 py-2 text-label-md font-label-md transition-colors {{ request()->routeIs('admin.properties*') ? 'bg-surface-container text-primary font-semibold border-l-2 border-primary' : 'text-secondary hover:text-primary hover:bg-surface-container-low' }}">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[18px]">home_work</span>
                            <span>Cartera de Inmuebles</span>
                        </div>
                        <span
                            class="px-1.5 py-0.5 text-label-sm font-label-sm bg-surface-container text-on-surface rounded font-semibold">{{ \App\Models\Property::count() }}</span>
                    </a>

                    <!-- Propietarios & Captación (Plantilla 09 Stitch) -->
                    <a href="{{ route('admin.owners') }}"
                        class="rounded flex items-center justify-between px-3 py-2 text-label-md font-label-md transition-colors {{ request()->routeIs('admin.owners*') || request()->routeIs('admin.contacts*') ? 'bg-surface-container text-primary font-semibold border-l-2 border-primary' : 'text-secondary hover:text-primary hover:bg-surface-container-low' }}">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[18px]">real_estate_agent</span>
                            <span>Propietarios & Captación</span>
                        </div>
                        <span
                            class="px-1.5 py-0.5 text-label-sm font-label-sm bg-surface-container text-on-surface rounded font-semibold">{{ \App\Models\Contact::where('type', 'propietario')->count() ?: 1 }}</span>
                    </a>

                    <!-- Compradores & Demandas -->
                    <a href="{{ route('admin.matching') }}"
                        class="rounded flex items-center justify-between px-3 py-2 text-label-md font-label-md transition-colors {{ request()->routeIs('admin.matching*') ? 'bg-surface-container text-primary font-semibold border-l-2 border-primary' : 'text-secondary hover:text-primary hover:bg-surface-container-low' }}">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[18px]">group</span>
                            <span>Compradores & Demandas</span>
                        </div>
                        <span
                            class="px-1.5 py-0.5 text-label-sm font-label-sm bg-surface-container text-on-surface rounded font-semibold">{{ \App\Models\Demand::count() }}</span>
                    </a>

                    <!-- Embudo de Operaciones (Kanban) -->
                    <a href="{{ route('admin.pipeline') }}"
                        class="rounded flex items-center justify-between px-3 py-2 text-label-md font-label-md transition-colors {{ request()->routeIs('admin.pipeline') ? 'bg-surface-container text-primary font-semibold border-l-2 border-primary' : 'text-secondary hover:text-primary hover:bg-surface-container-low' }}">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[18px]">view_kanban</span>
                            <span>Embudo de Operaciones</span>
                        </div>
                        <span
                            class="px-1.5 py-0.5 text-label-sm font-label-sm bg-surface-container text-on-surface rounded font-semibold">{{ \App\Models\Deal::count() }}</span>
                    </a>

                    <!-- Visitas y Partes -->
                    <a href="{{ route('admin.visits') }}"
                        class="rounded flex items-center justify-between px-3 py-2 text-label-md font-label-md transition-colors {{ request()->routeIs('admin.visits') ? 'bg-surface-container text-primary font-semibold border-l-2 border-primary' : 'text-secondary hover:text-primary hover:bg-surface-container-low' }}">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[18px]">assignment</span>
                            <span>Visitas y Partes</span>
                        </div>
                        <span
                            class="px-1.5 py-0.5 text-label-sm font-label-sm bg-surface-container text-on-surface rounded font-semibold">{{ \App\Models\PropertyVisit::count() }}</span>
                    </a>
                </nav>
            </div>

            <!-- Nav Section 2: EXPEDIENTE Y LEGAL -->
            <div>
                <span
                    class="text-label-sm font-label-sm tracking-wider text-secondary uppercase px-2 mb-2 block font-semibold">Expediente
                    y Legal</span>
                <nav class="space-y-0.5">
                    <a href="{{ route('admin.notary', ['tab' => 'notaria']) }}"
                        class="rounded flex items-center justify-between px-3 py-2 text-label-md font-label-md transition-colors {{ (request()->routeIs('admin.notary') && request('tab', 'notaria') !== 'arras') ? 'bg-surface-container text-primary font-semibold border-l-2 border-primary' : 'text-secondary hover:text-primary hover:bg-surface-container-low' }}">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[18px]">history_edu</span>
                            <span>Notaría y Cierres</span>
                        </div>
                        <span
                            class="px-1.5 py-0.5 text-[10px] bg-amber-100 text-amber-900 border border-amber-300 rounded font-semibold">2
                            FIRMAS</span>
                    </a>

                    <a href="{{ route('admin.arras') }}"
                        class="rounded flex items-center justify-between px-3 py-2 text-label-md font-label-md transition-colors {{ (request()->routeIs('admin.arras') || (request()->routeIs('admin.notary') && request('tab') === 'arras')) ? 'bg-surface-container text-primary font-semibold border-l-2 border-primary' : 'text-secondary hover:text-primary hover:bg-surface-container-low' }}">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[18px]">gavel</span>
                            <span>Contratos de Arras CC 1454</span>
                        </div>
                        <span
                            class="px-1.5 py-0.5 text-[10px] bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A] rounded font-semibold">CC
                            1454</span>
                    </a>

                    <!-- Alquiler & Fianza IVIMA (Plantilla 12 Stitch LAU) -->
                    <a href="{{ route('admin.rentals') }}"
                        class="rounded flex items-center justify-between px-3 py-2 text-label-md font-label-md transition-colors {{ request()->routeIs('admin.rentals*') ? 'bg-surface-container text-primary font-semibold border-l-2 border-primary' : 'text-secondary hover:text-primary hover:bg-surface-container-low' }}">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[18px]">apartment</span>
                            <span>Alquiler & Fianza IVIMA</span>
                        </div>
                        <span class="px-1.5 py-0.5 text-[10px] bg-blue-50 text-blue-800 border border-blue-200 rounded font-semibold">LAU</span>
                    </a>

                    <a href="{{ route('admin.notary') }}"
                        class="rounded flex items-center justify-between px-3 py-2 text-label-md font-label-md text-secondary hover:text-primary hover:bg-surface-container-low transition-colors">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[18px]">verified_user</span>
                            <span>Compliance PBC Ley 10/2010</span>
                        </div>
                    </a>

                    <a href="https://www.sedecatastro.gob.es/" target="_blank"
                        class="rounded flex items-center justify-between px-3 py-2 text-label-md font-label-md text-secondary hover:text-primary hover:bg-surface-container-low transition-colors">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[18px]">map</span>
                            <span>Registro y Catastro</span>
                        </div>
                    </a>

                    <!-- Gestoría y Tasaciones (Plantilla 11 Stitch ACM / IA) -->
                    <a href="{{ route('admin.valuations') }}"
                        class="rounded flex items-center justify-between px-3 py-2 text-label-md font-label-md transition-colors {{ request()->routeIs('admin.valuations*') ? 'bg-surface-container text-primary font-semibold border-l-2 border-primary' : 'text-secondary hover:text-primary hover:bg-surface-container-low' }}">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[18px]">account_balance</span>
                            <span>Gestoría y Tasaciones</span>
                        </div>
                        <span class="px-1.5 py-0.5 text-[10px] bg-blue-50 text-blue-800 border border-blue-200 rounded font-semibold">ACM IA</span>
                    </a>

                    <!-- Informes y Honorarios (Plantilla 10 Stitch) -->
                    <a href="{{ route('admin.finances') }}"
                        class="rounded flex items-center justify-between px-3 py-2 text-label-md font-label-md transition-colors {{ request()->routeIs('admin.finances*') ? 'bg-surface-container text-primary font-semibold border-l-2 border-primary' : 'text-secondary hover:text-primary hover:bg-surface-container-low' }}">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[18px]">bar_chart</span>
                            <span>Informes y Honorarios</span>
                        </div>
                        <span class="px-1.5 py-0.5 text-[10px] bg-emerald-50 text-emerald-800 border border-emerald-200 rounded font-semibold">FACTURACIÓN</span>
                    </a>
                </nav>
            </div>

            <!-- Nav Section 3: MARKETING & COMUNICACIÓN (Plantilla 08 Stitch) -->
            <div>
                <span class="text-label-sm font-label-sm tracking-wider text-secondary uppercase px-2 mb-2 block font-semibold">Marketing & Comunicación</span>
                <nav class="space-y-0.5">
                    <a href="{{ route('admin.marketing') }}"
                        class="rounded flex items-center justify-between px-3 py-2 text-label-md font-label-md transition-colors {{ request()->routeIs('admin.marketing*') ? 'bg-surface-container text-primary font-semibold border-l-2 border-primary' : 'text-secondary hover:text-primary hover:bg-surface-container-low' }}">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[18px]">share</span>
                            <span>Portales Inmobiliarios</span>
                        </div>
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    </a>

                    <a href="{{ route('admin.marketing') }}#whatsapp"
                        class="rounded flex items-center justify-between px-3 py-2 text-label-md font-label-md text-secondary hover:text-primary hover:bg-surface-container-low transition-colors">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[18px]">chat</span>
                            <span>Campañas WhatsApp</span>
                        </div>
                        <span class="px-1.5 py-0.5 text-[10px] bg-emerald-50 text-emerald-800 border border-emerald-200 rounded font-semibold">META API</span>
                    </a>
                </nav>
            </div>

            <!-- Nav Section 4: GESTIÓN & MARCA -->
            <div>
                <span
                    class="text-label-sm font-label-sm tracking-wider text-secondary uppercase px-2 mb-2 block font-semibold">Gestión
                    & Marca</span>
                <nav class="space-y-0.5">
                    <a href="{{ route('admin.customizer') }}"
                        class="rounded flex items-center justify-between px-3 py-2 text-label-md font-label-md transition-colors {{ request()->routeIs('admin.customizer') ? 'bg-surface-container text-primary font-semibold border-l-2 border-primary' : 'text-secondary hover:text-primary hover:bg-surface-container-low' }}"
                        title="Abrir Maquetador Visual">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[18px]">palette</span>
                            <span>Live Site Customizer</span>
                        </div>
                    </a>

                    <!-- Ajustes y Parámetros (Plantilla 13 Stitch RGPD / Seguridad) -->
                    <a href="{{ route('admin.settings') }}"
                        class="rounded flex items-center justify-between px-3 py-2 text-label-md font-label-md transition-colors {{ request()->routeIs('admin.settings*') ? 'bg-surface-container text-primary font-semibold border-l-2 border-primary' : 'text-secondary hover:text-primary hover:bg-surface-container-low' }}">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[18px]">settings</span>
                            <span>Ajustes y Parámetros</span>
                        </div>
                        <span class="px-1.5 py-0.5 text-[10px] bg-slate-100 text-slate-800 border border-slate-300 rounded font-semibold">RGPD</span>
                    </a>

                    <a href="{{ route('portal.home') }}" target="_blank"
                        class="rounded flex items-center justify-between px-3 py-2 text-label-md font-label-md text-secondary hover:text-primary hover:bg-surface-container-low transition-colors">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                            <span>Portal Público</span>
                        </div>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Sidebar Footer Anchor -->
        <div class="pt-4 border-t border-outline-variant mt-4 space-y-1">
            <div class="flex items-center gap-2 text-body-sm font-body-sm text-secondary">
                <span class="material-symbols-outlined text-[16px]">business</span>
                <span>Sede Salamanca - Madrid</span>
            </div>
            <div class="flex items-center gap-2 text-body-sm font-body-sm text-secondary">
                <span class="material-symbols-outlined text-[16px]">person</span>
                <span>Agente Colegiado #2841</span>
            </div>
        </div>
    </aside>

    <!-- ========================================================================= -->
    <!-- 3. MAIN CONTENT CONTAINER (CRITICAL: ml-72 pl-8 pr-8, pt-24 pb-12)         -->
    <!-- ========================================================================= -->
    <main class="ml-72 pl-8 pr-8 pt-24 pb-12 min-h-screen">
        <div class="max-w-7xl mx-auto space-y-6">
            {{ $slot ?? '' }}
            @yield('content')
        </div>
    </main>

    <!-- Quick Drawer Component (Plantilla 15 Stitch) -->
    <livewire:backoffice.quick-drawer />

    @livewireScripts
</body>

</html>
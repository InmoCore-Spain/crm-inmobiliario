<div class="flex flex-col h-screen w-screen overflow-hidden bg-slate-100 dark:bg-slate-950 text-slate-800 dark:text-slate-200 select-none transition-colors duration-200"
     x-data="{
        isDark: document.documentElement.classList.contains('dark'),
        toggleTheme() {
            this.isDark = !this.isDark;
            if (this.isDark) {
                document.documentElement.classList.add('dark');
                localStorage.setItem('crm_customizer_theme', 'dark');
            } else {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('crm_customizer_theme', 'light');
            }
        },
        handleKeydown(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'z') {
                e.preventDefault();
                @this.undo();
            } else if ((e.ctrlKey || e.metaKey) && (e.key === 'y' || (e.shiftKey && e.key === 'Z'))) {
                e.preventDefault();
                @this.redo();
            }
        },
        getAccordion(key, defaultVal) {
            const saved = localStorage.getItem('crm_acc_' + key);
            return saved !== null ? saved === 'true' : defaultVal;
        },
        setAccordion(key, val) {
            localStorage.setItem('crm_acc_' + key, val ? 'true' : 'false');
        }
     }"
     @keydown.window="handleKeydown($event)">

    <style>
        /* Scrollbars elegantes y ultra-finos adaptados a Modo Claro y Oscuro */
        .customizer-scroll::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }
        .customizer-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .customizer-scroll::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.4);
            border-radius: 9999px;
        }
        .customizer-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(245, 158, 11, 0.7);
        }
        .dark .customizer-scroll::-webkit-scrollbar-thumb {
            background: rgba(100, 116, 139, 0.45);
        }
        .customizer-scroll {
            scrollbar-width: thin;
            scrollbar-color: rgba(148, 163, 184, 0.4) transparent;
        }
        .dark .customizer-scroll {
            scrollbar-color: rgba(100, 116, 139, 0.45) transparent;
        }

        .tabs-scroll::-webkit-scrollbar {
            height: 3px;
        }
        .tabs-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .tabs-scroll::-webkit-scrollbar-thumb {
            background: rgba(245, 158, 11, 0.4);
            border-radius: 9999px;
        }
        .tabs-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(245, 158, 11, 0.85);
        }
        .tabs-scroll {
            scrollbar-width: thin;
            scrollbar-color: rgba(245, 158, 11, 0.4) transparent;
        }
    </style>

    <!-- ========================================================================= -->
    <!-- 1. BARRA SUPERIOR PRO: CONTROL TOTAL DE ESTUDIO                          -->
    <!-- ========================================================================= -->
    <header class="h-14 bg-white dark:bg-slate-950 border-b border-slate-200 dark:border-slate-800 px-4 sm:px-6 flex items-center justify-between shrink-0 z-30 shadow-xs transition-colors duration-200">
        
        <!-- Izquierda: Salir, Selector de Página y Creación Rápida -->
        <div class="flex items-center space-x-2.5 sm:space-x-3">
            <!-- Botón Salir / Volver al CRM -->
            <a href="{{ route('admin.dashboard') }}" 
               onclick="if(window.opener) { window.close(); return false; }"
               class="px-2.5 py-1.5 rounded-md bg-slate-100 hover:bg-slate-200 dark:bg-slate-900 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 hover:text-slate-950 dark:hover:text-white transition flex items-center gap-1.5 text-xs font-semibold cursor-pointer shadow-xs shrink-0"
               title="Cerrar Maquetador y volver al CRM">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span class="hidden sm:inline">Volver al CRM</span>
            </a>

            <div class="h-5 w-px bg-slate-200 dark:bg-slate-800 shrink-0"></div>

            <!-- Selector 1: Páginas del Sistema -->
            <div class="relative" x-data="{ openSystem: false }">
                <button type="button" 
                        @click="openSystem = !openSystem" 
                        class="flex items-center gap-2 pl-3 pr-2.5 py-1.5 {{ !str_starts_with($preview_page, 'custom_') ? 'bg-slate-100 hover:bg-slate-200/80 dark:bg-slate-900 dark:hover:bg-slate-800 border-slate-200 hover:border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200' : 'bg-transparent hover:bg-slate-100 dark:hover:bg-slate-900 border-transparent text-slate-500 dark:text-slate-400' }} border rounded-md text-xs font-semibold transition shadow-xs cursor-pointer focus:outline-none">
                    
                    @if($preview_page === 'home')
                        <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span>Portada / Home</span>
                    @elseif($preview_page === 'catalog')
                        <svg class="w-4 h-4 text-sky-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <span>Catálogo de Inmuebles</span>
                    @elseif($preview_page === 'property')
                        <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Ficha de Inmueble (Serrano)</span>
                    @elseif($preview_page === 'valuation')
                        <svg class="w-4 h-4 text-purple-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>Valoración Online IA</span>
                    @elseif($preview_page === 'neighborhoods')
                        <svg class="w-4 h-4 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Zonas Prime Madrid</span>
                    @elseif($preview_page === 'services')
                        <span class="material-symbols-outlined text-[16px] text-indigo-500 shrink-0">verified</span>
                        <span>Servicios Exclusivos</span>
                    @elseif($preview_page === 'agency')
                        <span class="material-symbols-outlined text-[16px] text-teal-500 shrink-0">groups</span>
                        <span>La Agencia y Equipo</span>
                    @elseif($preview_page === 'contact')
                        <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>Contacto y Sede</span>
                    @else
                        <span class="material-symbols-outlined text-[16px] text-slate-400 shrink-0">grid_view</span>
                        <span>Páginas del Sistema</span>
                    @endif

                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0 transition-transform duration-200" :class="openSystem ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>

                <!-- Menú Desplegable Páginas del Sistema -->
                <div x-show="openSystem" 
                     @click.outside="openSystem = false" 
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="transform opacity-0 scale-95"
                     x-transition:enter-end="transform opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="transform opacity-100 scale-100"
                     x-transition:leave-end="transform opacity-0 scale-95"
                     class="absolute left-0 mt-1.5 w-68 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 shadow-xl py-1.5 z-50 text-xs focus:outline-none max-h-[80vh] overflow-y-auto customizer-scroll"
                     style="display: none;">
                    
                    <div class="px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Páginas del Sistema</div>

                    <button type="button" 
                            wire:click="setPreviewPage('home')" 
                            @click="openSystem = false"
                            class="w-full flex items-center justify-between px-3 py-2 text-left transition {{ $preview_page === 'home' ? 'bg-amber-500/10 text-amber-600 dark:text-amber-400 font-semibold' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-950 dark:hover:text-white' }}">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            <span>Portada / Home</span>
                        </div>
                        @if($preview_page === 'home')
                            <svg class="w-3.5 h-3.5 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        @endif
                    </button>

                    <button type="button" 
                            wire:click="setPreviewPage('catalog')" 
                            @click="openSystem = false"
                            class="w-full flex items-center justify-between px-3 py-2 text-left transition {{ $preview_page === 'catalog' ? 'bg-amber-500/10 text-amber-600 dark:text-amber-400 font-semibold' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-950 dark:hover:text-white' }}">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-sky-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            <span>Catálogo de Inmuebles</span>
                        </div>
                        @if($preview_page === 'catalog')
                            <svg class="w-3.5 h-3.5 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        @endif
                    </button>

                    <button type="button" 
                            wire:click="setPreviewPage('property')" 
                            @click="openSystem = false"
                            class="w-full flex items-center justify-between px-3 py-2 text-left transition {{ $preview_page === 'property' ? 'bg-amber-500/10 text-amber-600 dark:text-amber-400 font-semibold' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-950 dark:hover:text-white' }}">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Ficha de Inmueble (Serrano)</span>
                        </div>
                        @if($preview_page === 'property')
                            <svg class="w-3.5 h-3.5 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        @endif
                    </button>

                    <button type="button" 
                            wire:click="setPreviewPage('valuation')" 
                            @click="openSystem = false"
                            class="w-full flex items-center justify-between px-3 py-2 text-left transition {{ $preview_page === 'valuation' ? 'bg-amber-500/10 text-amber-600 dark:text-amber-400 font-semibold' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-950 dark:hover:text-white' }}">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-purple-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span>Valoración Online IA</span>
                        </div>
                        @if($preview_page === 'valuation')
                            <svg class="w-3.5 h-3.5 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        @endif
                    </button>

                    <button type="button" 
                            wire:click="setPreviewPage('neighborhoods')" 
                            @click="openSystem = false"
                            class="w-full flex items-center justify-between px-3 py-2 text-left transition {{ $preview_page === 'neighborhoods' ? 'bg-amber-500/10 text-amber-600 dark:text-amber-400 font-semibold' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-950 dark:hover:text-white' }}">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Zonas Prime Madrid</span>
                        </div>
                        @if($preview_page === 'neighborhoods')
                            <svg class="w-3.5 h-3.5 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        @endif
                    </button>

                    <button type="button" 
                            wire:click="setPreviewPage('services')" 
                            @click="openSystem = false"
                            class="w-full flex items-center justify-between px-3 py-2 text-left transition {{ $preview_page === 'services' ? 'bg-amber-500/10 text-amber-600 dark:text-amber-400 font-semibold' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-950 dark:hover:text-white' }}">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[16px] text-indigo-500 shrink-0">verified</span>
                            <span>Servicios Exclusivos</span>
                        </div>
                        @if($preview_page === 'services')
                            <svg class="w-3.5 h-3.5 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        @endif
                    </button>

                    <button type="button" 
                            wire:click="setPreviewPage('agency')" 
                            @click="openSystem = false"
                            class="w-full flex items-center justify-between px-3 py-2 text-left transition {{ $preview_page === 'agency' ? 'bg-amber-500/10 text-amber-600 dark:text-amber-400 font-semibold' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-950 dark:hover:text-white' }}">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[16px] text-teal-500 shrink-0">groups</span>
                            <span>La Agencia y Equipo</span>
                        </div>
                        @if($preview_page === 'agency')
                            <svg class="w-3.5 h-3.5 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        @endif
                    </button>

                    <button type="button" 
                            wire:click="setPreviewPage('contact')" 
                            @click="openSystem = false"
                            class="w-full flex items-center justify-between px-3 py-2 text-left transition {{ $preview_page === 'contact' ? 'bg-amber-500/10 text-amber-600 dark:text-amber-400 font-semibold' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-950 dark:hover:text-white' }}">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span>Contacto y Sede</span>
                        </div>
                        @if($preview_page === 'contact')
                            <svg class="w-3.5 h-3.5 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        @endif
                    </button>
                </div>
            </div>

            <!-- Selector 2: Páginas a Medida (Dedicado) -->
            <div class="relative" x-data="{ openCustom: false }">
                <button type="button" 
                        @click="openCustom = !openCustom" 
                        class="flex items-center gap-2 pl-3 pr-2.5 py-1.5 {{ str_starts_with($preview_page, 'custom_') ? 'bg-amber-500/15 border-amber-500/50 text-amber-700 dark:text-amber-300 font-bold' : 'bg-slate-100 hover:bg-slate-200/80 dark:bg-slate-900 dark:hover:bg-slate-800 border-slate-200 hover:border-slate-300 dark:border-slate-700 text-slate-800 dark:text-slate-200 font-semibold' }} border rounded-md text-xs transition shadow-xs cursor-pointer focus:outline-none">
                    
                    <span class="material-symbols-outlined text-[16px] text-amber-500 shrink-0">auto_stories</span>
                    
                    @if(str_starts_with($preview_page, 'custom_'))
                        @php $activeCustomSlug = substr($preview_page, 7); @endphp
                        <span class="truncate max-w-[140px]">{{ $customPagesMeta[$activeCustomSlug]['title'] ?? ('Página: ' . $activeCustomSlug) }}</span>
                        <span class="w-2 h-2 rounded-full bg-amber-500 shrink-0 animate-pulse"></span>
                    @else
                        <span>Páginas a Medida</span>
                        <span class="px-1.5 py-0.2 rounded-full text-[10px] font-bold {{ count($customPagesMeta) > 0 ? 'bg-amber-500 text-slate-950' : 'bg-slate-200 dark:bg-slate-800 text-slate-500 dark:text-slate-400' }}">
                            {{ count($customPagesMeta) }}
                        </span>
                    @endif

                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0 transition-transform duration-200" :class="openCustom ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>

                <!-- Menú Desplegable Páginas a Medida -->
                <div x-show="openCustom" 
                     @click.outside="openCustom = false" 
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="transform opacity-0 scale-95"
                     x-transition:enter-end="transform opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="transform opacity-100 scale-100"
                     x-transition:leave-end="transform opacity-0 scale-95"
                     class="absolute left-0 mt-1.5 w-76 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 shadow-xl p-3 z-50 text-xs focus:outline-none max-h-[80vh] overflow-y-auto customizer-scroll space-y-3"
                     style="display: none;">
                    
                    <div class="pb-2 border-b border-slate-100 dark:border-slate-800">
                        <span class="text-[11px] font-bold text-slate-900 dark:text-white block leading-tight">Páginas a Medida</span>
                        <span class="text-[10px] text-slate-500 dark:text-slate-400 block mt-0.5">Landings, promociones y servicios VIP</span>
                    </div>

                    <button type="button"
                            wire:click="openCreatePageModal"
                            @click="openCustom = false"
                            class="w-full py-2 px-3 rounded-md bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs flex items-center justify-center gap-1.5 shadow-sm transition cursor-pointer">
                        <span class="material-symbols-outlined text-[16px]">add_circle</span>
                        <span>+ Crear Nueva Página</span>
                    </button>

                    @if(count($customPagesMeta) > 0)
                        <div class="space-y-1.5 pt-1">
                            <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400 block px-0.5">Tus Páginas Activas</span>
                            <div class="space-y-1 max-h-48 overflow-y-auto customizer-scroll pr-0.5">
                                @foreach($customPagesMeta as $cSlug => $cMeta)
                                    @php $cPageKey = 'custom_' . $cSlug; @endphp
                                    <div class="flex items-center justify-between p-2 rounded-lg border transition {{ $preview_page === $cPageKey ? 'bg-amber-500/10 border-amber-500/40 text-amber-700 dark:text-amber-300 font-semibold' : 'bg-slate-50 dark:bg-slate-950/60 border-slate-200 dark:border-slate-800 hover:border-slate-300 dark:hover:border-slate-700' }}">
                                        <button type="button"
                                                wire:click="setPreviewPage('{{ $cPageKey }}')"
                                                @click="openCustom = false"
                                                class="flex items-center gap-2 flex-1 text-left min-w-0 cursor-pointer">
                                            <span class="material-symbols-outlined text-[16px] text-amber-500 shrink-0">web</span>
                                            <div class="truncate">
                                                <span class="block truncate text-xs font-semibold text-slate-900 dark:text-white">{{ $cMeta['title'] ?? $cSlug }}</span>
                                                <span class="block text-[9px] font-mono text-slate-400 truncate">/p/{{ $cSlug }}</span>
                                            </div>
                                        </button>
                                        <div class="flex items-center gap-1 shrink-0">
                                            @if($preview_page === $cPageKey)
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1" title="Página actualmente activa"></span>
                                            @endif
                                            <button type="button"
                                                    wire:click="confirmDeleteCustomPage('{{ $cSlug }}')"
                                                    @click="openCustom = false"
                                                    class="p-1 text-slate-400 hover:text-rose-500 dark:hover:text-rose-400 transition cursor-pointer rounded hover:bg-rose-50 dark:hover:bg-rose-950/40"
                                                    title="Eliminar página personalizada">
                                                <span class="material-symbols-outlined text-[15px]">delete</span>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="p-3 text-center rounded-lg bg-slate-50 dark:bg-slate-950/40 border border-dashed border-slate-200 dark:border-slate-800 text-[11px] text-slate-500 dark:text-slate-400 space-y-1">
                            <span class="material-symbols-outlined text-2xl text-slate-300 dark:text-slate-600 block">auto_stories</span>
                            <p class="font-medium">Sin páginas a medida</p>
                            <p class="text-[10px] text-slate-400">Pulsa el botón de arriba para crear tu primera landing.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Centro: Historial (Undo/Redo), Dispositivos, Reset y Switch Modo Claro/Oscuro -->
        <div class="flex items-center space-x-2 sm:space-x-3">
            
            <!-- Botones de Historial: Deshacer / Rehacer -->
            <div class="flex items-center bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-md p-0.5 text-xs">
                <button type="button" wire:click="undo" 
                        {{ $historyIndex <= 0 ? 'disabled' : '' }}
                        class="p-1.5 rounded transition flex items-center justify-center {{ $historyIndex > 0 ? 'text-slate-700 dark:text-slate-300 hover:text-slate-950 dark:hover:text-white hover:bg-slate-200 dark:hover:bg-slate-800 cursor-pointer' : 'text-slate-400 dark:text-slate-600 cursor-not-allowed opacity-50' }}"
                        title="Deshacer (Ctrl + Z)">
                    <span class="material-symbols-outlined text-[16px]">undo</span>
                </button>
                <div class="h-3.5 w-px bg-slate-200 dark:bg-slate-800"></div>
                <button type="button" wire:click="redo" 
                        {{ $historyIndex >= count($history) - 1 ? 'disabled' : '' }}
                        class="p-1.5 rounded transition flex items-center justify-center {{ $historyIndex < count($history) - 1 ? 'text-slate-700 dark:text-slate-300 hover:text-slate-950 dark:hover:text-white hover:bg-slate-200 dark:hover:bg-slate-800 cursor-pointer' : 'text-slate-400 dark:text-slate-600 cursor-not-allowed opacity-50' }}"
                        title="Rehacer (Ctrl + Y)">
                    <span class="material-symbols-outlined text-[16px]">redo</span>
                </button>
            </div>

            <!-- Selector de Dispositivos (Solo Iconos) -->
            <div class="hidden md:flex items-center space-x-0.5 bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-md p-0.5 text-xs">
                <button type="button" wire:click="$set('viewport', 'desktop')" 
                        class="p-1.5 rounded transition flex items-center justify-center {{ $viewport === 'desktop' ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-950 dark:hover:text-white hover:bg-slate-200/50 dark:hover:bg-slate-800 cursor-pointer' }}" 
                        title="Vista Escritorio (100%)">
                    <span class="material-symbols-outlined text-[17px]">desktop_windows</span>
                </button>
                <button type="button" wire:click="$set('viewport', 'tablet')" 
                        class="p-1.5 rounded transition flex items-center justify-center {{ $viewport === 'tablet' ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-950 dark:hover:text-white hover:bg-slate-200/50 dark:hover:bg-slate-800 cursor-pointer' }}" 
                        title="Vista Tablet (768px)">
                    <span class="material-symbols-outlined text-[17px]">tablet</span>
                </button>
                <button type="button" wire:click="$set('viewport', 'mobile')" 
                        class="p-1.5 rounded transition flex items-center justify-center {{ $viewport === 'mobile' ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-950 dark:hover:text-white hover:bg-slate-200/50 dark:hover:bg-slate-800 cursor-pointer' }}" 
                        title="Vista Móvil (390px)">
                    <span class="material-symbols-outlined text-[17px]">smartphone</span>
                </button>
            </div>

            <!-- Conmutador Zen Mode (Pantalla Completa - Solo Icono) -->
            <button type="button" wire:click="toggleZenMode" 
                    class="p-1.5 rounded-md transition flex items-center justify-center text-xs cursor-pointer shadow-xs {{ $zen_mode ? 'bg-amber-500 text-slate-950 font-bold' : 'bg-slate-100 hover:bg-slate-200 dark:bg-slate-900 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300' }}"
                    title="Modo Presentación Zen (Ocultar panel lateral y ver portal completo)">
                <span class="material-symbols-outlined text-[17px]">{{ $zen_mode ? 'fullscreen_exit' : 'fullscreen' }}</span>
            </button>

            <!-- Conmutador Inteligente de Tema (Sol / Luna - Solo Icono) -->
            <button type="button" 
                    @click="toggleTheme()" 
                    class="p-1.5 rounded-md bg-slate-100 hover:bg-slate-200 dark:bg-slate-900 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 hover:text-slate-950 dark:hover:text-white transition flex items-center justify-center text-xs cursor-pointer shadow-xs"
                    :title="isDark ? 'Cambiar a Modo Claro (CRM Oficial)' : 'Cambiar a Modo Oscuro'">
                <!-- Icono Sol (se muestra en modo oscuro para volver al claro) -->
                <svg x-show="isDark" class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <!-- Icono Luna (se muestra en modo claro para activar noche) -->
                <svg x-show="!isDark" class="w-4 h-4 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                </svg>
            </button>
        </div>

        <!-- Derecha: Restablecer de Fábrica, Estado y Botón Publicar -->
        <div class="flex items-center space-x-2 sm:space-x-2.5 text-xs">
            <!-- Botón de Restablecimiento de Fábrica Destacado -->
            <button type="button" wire:click="openResetModal" 
                    class="px-2.5 py-1.5 rounded-md bg-white hover:bg-rose-50 dark:bg-slate-900 dark:hover:bg-rose-950/40 border border-slate-200 hover:border-rose-300 dark:border-slate-800 dark:hover:border-rose-800 text-slate-600 hover:text-rose-600 dark:text-slate-300 dark:hover:text-rose-300 font-medium transition flex items-center space-x-1.5 cursor-pointer shadow-xs"
                    title="Restablecer plantilla y secciones a valores de fábrica">
                <span class="material-symbols-outlined text-[16px] text-slate-400 group-hover:text-rose-500">restart_alt</span>
                <span class="hidden md:inline">Restablecer</span>
            </button>
            @if($is_published)
                <span class="hidden sm:inline-flex items-center space-x-1.5 px-2.5 py-1 rounded-full bg-emerald-50 dark:bg-emerald-950/80 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-400 font-medium text-[11px]">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 dark:bg-emerald-400"></span>
                    <span>Al día ({{ $published_at ?? 'en vivo' }})</span>
                </span>
            @else
                <span class="inline-flex items-center space-x-1.5 px-2.5 py-1 rounded-full bg-amber-50 dark:bg-amber-950/80 border border-amber-200 dark:border-amber-800 text-amber-700 dark:text-amber-400 font-medium text-[11px] animate-pulse">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 dark:bg-amber-400"></span>
                    <span>Borrador sin publicar</span>
                </span>
            @endif

            <button type="button" wire:click="openPublishModal" class="px-3.5 sm:px-4 py-1.5 rounded-md bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold uppercase tracking-wider text-xs transition shadow-md flex items-center space-x-1.5 cursor-pointer">
                <span class="material-symbols-outlined text-[16px]">cloud_upload</span>
                <span>Publicar Cambios</span>
            </button>
        </div>
    </header>

    <!-- ========================================================================= -->
    <!-- 2. CUERPO PRINCIPAL (PANEL INSPECTOR + CANVAS DE VISUALIZACIÓN)           -->
    <!-- ========================================================================= -->
    <div class="flex-grow flex overflow-hidden relative">
        
        <!-- PANEL LATERAL PRO (w-[430px]) con Transición Suave de Desplazamiento -->
        <div class="w-[430px] {{ $zen_mode ? '-ml-[430px]' : 'ml-0' }} bg-white dark:bg-slate-950 border-r border-slate-200 dark:border-slate-800 flex flex-col shrink-0 overflow-visible shadow-sm z-20 transition-all duration-300 ease-in-out relative">
            
            <!-- Barra de Pestañas Principales (4 Pestañas: Capas / Estructura / Diseño / Marca & SEO) -->
            <div class="grid grid-cols-4 border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/80 text-[11px] font-semibold shrink-0">
                <button type="button" wire:click="$set('active_tab', 'layers'); $set('selected_section_id', null);" 
                        class="py-2 px-1 text-center transition border-b-2 flex items-center justify-center gap-1 cursor-pointer {{ $active_tab === 'layers' || $active_tab === 'inspector' ? 'border-amber-500 text-amber-600 dark:text-amber-400 bg-white dark:bg-slate-900 font-bold' : 'border-transparent text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-slate-200 hover:bg-slate-100/50 dark:hover:bg-slate-800/50' }}">
                    <span class="material-symbols-outlined text-[15px]">layers</span>
                    <span>Capas</span>
                </button>
                <button type="button" wire:click="$set('active_tab', 'header_footer'); $set('selected_section_id', null);" 
                        class="py-2 px-1 text-center transition border-b-2 flex items-center justify-center gap-1 cursor-pointer {{ $active_tab === 'header_footer' ? 'border-amber-500 text-amber-600 dark:text-amber-400 bg-white dark:bg-slate-900 font-bold' : 'border-transparent text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-slate-200 hover:bg-slate-100/50 dark:hover:bg-slate-800/50' }}">
                    <span class="material-symbols-outlined text-[15px]">menu</span>
                    <span>Menú & Pie</span>
                </button>
                <button type="button" wire:click="$set('active_tab', 'design'); $set('selected_section_id', null);" 
                        class="py-2 px-1 text-center transition border-b-2 flex items-center justify-center gap-1 cursor-pointer {{ $active_tab === 'design' ? 'border-amber-500 text-amber-600 dark:text-amber-400 bg-white dark:bg-slate-900 font-bold' : 'border-transparent text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-slate-200 hover:bg-slate-100/50 dark:hover:bg-slate-800/50' }}">
                    <span class="material-symbols-outlined text-[15px]">palette</span>
                    <span>Diseño</span>
                </button>
                <button type="button" wire:click="$set('active_tab', 'brand'); $set('selected_section_id', null);" 
                        class="py-2 px-1 text-center transition border-b-2 flex items-center justify-center gap-1 cursor-pointer {{ $active_tab === 'brand' ? 'border-amber-500 text-amber-600 dark:text-amber-400 bg-white dark:bg-slate-900 font-bold' : 'border-transparent text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-slate-200 hover:bg-slate-100/50 dark:hover:bg-slate-800/50' }}">
                    <span class="material-symbols-outlined text-[15px]">verified</span>
                    <span>Marca/SEO</span>
                </button>
            </div>

            <!-- Lengüeta Rectangular / Cuadrada a media altura en el borde derecho -->
            <button type="button" 
                    wire:click="toggleZenMode"
                    class="absolute top-1/2 -translate-y-1/2 -right-4 z-30 w-4 h-14 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 hover:border-amber-500 dark:hover:border-amber-400 text-slate-500 hover:text-amber-500 rounded-r-md shadow-md flex items-center justify-center transition-colors cursor-pointer group"
                    title="{{ $zen_mode ? 'Mostrar panel lateral' : 'Ocultar panel lateral (Modo Zen)' }}">
                <span class="material-symbols-outlined text-[14px] group-hover:scale-110 transition-transform">{{ $zen_mode ? 'chevron_right' : 'chevron_left' }}</span>
            </button>

            <!-- CONTENEDOR SCROLLABLE DE AJUSTES -->
            <div class="flex-grow overflow-y-auto p-4 space-y-5 text-xs customizer-scroll">

                <!-- ------------------------------------------------------------- -->
                <!-- PESTAÑA 1: ÁRBOL DE CAPAS Y SECCIONES (LAYERS TREE)          -->
                <!-- ------------------------------------------------------------- -->
                @if($active_tab === 'layers')
                    <div class="space-y-4">

                        <!-- INSPECTOR ADAPTATIVO MULTI-PÁGINA (CUANDO NO ESTÁ EN PORTADA) -->
                        @if($preview_page === 'catalog')
                            <div class="p-3.5 bg-sky-50 dark:bg-sky-950/40 rounded-lg border border-sky-200 dark:border-sky-800 space-y-3">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-1.5 text-sky-800 dark:text-sky-300 font-bold text-xs">
                                        <span class="material-symbols-outlined text-[18px]">tune</span>
                                        <span>Ajustes de Página: Catálogo</span>
                                    </div>
                                    <button type="button" wire:click="setPreviewPage('home')" class="text-[10px] text-sky-600 dark:text-sky-400 hover:underline">
                                        Ir a Portada &rarr;
                                    </button>
                                </div>
                                <div class="grid grid-cols-2 gap-2 text-xs">
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-600 dark:text-slate-400 mb-1">Inmuebles por página</label>
                                        <select wire:model.live="catalog_per_page" class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-xs text-slate-800 dark:text-slate-200">
                                            <option value="9">9 por página</option>
                                            <option value="12">12 por página</option>
                                            <option value="18">18 por página</option>
                                            <option value="24">24 por página</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-600 dark:text-slate-400 mb-1">Orden inicial</label>
                                        <select wire:model.live="catalog_default_sort" class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-xs text-slate-800 dark:text-slate-200">
                                            <option value="latest">Más recientes</option>
                                            <option value="price_asc">Precio: Menor a Mayor</option>
                                            <option value="price_desc">Precio: Mayor a Menor</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        @elseif($preview_page === 'property')
                            <div class="p-3.5 bg-emerald-50 dark:bg-emerald-950/40 rounded-lg border border-emerald-200 dark:border-emerald-800 space-y-3">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-1.5 text-emerald-800 dark:text-emerald-300 font-bold text-xs">
                                        <span class="material-symbols-outlined text-[18px]">home_work</span>
                                        <span>Ajustes de Ficha: Inmueble</span>
                                    </div>
                                    <button type="button" wire:click="setPreviewPage('home')" class="text-[10px] text-emerald-600 dark:text-emerald-400 hover:underline">
                                        Ir a Portada &rarr;
                                    </button>
                                </div>
                                <div class="space-y-1.5">
                                    <label class="flex items-center justify-between p-2 rounded bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 cursor-pointer">
                                        <span class="text-xs text-slate-700 dark:text-slate-300">Calculadora de Hipoteca</span>
                                        <input type="checkbox" wire:model.live="property_show_calculator" class="rounded text-amber-500">
                                    </label>
                                    <label class="flex items-center justify-between p-2 rounded bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 cursor-pointer">
                                        <span class="text-xs text-slate-700 dark:text-slate-300">Descarga de Dossier PDF</span>
                                        <input type="checkbox" wire:model.live="property_show_pdf_dossier" class="rounded text-amber-500">
                                    </label>
                                    <label class="flex items-center justify-between p-2 rounded bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 cursor-pointer">
                                        <span class="text-xs text-slate-700 dark:text-slate-300">Tarjeta de Agente Asignado</span>
                                        <input type="checkbox" wire:model.live="property_show_agent" class="rounded text-amber-500">
                                    </label>
                                </div>
                            </div>
                        @elseif(str_starts_with($preview_page, 'custom_'))
                            @php $activeCustomSlug = substr($preview_page, 7); @endphp
                            @if(isset($customPagesMeta[$activeCustomSlug]))
                                <div class="p-3.5 bg-amber-50/70 dark:bg-amber-950/30 rounded-lg border border-amber-200 dark:border-amber-800/60 space-y-3">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-1.5 text-amber-800 dark:text-amber-300 font-bold text-xs">
                                            <span class="material-symbols-outlined text-[18px]">article</span>
                                            <span>Ajustes de Página: /p/{{ $activeCustomSlug }}</span>
                                        </div>
                                        <button type="button" wire:click="setPreviewPage('home')" class="text-[10px] text-amber-600 dark:text-amber-400 hover:underline cursor-pointer">
                                            Ir a Portada &rarr;
                                        </button>
                                    </div>
                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[10px] font-bold uppercase text-slate-600 dark:text-slate-400 mb-1">Título Principal (H1)</label>
                                            <input type="text" wire:model.live.debounce.400ms="customPagesMeta.{{ $activeCustomSlug }}.title" class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded p-1.5 text-xs text-slate-900 dark:text-white">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold uppercase text-slate-600 dark:text-slate-400 mb-1">Supratítulo / Badge</label>
                                            <input type="text" wire:model.live.debounce.400ms="customPagesMeta.{{ $activeCustomSlug }}.badge" class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded p-1.5 text-xs text-slate-900 dark:text-white">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold uppercase text-slate-600 dark:text-slate-400 mb-1">Subtítulo Descriptivo</label>
                                        <textarea rows="2" wire:model.live.debounce.400ms="customPagesMeta.{{ $activeCustomSlug }}.subtitle" class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded p-1.5 text-xs text-slate-900 dark:text-white"></textarea>
                                    </div>
                                    <label class="flex items-center justify-between p-2 rounded bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 cursor-pointer">
                                        <span class="text-xs text-slate-700 dark:text-slate-300">Mostrar Cabecera Hero de Página</span>
                                        <input type="checkbox" wire:model.live="customPagesMeta.{{ $activeCustomSlug }}.show_hero" class="rounded text-amber-500">
                                    </label>
                                </div>
                            @endif
                        @endif
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                                    <span>{{ match($preview_page) {
                                        'catalog' => 'Módulos del Catálogo',
                                        'property' => 'Módulos de la Ficha',
                                        'valuation' => 'Módulos de Valoración',
                                        'neighborhoods' => 'Módulos de Zonas Prime',
                                        'services' => 'Módulos de Servicios',
                                        'agency' => 'Módulos de La Agencia',
                                        'contact' => 'Módulos de Contacto',
                                        default => str_starts_with($preview_page, 'custom_')
                                            ? 'Módulos: ' . ($customPagesMeta[substr($preview_page, 7)]['title'] ?? 'Página a Medida')
                                            : 'Estructura de Portada'
                                    } }}</span>
                                    <span class="text-[10px] px-1.5 py-0.2 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 rounded font-semibold border border-slate-200 dark:border-slate-700">{{ count($this->currentPageSections) }} bloques</span>
                                </h3>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400">
                                    Reordena, activa, duplica o añade módulos libremente en esta página.
                                </p>
                            </div>
                            <!-- Botón Añadir Sección (Disponible en todas las páginas) -->
                            <button type="button" wire:click="$set('showAddSectionModal', true)" 
                                    class="px-2.5 py-1.5 rounded bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs flex items-center gap-1 shadow-xs transition cursor-pointer">
                                <span class="material-symbols-outlined text-[16px]">add</span>
                                <span>Añadir</span>
                            </button>
                        </div>

                        <!-- Lista de Capas con Controles Rápidos -->
                        <div class="space-y-2">
                            @foreach($this->currentPageSections as $idx => $sec)
                                <div class="group rounded-lg border transition-all duration-200 p-2.5 flex items-center justify-between gap-2 {{ ($sec['enabled'] ?? true) ? 'bg-white dark:bg-slate-900/90 border-slate-200 dark:border-slate-800 hover:border-slate-300 dark:hover:border-slate-700 shadow-xs' : 'bg-slate-50 dark:bg-slate-950 border-slate-200/60 dark:border-slate-900 opacity-60' }}">
                                    
                                    <!-- Identificador y Click para Inspeccionar -->
                                    <div class="flex items-start space-x-2.5 flex-1 cursor-pointer min-w-0" wire:click="selectSection('{{ $sec['id'] }}')" title="Haz clic para inspeccionar este bloque">
                                        <span class="w-5 h-5 rounded bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5 border border-slate-200/60 dark:border-slate-700">
                                            {{ $idx + 1 }}
                                        </span>
                                        <span class="material-symbols-outlined text-[18px] {{ ($sec['enabled'] ?? true) ? 'text-amber-500' : 'text-slate-400 dark:text-slate-600' }} shrink-0 mt-0.5">
                                            {{ $sec['icon'] ?? $availableBlockLibrary[$sec['id']]['icon'] ?? 'widgets' }}
                                        </span>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center gap-1.5 flex-wrap">
                                                <span class="text-xs font-bold {{ ($sec['enabled'] ?? true) ? 'text-slate-900 dark:text-white' : 'text-slate-400 dark:text-slate-500 line-through' }}">
                                                    {{ $sec['name'] }}
                                                </span>
                                                @if($sec['enabled'] ?? true)
                                                    <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-emerald-50 dark:bg-emerald-950/90 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-400">Activo</span>
                                                @else
                                                    <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400">Oculto</span>
                                                @endif
                                            </div>
                                            <span class="text-[10px] text-slate-500 dark:text-slate-400 block mt-0.5 leading-snug truncate">
                                                {{ $sec['desc'] ?? $availableBlockLibrary[$sec['id']]['desc'] ?? 'Módulo editable del portal' }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Acciones Rápidas Unificadas para TODAS las páginas -->
                                    <div class="flex items-center space-x-1 shrink-0">
                                        <!-- Visibilidad (Ojo) -->
                                        <button type="button" wire:click="toggleSection({{ $idx }})" 
                                                onclick="const iframe = document.getElementById('preview-iframe'); if (iframe && iframe.contentWindow) { iframe.contentWindow.postMessage({ type: 'crm-customizer:toggle-visibility', sectionId: '{{ $sec['id'] }}', enabled: {{ ($sec['enabled'] ?? true) ? 'false' : 'true' }} }, '*'); }"
                                                class="p-1 rounded hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer {{ ($sec['enabled'] ?? true) ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-400 dark:text-slate-600' }}"
                                                title="{{ ($sec['enabled'] ?? true) ? 'Ocultar bloque' : 'Mostrar bloque' }}">
                                            <span class="material-symbols-outlined text-[16px]">{{ ($sec['enabled'] ?? true) ? 'visibility' : 'visibility_off' }}</span>
                                        </button>

                                        <!-- Mover Arriba -->
                                        <button type="button" wire:click="moveSectionUp({{ $idx }})" 
                                                {{ $idx === 0 ? 'disabled' : '' }}
                                                class="p-1 rounded transition {{ $idx > 0 ? 'text-slate-500 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-400 dark:hover:text-white dark:hover:bg-slate-800 cursor-pointer' : 'text-slate-300 dark:text-slate-700 cursor-not-allowed' }}" title="Subir">
                                            <span class="material-symbols-outlined text-[16px]">arrow_upward</span>
                                        </button>

                                        <!-- Mover Abajo -->
                                        <button type="button" wire:click="moveSectionDown({{ $idx }})" 
                                                {{ $idx === count($sections) - 1 ? 'disabled' : '' }}
                                                class="p-1 rounded transition {{ $idx < count($sections) - 1 ? 'text-slate-500 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-400 dark:hover:text-white dark:hover:bg-slate-800 cursor-pointer' : 'text-slate-300 dark:text-slate-700 cursor-not-allowed' }}" title="Bajar">
                                            <span class="material-symbols-outlined text-[16px]">arrow_downward</span>
                                        </button>

                                        <!-- Menú de Acciones Rápidas (Duplicar / Eliminar) -->
                                        <button type="button" wire:click="duplicateSection({{ $idx }})" 
                                                class="p-1 rounded hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-400 hover:text-slate-700 dark:text-slate-500 dark:hover:text-slate-300 transition cursor-pointer" title="Duplicar bloque">
                                            <span class="material-symbols-outlined text-[16px]">content_copy</span>
                                        </button>

                                        <button type="button" wire:click="removeSection({{ $idx }})"
                                                onclick="const iframe = document.getElementById('preview-iframe'); if (iframe && iframe.contentWindow) { iframe.contentWindow.postMessage({ type: 'crm-customizer:remove-section', sectionId: '{{ $sec['id'] }}' }, '*'); }" 
                                                class="p-1 rounded hover:bg-rose-50 dark:hover:bg-rose-950/50 text-slate-400 hover:text-rose-600 dark:text-slate-600 dark:hover:text-rose-400 transition cursor-pointer" title="Eliminar bloque">
                                            <span class="material-symbols-outlined text-[16px]">delete</span>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Botón Grande de Añadir Sección (Disponible en todas las páginas) -->
                        <button type="button" wire:click="$set('showAddSectionModal', true)" 
                                class="w-full py-3 px-4 border-2 border-dashed border-slate-300 dark:border-slate-800 hover:border-amber-500/70 dark:hover:border-amber-500/70 rounded-lg text-slate-500 dark:text-slate-400 hover:text-amber-600 dark:hover:text-amber-400 flex items-center justify-center gap-2 transition bg-slate-50 dark:bg-slate-900/30 cursor-pointer">
                            <span class="material-symbols-outlined text-[18px]">add_circle</span>
                            <span class="font-semibold text-xs">+ Añadir Bloque desde Catálogo</span>
                        </button>
                    </div>

                <!-- ------------------------------------------------------------- -->
                <!-- VISTA INSPECTOR DE BLOQUE CONTEXTUAL (POINT & CLICK)         -->
                <!-- ------------------------------------------------------------- -->
                @elseif($active_tab === 'inspector')
                    <div class="space-y-4" x-data="{ currentTab: @entangle('inspector_tab') }">
                        <!-- Cabecera del Inspector -->
                        <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-3">
                            <button type="button" wire:click="closeSectionInspector" 
                                     class="text-xs text-amber-600 dark:text-amber-400 hover:text-amber-500 flex items-center gap-1 font-semibold cursor-pointer">
                                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                                <span>Volver al árbol de capas</span>
                            </button>
                            <span class="px-2 py-0.5 bg-amber-500/10 border border-amber-500/30 text-amber-600 dark:text-amber-400 text-[10px] rounded font-mono uppercase font-bold">
                                Inspector Activo
                            </span>
                        </div>

                        @if($this->selectedSection)
                            <!-- Tarjeta Informativa del Bloque -->
                            <div class="p-3.5 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-3">
                                <div class="flex items-center space-x-2.5">
                                    <div class="w-8 h-8 rounded bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[20px]">{{ $availableBlockLibrary[$this->selectedSection['id']]['icon'] ?? 'widgets' }}</span>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-bold text-slate-900 dark:text-white leading-tight">{{ $this->selectedSection['name'] }}</h4>
                                        <span class="text-[10px] text-slate-500 dark:text-slate-400">{{ $availableBlockLibrary[$this->selectedSection['id']]['category'] ?? 'Bloque' }} · ID: {{ $this->selectedSection['id'] }}</span>
                                    </div>
                                </div>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-relaxed">
                                    {{ $availableBlockLibrary[$this->selectedSection['id']]['desc'] ?? 'Ajustes visuales y de contenido en tiempo real.' }}
                                </p>
                            </div>

                            <!-- Botón de Salto Visual Rápido -->
                            <button type="button" wire:click="$dispatch('scroll-iframe-to-section', { sectionId: '{{ $this->selectedSection['id'] }}' })" 
                                    class="w-full py-2 px-3 bg-slate-100 hover:bg-slate-200 dark:bg-slate-900 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded text-xs text-slate-700 dark:text-slate-200 flex items-center justify-center gap-1.5 transition cursor-pointer shadow-xs">
                                <span class="material-symbols-outlined text-[16px] text-amber-500">center_focus_strong</span>
                                <span>Centrar Sección en la Vista Previa</span>
                            </button>

                            <!-- ============================================================= -->
                            <!-- BARRA DE PESTAÑAS UNIVERSAL ELEMENTOR (3 TABS)                -->
                            <!-- [ 📝 Contenido | 🎨 Estilo | ⚙️ Disposición ]                  -->
                            <!-- ============================================================= -->
                            <div class="grid grid-cols-3 gap-1 bg-slate-100 dark:bg-slate-900 p-1 rounded-lg border border-slate-200 dark:border-slate-800 text-xs font-semibold">
                                <button type="button" 
                                        @click="currentTab = 'content'"
                                        :class="currentTab === 'content' ? 'bg-white dark:bg-slate-800 text-amber-600 dark:text-amber-400 shadow-xs font-bold' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                                        class="py-1.5 px-2 rounded-md flex items-center justify-center gap-1 transition cursor-pointer">
                                    <span class="material-symbols-outlined text-[15px]">edit_note</span>
                                    <span>Contenido</span>
                                </button>

                                <button type="button" 
                                        @click="currentTab = 'style'"
                                        :class="currentTab === 'style' ? 'bg-white dark:bg-slate-800 text-amber-600 dark:text-amber-400 shadow-xs font-bold' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                                        class="py-1.5 px-2 rounded-md flex items-center justify-center gap-1 transition cursor-pointer">
                                    <span class="material-symbols-outlined text-[15px]">palette</span>
                                    <span>Estilo</span>
                                </button>

                                <button type="button" 
                                        @click="currentTab = 'layout'"
                                        :class="currentTab === 'layout' ? 'bg-white dark:bg-slate-800 text-amber-600 dark:text-amber-400 shadow-xs font-bold' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                                        class="py-1.5 px-2 rounded-md flex items-center justify-center gap-1 transition cursor-pointer">
                                    <span class="material-symbols-outlined text-[15px]">tune</span>
                                    <span>Disposición</span>
                                </button>
                            </div>

                            @php
                                $secIdx = collect($sections)->search(fn($s) => $s['id'] === $this->selectedSection['id']);
                                $secBaseId = preg_replace('/(_copy_\d+|_copy|_copy_[a-zA-Z0-9]+|_[a-zA-Z0-9]{13}|_[0-9]+)$/', '', $this->selectedSection['id']);
                            @endphp

                            @if($secIdx !== false)
                                <div class="pt-1 space-y-4">

                                    <!-- ========================================================= -->
                                    <!-- TAB 1: CONTENIDO (Textos, imágenes, enlaces)              -->
                                    <!-- ========================================================= -->
                                    <div x-show="currentTab === 'content'" class="space-y-4">
                                        <!-- Copywriting Principal -->
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-3">
                                            <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                                <span class="material-symbols-outlined text-amber-500 text-[16px]">edit_note</span>
                                                <span>Textos y Mensajes</span>
                                            </div>

                                            <div>
                                                <div class="flex items-center justify-between mb-1.5">
                                                    <div>
                                                        <label class="block text-[11px] font-bold text-slate-800 dark:text-slate-100">Insignia sobre el Título (Pretítulo)</label>
                                                        <span class="text-[10px] text-slate-400 dark:text-slate-500">Píldora dorada destacada sobre el título</span>
                                                    </div>
                                                    <label class="inline-flex items-center gap-1.5 cursor-pointer bg-slate-100 dark:bg-slate-800 px-2.5 py-1 rounded-md border border-slate-200 dark:border-slate-700 hover:border-amber-400 transition">
                                                        <input type="checkbox" 
                                                               wire:model="sections.{{ $secIdx }}.settings.show_badge"
                                                               wire:change="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'show_badge', $event.target.checked)"
                                                               onchange="postUpdateContent('{{ $this->selectedSection['id'] }}', 'show_badge', this.checked)"
                                                                       {{ filter_var($sections[$secIdx]['settings']['show_badge'] ?? true, FILTER_VALIDATE_BOOLEAN) ? 'checked' : '' }} class="rounded text-amber-500 focus:ring-0 text-xs cursor-pointer">
                                                        <span class="text-[10px] text-slate-700 dark:text-slate-200 font-semibold">Mostrar</span>
                                                    </label>
                                                </div>
                                                <input type="text" 
                                                       wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.badge"
                                                       oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'badge', this.value)"
                                                       class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-200 focus:outline-none focus:border-amber-500 shadow-xs">
                                            </div>

                                            <div>
                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Título de Sección</label>
                                                <textarea rows="2" 
                                                          wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.title"
                                                          oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'title', this.value)"
                                                          class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-200 focus:outline-none focus:border-amber-500 shadow-xs"></textarea>
                                            </div>

                                            <div>
                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Subtítulo / Bajada</label>
                                                <textarea rows="3" 
                                                          wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.subtitle"
                                                          oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'subtitle', this.value)"
                                                          class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-200 focus:outline-none focus:border-amber-500 shadow-xs"></textarea>
                                            </div>

                                            @if(isset($sections[$secIdx]['settings']['button_text']))
                                            <div>
                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Texto del Botón CTA</label>
                                                <input type="text" 
                                                       wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.button_text"
                                                       oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'button_text', this.value)"
                                                       class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-200 focus:outline-none focus:border-amber-500 shadow-xs">
                                            </div>
                                            @endif
                                        </div>

                                        <!-- Fotografía / Medios (Si aplica al bloque) -->
                                        @php
                                            $hasBgPhoto = in_array($secBaseId, ['hero_search', 'off_market_banner', 'ai_valuation', 'agency_team'])
                                                || isset($sections[$secIdx]['settings']['bg_image'])
                                                || isset($sections[$secIdx]['settings']['team_image']);
                                        @endphp
                                        @if($hasBgPhoto)
                                        @php
                                            $imgKey = ($secBaseId === 'agency_team' || isset($sections[$secIdx]['settings']['team_image'])) ? 'team_image' : 'bg_image';
                                            $currentVal = $sections[$secIdx]['settings'][$imgKey] ?? 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=2000&q=85';
                                        @endphp
                                        <div x-data="{ showAdvancedUrl: false }" class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-3">
                                            <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                                <span class="material-symbols-outlined text-amber-500 text-[16px]">wallpaper</span>
                                                <span>Imagen de Fondo / Fotografía</span>
                                            </div>

                                            <!-- Componente Amigable de Subida desde PC -->
                                            <div class="image-uploader-box space-y-2">
                                                <div class="flex items-center justify-between">
                                                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Fotografía Principal</label>
                                                    <span class="upload-status text-[11px] font-medium text-amber-600 dark:text-amber-400"></span>
                                                </div>
                                                <div class="flex items-center gap-3">
                                                    <div class="w-20 h-14 rounded-lg overflow-hidden border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800 flex-shrink-0 shadow-xs">
                                                        <img src="{{ $currentVal ?: 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=300&q=80' }}"
                                                             class="upload-preview-img w-full h-full object-cover">
                                                    </div>
                                                    <div class="flex-1 space-y-1">
                                                        <label class="cursor-pointer inline-flex items-center justify-center gap-1.5 w-full py-1.5 px-3 bg-amber-500 hover:bg-amber-600 text-white rounded text-xs font-semibold shadow-xs transition">
                                                            <span class="material-symbols-outlined text-[16px]">upload_file</span>
                                                            <span>Subir foto desde mi PC</span>
                                                            <input type="file" accept="image/*" class="hidden"
                                                                   onchange="uploadCustomizerImage(this, '{{ $this->selectedSection['id'] }}', '{{ $imgKey }}', null)">
                                                        </label>
                                                        <p class="text-[9px] text-slate-400">Formatos JPG, PNG, WEBP (hasta 10MB)</p>
                                                    </div>
                                                </div>

                                                <div class="pt-1">
                                                    <button type="button" @click="showAdvancedUrl = !showAdvancedUrl" class="text-[10px] text-slate-500 hover:text-amber-500 flex items-center gap-1">
                                                        <span class="material-symbols-outlined text-[12px]">link</span>
                                                        <span x-text="showAdvancedUrl ? 'Ocultar URL / Presets' : 'O usar URL / Presets de Alta Gama'"></span>
                                                    </button>
                                                    <div x-show="showAdvancedUrl" class="mt-2 space-y-2">
                                                        <input type="text"
                                                               wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.{{ $imgKey }}"
                                                               oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', '{{ $imgKey }}', this.value)"
                                                               placeholder="https://images.unsplash.com/..."
                                                               class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-200 font-mono focus:outline-none focus:border-amber-500 shadow-xs">

                                                        <div>
                                                            <span class="block text-[10px] text-slate-500 mb-1.5 font-semibold">Presets de Alta Gama (1 Clic)</span>
                                                            <div class="grid grid-cols-4 gap-1.5">
                                                                <button type="button"
                                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', '{{ $imgKey }}', 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=2000&q=85')"
                                                                        onclick="postUpdateContent('{{ $this->selectedSection['id'] }}', '{{ $imgKey }}', 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=2000&q=85')"
                                                                        class="aspect-video rounded overflow-hidden border border-slate-200 dark:border-slate-700 hover:ring-2 hover:ring-amber-500 transition cursor-pointer" title="Villa Contemporánea">
                                                                    <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=150&q=60" class="w-full h-full object-cover">
                                                                </button>
                                                                <button type="button"
                                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', '{{ $imgKey }}', 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=2000&q=85')"
                                                                        onclick="postUpdateContent('{{ $this->selectedSection['id'] }}', '{{ $imgKey }}', 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=2000&q=85')"
                                                                        class="aspect-video rounded overflow-hidden border border-slate-200 dark:border-slate-700 hover:ring-2 hover:ring-amber-500 transition cursor-pointer" title="Ático con Terraza">
                                                                    <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=150&q=60" class="w-full h-full object-cover">
                                                                </button>
                                                                <button type="button"
                                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', '{{ $imgKey }}', 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=2000&q=85')"
                                                                        onclick="postUpdateContent('{{ $this->selectedSection['id'] }}', '{{ $imgKey }}', 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=2000&q=85')"
                                                                        class="aspect-video rounded overflow-hidden border border-slate-200 dark:border-slate-700 hover:ring-2 hover:ring-amber-500 transition cursor-pointer" title="Palacete Regio">
                                                                    <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=150&q=60" class="w-full h-full object-cover">
                                                                </button>
                                                                <button type="button"
                                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', '{{ $imgKey }}', 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=2000&q=85')"
                                                                        onclick="postUpdateContent('{{ $this->selectedSection['id'] }}', '{{ $imgKey }}', 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=2000&q=85')"
                                                                        class="aspect-video rounded overflow-hidden border border-slate-200 dark:border-slate-700 hover:ring-2 hover:ring-amber-500 transition cursor-pointer" title="Interior Señorial">
                                                                    <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=150&q=60" class="w-full h-full object-cover">
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endif

                                        <!-- 1. SERVICIOS DE VALOR AÑADIDO (REPETIDOR DINÁMICO) -->
                                        @if(str_starts_with($this->selectedSection['id'], 'added_value_services'))
                                        @php
                                            $srvItems = $sections[$secIdx]['settings']['items'] ?? [];
                                            if (!is_array($srvItems) || empty($srvItems)) {
                                                $srvItems = $this->getDefaultItemsForType('services', $sections[$secIdx]['settings'] ?? []);
                                            }
                                        @endphp
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-3">
                                            <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-2">
                                                <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white">
                                                    <span class="material-symbols-outlined text-amber-500 text-[18px]">view_carousel</span>
                                                    <span>Tarjetas de Servicios ({{ count($srvItems) }})</span>
                                                </div>
                                                <button type="button" wire:click="addRepeaterItem('{{ $this->selectedSection['id'] }}', 'services')"
                                                        class="inline-flex items-center gap-1 px-2.5 py-1 bg-amber-500 hover:bg-amber-600 text-white rounded text-[11px] font-bold shadow-xs transition">
                                                    <span class="material-symbols-outlined text-[14px]">add</span>
                                                    <span>Añadir Servicio</span>
                                                </button>
                                            </div>

                                            <div class="space-y-2">
                                                @foreach($srvItems as $idx => $item)
                                                <div x-data="{ open: false }" class="bg-white dark:bg-slate-950 rounded border border-slate-200 dark:border-slate-800 overflow-hidden shadow-2xs">
                                                    <div class="flex items-center justify-between px-3 py-2 bg-slate-100/70 dark:bg-slate-900/70 cursor-pointer select-none" @click="open = !open">
                                                        <div class="flex items-center gap-2 text-xs font-semibold text-slate-700 dark:text-slate-300">
                                                            <span class="material-symbols-outlined text-slate-400 text-[16px]" :class="open ? 'rotate-90 text-amber-500' : ''">chevron_right</span>
                                                            <span class="text-amber-600 dark:text-amber-400 font-bold">#{{ $idx + 1 }}</span>
                                                            <span class="truncate max-w-[150px]">{{ $item['title'] ?? 'Servicio sin título' }}</span>
                                                        </div>
                                                        <div class="flex items-center gap-1" @click.stop>
                                                            <button type="button" wire:click="removeRepeaterItem('{{ $this->selectedSection['id'] }}', {{ $idx }})"
                                                                    wire:confirm="¿Seguro que deseas eliminar este servicio?"
                                                                    class="p-1 text-slate-400 hover:text-red-500 transition rounded" title="Eliminar servicio">
                                                                <span class="material-symbols-outlined text-[16px]">delete</span>
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div x-show="open" class="p-3 space-y-2.5 border-t border-slate-200 dark:border-slate-800">
                                                        <div>
                                                            <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Título del Servicio</label>
                                                            <input type="text"
                                                                   wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.items.{{ $idx }}.title"
                                                                   class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs font-semibold">
                                                        </div>
                                                        <div>
                                                            <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Descripción</label>
                                                            <textarea rows="2"
                                                                      wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.items.{{ $idx }}.desc"
                                                                      class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs"></textarea>
                                                        </div>
                                                        <div>
                                                            <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Icono Material Symbols</label>
                                                            <input type="text"
                                                                   wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.items.{{ $idx }}.icon"
                                                                   placeholder="description, payments, account_balance..."
                                                                   class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-xs font-mono">
                                                        </div>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @endif

                                        <!-- 2. TESTIMONIOS Y RESEÑAS (REPETIDOR DINÁMICO) -->
                                        @if(str_starts_with($this->selectedSection['id'], 'testimonials_reviews'))
                                        @php
                                            $hasExplicitItems = isset($sections[$secIdx]['settings']['items']) && is_array($sections[$secIdx]['settings']['items']);
                                            $testiItems = $hasExplicitItems ? $sections[$secIdx]['settings']['items'] : $this->getDefaultItemsForType('testimonials', $sections[$secIdx]['settings'] ?? []);
                                        @endphp

                                        <!-- Insignia de Calificación Global / Trustpilot / Google Reviews -->
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-3">
                                            <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                                <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white">
                                                    <span class="material-symbols-outlined text-amber-500 text-[16px]">verified</span>
                                                    <span>Distintivo de Valoraciones (Trust Badge)</span>
                                                </div>
                                                <label class="inline-flex items-center gap-1.5 cursor-pointer bg-slate-100 dark:bg-slate-800 px-2 py-0.5 rounded border border-slate-200 dark:border-slate-700 hover:border-amber-400 transition">
                                                    <input type="checkbox" 
                                                           wire:change="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'show_trust_badge', $event.target.checked)"
                                                           onchange="postUpdateContent('{{ $this->selectedSection['id'] }}', 'show_trust_badge', this.checked)"
                                                           {{ filter_var($sections[$secIdx]['settings']['show_trust_badge'] ?? true, FILTER_VALIDATE_BOOLEAN) ? 'checked' : '' }} class="rounded text-amber-500 focus:ring-0 text-xs cursor-pointer">
                                                    <span class="text-[10px] text-slate-700 dark:text-slate-200 font-semibold">Mostrar</span>
                                                </label>
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Texto del Distintivo</label>
                                                <input type="text" placeholder="Valoración 4.9/5 en Google Reviews & Testigos Notariales"
                                                       wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.trust_badge_text"
                                                       oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'trust_badge_text', this.value)"
                                                       wire:change="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'trust_badge_text', $event.target.value)"
                                                       class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-200 focus:outline-none focus:border-amber-500 shadow-xs">
                                            </div>
                                        </div>

                                        <!-- Lista de Reseñas / Tarjetas -->
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-3">
                                            <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-2">
                                                <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white">
                                                    <span class="material-symbols-outlined text-amber-500 text-[18px]">reviews</span>
                                                    <span>Reseñas de Clientes ({{ count($testiItems) }})</span>
                                                </div>
                                                <button type="button" wire:click="addRepeaterItem('{{ $this->selectedSection['id'] }}', 'testimonials')"
                                                         class="inline-flex items-center gap-1 px-2.5 py-1 bg-amber-500 hover:bg-amber-600 text-slate-950 rounded text-[11px] font-bold shadow-xs transition cursor-pointer">
                                                    <span class="material-symbols-outlined text-[14px]">add</span>
                                                    <span>Añadir Reseña</span>
                                                </button>
                                            </div>

                                            @if(empty($testiItems))
                                                <div class="p-4 text-center border border-dashed border-slate-300 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-950">
                                                    <p class="text-xs text-slate-500">No hay reseñas en este bloque.</p>
                                                    <p class="text-[10px] text-slate-400 mt-0.5">Pulsa "+ Añadir Reseña" para agregar la primera.</p>
                                                </div>
                                            @endif

                                            <div x-data="{ openItems: { 0: true } }" class="space-y-2">
                                                @foreach($testiItems as $idx => $item)
                                                <div wire:key="testi-card-{{ $this->selectedSection['id'] }}-{{ $idx }}" class="bg-white dark:bg-slate-950 rounded border border-slate-200 dark:border-slate-800 overflow-hidden shadow-2xs">
                                                    <div class="flex items-center justify-between px-3 py-2 bg-slate-100/70 dark:bg-slate-900/70 cursor-pointer select-none" @click="openItems[{{ $idx }}] = !openItems[{{ $idx }}]">
                                                        <div class="flex items-center gap-2 text-xs font-semibold text-slate-700 dark:text-slate-300">
                                                            <span class="material-symbols-outlined text-slate-400 text-[16px]" :class="openItems[{{ $idx }}] ? 'rotate-90 text-amber-500' : ''">chevron_right</span>
                                                            <span class="text-amber-600 dark:text-amber-400 font-bold">#{{ $idx + 1 }}</span>
                                                            <span id="testi-title-{{ $idx }}" class="truncate max-w-[150px]">{{ $item['author'] ?? 'Cliente sin nombre' }}</span>
                                                        </div>
                                                        <div class="flex items-center gap-1" x-data="{ confirmingDelete: false }" @click.stop>
                                                            <template x-if="!confirmingDelete">
                                                                <button type="button" @click="confirmingDelete = true"
                                                                        class="p-1 text-slate-400 hover:text-red-500 transition rounded cursor-pointer" title="Eliminar reseña">
                                                                    <span class="material-symbols-outlined text-[16px]">delete</span>
                                                                </button>
                                                            </template>
                                                            <template x-if="confirmingDelete">
                                                                <div class="flex items-center gap-1 bg-red-50 dark:bg-red-950/60 p-0.5 px-1.5 rounded border border-red-200 dark:border-red-800">
                                                                    <span class="text-[10px] font-bold text-red-600 dark:text-red-400">¿Borrar?</span>
                                                                    <button type="button" 
                                                                            wire:click="removeRepeaterItem('{{ $this->selectedSection['id'] }}', {{ $idx }})"
                                                                            @click="confirmingDelete = false"
                                                                            class="px-1.5 py-0.5 bg-red-600 text-white text-[10px] font-bold rounded hover:bg-red-700 cursor-pointer">Sí</button>
                                                                    <button type="button" @click="confirmingDelete = false"
                                                                            class="px-1 py-0.5 text-slate-400 hover:text-slate-600 text-[10px] cursor-pointer">No</button>
                                                                </div>
                                                            </template>
                                                        </div>
                                                    </div>
                                                    <div x-show="openItems[{{ $idx }}]" class="p-3 space-y-2.5 border-t border-slate-200 dark:border-slate-800">
                                                        <div>
                                                            <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Cita u Opinión del Cliente</label>
                                                            <textarea rows="3"
                                                                      wire:model.blur="sections.{{ $secIdx }}.settings.items.{{ $idx }}.quote"
                                                                      oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'testi_{{ $idx + 1 }}_quote', this.value)"
                                                                      placeholder="Opinión del cliente..."
                                                                      class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-200 focus:outline-none focus:border-amber-500"></textarea>
                                                        </div>
                                                        <div class="grid grid-cols-2 gap-2">
                                                            <div>
                                                                <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Nombre / Familia</label>
                                                                <input type="text"
                                                                       wire:model.blur="sections.{{ $secIdx }}.settings.items.{{ $idx }}.author"
                                                                       oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'testi_{{ $idx + 1 }}_author', this.value); postUpdateContent('{{ $this->selectedSection['id'] }}', 'testi_{{ $idx + 1 }}_avatar', (this.value || 'C').charAt(0).toUpperCase()); const h = document.getElementById('testi-title-{{ $idx }}'); if (h) h.innerText = this.value || 'Cliente sin nombre';"
                                                                       placeholder="Ej. Familia Ruiz"
                                                                       class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-xs text-slate-800 dark:text-slate-200 focus:outline-none focus:border-amber-500">
                                                            </div>
                                                            <div>
                                                                <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Cargo / Ubicación</label>
                                                                <input type="text"
                                                                       wire:model.blur="sections.{{ $secIdx }}.settings.items.{{ $idx }}.role"
                                                                       oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'testi_{{ $idx + 1 }}_role', this.value)"
                                                                       placeholder="Ej. Barrio Salamanca"
                                                                       class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-xs text-slate-800 dark:text-slate-200 focus:outline-none focus:border-amber-500">
                                                            </div>
                                                        </div>
                                                        <div class="p-2.5 bg-amber-50/70 dark:bg-amber-950/20 rounded-lg border border-amber-200/80 dark:border-amber-800/40 space-y-2">
                                                            <div class="flex items-center justify-between">
                                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-amber-900 dark:text-amber-300">Valoración / Puntuación</label>
                                                                <span class="text-[11px] font-bold text-amber-600 dark:text-amber-400">
                                                                    {{ (int)($item['stars'] ?? 5) }} de 5 Estrellas
                                                                </span>
                                                            </div>
                                                            <div class="grid grid-cols-5 gap-1.5">
                                                                @for($sVal = 1; $sVal <= 5; $sVal++)
                                                                <button type="button" 
                                                                        wire:click="updateRepeaterItem('{{ $this->selectedSection['id'] }}', {{ $idx }}, 'stars', {{ $sVal }})"
                                                                        onclick="postUpdateContent('{{ $this->selectedSection['id'] }}', 'testi_{{ $idx + 1 }}_stars', '★'.repeat({{ $sVal }}))"
                                                                        class="py-1.5 rounded border text-center transition cursor-pointer flex flex-col items-center justify-center {{ (int)($item['stars'] ?? 5) >= $sVal ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'bg-white dark:bg-slate-900 text-slate-400 border-slate-200 dark:border-slate-700 hover:border-amber-400' }}">
                                                                    <span class="text-sm leading-none">★</span>
                                                                    <span class="text-[9px] font-bold mt-0.5">{{ $sVal }}</span>
                                                                </button>
                                                                @endfor
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @endif

                                        <!-- 3. GUÍA DE ZONAS PRIME EN PORTADA (neighborhood_guide) -->
                                        @if(str_starts_with($this->selectedSection['id'], 'neighborhood_guide'))
                                        @php
                                            $zoneItems = $sections[$secIdx]['settings']['items'] ?? [];
                                            if (!is_array($zoneItems) || empty($zoneItems)) {
                                                $zoneItems = $this->getDefaultItemsForType('neighborhood_guide', $sections[$secIdx]['settings'] ?? []);
                                            }
                                        @endphp
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-3">
                                            <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-2">
                                                <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white">
                                                    <span class="material-symbols-outlined text-amber-500 text-[18px]">location_city</span>
                                                    <span>Zonas Destacadas ({{ count($zoneItems) }})</span>
                                                </div>
                                                <button type="button" wire:click="addRepeaterItem('{{ $this->selectedSection['id'] }}', 'neighborhood_guide')"
                                                        class="inline-flex items-center gap-1 px-2.5 py-1 bg-amber-500 hover:bg-amber-600 text-white rounded text-[11px] font-bold shadow-xs transition">
                                                    <span class="material-symbols-outlined text-[14px]">add</span>
                                                    <span>Añadir Zona</span>
                                                </button>
                                            </div>

                                            <div class="space-y-2">
                                                @foreach($zoneItems as $idx => $item)
                                                <div x-data="{ open: false, showAdvanced: false }" class="bg-white dark:bg-slate-950 rounded border border-slate-200 dark:border-slate-800 overflow-hidden shadow-2xs">
                                                    <div class="flex items-center justify-between px-3 py-2 bg-slate-100/70 dark:bg-slate-900/70 cursor-pointer select-none" @click="open = !open">
                                                        <div class="flex items-center gap-2 text-xs font-semibold text-slate-700 dark:text-slate-300">
                                                            <span class="material-symbols-outlined text-slate-400 text-[16px]" :class="open ? 'rotate-90 text-amber-500' : ''">chevron_right</span>
                                                            <span class="text-amber-600 dark:text-amber-400 font-bold">#{{ $idx + 1 }}</span>
                                                            <span class="truncate max-w-[150px]">{{ $item['name'] ?? 'Zona sin nombre' }}</span>
                                                        </div>
                                                        <div class="flex items-center gap-1" @click.stop>
                                                            <button type="button" wire:click="removeRepeaterItem('{{ $this->selectedSection['id'] }}', {{ $idx }})"
                                                                    wire:confirm="¿Seguro que deseas eliminar esta zona destacada?"
                                                                    class="p-1 text-slate-400 hover:text-red-500 transition rounded" title="Eliminar zona">
                                                                <span class="material-symbols-outlined text-[16px]">delete</span>
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div x-show="open" class="p-3 space-y-3 border-t border-slate-200 dark:border-slate-800">
                                                        <div class="grid grid-cols-2 gap-2">
                                                            <div>
                                                                <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Nombre Distrito / Zona</label>
                                                                <input type="text"
                                                                       wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.items.{{ $idx }}.name"
                                                                       placeholder="Ej. Barrio Salamanca"
                                                                       class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-xs font-semibold">
                                                            </div>
                                                            <div>
                                                                <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Insignia / Badge</label>
                                                                <input type="text"
                                                                       wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.items.{{ $idx }}.badge"
                                                                       placeholder="Ej. Distrito Exclusivo"
                                                                       class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-xs">
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Descripción y precio/m²</label>
                                                            <input type="text"
                                                                   wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.items.{{ $idx }}.desc"
                                                                   placeholder="Milla de Oro, Serrano. 9.800 €/m²"
                                                                   class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs">
                                                        </div>

                                                        <!-- UPLOADER VISUAL DE IMAGEN DE LA ZONA -->
                                                        <div class="image-uploader-box p-2.5 bg-slate-50 dark:bg-slate-900/60 rounded border border-slate-200 dark:border-slate-800 space-y-2">
                                                            <div class="flex items-center justify-between">
                                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400">Fotografía de la Zona</label>
                                                                <span class="upload-status"></span>
                                                            </div>
                                                            <div class="flex items-center gap-3">
                                                                <div class="w-16 h-12 rounded overflow-hidden border border-slate-200 dark:border-slate-700 bg-slate-200 dark:bg-slate-800 flex-shrink-0">
                                                                    <img src="{{ $item['image'] ?? 'https://images.unsplash.com/photo-1539037116277-4db20889f2d4?auto=format&fit=crop&w=300&q=80' }}"
                                                                         class="upload-preview-img w-full h-full object-cover">
                                                                </div>
                                                                <div class="flex-1">
                                                                    <label class="cursor-pointer inline-flex items-center justify-center gap-1.5 w-full py-1 px-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded text-xs font-semibold shadow-xs transition">
                                                                        <span class="material-symbols-outlined text-[15px]">upload_file</span>
                                                                        <span>Subir foto desde PC</span>
                                                                        <input type="file" accept="image/*" class="hidden"
                                                                               onchange="uploadCustomizerImage(this, '{{ $this->selectedSection['id'] }}', 'image', {{ $idx }})">
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            <div class="pt-1">
                                                                <button type="button" @click="showAdvanced = !showAdvanced" class="text-[10px] text-slate-500 hover:text-amber-500 flex items-center gap-1">
                                                                    <span class="material-symbols-outlined text-[12px]">link</span>
                                                                    <span x-text="showAdvanced ? 'Ocultar URL / Presets' : 'O usar URL / Presets rápidos'"></span>
                                                                </button>
                                                                <div x-show="showAdvanced" class="mt-2 space-y-1.5">
                                                                    <input type="text"
                                                                           wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.items.{{ $idx }}.image"
                                                                           placeholder="https://images.unsplash.com/..."
                                                                           class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-[11px] font-mono">
                                                                    <div class="grid grid-cols-4 gap-1">
                                                                        <button type="button" wire:click="updateRepeaterItem('{{ $this->selectedSection['id'] }}', {{ $idx }}, 'image', 'https://images.unsplash.com/photo-1539037116277-4db20889f2d4?auto=format&fit=crop&w=800&q=80')"
                                                                                class="h-8 rounded overflow-hidden border border-slate-200 dark:border-slate-700 hover:ring-1 hover:ring-amber-500">
                                                                            <img src="https://images.unsplash.com/photo-1539037116277-4db20889f2d4?auto=format&fit=crop&w=100&q=60" class="w-full h-full object-cover">
                                                                        </button>
                                                                        <button type="button" wire:click="updateRepeaterItem('{{ $this->selectedSection['id'] }}', {{ $idx }}, 'image', 'https://images.unsplash.com/photo-1543783207-ec64e4d95325?auto=format&fit=crop&w=800&q=80')"
                                                                                class="h-8 rounded overflow-hidden border border-slate-200 dark:border-slate-700 hover:ring-1 hover:ring-amber-500">
                                                                            <img src="https://images.unsplash.com/photo-1543783207-ec64e4d95325?auto=format&fit=crop&w=100&q=60" class="w-full h-full object-cover">
                                                                        </button>
                                                                        <button type="button" wire:click="updateRepeaterItem('{{ $this->selectedSection['id'] }}', {{ $idx }}, 'image', 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=800&q=80')"
                                                                                class="h-8 rounded overflow-hidden border border-slate-200 dark:border-slate-700 hover:ring-1 hover:ring-amber-500">
                                                                            <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=100&q=60" class="w-full h-full object-cover">
                                                                        </button>
                                                                        <button type="button" wire:click="updateRepeaterItem('{{ $this->selectedSection['id'] }}', {{ $idx }}, 'image', 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80')"
                                                                                class="h-8 rounded overflow-hidden border border-slate-200 dark:border-slate-700 hover:ring-1 hover:ring-amber-500">
                                                                            <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=100&q=60" class="w-full h-full object-cover">
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @endif

                                        <!-- 4. DIRECTORIO DE DISTRITOS EN PÁGINA ZONAS PRIME (neighborhoods_grid) -->
                                        @if(str_starts_with($this->selectedSection['id'], 'neighborhoods_grid'))
                                        @php
                                            $gridItems = $sections[$secIdx]['settings']['items'] ?? [];
                                            if (!is_array($gridItems) || empty($gridItems)) {
                                                $gridItems = $this->getDefaultItemsForType('neighborhoods_grid', $sections[$secIdx]['settings'] ?? []);
                                            }
                                        @endphp
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-3">
                                            <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-2">
                                                <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white">
                                                    <span class="material-symbols-outlined text-amber-500 text-[18px]">domain</span>
                                                    <span>Fichas de Distritos Prime ({{ count($gridItems) }})</span>
                                                </div>
                                                <button type="button" wire:click="addRepeaterItem('{{ $this->selectedSection['id'] }}', 'neighborhoods_grid')"
                                                        class="inline-flex items-center gap-1 px-2.5 py-1 bg-amber-500 hover:bg-amber-600 text-white rounded text-[11px] font-bold shadow-xs transition">
                                                    <span class="material-symbols-outlined text-[14px]">add</span>
                                                    <span>Añadir Distrito</span>
                                                </button>
                                            </div>

                                            <div class="space-y-2">
                                                @foreach($gridItems as $idx => $item)
                                                <div x-data="{ open: false, showAdvanced: false }" class="bg-white dark:bg-slate-950 rounded border border-slate-200 dark:border-slate-800 overflow-hidden shadow-2xs">
                                                    <div class="flex items-center justify-between px-3 py-2 bg-slate-100/70 dark:bg-slate-900/70 cursor-pointer select-none" @click="open = !open">
                                                        <div class="flex items-center gap-2 text-xs font-semibold text-slate-700 dark:text-slate-300">
                                                            <span class="material-symbols-outlined text-slate-400 text-[16px]" :class="open ? 'rotate-90 text-amber-500' : ''">chevron_right</span>
                                                            <span class="text-amber-600 dark:text-amber-400 font-bold">#{{ $idx + 1 }}</span>
                                                            <span class="truncate max-w-[150px]">{{ $item['name'] ?? 'Distrito sin nombre' }}</span>
                                                        </div>
                                                        <div class="flex items-center gap-1" @click.stop>
                                                            <button type="button" wire:click="removeRepeaterItem('{{ $this->selectedSection['id'] }}', {{ $idx }})"
                                                                    wire:confirm="¿Seguro que deseas eliminar este distrito?"
                                                                    class="p-1 text-slate-400 hover:text-red-500 transition rounded" title="Eliminar distrito">
                                                                <span class="material-symbols-outlined text-[16px]">delete</span>
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div x-show="open" class="p-3 space-y-3 border-t border-slate-200 dark:border-slate-800">
                                                        <div class="grid grid-cols-2 gap-2">
                                                            <div>
                                                                <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Nombre Distrito</label>
                                                                <input type="text"
                                                                       wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.items.{{ $idx }}.name"
                                                                       placeholder="Ej. Barrio de Salamanca"
                                                                       class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-xs font-semibold">
                                                            </div>
                                                            <div>
                                                                <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Insignia / Temática</label>
                                                                <input type="text"
                                                                       wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.items.{{ $idx }}.badge"
                                                                       placeholder="Ej. Milla de Oro"
                                                                       class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-xs">
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Reseña Histórica y Urbanística</label>
                                                            <textarea rows="3"
                                                                      wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.items.{{ $idx }}.desc"
                                                                      placeholder="Reseña del distrito..."
                                                                      class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs"></textarea>
                                                        </div>
                                                        <div class="grid grid-cols-2 gap-2">
                                                            <div>
                                                                <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Precio Medio (€/m²)</label>
                                                                <input type="text"
                                                                       wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.items.{{ $idx }}.price"
                                                                       placeholder="Ej. 10.200 €/m²"
                                                                       class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-xs">
                                                            </div>
                                                            <div>
                                                                <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Yield Estimada (%)</label>
                                                                <input type="text"
                                                                       wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.items.{{ $idx }}.yield"
                                                                       placeholder="Ej. 3.8% - 4.5%"
                                                                       class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-xs">
                                                            </div>
                                                        </div>

                                                        <!-- UPLOADER VISUAL DE IMAGEN DEL DISTRITO -->
                                                        <div class="image-uploader-box p-2.5 bg-slate-50 dark:bg-slate-900/60 rounded border border-slate-200 dark:border-slate-800 space-y-2">
                                                            <div class="flex items-center justify-between">
                                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400">Fotografía Principal del Distrito</label>
                                                                <span class="upload-status"></span>
                                                            </div>
                                                            <div class="flex items-center gap-3">
                                                                <div class="w-16 h-12 rounded overflow-hidden border border-slate-200 dark:border-slate-700 bg-slate-200 dark:bg-slate-800 flex-shrink-0">
                                                                    <img src="{{ $item['image'] ?? 'https://images.unsplash.com/photo-1539037116277-4db20889f2d4?auto=format&fit=crop&w=300&q=80' }}"
                                                                         class="upload-preview-img w-full h-full object-cover">
                                                                </div>
                                                                <div class="flex-1">
                                                                    <label class="cursor-pointer inline-flex items-center justify-center gap-1.5 w-full py-1 px-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded text-xs font-semibold shadow-xs transition">
                                                                        <span class="material-symbols-outlined text-[15px]">upload_file</span>
                                                                        <span>Subir foto desde PC</span>
                                                                        <input type="file" accept="image/*" class="hidden"
                                                                               onchange="uploadCustomizerImage(this, '{{ $this->selectedSection['id'] }}', 'image', {{ $idx }})">
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            <div class="pt-1">
                                                                <button type="button" @click="showAdvanced = !showAdvanced" class="text-[10px] text-slate-500 hover:text-amber-500 flex items-center gap-1">
                                                                    <span class="material-symbols-outlined text-[12px]">link</span>
                                                                    <span x-text="showAdvanced ? 'Ocultar URL / Presets' : 'O usar URL / Presets rápidos'"></span>
                                                                </button>
                                                                <div x-show="showAdvanced" class="mt-2 space-y-1.5">
                                                                    <input type="text"
                                                                           wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.items.{{ $idx }}.image"
                                                                           placeholder="https://images.unsplash.com/..."
                                                                           class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-[11px] font-mono">
                                                                    <div class="grid grid-cols-4 gap-1">
                                                                        <button type="button" wire:click="updateRepeaterItem('{{ $this->selectedSection['id'] }}', {{ $idx }}, 'image', 'https://images.unsplash.com/photo-1539037116277-4db20889f2d4?auto=format&fit=crop&w=800&q=80')"
                                                                                class="h-8 rounded overflow-hidden border border-slate-200 dark:border-slate-700 hover:ring-1 hover:ring-amber-500">
                                                                            <img src="https://images.unsplash.com/photo-1539037116277-4db20889f2d4?auto=format&fit=crop&w=100&q=60" class="w-full h-full object-cover">
                                                                        </button>
                                                                        <button type="button" wire:click="updateRepeaterItem('{{ $this->selectedSection['id'] }}', {{ $idx }}, 'image', 'https://images.unsplash.com/photo-1543783207-ec64e4d95325?auto=format&fit=crop&w=800&q=80')"
                                                                                class="h-8 rounded overflow-hidden border border-slate-200 dark:border-slate-700 hover:ring-1 hover:ring-amber-500">
                                                                            <img src="https://images.unsplash.com/photo-1543783207-ec64e4d95325?auto=format&fit=crop&w=100&q=60" class="w-full h-full object-cover">
                                                                        </button>
                                                                        <button type="button" wire:click="updateRepeaterItem('{{ $this->selectedSection['id'] }}', {{ $idx }}, 'image', 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=800&q=80')"
                                                                                class="h-8 rounded overflow-hidden border border-slate-200 dark:border-slate-700 hover:ring-1 hover:ring-amber-500">
                                                                            <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=100&q=60" class="w-full h-full object-cover">
                                                                        </button>
                                                                        <button type="button" wire:click="updateRepeaterItem('{{ $this->selectedSection['id'] }}', {{ $idx }}, 'image', 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80')"
                                                                                class="h-8 rounded overflow-hidden border border-slate-200 dark:border-slate-700 hover:ring-1 hover:ring-amber-500">
                                                                            <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=100&q=60" class="w-full h-full object-cover">
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @endif

                                        <!-- 5. GARANTÍAS DE VALORACIÓN (valuation_guarantees) -->
                                        @if(str_starts_with($this->selectedSection['id'], 'valuation_guarantees'))
                                        @php
                                            $guarItems = $sections[$secIdx]['settings']['items'] ?? [];
                                            if (!is_array($guarItems) || empty($guarItems)) {
                                                $guarItems = $this->getDefaultItemsForType('valuation_guarantees', $sections[$secIdx]['settings'] ?? []);
                                            }
                                        @endphp
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-3">
                                            <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-2">
                                                <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white">
                                                    <span class="material-symbols-outlined text-amber-500 text-[18px]">verified</span>
                                                    <span>Tarjetas de Garantía ({{ count($guarItems) }})</span>
                                                </div>
                                                <button type="button" wire:click="addRepeaterItem('{{ $this->selectedSection['id'] }}', 'valuation_guarantees')"
                                                        class="inline-flex items-center gap-1 px-2.5 py-1 bg-amber-500 hover:bg-amber-600 text-white rounded text-[11px] font-bold shadow-xs transition">
                                                    <span class="material-symbols-outlined text-[14px]">add</span>
                                                    <span>Añadir Garantía</span>
                                                </button>
                                            </div>

                                            <div class="space-y-2">
                                                @foreach($guarItems as $idx => $item)
                                                <div x-data="{ open: false }" class="bg-white dark:bg-slate-950 rounded border border-slate-200 dark:border-slate-800 overflow-hidden shadow-2xs">
                                                    <div class="flex items-center justify-between px-3 py-2 bg-slate-100/70 dark:bg-slate-900/70 cursor-pointer select-none" @click="open = !open">
                                                        <div class="flex items-center gap-2 text-xs font-semibold text-slate-700 dark:text-slate-300">
                                                            <span class="material-symbols-outlined text-slate-400 text-[16px]" :class="open ? 'rotate-90 text-amber-500' : ''">chevron_right</span>
                                                            <span class="text-amber-600 dark:text-amber-400 font-bold">#{{ $idx + 1 }}</span>
                                                            <span class="truncate max-w-[150px]">{{ $item['title'] ?? 'Garantía sin título' }}</span>
                                                        </div>
                                                        <div class="flex items-center gap-1" @click.stop>
                                                            <button type="button" wire:click="removeRepeaterItem('{{ $this->selectedSection['id'] }}', {{ $idx }})"
                                                                    wire:confirm="¿Seguro que deseas eliminar esta garantía?"
                                                                    class="p-1 text-slate-400 hover:text-red-500 transition rounded" title="Eliminar garantía">
                                                                <span class="material-symbols-outlined text-[16px]">delete</span>
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div x-show="open" class="p-3 space-y-2.5 border-t border-slate-200 dark:border-slate-800">
                                                        <div>
                                                            <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Título de la Garantía</label>
                                                            <input type="text"
                                                                   wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.items.{{ $idx }}.title"
                                                                   class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs font-semibold">
                                                        </div>
                                                        <div>
                                                            <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Descripción</label>
                                                            <input type="text"
                                                                   wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.items.{{ $idx }}.desc"
                                                                   class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs">
                                                        </div>
                                                        <div>
                                                            <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Icono Material Symbols</label>
                                                            <input type="text"
                                                                   wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.items.{{ $idx }}.icon"
                                                                   placeholder="verified, lock, support_agent..."
                                                                   class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-xs font-mono">
                                                        </div>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @endif
                                        
                                        <!-- 6. HORARIOS Y SEGURO EN CONTACTO (contact_form / contact_location) -->
                                        @if(str_starts_with($this->selectedSection['id'], 'contact_form') || str_starts_with($this->selectedSection['id'], 'contact_location'))
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-3.5">
                                            <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                                <span class="material-symbols-outlined text-amber-500 text-[16px]">schedule</span>
                                                <span>Horarios y Garantía de Sede</span>
                                            </div>

                                            @if(str_starts_with($this->selectedSection['id'], 'contact_location'))
                                            <div class="space-y-2">
                                                <label class="block text-[10px] font-bold uppercase text-slate-500">Título de la Sede</label>
                                                <input type="text" placeholder="Ej. Sede Central {{ $currentAgency->city ?? 'Madrid' }}"
                                                       wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.headquarters_title"
                                                       oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'headquarters_title', this.value)"
                                                       class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2 py-1.5 text-xs font-semibold">
                                            </div>
                                            @endif

                                            <div class="space-y-2">
                                                <label class="block text-[10px] font-bold uppercase text-slate-500">Horario Días Hábiles</label>
                                                <input type="text" placeholder="Ej. Lunes a Viernes: 09:30 - 20:00 h"
                                                       wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.schedule_weekdays"
                                                       oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'schedule_weekdays', this.value)"
                                                       class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2 py-1.5 text-xs font-semibold">
                                            </div>

                                            <div class="space-y-2">
                                                <label class="block text-[10px] font-bold uppercase text-slate-500">Horario Fines de Semana</label>
                                                <input type="text" placeholder="Ej. Sábados: 10:00 - 14:00 h (Previa Cita)"
                                                       wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.schedule_weekends"
                                                       oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'schedule_weekends', this.value)"
                                                       class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2 py-1.5 text-xs font-semibold">
                                            </div>

                                            <div class="space-y-2 pt-2 border-t border-slate-200 dark:border-slate-800">
                                                <label class="block text-[10px] font-bold uppercase text-slate-500">Título de Garantía y Seguros</label>
                                                <input type="text" placeholder="Garantía Colegial y Seguros"
                                                       wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.guarantee_title"
                                                       oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'guarantee_title', this.value)"
                                                       class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2 py-1.5 text-xs font-semibold">
                                                <label class="block text-[10px] font-bold uppercase text-slate-500 mt-1">Texto de la Póliza / Seguro</label>
                                                <textarea rows="3" placeholder="Póliza de Responsabilidad Civil..."
                                                          wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.guarantee_desc"
                                                          oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'guarantee_desc', this.value)"
                                                          class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2 py-1.5 text-xs"></textarea>
                                            </div>
                                        </div>
                                        @endif

                                        <!-- 7. MÉTRICAS Y ETIQUETAS (La Agencia y Equipo) -->
                                        @if(str_starts_with($this->selectedSection['id'], 'agency_team'))
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-3">
                                            <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                                <span class="material-symbols-outlined text-amber-500 text-[16px]">equalizer</span>
                                                <span>Métricas de Trayectoria y Etiquetas</span>
                                            </div>
                                            <div class="grid grid-cols-3 gap-2">
                                                <div class="space-y-1">
                                                    <label class="block text-[9px] font-bold uppercase text-slate-500">Valor 1</label>
                                                    <input type="text" placeholder="25+"
                                                           wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.years_exp"
                                                           oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'years_exp', this.value)"
                                                           class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-xs text-center font-bold">
                                                    <input type="text" placeholder="Etiqueta 1"
                                                           wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.years_label"
                                                           oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'years_label', this.value)"
                                                           class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-1.5 py-1 text-[10px] text-center">
                                                </div>
                                                <div class="space-y-1">
                                                    <label class="block text-[9px] font-bold uppercase text-slate-500">Valor 2</label>
                                                    <input type="text" placeholder="450M€+"
                                                           wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.volume_managed"
                                                           oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'volume_managed', this.value)"
                                                           class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-xs text-center font-bold">
                                                    <input type="text" placeholder="Etiqueta 2"
                                                           wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.volume_label"
                                                           oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'volume_label', this.value)"
                                                           class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-1.5 py-1 text-[10px] text-center">
                                                </div>
                                                <div class="space-y-1">
                                                    <label class="block text-[9px] font-bold uppercase text-slate-500">Valor 3</label>
                                                    <input type="text" placeholder="1.200+"
                                                           wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.satisfied_clients"
                                                           oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'satisfied_clients', this.value)"
                                                           class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-xs text-center font-bold">
                                                    <input type="text" placeholder="Etiqueta 3"
                                                           wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.clients_label"
                                                           oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'clients_label', this.value)"
                                                           class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-1.5 py-1 text-[10px] text-center">
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Tarjeta Flotante de Garantía / Compromiso Notarial -->
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-3">
                                            <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                                <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white">
                                                    <span class="material-symbols-outlined text-amber-500 text-[16px]">verified_user</span>
                                                    <span>Tarjeta Flotante de Compromiso</span>
                                                </div>
                                                <label class="inline-flex items-center gap-1.5 cursor-pointer bg-slate-100 dark:bg-slate-800 px-2 py-0.5 rounded border border-slate-200 dark:border-slate-700 hover:border-amber-400 transition">
                                                    <input type="checkbox" 
                                                           wire:model="sections.{{ $secIdx }}.settings.show_floating_card"
                                                           wire:change="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'show_floating_card', $event.target.checked)"
                                                           onchange="postUpdateContent('{{ $this->selectedSection['id'] }}', 'show_floating_card', this.checked)"
                                                           {{ filter_var($sections[$secIdx]['settings']['show_floating_card'] ?? true, FILTER_VALIDATE_BOOLEAN) ? 'checked' : '' }} class="rounded text-amber-500 focus:ring-0 text-xs cursor-pointer">
                                                    <span class="text-[10px] text-slate-700 dark:text-slate-200 font-semibold">Mostrar</span>
                                                </label>
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Título de la Tarjeta</label>
                                                <input type="text" placeholder="Compromiso Notarial"
                                                       wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.floating_card_title"
                                                       oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'floating_card_title', this.value)"
                                                       class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-200 focus:outline-none focus:border-amber-500 shadow-xs">
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Texto del Compromiso</label>
                                                <textarea rows="2" placeholder="Todas nuestras operaciones cuentan con garantía..."
                                                          wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.floating_card_desc"
                                                          oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'floating_card_desc', this.value)"
                                                          class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-200 focus:outline-none focus:border-amber-500 shadow-xs"></textarea>
                                            </div>
                                        </div>
                                        @endif
                                    
<!-- 3. MÓDULO DE VALORACIÓN CON IA (ai_valuation) -->
                                        @if($secBaseId === 'ai_valuation')
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-3">
                                            <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                                <span class="material-symbols-outlined text-amber-500 text-[18px]">dynamic_form</span>
                                                <span>Campos del Formulario de Tasación</span>
                                            </div>

                                            <!-- Campo 1: Dirección / Catastro -->
                                            <div class="p-2.5 bg-white dark:bg-slate-950 rounded border border-slate-200 dark:border-slate-800 space-y-2 shadow-2xs">
                                                <div class="flex items-center justify-between">
                                                    <span class="text-[11px] font-bold text-slate-700 dark:text-slate-300">Campo 1 (Ubicación/Catastro)</span>
                                                    <span class="text-[10px] text-amber-500 font-semibold">Principal</span>
                                                </div>
                                                <div class="grid grid-cols-2 gap-2">
                                                    <div>
                                                        <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Etiqueta (Label)</label>
                                                        <input type="text"
                                                               wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.field_1_label"
                                                               oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'field_1_label', this.value)"
                                                               placeholder="Dirección o Referencia Catastral"
                                                               class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-xs text-slate-800 dark:text-slate-200 focus:outline-none focus:border-amber-500">
                                                    </div>
                                                    <div>
                                                        <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Placeholder</label>
                                                        <input type="text"
                                                               wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.field_1_placeholder"
                                                               oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'field_1_placeholder', this.value)"
                                                               placeholder="Ej. Calle Velázquez 45..."
                                                               class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-xs text-slate-800 dark:text-slate-200 focus:outline-none focus:border-amber-500">
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Campo 2: Nombre Completo -->
                                            <div class="p-2.5 bg-white dark:bg-slate-950 rounded border border-slate-200 dark:border-slate-800 space-y-2 shadow-2xs">
                                                <div class="flex items-center justify-between">
                                                    <span class="text-[11px] font-bold text-slate-700 dark:text-slate-300">Campo 2 (Nombre)</span>
                                                </div>
                                                <div class="grid grid-cols-2 gap-2">
                                                    <div>
                                                        <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Etiqueta (Label)</label>
                                                        <input type="text"
                                                               wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.field_2_label"
                                                               oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'field_2_label', this.value)"
                                                               placeholder="Nombre Completo"
                                                               class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-xs text-slate-800 dark:text-slate-200 focus:outline-none focus:border-amber-500">
                                                    </div>
                                                    <div>
                                                        <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Placeholder</label>
                                                        <input type="text"
                                                               wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.field_2_placeholder"
                                                               oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'field_2_placeholder', this.value)"
                                                               placeholder="Su nombre"
                                                               class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-xs text-slate-800 dark:text-slate-200 focus:outline-none focus:border-amber-500">
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Campo 3: Teléfono Móvil -->
                                            <div class="p-2.5 bg-white dark:bg-slate-950 rounded border border-slate-200 dark:border-slate-800 space-y-2 shadow-2xs">
                                                <div class="flex items-center justify-between">
                                                    <span class="text-[11px] font-bold text-slate-700 dark:text-slate-300">Campo 3 (Teléfono)</span>
                                                </div>
                                                <div class="grid grid-cols-2 gap-2">
                                                    <div>
                                                        <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Etiqueta (Label)</label>
                                                        <input type="text"
                                                               wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.field_3_label"
                                                               oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'field_3_label', this.value)"
                                                               placeholder="Teléfono Móvil"
                                                               class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-xs text-slate-800 dark:text-slate-200 focus:outline-none focus:border-amber-500">
                                                    </div>
                                                    <div>
                                                        <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Placeholder</label>
                                                        <input type="text"
                                                               wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.field_3_placeholder"
                                                               oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'field_3_placeholder', this.value)"
                                                               placeholder="+34 600..."
                                                               class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-xs text-slate-800 dark:text-slate-200 focus:outline-none focus:border-amber-500">
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Campo 4: Email -->
                                            <div class="p-2.5 bg-white dark:bg-slate-950 rounded border border-slate-200 dark:border-slate-800 space-y-2 shadow-2xs">
                                                <div class="flex items-center justify-between">
                                                    <span class="text-[11px] font-bold text-slate-700 dark:text-slate-300">Campo 4 (Correo Electrónico)</span>
                                                </div>
                                                <div class="grid grid-cols-2 gap-2">
                                                    <div>
                                                        <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Etiqueta (Label)</label>
                                                        <input type="text"
                                                               wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.field_4_label"
                                                               oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'field_4_label', this.value)"
                                                               placeholder="Correo Electrónico"
                                                               class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-xs text-slate-800 dark:text-slate-200 focus:outline-none focus:border-amber-500">
                                                    </div>
                                                    <div>
                                                        <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Placeholder</label>
                                                        <input type="text"
                                                               wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.field_4_placeholder"
                                                               oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'field_4_placeholder', this.value)"
                                                               placeholder="para recibir el informe PDF..."
                                                               class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-xs text-slate-800 dark:text-slate-200 focus:outline-none focus:border-amber-500">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- MENSAJES CON CHECK / GARANTÍAS DE CONFIANZA -->
                                        @php
                                            $guarantees = $sections[$secIdx]['settings']['guarantees'] ?? ['100% Gratuito y Confidencial', 'Basado en Testigos Registrales'];
                                        @endphp
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-3">
                                            <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                                <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white">
                                                    <span class="material-symbols-outlined text-emerald-500 text-[18px]">verified</span>
                                                    <span>Garantías y Mensajes con Check ({{ count($guarantees) }})</span>
                                                </div>
                                                <button type="button" wire:click="addAiGuarantee('{{ $this->selectedSection['id'] }}')"
                                                        class="inline-flex items-center gap-1 px-2.5 py-1 bg-amber-500 hover:bg-amber-600 text-white rounded text-[11px] font-bold shadow-xs transition cursor-pointer">
                                                    <span class="material-symbols-outlined text-[14px]">add</span>
                                                    <span>Añadir Check</span>
                                                </button>
                                            </div>

                                            <div class="space-y-2">
                                                @foreach($guarantees as $gIdx => $gVal)
                                                    @php $currentText = is_array($gVal) ? ($gVal['text'] ?? '') : $gVal; @endphp
                                                    <div class="flex items-center gap-2 bg-white dark:bg-slate-950 p-2 rounded border border-slate-200 dark:border-slate-800 shadow-2xs" data-customizer-guarantee="{{ $gIdx }}">
                                                        <span class="material-symbols-outlined text-emerald-500 text-[16px] shrink-0">check_circle</span>
                                                        <input type="text"
                                                               wire:model.live.debounce.300ms="sections.{{ $secIdx }}.settings.guarantees.{{ $gIdx }}"
                                                               oninput="window.postUpdateGuarantee('{{ $this->selectedSection['id'] }}', {{ $gIdx }}, this.value)"
                                                               placeholder="Ej. Algoritmo Certificado Oficial"
                                                               class="flex-1 bg-transparent border-0 text-xs text-slate-800 dark:text-slate-200 focus:ring-0 p-0 font-medium">
                                                        <button type="button" 
                                                                wire:click="removeAiGuarantee('{{ $this->selectedSection['id'] }}', {{ $gIdx }})"
                                                                onclick="window.postRemoveGuarantee('{{ $this->selectedSection['id'] }}', {{ $gIdx }})"
                                                                class="p-1 text-slate-400 hover:text-red-500 transition rounded cursor-pointer" title="Eliminar este mensaje">
                                                            <span class="material-symbols-outlined text-[16px]">close</span>
                                                        </button>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @endif
                                    </div>

                                    <!-- ========================================================= -->
                                    <!-- TAB 2: ESTILO (Diseño visual exclusivo de este bloque)    -->
                                    <!-- ========================================================= -->
                                    
                                        <div x-show="currentTab === 'style'" class="space-y-4">

                                        <!-- AMBIENTE Y FONDO DE LA SECCIÓN (Común para bloques de contenido) -->
                                        @if(in_array($secBaseId, ['added_value_services', 'testimonials_reviews', 'neighborhood_guide', 'neighborhoods_grid', 'neighborhoods_hero', 'valuation_guarantees', 'valuation_hero', 'catalog_header', 'contact_hero', 'ai_valuation', 'agency_team', 'contact_form', 'contact_location']))
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-2.5">
                                            <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                                <span class="material-symbols-outlined text-amber-500 text-[16px]">wallpaper</span>
                                                <span>Ambiente y Fondo del Bloque</span>
                                            </div>
                                            <div class="grid grid-cols-2 gap-1.5">
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'bg_style', 'dark')"
                                                        class="py-1.5 px-2 rounded border text-[11px] font-semibold flex items-center justify-center gap-1.5 transition cursor-pointer {{ ($sections[$secIdx]['settings']['bg_style'] ?? ($secBaseId === 'added_value_services' ? 'dark' : 'transparent')) === 'dark' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'bg-white dark:bg-slate-950 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300' }}">
                                                    <span class="w-2.5 h-2.5 rounded-full bg-slate-950 border border-slate-700"></span>
                                                    <span>Noche de Lujo</span>
                                                </button>
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'bg_style', 'soft_surface')"
                                                        class="py-1.5 px-2 rounded border text-[11px] font-semibold flex items-center justify-center gap-1.5 transition cursor-pointer {{ ($sections[$secIdx]['settings']['bg_style'] ?? '') === 'soft_surface' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'bg-white dark:bg-slate-950 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300' }}">
                                                    <span class="w-2.5 h-2.5 rounded-full bg-slate-200 border border-slate-300"></span>
                                                    <span>Superficie Suave</span>
                                                </button>
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'bg_style', 'white')"
                                                        class="py-1.5 px-2 rounded border text-[11px] font-semibold flex items-center justify-center gap-1.5 transition cursor-pointer {{ ($sections[$secIdx]['settings']['bg_style'] ?? '') === 'white' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'bg-white dark:bg-slate-950 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300' }}">
                                                    <span class="w-2.5 h-2.5 rounded-full bg-white border border-slate-300"></span>
                                                    <span>Blanco Puro</span>
                                                </button>
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'bg_style', 'gradient_warm')"
                                                        class="py-1.5 px-2 rounded border text-[11px] font-semibold flex items-center justify-center gap-1.5 transition cursor-pointer {{ ($sections[$secIdx]['settings']['bg_style'] ?? '') === 'gradient_warm' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'bg-white dark:bg-slate-950 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300' }}">
                                                    <span class="w-2.5 h-2.5 rounded-full bg-gradient-to-tr from-amber-200 to-amber-50 border border-amber-300"></span>
                                                    <span>Degradado Marfil</span>
                                                </button>
                                            </div>
                                        </div>
                                        @endif

                                        <!-- Altura y Escala Vertical para Hero y Banner -->
                                        @if(in_array($secBaseId, ['hero_search', 'off_market_banner']))
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-2.5">
                                            <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                                <span class="material-symbols-outlined text-amber-500 text-[16px]">height</span>
                                                <span>Altura y Escala del Bloque</span>
                                            </div>
                                            <div class="grid grid-cols-2 gap-1.5">
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'height', 'fullscreen')"
                                                        class="py-1.5 px-2 rounded border text-[11px] font-semibold flex items-center justify-center gap-1 transition cursor-pointer {{ ($sections[$secIdx]['settings']['height'] ?? '') === 'fullscreen' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'bg-white dark:bg-slate-950 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300' }}">
                                                    <span>Pantalla 100vh</span>
                                                </button>
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'height', 'monumental')"
                                                        class="py-1.5 px-2 rounded border text-[11px] font-semibold flex items-center justify-center gap-1 transition cursor-pointer {{ ($sections[$secIdx]['settings']['height'] ?? 'monumental') === 'monumental' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'bg-white dark:bg-slate-950 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300' }}">
                                                    <span>Monumental (720px)</span>
                                                </button>
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'height', 'standard')"
                                                        class="py-1.5 px-2 rounded border text-[11px] font-semibold flex items-center justify-center gap-1 transition cursor-pointer {{ ($sections[$secIdx]['settings']['height'] ?? '') === 'standard' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'bg-white dark:bg-slate-950 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300' }}">
                                                    <span>Estándar (560px)</span>
                                                </button>
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'height', 'compact')"
                                                        class="py-1.5 px-2 rounded border text-[11px] font-semibold flex items-center justify-center gap-1 transition cursor-pointer {{ ($sections[$secIdx]['settings']['height'] ?? '') === 'compact' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'bg-white dark:bg-slate-950 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300' }}">
                                                    <span>Compacto (440px)</span>
                                                </button>
                                            </div>
                                        </div>
                                        @endif

                                        <!-- Estilo Específico del Buscador (Si es Hero Search) -->
                                        @if($secBaseId === 'hero_search')
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-3">
                                            <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                                <span class="material-symbols-outlined text-amber-500 text-[16px]">tab</span>
                                                <span>Caja Flotante del Buscador</span>
                                            </div>

                                            <div>
                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Variante Visual</label>
                                                <div class="grid grid-cols-1 gap-2">
                                                    <button type="button" 
                                                            wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'box_style', 'classic_white')"
                                                            class="p-2 rounded border text-left flex items-center justify-between transition cursor-pointer {{ ($sections[$secIdx]['settings']['box_style'] ?? 'classic_white') === 'classic_white' ? 'border-amber-500 ring-2 ring-amber-500/20 bg-amber-500/5' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950' }}">
                                                        <div>
                                                            <p class="text-xs font-bold text-slate-900 dark:text-white">Tarjeta Clásica Blanca</p>
                                                            <p class="text-[10px] text-slate-500">Fondo blanco sólido, contraste nítido y alta legibilidad.</p>
                                                        </div>
                                                        <span class="w-4 h-4 rounded-full border border-slate-300 bg-white shadow-xs"></span>
                                                    </button>
                                                    <button type="button" 
                                                            wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'box_style', 'glassmorphism')"
                                                            class="p-2 rounded border text-left flex items-center justify-between transition cursor-pointer {{ ($sections[$secIdx]['settings']['box_style'] ?? '') === 'glassmorphism' ? 'border-amber-500 ring-2 ring-amber-500/20 bg-amber-500/5' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950' }}">
                                                        <div>
                                                            <p class="text-xs font-bold text-slate-900 dark:text-white">Cristal Esmerilado (Glassmorphism)</p>
                                                            <p class="text-[10px] text-slate-500">Translúcido con desenfoque de fondo y borde satinado.</p>
                                                        </div>
                                                        <span class="w-4 h-4 rounded-full border border-slate-400 bg-slate-800/50 backdrop-blur-xs"></span>
                                                    </button>
                                                    <button type="button" 
                                                            wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'box_style', 'minimal_dark')"
                                                            class="p-2 rounded border text-left flex items-center justify-between transition cursor-pointer {{ ($sections[$secIdx]['settings']['box_style'] ?? '') === 'minimal_dark' ? 'border-amber-500 ring-2 ring-amber-500/20 bg-amber-500/5' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950' }}">
                                                        <div>
                                                            <p class="text-xs font-bold text-slate-900 dark:text-white">Minimalista Carbón</p>
                                                            <p class="text-[10px] text-slate-500">Pizarra oscura con acentos dorados y sobriedad.</p>
                                                        </div>
                                                        <span class="w-4 h-4 rounded-full border border-amber-500/50 bg-slate-950"></span>
                                                    </button>
                                                </div>
                                            </div>

                                            <div>
                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Esquinas y Silueta</label>
                                                <div class="grid grid-cols-4 gap-1.5">
                                                    <button type="button" 
                                                            wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'border_radius', 'none')"
                                                            class="py-1 px-1.5 rounded-none border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['border_radius'] ?? '') === 'none' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                        Recto 90°
                                                    </button>
                                                    <button type="button" 
                                                            wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'border_radius', 'subtle')"
                                                            class="py-1 px-1.5 rounded border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['border_radius'] ?? '') === 'subtle' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                        Suave
                                                    </button>
                                                    <button type="button" 
                                                            wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'border_radius', 'rounded')"
                                                            class="py-1 px-1.5 rounded-lg border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['border_radius'] ?? 'rounded') === 'rounded' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                        Moderno
                                                    </button>
                                                    <button type="button" 
                                                            wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'border_radius', 'pill')"
                                                            class="py-1 px-1.5 rounded-full border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['border_radius'] ?? '') === 'pill' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                        Píldora
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        @endif

                                        <!-- BLOQUE: SERVICIOS DE VALOR AÑADIDO (added_value_services) -->
                                        @if($secBaseId === 'added_value_services')
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-3">
                                            <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                                <span class="material-symbols-outlined text-amber-500 text-[16px]">view_agenda</span>
                                                <span>Variante Visual de Tarjetas</span>
                                            </div>
                                            <div class="grid grid-cols-1 gap-2">
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'card_style', 'dark_navy')"
                                                        class="p-2 rounded border text-left flex items-center justify-between transition cursor-pointer {{ ($sections[$secIdx]['settings']['card_style'] ?? 'dark_navy') === 'dark_navy' ? 'border-amber-500 ring-2 ring-amber-500/20 bg-amber-500/5' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950' }}">
                                                    <div>
                                                        <p class="text-xs font-bold text-slate-900 dark:text-white">Marina Pizarra (Oscura)</p>
                                                        <p class="text-[10px] text-slate-500">Fondo pizarra con bordes sutiles y textos de alto contraste.</p>
                                                    </div>
                                                    <span class="w-4 h-4 rounded bg-slate-900 border border-slate-700"></span>
                                                </button>
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'card_style', 'glass')"
                                                        class="p-2 rounded border text-left flex items-center justify-between transition cursor-pointer {{ ($sections[$secIdx]['settings']['card_style'] ?? '') === 'glass' ? 'border-amber-500 ring-2 ring-amber-500/20 bg-amber-500/5' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950' }}">
                                                    <div>
                                                        <p class="text-xs font-bold text-slate-900 dark:text-white">Cristal Translúcido (Glassmorphism)</p>
                                                        <p class="text-[10px] text-slate-500">Desenfoque esmerilado con marco satinado moderno.</p>
                                                    </div>
                                                    <span class="w-4 h-4 rounded bg-slate-700/40 border border-white/30"></span>
                                                </button>
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'card_style', 'clean_white')"
                                                        class="p-2 rounded border text-left flex items-center justify-between transition cursor-pointer {{ ($sections[$secIdx]['settings']['card_style'] ?? '') === 'clean_white' ? 'border-amber-500 ring-2 ring-amber-500/20 bg-amber-500/5' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950' }}">
                                                    <div>
                                                        <p class="text-xs font-bold text-slate-900 dark:text-white">Blanco Puro & Elevación</p>
                                                        <p class="text-[10px] text-slate-500">Fondo blanco nítido, sombra flotante y elegancia editorial.</p>
                                                    </div>
                                                    <span class="w-4 h-4 rounded bg-white border border-slate-300 shadow-xs"></span>
                                                </button>
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'card_style', 'minimal_border')"
                                                        class="p-2 rounded border text-left flex items-center justify-between transition cursor-pointer {{ ($sections[$secIdx]['settings']['card_style'] ?? '') === 'minimal_border' ? 'border-amber-500 ring-2 ring-amber-500/20 bg-amber-500/5' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950' }}">
                                                    <div>
                                                        <p class="text-xs font-bold text-slate-900 dark:text-white">Marco Minimalista</p>
                                                        <p class="text-[10px] text-slate-500">Borde fino sin fondo denso para una integración ligera.</p>
                                                    </div>
                                                    <span class="w-4 h-4 rounded border-2 border-amber-500/60 bg-transparent"></span>
                                                </button>
                                            </div>

                                            <div>
                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Insignia del Icono</label>
                                                <div class="grid grid-cols-3 gap-1.5">
                                                    <button type="button" 
                                                            wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'icon_style', 'accent_box')"
                                                            class="py-1 px-1.5 rounded border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['icon_style'] ?? 'accent_box') === 'accent_box' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                        Caja Acentuada
                                                    </button>
                                                    <button type="button" 
                                                            wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'icon_style', 'circle')"
                                                            class="py-1 px-1.5 rounded-full border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['icon_style'] ?? '') === 'circle' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                        Medallón Circular
                                                    </button>
                                                    <button type="button" 
                                                            wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'icon_style', 'clean')"
                                                            class="py-1 px-1.5 rounded border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['icon_style'] ?? '') === 'clean' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                        Minimalista Puro
                                                    </button>
                                                </div>
                                            </div>

                                            <div>
                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Esquinas de las Tarjetas</label>
                                                <div class="grid grid-cols-4 gap-1.5">
                                                    <button type="button" 
                                                            wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'card_radius', 'none')"
                                                            class="py-1 px-1.5 rounded-none border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['card_radius'] ?? '') === 'none' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                        Recto 90°
                                                    </button>
                                                    <button type="button" 
                                                            wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'card_radius', 'subtle')"
                                                            class="py-1 px-1.5 rounded border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['card_radius'] ?? '') === 'subtle' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                        Suave
                                                    </button>
                                                    <button type="button" 
                                                            wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'card_radius', 'rounded')"
                                                            class="py-1 px-1.5 rounded-lg border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['card_radius'] ?? 'rounded') === 'rounded' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                        Moderno
                                                    </button>
                                                    <button type="button" 
                                                            wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'card_radius', 'pill')"
                                                            class="py-1 px-1.5 rounded-full border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['card_radius'] ?? '') === 'pill' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                        Orgánico
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        @endif

                                        <!-- BLOQUE: TESTIMONIOS Y RESEÑAS (testimonials_reviews) -->
                                        @if($secBaseId === 'testimonials_reviews')
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-3">
                                            <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                                <span class="material-symbols-outlined text-amber-500 text-[16px]">rate_review</span>
                                                <span>Estilo de Tarjetas de Reseña</span>
                                            </div>
                                            <div class="grid grid-cols-2 gap-1.5">
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'card_style', 'white_shadow')"
                                                        class="py-1.5 px-2 rounded border text-[11px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['card_style'] ?? 'white_shadow') === 'white_shadow' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                    Blanco & Sombra
                                                </button>
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'card_style', 'soft_surface')"
                                                        class="py-1.5 px-2 rounded border text-[11px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['card_style'] ?? '') === 'soft_surface' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                    Superficie Tenue
                                                </button>
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'card_style', 'dark_luxury')"
                                                        class="py-1.5 px-2 rounded border text-[11px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['card_style'] ?? '') === 'dark_luxury' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                    Noche de Lujo
                                                </button>
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'card_style', 'glass')"
                                                        class="py-1.5 px-2 rounded border text-[11px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['card_style'] ?? '') === 'glass' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                    Cristal Translúcido
                                                </button>
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'card_style', 'gold_bordered')"
                                                        class="py-1.5 px-2 rounded border text-[11px] font-semibold text-center transition cursor-pointer col-span-2 {{ ($sections[$secIdx]['settings']['card_style'] ?? '') === 'gold_bordered' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                    Contorno Dorado Alta Joyería
                                                </button>
                                            </div>

                                            <div class="space-y-3 pt-2 border-t border-slate-200 dark:border-slate-800">
                                                <div class="flex items-center justify-between">
                                                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Mostrar Estrellas en Tarjetas</label>
                                                    <label class="inline-flex items-center gap-1.5 cursor-pointer bg-slate-100 dark:bg-slate-800 px-2 py-0.5 rounded border border-slate-200 dark:border-slate-700 hover:border-amber-400 transition">
                                                        <input type="checkbox" 
                                                               wire:change="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'show_stars', $event.target.checked)"
                                                               onchange="postUpdateContent('{{ $this->selectedSection['id'] }}', 'show_stars', this.checked)"
                                                               {{ filter_var($sections[$secIdx]['settings']['show_stars'] ?? true, FILTER_VALIDATE_BOOLEAN) ? 'checked' : '' }}
                                                               class="rounded text-amber-500 focus:ring-0 text-xs cursor-pointer">
                                                        <span class="text-[10px] text-slate-700 dark:text-slate-200 font-semibold">Visible</span>
                                                    </label>
                                                </div>

                                                <div>
                                                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Color de las Estrellas</label>
                                                    <div class="grid grid-cols-2 gap-1.5">
                                                        <button type="button" 
                                                                wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'stars_color', 'amber')"
                                                                onclick="postUpdateContent('{{ $this->selectedSection['id'] }}', 'stars_color', 'amber')"
                                                                class="py-1.5 px-2 rounded border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['stars_color'] ?? 'amber') === 'amber' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                            <span class="text-amber-500 font-bold">★</span> Oro Ámbar
                                                        </button>
                                                        <button type="button" 
                                                                wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'stars_color', 'emerald')"
                                                                onclick="postUpdateContent('{{ $this->selectedSection['id'] }}', 'stars_color', 'emerald')"
                                                                class="py-1.5 px-2 rounded border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['stars_color'] ?? '') === 'emerald' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                            <span class="text-emerald-500 font-bold">★</span> Verde Trust
                                                        </button>
                                                        <button type="button" 
                                                                wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'stars_color', 'blue')"
                                                                onclick="postUpdateContent('{{ $this->selectedSection['id'] }}', 'stars_color', 'blue')"
                                                                class="py-1.5 px-2 rounded border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['stars_color'] ?? '') === 'blue' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                            <span class="text-blue-500 font-bold">★</span> Zafiro Prime
                                                        </button>
                                                        <button type="button" 
                                                                wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'stars_color', 'silver')"
                                                                onclick="postUpdateContent('{{ $this->selectedSection['id'] }}', 'stars_color', 'silver')"
                                                                class="py-1.5 px-2 rounded border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['stars_color'] ?? '') === 'silver' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                            <span class="text-slate-400 font-bold">★</span> Platino Sutil
                                                        </button>
                                                    </div>
                                                </div>

                                                <!-- Estilo de Avatar del Cliente -->
                                                <div class="pt-2 border-t border-slate-200 dark:border-slate-800">
                                                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Insignia / Avatar del Cliente</label>
                                                    <div class="grid grid-cols-3 gap-1.5">
                                                        <button type="button" 
                                                                wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'avatar_style', 'gold')"
                                                                class="py-1 px-2 rounded border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['avatar_style'] ?? 'gold') === 'gold' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                            Oro Joyería
                                                        </button>
                                                        <button type="button" 
                                                                wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'avatar_style', 'dark_gold')"
                                                                class="py-1 px-2 rounded border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['avatar_style'] ?? '') === 'dark_gold' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                            Noche & Oro
                                                        </button>
                                                        <button type="button" 
                                                                wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'avatar_style', 'none')"
                                                                class="py-1 px-2 rounded border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['avatar_style'] ?? '') === 'none' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                            Sin Avatar
                                                        </button>
                                                    </div>
                                                </div>

                                                <!-- Decoración Superior de la Cita -->
                                                <div class="pt-2 border-t border-slate-200 dark:border-slate-800">
                                                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Detalle Editorial de la Cita</label>
                                                    <div class="grid grid-cols-3 gap-1.5">
                                                        <button type="button" 
                                                                wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'quote_decoration', 'none')"
                                                                class="py-1 px-2 rounded border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['quote_decoration'] ?? 'none') === 'none' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                            Limpio
                                                        </button>
                                                        <button type="button" 
                                                                wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'quote_decoration', 'gold_quote')"
                                                                class="py-1 px-2 rounded border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['quote_decoration'] ?? '') === 'gold_quote' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                            Comillas Oro
                                                        </button>
                                                        <button type="button" 
                                                                wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'quote_decoration', 'verified_pill')"
                                                                class="py-1 px-2 rounded border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['quote_decoration'] ?? '') === 'verified_pill' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                            Sello Auditado
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endif

                                        <!-- BLOQUES: GUÍA DE ZONAS & DIRECTORIO (neighborhood_guide, neighborhoods_grid) -->
                                        @if(in_array($secBaseId, ['neighborhood_guide', 'neighborhoods_grid']))
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-3">
                                            <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                                <span class="material-symbols-outlined text-amber-500 text-[16px]">map</span>
                                                <span>Diseño de Tarjetas de Distrito</span>
                                            </div>
                                            <div class="grid grid-cols-1 gap-1.5">
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'card_style', 'card_overlay')"
                                                        class="p-2 rounded border text-left flex items-center justify-between transition cursor-pointer {{ ($sections[$secIdx]['settings']['card_style'] ?? 'card_overlay') === 'card_overlay' ? 'border-amber-500 ring-2 ring-amber-500/20 bg-amber-500/5' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950' }}">
                                                    <div>
                                                        <p class="text-xs font-bold text-slate-900 dark:text-white">Foto Editorial con Gradiente</p>
                                                        <p class="text-[10px] text-slate-500">Fotografía a sangre con textos blancos superpuestos.</p>
                                                    </div>
                                                </button>
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'card_style', 'card_split')"
                                                        class="p-2 rounded border text-left flex items-center justify-between transition cursor-pointer {{ ($sections[$secIdx]['settings']['card_style'] ?? '') === 'card_split' ? 'border-amber-500 ring-2 ring-amber-500/20 bg-amber-500/5' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950' }}">
                                                    <div>
                                                        <p class="text-xs font-bold text-slate-900 dark:text-white">Ficha Dividida (Foto + Ficha de Datos)</p>
                                                        <p class="text-[10px] text-slate-500">Foto superior y panel de precio/m² con fondo blanco.</p>
                                                    </div>
                                                </button>
                                            </div>

                                            <div>
                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Altura de las Tarjetas</label>
                                                <div class="grid grid-cols-3 gap-1.5">
                                                    <button type="button" wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'card_height', 'compact')" class="py-1 px-1.5 rounded border text-[10px] font-semibold text-center {{ ($sections[$secIdx]['settings']['card_height'] ?? '') === 'compact' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">Compacta (280px)</button>
                                                    <button type="button" wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'card_height', 'standard')" class="py-1 px-1.5 rounded border text-[10px] font-semibold text-center {{ ($sections[$secIdx]['settings']['card_height'] ?? 'standard') === 'standard' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">Estándar (360px)</button>
                                                    <button type="button" wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'card_height', 'tall')" class="py-1 px-1.5 rounded border text-[10px] font-semibold text-center {{ ($sections[$secIdx]['settings']['card_height'] ?? '') === 'tall' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">Alta (440px)</button>
                                                </div>
                                            </div>
                                        </div>
                                        @endif

                                        <!-- BLOQUE: LA AGENCIA Y EQUIPO (agency_team) -->
                                        @if($secBaseId === 'agency_team')
                                        <!-- Marco de la Fotografía -->
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-3">
                                            <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                                <span class="material-symbols-outlined text-amber-500 text-[16px]">photo_camera</span>
                                                <span>Marco y Composición de la Foto</span>
                                            </div>
                                            <div class="grid grid-cols-3 gap-1.5">
                                                <button type="button" wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'image_frame', 'rounded_luxury')" class="py-1.5 px-1.5 rounded border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['image_frame'] ?? 'rounded_luxury') === 'rounded_luxury' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">Redondeado 2XL</button>
                                                <button type="button" wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'image_frame', 'bordered_frame')" class="py-1.5 px-1.5 rounded border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['image_frame'] ?? '') === 'bordered_frame' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">Marco Dorado</button>
                                                <button type="button" wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'image_frame', 'clean')" class="py-1.5 px-1.5 rounded border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['image_frame'] ?? '') === 'clean' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">Limpio Sutil</button>
                                            </div>
                                        </div>

                                        <!-- Apariencia de Tarjeta Flotante -->
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-3">
                                            <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                                <span class="material-symbols-outlined text-amber-500 text-[16px]">palette</span>
                                                <span>Estilo de Tarjeta Compromiso</span>
                                            </div>
                                            <div class="grid grid-cols-2 gap-1.5">
                                                <button type="button" wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'floating_card_style', 'dark_luxury')" class="py-1.5 px-2 rounded border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['floating_card_style'] ?? 'dark_luxury') === 'dark_luxury' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">Noche Carbón</button>
                                                <button type="button" wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'floating_card_style', 'white_clean')" class="py-1.5 px-2 rounded border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['floating_card_style'] ?? '') === 'white_clean' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">Blanco Puro</button>
                                                <button type="button" wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'floating_card_style', 'glass')" class="py-1.5 px-2 rounded border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['floating_card_style'] ?? '') === 'glass' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">Cristal Oscuro</button>
                                                <button type="button" wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'floating_card_style', 'gold_accent')" class="py-1.5 px-2 rounded border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['floating_card_style'] ?? '') === 'gold_accent' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">Oro Satinado</button>
                                            </div>
                                        </div>

                                        <!-- Formato de Cifras y Métricas (KPIs) -->
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-3">
                                            <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                                <span class="material-symbols-outlined text-amber-500 text-[16px]">pin</span>
                                                <span>Presentación de Cifras y KPIs</span>
                                            </div>
                                            <div class="grid grid-cols-3 gap-1.5">
                                                <button type="button" wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'kpi_style', 'standard')" class="py-1.5 px-1.5 rounded border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['kpi_style'] ?? 'standard') === 'standard' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">Minimalista</button>
                                                <button type="button" wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'kpi_style', 'boxed')" class="py-1.5 px-1.5 rounded border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['kpi_style'] ?? '') === 'boxed' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">En Cajas</button>
                                                <button type="button" wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'kpi_style', 'gold')" class="py-1.5 px-1.5 rounded border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['kpi_style'] ?? '') === 'gold' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">Oro Noble</button>
                                            </div>
                                        </div>
                                        @endif

                                        <!-- BLOQUE: VITRINA DE INMUEBLES (featured_properties) -->
                                        @if(in_array($secBaseId, ['featured_properties', 'catalog_grid', 'catalog_filters']))
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-2.5">
                                            <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                                <span class="material-symbols-outlined text-amber-500 text-[16px]">grid_view</span>
                                                <span>Estilo de Tarjeta Inmobiliaria</span>
                                            </div>
                                            <div class="grid grid-cols-3 gap-1.5">
                                                <button type="button" wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'card_style', 'white_clean')" class="py-1 px-1.5 rounded border text-[10px] font-semibold text-center {{ ($sections[$secIdx]['settings']['card_style'] ?? 'white_clean') === 'white_clean' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">Blanco Clásico</button>
                                                <button type="button" wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'card_style', 'dark_luxury')" class="py-1 px-1.5 rounded border text-[10px] font-semibold text-center {{ ($sections[$secIdx]['settings']['card_style'] ?? '') === 'dark_luxury' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">Noche Carbón</button>
                                                <button type="button" wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'card_style', 'glass')" class="py-1 px-1.5 rounded border text-[10px] font-semibold text-center {{ ($sections[$secIdx]['settings']['card_style'] ?? '') === 'glass' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">Cristal Satinado</button>
                                            </div>
                                            @if($secBaseId === 'featured_properties')
                                            <div class="pt-2 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between">
                                                <span class="text-[11px] font-bold text-slate-700 dark:text-slate-300">Cantidad a mostrar</span>
                                                <select wire:change="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'count', $event.target.value)" class="bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-xs font-semibold text-slate-800 dark:text-slate-200">
                                                    @foreach([3, 4, 6, 8, 9, 12] as $optCount)
                                                        <option value="{{ $optCount }}" {{ (int)($sections[$secIdx]['settings']['count'] ?? 6) === $optCount ? 'selected' : '' }}>{{ $optCount }} inmuebles</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @endif
                                        </div>
                                        @endif

                                        <!-- Filtro Atmosférico y Overlay (Para bloques con foto de fondo) -->
                                        @if(isset($sections[$secIdx]['settings']['overlay_opacity']))
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-3">
                                            <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                                <span class="material-symbols-outlined text-amber-500 text-[16px]">tonality</span>
                                                <span>Filtro de Contraste y Tinte</span>
                                            </div>

                                            <div>
                                                <div class="flex items-center justify-between text-[11px] mb-1">
                                                    <span class="font-bold text-slate-700 dark:text-slate-300">Oscurecimiento</span>
                                                    <span class="font-mono text-amber-500 font-bold">{{ $sections[$secIdx]['settings']['overlay_opacity'] ?? 60 }}%</span>
                                                </div>
                                                <input type="range" min="15" max="90" step="5"
                                                       wire:model.live="sections.{{ $secIdx }}.settings.overlay_opacity"
                                                       oninput="postUpdateContent('{{ $this->selectedSection['id'] }}', 'overlay_opacity', this.value)"
                                                       class="w-full accent-amber-500 cursor-pointer">
                                            </div>

                                            <div>
                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tinte Cromático del Filtro</label>
                                                <div class="grid grid-cols-4 gap-1.5">
                                                    <button type="button" 
                                                            wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'overlay_tint', 'slate')"
                                                            onclick="postUpdateContent('{{ $this->selectedSection['id'] }}', 'overlay_tint', 'slate')"
                                                            class="py-1.5 px-1 rounded border text-[10px] font-semibold text-center transition cursor-pointer flex flex-col items-center gap-1 {{ ($sections[$secIdx]['settings']['overlay_tint'] ?? 'slate') === 'slate' ? 'border-amber-500 ring-2 ring-amber-500/20 bg-amber-500/10 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                        <span class="w-3.5 h-3.5 rounded-full border border-slate-700 shadow-2xs" style="background-color: #020617;"></span>
                                                        <span>Carbón</span>
                                                    </button>
                                                    <button type="button" 
                                                            wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'overlay_tint', 'navy')"
                                                            onclick="postUpdateContent('{{ $this->selectedSection['id'] }}', 'overlay_tint', 'navy')"
                                                            class="py-1.5 px-1 rounded border text-[10px] font-semibold text-center transition cursor-pointer flex flex-col items-center gap-1 {{ ($sections[$secIdx]['settings']['overlay_tint'] ?? '') === 'navy' ? 'border-amber-500 ring-2 ring-amber-500/20 bg-amber-500/10 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                        <span class="w-3.5 h-3.5 rounded-full border border-blue-900 shadow-2xs" style="background-color: #051937;"></span>
                                                        <span>Marino</span>
                                                    </button>
                                                    <button type="button" 
                                                            wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'overlay_tint', 'sepia')"
                                                            onclick="postUpdateContent('{{ $this->selectedSection['id'] }}', 'overlay_tint', 'sepia')"
                                                            class="py-1.5 px-1 rounded border text-[10px] font-semibold text-center transition cursor-pointer flex flex-col items-center gap-1 {{ ($sections[$secIdx]['settings']['overlay_tint'] ?? '') === 'sepia' ? 'border-amber-500 ring-2 ring-amber-500/20 bg-amber-500/10 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                        <span class="w-3.5 h-3.5 rounded-full border border-amber-900 shadow-2xs" style="background-color: #3b1d0c;"></span>
                                                        <span>Sepia</span>
                                                    </button>
                                                    <button type="button" 
                                                            wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'overlay_tint', 'emerald')"
                                                            onclick="postUpdateContent('{{ $this->selectedSection['id'] }}', 'overlay_tint', 'emerald')"
                                                            class="py-1.5 px-1 rounded border text-[10px] font-semibold text-center transition cursor-pointer flex flex-col items-center gap-1 {{ ($sections[$secIdx]['settings']['overlay_tint'] ?? '') === 'emerald' ? 'border-amber-500 ring-2 ring-amber-500/20 bg-amber-500/10 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                        <span class="w-3.5 h-3.5 rounded-full border border-emerald-900 shadow-2xs" style="background-color: #022c22;"></span>
                                                        <span>Esmeralda</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    
<!-- BLOQUE: MÓDULO DE VALORACIÓN CON IA (ai_valuation) -->
                                        @if($secBaseId === 'ai_valuation')
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-3">
                                            <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                                <span class="material-symbols-outlined text-amber-500 text-[16px]">auto_awesome</span>
                                                <span>Acabado Visual PRO de la Tarjeta</span>
                                            </div>

                                            <!-- Estilo de Tarjeta (Theme) -->
                                            <div>
                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tema de la Tarjeta</label>
                                                <div class="grid grid-cols-1 gap-2">
                                                    <button type="button" 
                                                            wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'card_style', 'card_dark')"
                                                            class="p-2.5 rounded border text-left flex items-center justify-between transition cursor-pointer {{ ($sections[$secIdx]['settings']['card_style'] ?? 'card_dark') === 'card_dark' ? 'border-amber-500 ring-2 ring-amber-500/20 bg-amber-500/5' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950' }}">
                                                        <div>
                                                            <p class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                                                                <span class="w-3 h-3 rounded-full bg-slate-950 border border-amber-500/40"></span>
                                                                Noche Diamante (Oscuro de Lujo)
                                                            </p>
                                                            <p class="text-[10px] text-slate-500 mt-0.5">Fondo oscuro obsidiana con acentos dorados y máximo contraste nocturno.</p>
                                                        </div>
                                                    </button>

                                                    <button type="button" 
                                                            wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'card_style', 'card_glass')"
                                                            class="p-2.5 rounded border text-left flex items-center justify-between transition cursor-pointer {{ ($sections[$secIdx]['settings']['card_style'] ?? '') === 'card_glass' ? 'border-amber-500 ring-2 ring-amber-500/20 bg-amber-500/5' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950' }}">
                                                        <div>
                                                            <p class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                                                                <span class="w-3 h-3 rounded-full bg-slate-800/80 border border-white/40"></span>
                                                                Cristal Satinado (Glassmorphism)
                                                            </p>
                                                            <p class="text-[10px] text-slate-500 mt-0.5">Translúcido de alta tecnología con desenfoque de fondo y brillo de borde.</p>
                                                        </div>
                                                    </button>

                                                    <button type="button" 
                                                            wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'card_style', 'card_white')"
                                                            class="p-2.5 rounded border text-left flex items-center justify-between transition cursor-pointer {{ ($sections[$secIdx]['settings']['card_style'] ?? '') === 'card_white' ? 'border-amber-500 ring-2 ring-amber-500/20 bg-amber-500/5' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950' }}">
                                                        <div>
                                                            <p class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                                                                <span class="w-3 h-3 rounded-full bg-white border border-slate-300"></span>
                                                                Blanco Puro Editorial (Minimalista)
                                                            </p>
                                                            <p class="text-[10px] text-slate-500 mt-0.5">Luminoso, pulcro y elegante estilo revista arquitectónica de alto standing.</p>
                                                        </div>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Halo / Resplandor Ambiental -->
                                            <div class="flex items-center justify-between pt-1">
                                                <div>
                                                    <label class="block text-xs font-bold text-slate-800 dark:text-slate-100">Resplandor Ambiental IA</label>
                                                    <span class="text-[10px] text-slate-400 dark:text-slate-500">Aura luminosa de fondo que genera profundidad 3D</span>
                                                </div>
                                                <label class="inline-flex items-center gap-1.5 cursor-pointer bg-slate-100 dark:bg-slate-800 px-2.5 py-1 rounded-md border border-slate-200 dark:border-slate-700 hover:border-amber-400 transition">
                                                    <input type="checkbox" 
                                                           wire:model.live="sections.{{ $secIdx }}.settings.show_glow"
                                                           wire:change="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'show_glow', $event.target.checked)"
                                                           {{ filter_var($sections[$secIdx]['settings']['show_glow'] ?? true, FILTER_VALIDATE_BOOLEAN) ? 'checked' : '' }} class="rounded text-amber-500 focus:ring-0 text-xs cursor-pointer">
                                                    <span class="text-[10px] text-slate-700 dark:text-slate-200 font-semibold">Activo</span>
                                                </label>
                                            </div>

                                            <!-- Redondeo de Esquinas -->
                                            <div>
                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Redondeo de Esquinas</label>
                                                <div class="grid grid-cols-4 gap-1.5">
                                                    <button type="button" 
                                                            wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'border_radius', 'none')"
                                                            class="py-1 px-1.5 rounded-none border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['border_radius'] ?? '') === 'none' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                        Recto 90°
                                                    </button>
                                                    <button type="button" 
                                                            wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'border_radius', 'subtle')"
                                                            class="py-1 px-1.5 rounded border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['border_radius'] ?? '') === 'subtle' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                        Suave
                                                    </button>
                                                    <button type="button" 
                                                            wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'border_radius', 'rounded')"
                                                            class="py-1 px-1.5 rounded-lg border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['border_radius'] ?? 'rounded') === 'rounded' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                        Moderno
                                                    </button>
                                                    <button type="button" 
                                                            wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'border_radius', 'pill')"
                                                            class="py-1 px-1.5 rounded-full border text-[10px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['border_radius'] ?? '') === 'pill' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                        Orgánico
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    </div>

                                    <!-- ========================================================= -->
                                    <!-- TAB 3: DISPOSICIÓN (Alineación, cuadrícula, espaciados)    -->
                                    <!-- ========================================================= -->
                                    
                                        <div x-show="currentTab === 'layout'" class="space-y-4">
                                        
                                        <!-- 1. ALINEACIÓN DEL CONTENIDO -->
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-3">
                                            <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                                <span class="material-symbols-outlined text-amber-500 text-[16px]">format_align_center</span>
                                                <span>Alineación del Contenido y Tarjetas</span>
                                            </div>
                                            <div class="grid grid-cols-2 gap-2">
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'alignment', 'center')"
                                                        class="py-2 px-3 rounded border text-xs font-semibold flex items-center justify-center gap-1.5 transition cursor-pointer {{ ($sections[$secIdx]['settings']['alignment'] ?? 'center') === 'center' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'bg-white dark:bg-slate-950 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300' }}">
                                                    <span class="material-symbols-outlined text-[16px]">format_align_center</span>
                                                    <span>Centrado Armónico</span>
                                                </button>
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'alignment', 'left')"
                                                        class="py-2 px-3 rounded border text-xs font-semibold flex items-center justify-center gap-1.5 transition cursor-pointer {{ ($sections[$secIdx]['settings']['alignment'] ?? '') === 'left' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'bg-white dark:bg-slate-950 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300' }}">
                                                    <span class="material-symbols-outlined text-[16px]">format_align_left</span>
                                                    <span>Izquierda Editorial</span>
                                                </button>
                                            </div>
                                            <p class="text-[10px] text-slate-500 leading-relaxed">
                                                Alinea armónicamente los encabezados, iconos y textos internos de cada tarjeta para evitar disparidades visuales.
                                            </p>
                                        </div>

                                        <!-- FORMATO DE PRESENTACIÓN HERO / CUADRÍCULA (Testimonios) -->
                                        @if($secBaseId === 'testimonials_reviews')
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-2.5">
                                            <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                                <span class="material-symbols-outlined text-amber-500 text-[16px]">auto_awesome_motion</span>
                                                <span>Modo de Presentación de Testimonios</span>
                                            </div>
                                            <div class="grid grid-cols-2 gap-1.5">
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'layout_variant', 'grid')"
                                                        class="py-1.5 px-2 rounded border text-[11px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['layout_variant'] ?? 'grid') === 'grid' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                    Cuadrícula Clásica
                                                </button>
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'layout_variant', 'spotlight')"
                                                        class="py-1.5 px-2 rounded border text-[11px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['layout_variant'] ?? '') === 'spotlight' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                    ★ Testimonio Hero (VIP)
                                                </button>
                                            </div>
                                            <p class="text-[10px] text-slate-500 leading-relaxed">
                                                El modo Hero amplía la tipografía editorial y otorga presencia solemne y monumental a tu testimonio estrella.
                                            </p>
                                        </div>
                                        @endif

                                        <!-- 2. NÚMERO DE COLUMNAS (Para bloques con cuadrícula de tarjetas) -->
                                        @if(in_array($secBaseId, ['added_value_services', 'testimonials_reviews', 'neighborhood_guide', 'neighborhoods_grid', 'valuation_guarantees', 'featured_properties', 'catalog_grid']))
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-2.5">
                                            <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                                <span class="material-symbols-outlined text-amber-500 text-[16px]">view_column</span>
                                                <span>Columnas de la Cuadrícula</span>
                                            </div>
                                            <div class="grid grid-cols-3 gap-1.5">
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'columns', '2')"
                                                        class="py-1.5 px-2 rounded border text-[11px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['columns'] ?? '') == '2' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                    2 Columnas
                                                </button>
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'columns', '3')"
                                                        class="py-1.5 px-2 rounded border text-[11px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['columns'] ?? '3') == '3' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                    3 Columnas
                                                </button>
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'columns', '4')"
                                                        class="py-1.5 px-2 rounded border text-[11px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['columns'] ?? '') == '4' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                    4 Columnas
                                                </button>
                                            </div>
                                        </div>
                                        @endif

                                        <!-- 3. ORIENTACIÓN DE CONTENIDO (Para bloques de 2 columnas) -->
                                        @if(in_array($secBaseId, ['agency_team', 'contact_hero', 'valuation_hero', 'ai_valuation']))
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-2.5">
                                            <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                                <span class="material-symbols-outlined text-amber-500 text-[16px]">swap_horiz</span>
                                                <span>{{ $secBaseId === 'agency_team' ? 'Posición de Fotografía y Textos' : 'Orientación de Columnas' }}</span>
                                            </div>
                                            <div class="grid grid-cols-2 gap-2">
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'layout_order', 'direct')"
                                                        class="py-1.5 px-2 rounded border text-[11px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['layout_order'] ?? ($sections[$secIdx]['settings']['layout_orientation'] ?? 'direct')) === 'direct' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                    {{ $secBaseId === 'agency_team' ? 'Foto a la Derecha' : 'Formulario Derecha' }}
                                                </button>
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'layout_order', 'reverse')"
                                                        class="py-1.5 px-2 rounded border text-[11px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['layout_order'] ?? ($sections[$secIdx]['settings']['layout_orientation'] ?? '')) === 'reverse' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                    {{ $secBaseId === 'agency_team' ? 'Foto a la Izquierda' : 'Formulario Izquierda' }}
                                                </button>
                                            </div>
                                        </div>
                                        @endif

                                        


<!-- 4. ESPACIADO VERTICAL (PADDING) -->
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-2.5">
                                            <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                                <span class="material-symbols-outlined text-amber-500 text-[16px]">vertical_distribute</span>
                                                <span>Espaciado Vertical (Margen Interior)</span>
                                            </div>
                                            <div class="grid grid-cols-3 gap-1.5">
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'padding', 'compact')"
                                                        class="py-1.5 px-2 rounded border text-[11px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['padding'] ?? '') === 'compact' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                    Compacto (48px)
                                                </button>
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'padding', 'standard')"
                                                        class="py-1.5 px-2 rounded border text-[11px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['padding'] ?? 'standard') === 'standard' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                    Estándar (80px)
                                                </button>
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'padding', 'generous')"
                                                        class="py-1.5 px-2 rounded border text-[11px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['padding'] ?? '') === 'generous' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                    Generoso (112px)
                                                </button>
                                            </div>
                                        </div>

                                        <!-- 5. ANCHO DEL CONTENEDOR -->
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-2.5">
                                            <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                                <span class="material-symbols-outlined text-amber-500 text-[16px]">width</span>
                                                <span>Ancho Máximo del Contenido</span>
                                            </div>
                                            <p class="text-[10px] text-slate-500 dark:text-slate-400">
                                                Controla la amplitud y margen del contenedor central en ordenadores.
                                            </p>
                                            <div class="grid grid-cols-2 gap-2">
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'max_width', 'standard')"
                                                        class="py-1.5 px-2 rounded border text-[11px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['max_width'] ?? 'standard') === 'standard' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                    Panorámico (1280px)
                                                </button>
                                                <button type="button" 
                                                        wire:click="updateSectionSetting('{{ $this->selectedSection['id'] }}', 'max_width', 'narrow')"
                                                        class="py-1.5 px-2 rounded border text-[11px] font-semibold text-center transition cursor-pointer {{ ($sections[$secIdx]['settings']['max_width'] ?? '') === 'narrow' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300' }}">
                                                    Enfocado (1024px)
                                                </button>
                                            </div>
                                        </div>

                                        <!-- 6. ADAPTABILIDAD MÓVIL (RESPONSIVE) -->
                                        <div class="p-3 bg-slate-50 dark:bg-slate-900/90 rounded-lg border border-slate-200 dark:border-slate-800 space-y-2.5">
                                            <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                                <span class="material-symbols-outlined text-amber-500 text-[16px]">devices</span>
                                                <span>Adaptabilidad Móvil (Responsive Automático)</span>
                                            </div>
                                            <div class="flex items-center justify-between text-xs pt-1">
                                                <span class="text-slate-700 dark:text-slate-300 font-semibold">Garantía Mobile-First</span>
                                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800">Activo</span>
                                            </div>
                                            <p class="text-[10px] text-slate-500 dark:text-slate-400 leading-relaxed">
                                                El sistema reorganiza y apila armónicamente las tarjetas de testimonios y valoraciones en smartphones para una lectura fluida y táctil.
                                            </p>
                                            <div class="pt-1">
                                                <button type="button" 
                                                        wire:click="$set('viewport', 'mobile')" 
                                                        class="w-full py-1.5 px-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 rounded text-[11px] font-bold flex items-center justify-center gap-1.5 transition cursor-pointer">
                                                    <span class="material-symbols-outlined text-[14px] text-amber-500">smartphone</span>
                                                    <span>Previsualizar en Pantalla Móvil</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endif
                    </div>

                <!-- PESTAÑA 2: DISEÑO GLOBAL (PALETAS SMART + FUENTES + PRESETS) -->
                <!-- ------------------------------------------------------------- -->
                <!-- ------------------------------------------------------------- -->
                <!-- PESTAÑA: ESTRUCTURA GLOBAL (CABECERA & PIE DE PÁGINA)          -->
                <!-- ------------------------------------------------------------- -->
                @elseif($active_tab === 'header_footer')
                    <div class="space-y-4" x-data="{ 
                        openHeaderSection: getAccordion('hf_header', true), 
                        openFooterSection: getAccordion('hf_footer', true),
                        footerTab: localStorage.getItem('crm_footer_tab') || 'blocks',
                        openBlock: (localStorage.getItem('crm_footer_open_block') !== null && localStorage.getItem('crm_footer_open_block') !== 'null') ? parseInt(localStorage.getItem('crm_footer_open_block')) : null,
                        toggle(key) {
                            this[key] = !this[key];
                            setAccordion(key === 'openHeaderSection' ? 'hf_header' : 'hf_footer', this[key]);
                        },
                        setTab(tab) {
                            this.footerTab = tab;
                            localStorage.setItem('crm_footer_tab', tab);
                        },
                        toggleBlock(idx) {
                            this.openBlock = (this.openBlock === idx ? null : idx);
                            localStorage.setItem('crm_footer_open_block', this.openBlock);
                        }
                    }">

                        <!-- Encabezado de la pestaña -->
                        <div>
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-amber-500 text-[18px]">web</span>
                                    <span>Cabecera & Pie de Página</span>
                                </h3>
                                <span class="px-2 py-0.5 rounded text-[9px] font-mono font-bold bg-amber-500/10 border border-amber-500/30 text-amber-600 dark:text-amber-400 uppercase">
                                    Global Layout
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                                Configuración transversal de la barra superior, enlaces del menú de navegación y avisos legales en el footer.
                            </p>
                        </div>

                        <!-- 1. CABECERA Y NAVEGACIÓN (ACORDEÓN INDEPENDIENTE) -->
                        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-xs overflow-hidden transition-all">
                            <!-- Cabecera del Acordeón -->
                            <button type="button" 
                                    @click="toggle('openHeaderSection')"
                                    class="w-full p-3.5 flex items-center justify-between text-left hover:bg-slate-50 dark:hover:bg-slate-800/60 transition cursor-pointer select-none">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-7 h-7 rounded-lg bg-amber-500/10 text-amber-500 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[17px]">toolbar</span>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="text-xs font-bold text-slate-900 dark:text-white">Barra Superior de Navegación (Header)</span>
                                            <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-amber-500/15 text-amber-600 dark:text-amber-400 border border-amber-500/30">
                                                {{ count($header_nav_links) }} enlaces
                                            </span>
                                            @if($header_sticky)
                                                <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border border-emerald-500/30">
                                                    Sticky Activo
                                                </span>
                                            @endif
                                        </div>
                                        <span class="text-[10px] text-slate-400 block truncate">Menú de navegación, submenús, cabecera fija y botón CTA</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1 shrink-0 ml-2">
                                    <span class="material-symbols-outlined text-[20px] text-slate-400 transition-transform duration-200"
                                          :class="openHeaderSection ? 'rotate-180 text-amber-500' : ''">
                                        keyboard_arrow_down
                                    </span>
                                </div>
                            </button>

                            <!-- Contenido del Acordeón de Cabecera -->
                            <div x-show="openHeaderSection" class="p-3.5 pt-2 border-t border-slate-100 dark:border-slate-800/80 space-y-4">

                            <!-- Switch Sticky Header -->
                            <div class="flex items-center justify-between gap-3 p-2.5 rounded-lg bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 shadow-xs">
                                <div class="min-w-0 flex-1">
                                    <strong class="text-xs font-bold text-slate-900 dark:text-white block">Cabecera Flotante Fija (Sticky)</strong>
                                    <span class="text-[10px] text-slate-500 dark:text-slate-400 block">Permanece anclada al hacer scroll con efecto translúcido.</span>
                                </div>
                                <button type="button" 
                                        wire:click="toggleHeaderSticky"
                                        onclick="postUpdateHeaderFooter({ header_sticky: {{ $header_sticky ? 'false' : 'true' }} })"
                                        class="relative inline-flex w-11 h-6 shrink-0 items-center rounded-full p-0.5 cursor-pointer transition-colors duration-200 ease-in-out focus:outline-none {{ $header_sticky ? 'bg-amber-500' : 'bg-slate-300 dark:bg-slate-700' }}"
                                        role="switch"
                                        aria-checked="{{ $header_sticky ? 'true' : 'false' }}"
                                        title="Alternar cabecera fija">
                                    <span class="inline-block w-5 h-5 rounded-full bg-white shadow-md transition-transform duration-200 ease-in-out pointer-events-none"
                                          style="transform: translateX({{ $header_sticky ? '20px' : '0px' }});"></span>
                                </button>
                            </div>

                            <!-- CONSTRUCTOR DE MENÚ DE NAVEGACIÓN (NIVEL 1 + NIVEL 2) -->
                            <div class="space-y-3 pt-2 border-t border-slate-200 dark:border-slate-800">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[14px] text-amber-500">menu_open</span>
                                            <span>Constructor de Menú</span>
                                        </label>
                                        <span class="text-[10px] text-slate-400">Renombra, reordena, filtra catálogo, crea submenús o vincula páginas</span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <button type="button" 
                                                wire:click="resetMenuToDefault" 
                                                wire:loading.attr="disabled"
                                                title="Restaurar enlaces originales con Inicio"
                                                class="px-2 py-1 rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 hover:bg-slate-100 dark:hover:bg-slate-800 text-[10px] text-slate-500 dark:text-slate-400 cursor-pointer transition flex items-center gap-1 disabled:opacity-50">
                                            <span wire:loading.remove wire:target="resetMenuToDefault" class="material-symbols-outlined text-[13px] text-slate-400">restart_alt</span>
                                            <span wire:loading wire:target="resetMenuToDefault" class="material-symbols-outlined text-[13px] text-amber-500 animate-spin">progress_activity</span>
                                            <span>Restaurar</span>
                                        </button>
                                        <button type="button" wire:click="addMenuItem"
                                                class="px-2.5 py-1 rounded bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-[10px] flex items-center gap-1 shadow-xs cursor-pointer transition">
                                            <span class="material-symbols-outlined text-[14px]">add</span>
                                            <span>Añadir Ítem</span>
                                        </button>
                                    </div>
                                </div>

                                @if(session()->has('menu_restored'))
                                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3500)" 
                                         class="p-2 rounded bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 dark:text-emerald-400 text-[11px] flex items-center justify-between transition-all">
                                        <div class="flex items-center gap-1.5">
                                            <span class="material-symbols-outlined text-[15px]">check_circle</span>
                                            <span class="font-medium">{{ session('menu_restored') }}</span>
                                        </div>
                                        <button type="button" @click="show = false" class="text-xs font-bold opacity-60 hover:opacity-100 cursor-pointer">&times;</button>
                                    </div>
                                @endif

                                <div class="space-y-2">
                                    @foreach($header_nav_links as $idx => $menuItem)
                                        @php
                                            $itemEnabled = $menuItem['enabled'] ?? true;
                                            $itemType = $menuItem['type'] ?? 'page';
                                            $itemChildren = $menuItem['children'] ?? [];
                                            $isOpenMenu = ($openMenuIndex === $idx);
                                            $resolvedHref = \App\Models\ThemeSetting::resolveMenuItemUrl($menuItem);
                                            $resolvedPathLabel = parse_url($resolvedHref, PHP_URL_PATH) ?: '/';
                                            if ($q = parse_url($resolvedHref, PHP_URL_QUERY)) {
                                                $resolvedPathLabel .= '?' . $q;
                                            }
                                            if ($f = parse_url($resolvedHref, PHP_URL_FRAGMENT)) {
                                                $resolvedPathLabel .= '#' . $f;
                                            }
                                            $typeBadgeLabel = match($itemType) {
                                                'page' => 'Página Sistema · ' . $resolvedPathLabel,
                                                'custom_page' => 'Página a Medida · ' . $resolvedPathLabel,
                                                'filter' => 'Filtro Catálogo · ' . $resolvedPathLabel,
                                                'anchor' => 'Ancla · ' . ($menuItem['anchor'] ?? '#'),
                                                'url' => 'URL · ' . ($menuItem['url'] ?: '#'),
                                                default => 'Enlace · ' . $resolvedPathLabel,
                                            };
                                        @endphp
                                        <div wire:key="menu-item-{{ $menuItem['id'] ?? $idx }}-{{ $menuRenderKey }}" class="rounded-lg border transition-all {{ $itemEnabled ? 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950' : 'border-slate-200/60 dark:border-slate-800/60 bg-slate-100/60 dark:bg-slate-900/40 opacity-60' }}">
                                            <!-- Cabecera compacta del ítem -->
                                            <div class="p-2 flex items-center justify-between gap-1.5">
                                                <div class="flex items-center gap-2 min-w-0 flex-1 cursor-pointer" wire:click="toggleOpenMenu({{ $idx }})">
                                                    <span class="w-5 h-5 rounded bg-slate-100 dark:bg-slate-800 text-slate-500 text-[10px] font-bold flex items-center justify-center shrink-0">
                                                        {{ $idx + 1 }}
                                                    </span>
                                                    <div class="min-w-0 flex-1">
                                                        <div class="flex items-center gap-1.5 flex-wrap">
                                                            <span class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate">{{ $menuItem['label'] ?: 'Sin título' }}</span>
                                                            @if(!empty($menuItem['badge']))
                                                                <span class="text-[8px] font-bold uppercase px-1.5 py-0.5 rounded bg-amber-500/20 text-amber-600 dark:text-amber-400 border border-amber-500/30">{{ $menuItem['badge'] }}</span>
                                                            @endif
                                                            @if(count($itemChildren) > 0)
                                                                <span class="text-[9px] px-1.5 py-0.5 rounded bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 font-semibold border border-indigo-500/20">
                                                                    {{ count($itemChildren) }} sub
                                                                </span>
                                                            @endif
                                                        </div>
                                                        <span class="text-[9px] text-slate-400 block truncate font-mono">{{ $typeBadgeLabel }}</span>
                                                    </div>
                                                </div>

                                                <!-- Acciones rápidas -->
                                                <div class="flex items-center gap-0.5 shrink-0">
                                                    <button type="button" wire:click="moveMenuItemUp({{ $idx }})" @if($idx === 0) disabled @endif
                                                            class="p-1 rounded hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 disabled:opacity-25 cursor-pointer" title="Subir">
                                                        <span class="material-symbols-outlined text-[15px]">keyboard_arrow_up</span>
                                                    </button>
                                                    <button type="button" wire:click="moveMenuItemDown({{ $idx }})" @if($idx === count($header_nav_links) - 1) disabled @endif
                                                            class="p-1 rounded hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 disabled:opacity-25 cursor-pointer" title="Bajar">
                                                        <span class="material-symbols-outlined text-[15px]">keyboard_arrow_down</span>
                                                    </button>
                                                    <button type="button" wire:click="toggleMenuItem({{ $idx }})"
                                                            class="p-1 rounded hover:bg-slate-100 dark:hover:bg-slate-800 {{ $itemEnabled ? 'text-amber-500' : 'text-slate-400' }} cursor-pointer" title="{{ $itemEnabled ? 'Ocultar enlace' : 'Mostrar enlace' }}">
                                                        <span class="material-symbols-outlined text-[15px]">{{ $itemEnabled ? 'visibility' : 'visibility_off' }}</span>
                                                    </button>
                                                    <button type="button" wire:click="toggleOpenMenu({{ $idx }})"
                                                            class="p-1 rounded hover:bg-slate-100 dark:hover:bg-slate-800 {{ $isOpenMenu ? 'text-amber-500 bg-amber-50 dark:bg-amber-950/40' : 'text-slate-500' }} cursor-pointer" title="Configurar destino y submenús">
                                                        <span class="material-symbols-outlined text-[15px]">{{ $isOpenMenu ? 'expand_less' : 'tune' }}</span>
                                                    </button>
                                                    <button type="button" wire:click="removeMenuItem({{ $idx }})"
                                                            class="p-1 rounded hover:bg-rose-50 dark:hover:bg-rose-950/50 text-slate-400 hover:text-rose-500 cursor-pointer" title="Eliminar ítem">
                                                        <span class="material-symbols-outlined text-[15px]">delete</span>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Panel desplegable de edición del ítem -->
                                            @if($isOpenMenu)
                                            <div class="p-3 pt-2 border-t border-slate-100 dark:border-slate-800/80 bg-slate-50/60 dark:bg-slate-900/40 space-y-3">
                                                <div class="grid grid-cols-3 gap-2">
                                                    <div class="col-span-2">
                                                        <label class="block text-[9px] font-bold uppercase text-slate-500 mb-1">Texto del Enlace</label>
                                                        <input type="text"
                                                               wire:model.live.debounce.350ms="header_nav_links.{{ $idx }}.label"
                                                               oninput="postUpdateHeaderFooter({ nav_item_update: { index: {{ $idx }}, id: '{{ $menuItem['id'] }}', label: this.value } })"
                                                               placeholder="Ej: Propiedades Exclusivas"
                                                               class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2 py-1.5 text-xs text-slate-900 dark:text-white focus:border-amber-500 focus:outline-none">
                                                    </div>
                                                    <div>
                                                        <label class="block text-[9px] font-bold uppercase text-slate-500 mb-1">Badge (Opcional)</label>
                                                        <input type="text"
                                                               wire:model.live.debounce.350ms="header_nav_links.{{ $idx }}.badge"
                                                               oninput="postUpdateHeaderFooter({ nav_item_update: { index: {{ $idx }}, id: '{{ $menuItem['id'] }}', badge: this.value } })"
                                                               placeholder="Ej: IA, VIP, NEW"
                                                               class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2 py-1.5 text-xs text-slate-900 dark:text-white focus:border-amber-500 focus:outline-none">
                                                    </div>
                                                </div>

                                                <!-- Selector de Tipo de Destino -->
                                                <div>
                                                    <label class="block text-[9px] font-bold uppercase text-slate-500 mb-1">Tipo de Destino al hacer Clic</label>
                                                    <select wire:model.live="header_nav_links.{{ $idx }}.type"
                                                            wire:change="updateMenuItemField({{ $idx }}, 'type', $event.target.value)"
                                                            class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2 py-1.5 text-xs text-slate-900 dark:text-white focus:border-amber-500 focus:outline-none cursor-pointer">
                                                        <option value="page">📄 Página del Sistema (Catálogo, Tasación, Contacto...)</option>
                                                        <option value="custom_page">✨ Página a Medida (Creada por ti)</option>
                                                        <option value="filter">🏠 Filtro Inteligente de Inmuebles (Ej: Áticos en Venta)</option>
                                                        <option value="anchor">⚓ Ancla a Sección de Portada (#seccion)</option>
                                                        <option value="url">🌐 Enlace Personalizado / URL Externa / WhatsApp</option>
                                                    </select>
                                                </div>

                                                <!-- Configuración según el Tipo de Destino -->
                                                @if($itemType === 'page')
                                                    <div>
                                                        <div class="flex items-center justify-between mb-1">
                                                            <label class="block text-[9px] font-bold uppercase text-slate-500">Seleccionar Página del Portal</label>
                                                            <span class="text-[9px] font-mono text-emerald-600 dark:text-emerald-400">Apunta a: {{ $resolvedPathLabel }}</span>
                                                        </div>
                                                        <select wire:model.live="header_nav_links.{{ $idx }}.page"
                                                                wire:change="updateMenuItemField({{ $idx }}, 'page', $event.target.value)"
                                                                class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2 py-1.5 text-xs text-slate-900 dark:text-white cursor-pointer">
                                                            <optgroup label="Páginas del Sistema">
                                                                <option value="home">Portada Principal (/)</option>
                                                                <option value="catalog">Catálogo de Propiedades (/propiedades)</option>
                                                                <option value="valuation">Valorador IA (/vender-valoracion-ia)</option>
                                                                <option value="neighborhoods">Guía de Zonas Prime (/zonas-prime)</option>
                                                                <option value="services">Servicios Inmobiliarios (/servicios)</option>
                                                                <option value="agency">Sobre La Agencia (/la-agencia)</option>
                                                                <option value="contact">Contacto y Oficinas (/contacto)</option>
                                                            </optgroup>
                                                            @if(count($customPagesMeta) > 0)
                                                                <optgroup label="Páginas a Medida">
                                                                    @foreach($customPagesMeta as $cpSlug => $cpData)
                                                                        <option value="custom:{{ $cpSlug }}">✨ {{ $cpData['title'] }} (/p/{{ $cpSlug }})</option>
                                                                    @endforeach
                                                                </optgroup>
                                                            @endif
                                                        </select>
                                                    </div>
                                                @elseif($itemType === 'custom_page')
                                                    <div class="space-y-1.5">
                                                        <div class="flex items-center justify-between">
                                                            <label class="block text-[9px] font-bold uppercase text-slate-500">Seleccionar Página a Medida</label>
                                                            <button type="button" wire:click="openCreatePageModal" class="text-[10px] text-amber-600 dark:text-amber-400 font-bold hover:underline cursor-pointer">
                                                                + Crear Nueva Página
                                                            </button>
                                                        </div>
                                                        @if(count($customPagesMeta) > 0)
                                                            <select wire:model.live="header_nav_links.{{ $idx }}.custom_page_slug"
                                                                    wire:change="updateMenuItemField({{ $idx }}, 'custom_page_slug', $event.target.value)"
                                                                    class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2 py-1.5 text-xs text-slate-900 dark:text-white cursor-pointer">
                                                                <option value="">-- Elige una página --</option>
                                                                @foreach($customPagesMeta as $cpSlug => $cpData)
                                                                    <option value="{{ $cpSlug }}">{{ $cpData['title'] }} (/p/{{ $cpSlug }})</option>
                                                                @endforeach
                                                            </select>
                                                        @else
                                                            <div class="p-2 rounded bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800 text-[10px] text-amber-800 dark:text-amber-300 flex items-center justify-between">
                                                                <span>Aún no has creado páginas a medida.</span>
                                                                <button type="button" wire:click="openCreatePageModal" class="px-2 py-0.5 rounded bg-amber-500 text-slate-950 font-bold cursor-pointer">Crear ahora</button>
                                                            </div>
                                                        @endif
                                                    </div>
                                                @elseif($itemType === 'filter')
                                                    <div class="p-2.5 rounded bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 space-y-2">
                                                        <div class="flex items-center justify-between">
                                                            <span class="text-[9px] font-bold uppercase text-amber-600 dark:text-amber-400 block">Parámetros del Filtro Automático</span>
                                                            <span class="text-[9px] font-mono text-emerald-600 dark:text-emerald-400 truncate max-w-[140px]">{{ $resolvedPathLabel }}</span>
                                                        </div>
                                                        <div class="grid grid-cols-2 gap-2">
                                                            <div>
                                                                <label class="block text-[9px] text-slate-500 mb-0.5">Operación</label>
                                                                <select wire:model.live="header_nav_links.{{ $idx }}.filter_operation"
                                                                        wire:change="updateMenuItemField({{ $idx }}, 'filter_operation', $event.target.value)"
                                                                        class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-[11px] text-slate-900 dark:text-white cursor-pointer">
                                                                    <option value="">Todas (Venta y Alquiler)</option>
                                                                    <option value="venta">Solo Venta</option>
                                                                    <option value="alquiler">Solo Alquiler</option>
                                                                </select>
                                                            </div>
                                                            <div>
                                                                <label class="block text-[9px] text-slate-500 mb-0.5">Tipología</label>
                                                                <select wire:model.live="header_nav_links.{{ $idx }}.filter_type"
                                                                        wire:change="updateMenuItemField({{ $idx }}, 'filter_type', $event.target.value)"
                                                                        class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-[11px] text-slate-900 dark:text-white cursor-pointer">
                                                                    <option value="">Todas las tipologías</option>
                                                                    <option value="piso">Pisos</option>
                                                                    <option value="atico">Áticos</option>
                                                                    <option value="chalet">Chalets / Villas</option>
                                                                    <option value="duplex">Dúplex</option>
                                                                    <option value="edificio">Edificios / Inversión</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <label class="block text-[9px] text-slate-500 mb-0.5">Zona / Ciudad / Palabra Clave (Opcional)</label>
                                                            <input type="text" wire:model.live.debounce.400ms="header_nav_links.{{ $idx }}.filter_location"
                                                                   placeholder="Ej: Salamanca, Recoletos, Marbella..."
                                                                   class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-[11px] text-slate-900 dark:text-white">
                                                        </div>
                                                    </div>
                                                @elseif($itemType === 'anchor')
                                                    <div>
                                                        <label class="block text-[9px] font-bold uppercase text-slate-500 mb-1">Sección Ancla de destino</label>
                                                        <select wire:model.live="header_nav_links.{{ $idx }}.anchor"
                                                                wire:change="updateMenuItemField({{ $idx }}, 'anchor', $event.target.value)"
                                                                class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2 py-1.5 text-xs text-slate-900 dark:text-white cursor-pointer">
                                                            <option value="#section-featured_properties">Propiedades Destacadas (#section-featured_properties)</option>
                                                            <option value="#section-ai_valuation">Tasación IA (#section-ai_valuation)</option>
                                                            <option value="#section-neighborhood_guides">Zonas Prime (#section-neighborhood_guides)</option>
                                                            <option value="#section-services_grid">Servicios (#section-services_grid)</option>
                                                            <option value="#section-mortgage_calculator">Calculadora Hipotecaria (#section-mortgage_calculator)</option>
                                                            <option value="#section-roi_simulator">Simulador de Inversión (#section-roi_simulator)</option>
                                                            <option value="#section-team_carousel">Equipo de Asesores (#section-team_carousel)</option>
                                                            <option value="#section-testimonials">Testimonios (#section-testimonials)</option>
                                                            <option value="#section-faq_accordion">Preguntas Frecuentes (#section-faq_accordion)</option>
                                                            <option value="#section-seller_lead_banner">Captación de Propietarios (#section-seller_lead_banner)</option>
                                                        </select>
                                                    </div>
                                                @elseif($itemType === 'url')
                                                    <div class="space-y-2">
                                                        <div>
                                                            <label class="block text-[9px] font-bold uppercase text-slate-500 mb-1">URL de Destino (https://, mailto:, tel:)</label>
                                                            <input type="text" wire:model.live.debounce.400ms="header_nav_links.{{ $idx }}.url"
                                                                   placeholder="https://wa.me/34600000000 o https://blog.tuagencia.es"
                                                                   class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2 py-1.5 text-xs text-slate-900 dark:text-white">
                                                        </div>
                                                    </div>
                                                @endif

                                                <label class="flex items-center justify-between pt-1 cursor-pointer">
                                                    <span class="text-[10px] text-slate-600 dark:text-slate-400">Abrir en nueva pestaña (target="_blank")</span>
                                                    <input type="checkbox" wire:model.live="header_nav_links.{{ $idx }}.target_blank"
                                                           wire:change="updateMenuItemField({{ $idx }}, 'target_blank', $event.target.checked)"
                                                           class="rounded text-amber-500">
                                                </label>

                                                <!-- SUBMENÚ DESPLEGABLE (NIVEL 2 - DROPDOWN) -->
                                                <div class="pt-2.5 border-t border-slate-200 dark:border-slate-800 space-y-2">
                                                    <div class="flex items-center justify-between">
                                                        <span class="text-[10px] font-bold uppercase tracking-wider text-indigo-600 dark:text-indigo-400 flex items-center gap-1">
                                                            <span class="material-symbols-outlined text-[14px]">account_tree</span>
                                                            <span>Submenú Desplegable ({{ count($itemChildren) }})</span>
                                                        </span>
                                                        <button type="button" wire:click="addSubMenuItem({{ $idx }})"
                                                                class="px-2 py-0.5 rounded bg-indigo-500/10 hover:bg-indigo-500/20 text-indigo-600 dark:text-indigo-300 border border-indigo-500/30 font-bold text-[10px] cursor-pointer transition">
                                                            + Añadir Sub-enlace
                                                        </button>
                                                    </div>

                                                    @if(count($itemChildren) > 0)
                                                        <div class="space-y-2 pl-2 border-l-2 border-indigo-500/30">
                                                            @foreach($itemChildren as $subIdx => $childItem)
                                                                @php $subType = $childItem['type'] ?? 'page'; @endphp
                                                                <div wire:key="subitem-{{ $childItem['id'] ?? $subIdx }}" class="p-2 rounded bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 space-y-2">
                                                                    <div class="flex items-center justify-between gap-1.5">
                                                                        <input type="text"
                                                                               wire:model.live.debounce.350ms="header_nav_links.{{ $idx }}.children.{{ $subIdx }}.label"
                                                                               oninput="postUpdateHeaderFooter({ nav_subitem_update: { parentIndex: {{ $idx }}, childIndex: {{ $subIdx }}, id: '{{ $childItem['id'] }}', label: this.value } })"
                                                                               placeholder="Título del sub-enlace"
                                                                               class="flex-1 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-[11px] font-semibold text-slate-900 dark:text-white">
                                                                        <input type="text"
                                                                               wire:model.live.debounce.350ms="header_nav_links.{{ $idx }}.children.{{ $subIdx }}.badge"
                                                                               placeholder="Badge"
                                                                               class="w-14 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-1.5 py-1 text-[10px] text-slate-900 dark:text-white">
                                                                        <div class="flex items-center">
                                                                            <button type="button" wire:click="moveSubMenuItemUp({{ $idx }}, {{ $subIdx }})" @if($subIdx === 0) disabled @endif class="p-0.5 text-slate-400 hover:text-slate-700 disabled:opacity-25 cursor-pointer">
                                                                                <span class="material-symbols-outlined text-[14px]">arrow_upward</span>
                                                                            </button>
                                                                            <button type="button" wire:click="moveSubMenuItemDown({{ $idx }}, {{ $subIdx }})" @if($subIdx === count($itemChildren) - 1) disabled @endif class="p-0.5 text-slate-400 hover:text-slate-700 disabled:opacity-25 cursor-pointer">
                                                                                <span class="material-symbols-outlined text-[14px]">arrow_downward</span>
                                                                            </button>
                                                                            <button type="button" wire:click="removeSubMenuItem({{ $idx }}, {{ $subIdx }})" class="p-0.5 text-slate-400 hover:text-rose-500 cursor-pointer">
                                                                                <span class="material-symbols-outlined text-[14px]">close</span>
                                                                            </button>
                                                                        </div>
                                                                    </div>

                                                                    <div class="grid grid-cols-2 gap-1.5">
                                                                        <select wire:model.live="header_nav_links.{{ $idx }}.children.{{ $subIdx }}.type"
                                                                                wire:change="updateSubMenuItemField({{ $idx }}, {{ $subIdx }}, 'type', $event.target.value)"
                                                                                class="bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-1.5 py-1 text-[10px] text-slate-900 dark:text-white cursor-pointer">
                                                                            <option value="page">Página Sistema</option>
                                                                            <option value="custom_page">Página a Medida</option>
                                                                            <option value="filter">Filtro Catálogo</option>
                                                                            <option value="anchor">Ancla #Sección</option>
                                                                            <option value="url">URL Externa</option>
                                                                        </select>

                                                                        @if($subType === 'page')
                                                                            <select wire:model.live="header_nav_links.{{ $idx }}.children.{{ $subIdx }}.page"
                                                                                    wire:change="updateSubMenuItemField({{ $idx }}, {{ $subIdx }}, 'page', $event.target.value)"
                                                                                    class="bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-1.5 py-1 text-[10px] text-slate-900 dark:text-white cursor-pointer">
                                                                                <optgroup label="Páginas del Sistema">
                                                                                    <option value="catalog">Catálogo</option>
                                                                                    <option value="valuation">Valoración IA</option>
                                                                                    <option value="neighborhoods">Zonas Prime</option>
                                                                                    <option value="services">Servicios</option>
                                                                                    <option value="agency">La Agencia</option>
                                                                                    <option value="contact">Contacto</option>
                                                                                    <option value="home">Portada</option>
                                                                                </optgroup>
                                                                                @if(count($customPagesMeta) > 0)
                                                                                    <optgroup label="Páginas a Medida">
                                                                                        @foreach($customPagesMeta as $cpSlug => $cpData)
                                                                                            <option value="custom:{{ $cpSlug }}">✨ {{ $cpData['title'] }}</option>
                                                                                        @endforeach
                                                                                    </optgroup>
                                                                                @endif
                                                                            </select>
                                                                        @elseif($subType === 'custom_page')
                                                                            <select wire:model.live="header_nav_links.{{ $idx }}.children.{{ $subIdx }}.custom_page_slug"
                                                                                    wire:change="updateSubMenuItemField({{ $idx }}, {{ $subIdx }}, 'custom_page_slug', $event.target.value)"
                                                                                    class="bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-1.5 py-1 text-[10px] text-slate-900 dark:text-white cursor-pointer">
                                                                                <option value="">-- Elegir página --</option>
                                                                                @foreach($customPagesMeta as $cpSlug => $cpData)
                                                                                    <option value="{{ $cpSlug }}">{{ $cpData['title'] }}</option>
                                                                                @endforeach
                                                                            </select>
                                                                        @elseif($subType === 'anchor')
                                                                            <select wire:model.live="header_nav_links.{{ $idx }}.children.{{ $subIdx }}.anchor"
                                                                                    wire:change="updateSubMenuItemField({{ $idx }}, {{ $subIdx }}, 'anchor', $event.target.value)"
                                                                                    class="bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-1.5 py-1 text-[10px] text-slate-900 dark:text-white cursor-pointer">
                                                                                <option value="#section-featured_properties">Destacadas</option>
                                                                                <option value="#section-ai_valuation">Tasación IA</option>
                                                                                <option value="#section-neighborhood_guides">Zonas Prime</option>
                                                                                <option value="#section-services_grid">Servicios</option>
                                                                                <option value="#section-mortgage_calculator">Hipoteca</option>
                                                                                <option value="#section-roi_simulator">Simulador ROI</option>
                                                                                <option value="#section-team_carousel">Equipo</option>
                                                                                <option value="#section-faq_accordion">FAQs</option>
                                                                            </select>
                                                                        @elseif($subType === 'url')
                                                                            <input type="text" wire:model.live.debounce.400ms="header_nav_links.{{ $idx }}.children.{{ $subIdx }}.url"
                                                                                   placeholder="https://..."
                                                                                   class="bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-1.5 py-1 text-[10px] text-slate-900 dark:text-white">
                                                                        @endif
                                                                    </div>

                                                                    @if($subType === 'filter')
                                                                        <div class="grid grid-cols-3 gap-1 pt-1">
                                                                            <select wire:model.live="header_nav_links.{{ $idx }}.children.{{ $subIdx }}.filter_operation"
                                                                                    wire:change="updateSubMenuItemField({{ $idx }}, {{ $subIdx }}, 'filter_operation', $event.target.value)"
                                                                                    class="bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-1 py-1 text-[10px] text-slate-900 dark:text-white cursor-pointer">
                                                                                <option value="">Venta/Alq.</option>
                                                                                <option value="venta">Venta</option>
                                                                                <option value="alquiler">Alquiler</option>
                                                                            </select>
                                                                            <select wire:model.live="header_nav_links.{{ $idx }}.children.{{ $subIdx }}.filter_type"
                                                                                    wire:change="updateSubMenuItemField({{ $idx }}, {{ $subIdx }}, 'filter_type', $event.target.value)"
                                                                                    class="bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-1 py-1 text-[10px] text-slate-900 dark:text-white cursor-pointer">
                                                                                <option value="">Tipología</option>
                                                                                <option value="piso">Pisos</option>
                                                                                <option value="atico">Áticos</option>
                                                                                <option value="chalet">Chalets</option>
                                                                                <option value="duplex">Dúplex</option>
                                                                                <option value="edificio">Edificios</option>
                                                                            </select>
                                                                            <input type="text" wire:model.live.debounce.400ms="header_nav_links.{{ $idx }}.children.{{ $subIdx }}.filter_location"
                                                                                   placeholder="Zona..."
                                                                                   class="bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-1.5 py-1 text-[10px] text-slate-900 dark:text-white">
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @else
                                                        <p class="text-[10px] text-slate-400 italic">Sin sub-enlaces. Pulsa "+ Añadir Sub-enlace" para convertir este ítem en un menú desplegable.</p>
                                                    @endif
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                    @endforeach

                                    @if(count($header_nav_links) === 0)
                                        <div class="p-4 text-center rounded-lg border border-dashed border-slate-300 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-900/40 text-slate-400">
                                            <span class="material-symbols-outlined text-[22px] text-amber-500 mb-1">menu_open</span>
                                            <p class="text-xs font-bold text-slate-700 dark:text-slate-300">Menú sin enlaces</p>
                                            <p class="text-[10px] text-slate-400 mt-0.5">Has eliminado todos los ítems de navegación. Usa <strong>«Añadir Ítem»</strong> para crear uno nuevo o <strong>«Restaurar»</strong> para recuperar los originales.</p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Teléfono de Contacto en Cabecera -->
                            <div class="space-y-2 pt-2 border-t border-slate-200 dark:border-slate-800">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[14px] text-amber-500">call</span>
                                            <span>Teléfono de Contacto</span>
                                        </label>
                                        <span class="text-[10px] text-slate-400">Visible en la barra superior junto al botón de acción</span>
                                    </div>
                                    <button type="button" 
                                            wire:click="toggleHeaderShowPhone"
                                            onclick="postUpdateHeaderFooter({ header_show_phone: {{ $header_show_phone ? 'false' : 'true' }} })"
                                            class="relative inline-flex w-10 h-5 shrink-0 items-center rounded-full p-0.5 cursor-pointer transition-colors duration-200 ease-in-out focus:outline-none {{ $header_show_phone ? 'bg-amber-500' : 'bg-slate-300 dark:bg-slate-700' }}"
                                            role="switch"
                                            aria-checked="{{ $header_show_phone ? 'true' : 'false' }}"
                                            title="Mostrar u ocultar teléfono en cabecera">
                                        <span class="inline-block w-4 h-4 rounded-full bg-white shadow-md transition-transform duration-200 ease-in-out pointer-events-none"
                                              style="transform: translateX({{ $header_show_phone ? '20px' : '0px' }});"></span>
                                    </button>
                                </div>

                                @if($header_show_phone)
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400">
                                            <span class="material-symbols-outlined text-[15px]">phone</span>
                                        </span>
                                        <input type="text" 
                                               wire:model.live.debounce.300ms="header_phone" 
                                               oninput="postUpdateHeaderFooter({ header_phone: this.value })"
                                               placeholder="+34 915 780 120"
                                               class="w-full pl-8 pr-2.5 py-1.5 bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded text-xs text-slate-900 dark:text-white focus:outline-none focus:border-amber-500 shadow-xs font-medium">
                                    </div>
                                @else
                                    <div class="p-2 rounded bg-slate-50 dark:bg-slate-950/60 border border-slate-200/60 dark:border-slate-800 text-[10px] text-slate-400 italic flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[13px] text-slate-400">visibility_off</span>
                                        <span>El teléfono de contacto está oculto en la cabecera superior.</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Botón CTA de Cabecera -->
                            <div class="space-y-2.5 pt-2 border-t border-slate-200 dark:border-slate-800">
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Botón de Llamada a la Acción (CTA)</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <span class="block text-[10px] text-slate-500 mb-1">Texto del Botón</span>
                                        <input type="text" 
                                               wire:model.live.debounce.300ms="header_cta_text" 
                                               oninput="postUpdateHeaderFooter({ header_cta_text: this.value })"
                                               placeholder="Vender Inmueble"
                                               class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-amber-500 shadow-xs">
                                    </div>
                                    <div>
                                        <span class="block text-[10px] text-slate-500 mb-1">Destino del Clic</span>
                                        <select wire:model.live="header_cta_action" 
                                                class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2 py-1.5 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-amber-500 shadow-xs cursor-pointer">
                                            <optgroup label="Páginas del Sistema">
                                                <option value="valuation">Valoración IA (/valoracion)</option>
                                                <option value="contact">Formulario Contacto (/contacto)</option>
                                                <option value="catalog">Catálogo Inmuebles (/propiedades)</option>
                                                <option value="services">Servicios (/servicios)</option>
                                                <option value="agency">La Agencia (/la-agencia)</option>
                                                <option value="neighborhoods">Zonas Prime (/zonas)</option>
                                            </optgroup>
                                            @if(count($customPagesMeta) > 0)
                                                <optgroup label="Páginas a Medida">
                                                    @foreach($customPagesMeta as $cpSlug => $cpData)
                                                        <option value="custom:{{ $cpSlug }}">{{ $cpData['title'] }} (/p/{{ $cpSlug }})</option>
                                                    @endforeach
                                                </optgroup>
                                            @endif
                                            <optgroup label="Acción Directa">
                                                <option value="whatsapp">WhatsApp Directo Agencia</option>
                                                <option value="phone">Llamada Telefónica</option>
                                                <option value="custom_url">URL Personalizada...</option>
                                            </optgroup>
                                        </select>
                                    </div>
                                </div>
                                @if($header_cta_action === 'custom_url')
                                    <div>
                                        <span class="block text-[10px] text-slate-500 mb-1">URL Personalizada del Botón CTA</span>
                                        <input type="text"
                                               wire:model.live.debounce.350ms="header_cta_custom_url"
                                               oninput="postUpdateHeaderFooter({ header_cta_action: this.value })"
                                               placeholder="https://calendly.com/tu-agencia o /p/inversores"
                                               class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-amber-500 shadow-xs">
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- 2. PIE DE PÁGINA PRO (FOOTER MODULAR, ARQUETIPOS Y LEGALES - ACORDEÓN INDEPENDIENTE) -->
                    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-xs overflow-hidden transition-all">
                        <!-- Cabecera del Acordeón -->
                        <button type="button" 
                                @click="toggle('openFooterSection'); if (openFooterSection) { scrollIframeToFooter(); }"
                                class="w-full p-3.5 flex items-center justify-between text-left hover:bg-slate-50 dark:hover:bg-slate-800/60 transition cursor-pointer select-none">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-7 h-7 rounded-lg bg-indigo-500/10 text-indigo-500 flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[17px]">footprint</span>
                                </span>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <span class="text-xs font-bold text-slate-900 dark:text-white">Pie de Página Pro (Footer Builder)</span>
                                        <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-indigo-500/15 text-indigo-600 dark:text-indigo-400 border border-indigo-500/30">
                                            {{ count($footer_blocks) }} bloques
                                        </span>
                                        <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700">
                                            {{ match($footer_layout_preset) {
                                                'monumental' => 'Editorial',
                                                'minimal_centered' => 'Minimalista',
                                                'asymmetric_split' => 'Asimétrico',
                                                default => 'Cuadrícula'
                                            } }}
                                        </span>
                                    </div>
                                    <span class="text-[10px] text-slate-400 block truncate">Columnas, arquetipos, fondos, franja pre-footer y cláusulas legales</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-1 shrink-0 ml-2">
                                <span class="material-symbols-outlined text-[20px] text-slate-400 transition-transform duration-200"
                                      :class="openFooterSection ? 'rotate-180 text-amber-500' : ''">
                                    keyboard_arrow_down
                                </span>
                            </div>
                        </button>

                        <!-- Contenido del Acordeón de Pie de Página -->
                        <div x-show="openFooterSection" x-collapse class="p-3.5 pt-2 border-t border-slate-100 dark:border-slate-800/80 space-y-4">
                            <!-- Selector de Sub-Pestañas del Footer -->
                            <div class="grid grid-cols-3 gap-1 p-1 bg-slate-200/70 dark:bg-slate-950 rounded-lg text-[11px] font-semibold">
                                <button type="button" @click="setTab('blocks'); scrollIframeToFooter();" :class="footerTab === 'blocks' ? 'bg-white dark:bg-slate-800 text-amber-600 dark:text-amber-400 shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'" class="py-1.5 px-2 rounded-md transition text-center cursor-pointer">
                                    Bloques ({{ count($footer_blocks) }})
                                </button>
                                <button type="button" @click="setTab('layout'); scrollIframeToFooter();" :class="footerTab === 'layout' ? 'bg-white dark:bg-slate-800 text-amber-600 dark:text-amber-400 shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'" class="py-1.5 px-2 rounded-md transition text-center cursor-pointer">
                                    Arquetipo & Fondo
                                </button>
                                <button type="button" @click="setTab('legal'); scrollIframeToFooter();" :class="footerTab === 'legal' ? 'bg-white dark:bg-slate-800 text-amber-600 dark:text-amber-400 shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'" class="py-1.5 px-2 rounded-md transition text-center cursor-pointer">
                                    Legales & RGPD
                                </button>
                            </div>

                            <!-- ========================================================= -->
                            <!-- SUB-PESTAÑA 1: GESTIÓN DE BLOQUES LIBRES                  -->
                            <!-- ========================================================= -->
                            <div x-show="footerTab === 'blocks'" class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Bloques del Pie de Página</label>
                                    
                                    <div class="flex items-center gap-1.5">
                                        <!-- Botón Rápido: Cargar 4 Columnas -->
                                        <button type="button" 
                                                wire:click="restoreDefaultFooterBlocks" 
                                                title="Generar o restaurar la cuadrícula de 4 columnas recomendadas" 
                                                class="px-2 py-1 rounded bg-slate-200 dark:bg-slate-800 hover:bg-amber-500/20 text-slate-700 dark:text-slate-300 hover:text-amber-600 dark:hover:text-amber-400 border border-slate-300 dark:border-slate-700 font-bold text-[10px] flex items-center gap-1 transition cursor-pointer">
                                            <span class="material-symbols-outlined text-[14px] text-amber-500">magic_button</span>
                                            <span>4 Columnas (1 Clic)</span>
                                        </button>

                                        <!-- Menú Desplegable: Añadir Bloque -->
                                        <div x-data="{ addOpen: false }" class="relative">
                                            <button type="button" @click="addOpen = !addOpen" class="px-2 py-1 rounded bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-[10px] flex items-center gap-1 shadow-xs cursor-pointer">
                                                <span class="material-symbols-outlined text-[14px]">add</span>
                                                <span>Añadir Bloque</span>
                                            </button>
                                            <div x-show="addOpen" @click.outside="addOpen = false" x-cloak class="absolute right-0 top-full mt-1 w-56 bg-white dark:bg-slate-900 rounded-lg shadow-xl border border-slate-200 dark:border-slate-800 py-1.5 z-50 text-xs">
                                                <button type="button" wire:click="restoreDefaultFooterBlocks" @click="addOpen = false" class="w-full text-left px-3 py-2 bg-amber-500/10 hover:bg-amber-500/20 flex items-center gap-2 text-amber-700 dark:text-amber-300 font-bold border-b border-slate-200 dark:border-slate-800 cursor-pointer">
                                                    <span class="material-symbols-outlined text-amber-500 text-[16px]">magic_button</span>
                                                    <span>Cargar 4 Columnas Base</span>
                                                </button>
                                                <button type="button" wire:click="addFooterBlock('brand_bio')" @click="addOpen = false" class="w-full text-left px-3 py-2 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center gap-2 text-slate-800 dark:text-slate-200 cursor-pointer">
                                                    <span class="material-symbols-outlined text-amber-500 text-[16px]">verified</span>
                                                    <span>Marca & Manifiesto</span>
                                                </button>
                                                <button type="button" wire:click="addFooterBlock('nav_menu')" @click="addOpen = false" class="w-full text-left px-3 py-2 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center gap-2 text-slate-800 dark:text-slate-200 cursor-pointer">
                                                    <span class="material-symbols-outlined text-amber-500 text-[16px]">menu</span>
                                                    <span>Menú de Enlaces</span>
                                                </button>
                                                <button type="button" wire:click="addFooterBlock('contact_hq')" @click="addOpen = false" class="w-full text-left px-3 py-2 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center gap-2 text-slate-800 dark:text-slate-200 cursor-pointer">
                                                    <span class="material-symbols-outlined text-amber-500 text-[16px]">domain</span>
                                                    <span>Sede & Contacto</span>
                                                </button>
                                                <button type="button" wire:click="addFooterBlock('newsletter_vip')" @click="addOpen = false" class="w-full text-left px-3 py-2 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center gap-2 text-slate-800 dark:text-slate-200 cursor-pointer">
                                                    <span class="material-symbols-outlined text-amber-500 text-[16px]">mail</span>
                                                    <span>Club Inversores / Newsletter</span>
                                                </button>
                                                <button type="button" wire:click="addFooterBlock('custom_text')" @click="addOpen = false" class="w-full text-left px-3 py-2 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center gap-2 text-slate-800 dark:text-slate-200 cursor-pointer">
                                                    <span class="material-symbols-outlined text-amber-500 text-[16px]">notes</span>
                                                    <span>Texto Libre / Nota Legal</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Lista de Bloques (Acordeón Reordenable) -->
                                <div class="space-y-2">
                                    @forelse($footer_blocks as $bIdx => $fb)
                                        @php $bType = $fb['type'] ?? 'custom_text'; @endphp
                                        <div wire:key="footer-block-row-{{ $fb['id'] ?? $bIdx }}" class="rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 p-2.5 space-y-2 shadow-xs transition">
                                            <!-- Cabecera del Bloque con Controles -->
                                            <div class="flex items-center justify-between gap-2">
                                                <div class="flex items-center space-x-2 flex-1 cursor-pointer min-w-0" @click="toggleBlock({{ $bIdx }})">
                                                    <span class="w-5 h-5 rounded bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-[10px] font-bold flex items-center justify-center shrink-0">
                                                        {{ $bIdx + 1 }}
                                                    </span>
                                                    <span class="material-symbols-outlined text-[17px] text-amber-500 shrink-0">
                                                        @if($bType === 'brand_bio') verified
                                                        @elseif($bType === 'nav_menu') list
                                                        @elseif($bType === 'contact_hq') location_on
                                                        @elseif($bType === 'newsletter_vip') mark_email_read
                                                        @else description @endif
                                                    </span>
                                                    <strong class="text-xs font-bold text-slate-900 dark:text-white truncate">
                                                        {{ $fb['title'] ?? 'Bloque ' . ($bIdx + 1) }}
                                                    </strong>
                                                </div>

                                                <div class="flex items-center space-x-1 shrink-0">
                                                    <!-- Reordenar Arriba / Abajo -->
                                                    @if($bIdx > 0)
                                                        <button type="button" wire:click="moveFooterBlock({{ $bIdx }}, 'up')" class="p-1 rounded text-slate-400 hover:text-slate-700 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer" title="Mover a la izquierda">
                                                            <span class="material-symbols-outlined text-[15px]">arrow_upward</span>
                                                        </button>
                                                    @endif
                                                    @if($bIdx < count($footer_blocks) - 1)
                                                        <button type="button" wire:click="moveFooterBlock({{ $bIdx }}, 'down')" class="p-1 rounded text-slate-400 hover:text-slate-700 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer" title="Mover a la derecha">
                                                            <span class="material-symbols-outlined text-[15px]">arrow_downward</span>
                                                        </button>
                                                    @endif

                                                    <!-- Desplegar / Contraer -->
                                                    <button type="button" @click="toggleBlock({{ $bIdx }})" class="p-1 rounded text-slate-400 hover:text-slate-700 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer">
                                                        <span class="material-symbols-outlined text-[16px]" x-text="openBlock === {{ $bIdx }} ? 'expand_less' : 'expand_more'"></span>
                                                    </button>

                                                    <!-- Eliminar Bloque -->
                                                    <button type="button" wire:click="removeFooterBlock({{ $bIdx }})" class="p-1 rounded text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-950/60 cursor-pointer" title="Eliminar bloque">
                                                        <span class="material-symbols-outlined text-[15px]">delete</span>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Campos Específicos del Bloque (Acordeón) -->
                                            <div x-show="openBlock === {{ $bIdx }}" x-cloak class="pt-2 border-t border-slate-100 dark:border-slate-800/80 space-y-2 text-xs">
                                                <!-- Título del Bloque -->
                                                <div>
                                                    <label class="block text-[10px] font-bold uppercase text-slate-400 mb-0.5">Título del Bloque</label>
                                                    <input type="text" 
                                                           wire:model.live.debounce.300ms="footer_blocks.{{ $bIdx }}.title" 
                                                           class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1 text-xs text-slate-800 dark:text-slate-200">
                                                </div>

                                                <!-- 1. Campos para Marca & Bio -->
                                                @if($bType === 'brand_bio')
                                                    <div>
                                                        <label class="block text-[10px] font-bold uppercase text-slate-400 mb-0.5">Texto Editorial / Manifiesto</label>
                                                        <textarea rows="3" 
                                                                  wire:model.live.debounce.300ms="footer_blocks.{{ $bIdx }}.bio_text" 
                                                                  class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1 text-xs text-slate-800 dark:text-slate-200"></textarea>
                                                    </div>

                                                    <!-- Checkbox y Enlace a Acreditaciones Oficiales -->
                                                    <div class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 space-y-2 mt-2">
                                                        <div class="flex items-center justify-between">
                                                            <div>
                                                                <label class="text-[11px] font-semibold text-slate-700 dark:text-slate-200 block">Mostrar Acreditaciones Oficiales</label>
                                                                <span class="text-[10px] text-slate-400 block">Muestra CIF, COAPI y RAIN en este bloque</span>
                                                            </div>
                                                            <input type="checkbox" 
                                                                   wire:model.live="footer_blocks.{{ $bIdx }}.show_accreditations" 
                                                                   class="rounded text-amber-500 focus:ring-0 cursor-pointer">
                                                        </div>

                                                        @if(filter_var($fb['show_accreditations'] ?? true, FILTER_VALIDATE_BOOLEAN))
                                                            <div class="pt-2 border-t border-slate-200 dark:border-slate-800 space-y-1.5">
                                                                <div class="flex items-center gap-1.5 text-emerald-600 dark:text-emerald-400 font-semibold text-[10px]">
                                                                    <span class="material-symbols-outlined text-[13px]">verified</span>
                                                                    <span>Acreditaciones Oficiales Activas:</span>
                                                                </div>
                                                                <div class="pl-2 font-mono text-[10px] text-slate-700 dark:text-slate-300 space-y-0.5 bg-white dark:bg-slate-950 p-2 rounded border border-slate-200 dark:border-slate-800">
                                                                    <p><span class="text-slate-400">CIF / NIF:</span> {{ !empty($cif_nif) ? $cif_nif : ($currentAgency->cif_nif ?? 'B-87654321') }}</p>
                                                                    @if(!empty($coapi_number))
                                                                        <p><span class="text-slate-400">COAPI:</span> {{ $coapi_number }}</p>
                                                                    @endif
                                                                    @if(!empty($rain_number))
                                                                        <p><span class="text-slate-400">RAIN:</span> {{ $rain_number }}</p>
                                                                    @endif
                                                                    @if($show_pbc_badge)
                                                                        <p class="text-amber-600 dark:text-amber-400 font-sans text-[9px] flex items-center gap-1 pt-0.5">
                                                                            <span class="material-symbols-outlined text-[12px]">shield</span>
                                                                            <span>Protocolo Notarial PBC · Ley 10/2010</span>
                                                                        </p>
                                                                    @endif
                                                                </div>
                                                                <p class="text-[9px] text-slate-400 dark:text-slate-500 italic">
                                                                    Para modificar estos números oficiales, edítalos desde: <strong class="text-slate-600 dark:text-slate-300">Identidad Visual &amp; Marca &gt; Garantía Jurídica</strong>.
                                                                </p>
                                                            </div>
                                                        @endif
                                                    </div>

                                                    <!-- Checkbox e Iconos Sociales -->
                                                    <div class="p-2.5 rounded-lg bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 space-y-2.5 mt-2">
                                                        <div class="flex items-center justify-between">
                                                            <div>
                                                                <label class="text-[11px] font-semibold text-slate-700 dark:text-slate-200 block">Mostrar Iconos Sociales</label>
                                                                <span class="text-[10px] text-slate-400 block">Accesos directos (WhatsApp, Instagram, LinkedIn)</span>
                                                            </div>
                                                            <input type="checkbox" 
                                                                   wire:model.live="footer_blocks.{{ $bIdx }}.show_social" 
                                                                   class="rounded text-amber-500 focus:ring-0 cursor-pointer">
                                                        </div>

                                                        @if(filter_var($fb['show_social'] ?? true, FILTER_VALIDATE_BOOLEAN))
                                                            <div class="pt-2 border-t border-slate-200 dark:border-slate-800 space-y-2">
                                                                <span class="text-[10px] text-slate-400 block">Enlaces sociales (opcional, por defecto usa los de Marca):</span>
                                                                <div class="grid grid-cols-1 gap-2">
                                                                    <div>
                                                                        <label class="block text-[10px] font-bold uppercase text-slate-400 mb-0.5">WhatsApp</label>
                                                                        <input type="text" 
                                                                               wire:model.live.debounce.300ms="footer_blocks.{{ $bIdx }}.whatsapp_number" 
                                                                               placeholder="{{ $whatsapp_number ?? '+34 600 11 22 33' }}" 
                                                                               class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1 text-xs text-slate-800 dark:text-slate-200">
                                                                    </div>
                                                                    <div>
                                                                        <label class="block text-[10px] font-bold uppercase text-slate-400 mb-0.5">Instagram (@ o URL)</label>
                                                                        <input type="text" 
                                                                               wire:model.live.debounce.300ms="footer_blocks.{{ $bIdx }}.instagram_url" 
                                                                               placeholder="{{ $instagram_url ?? '@agencia_luxury' }}" 
                                                                               class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1 text-xs text-slate-800 dark:text-slate-200">
                                                                    </div>
                                                                    <div>
                                                                        <label class="block text-[10px] font-bold uppercase text-slate-400 mb-0.5">LinkedIn (URL)</label>
                                                                        <input type="text" 
                                                                               wire:model.live.debounce.300ms="footer_blocks.{{ $bIdx }}.linkedin_url" 
                                                                               placeholder="{{ $linkedin_url ?? 'https://linkedin.com/company/...' }}" 
                                                                               class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1 text-xs text-slate-800 dark:text-slate-200">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>

                                                <!-- 2. Campos para Menú de Enlaces -->
                                                @elseif($bType === 'nav_menu')
                                                    <div class="space-y-1.5 pt-1">
                                                        <div class="flex items-center justify-between">
                                                            <label class="text-[10px] font-bold uppercase text-slate-400">Enlaces del Menú</label>
                                                            <button type="button" wire:click="addFooterMenuLink({{ $bIdx }})" class="text-[10px] text-amber-600 dark:text-amber-400 font-bold hover:underline">
                                                                + Añadir Enlace
                                                            </button>
                                                        </div>
                                                        @foreach($fb['links'] ?? [] as $lIdx => $lnk)
                                                            <div class="flex items-center gap-1.5">
                                                                <input type="text" 
                                                                       wire:model.live.debounce.300ms="footer_blocks.{{ $bIdx }}.links.{{ $lIdx }}.label" 
                                                                       placeholder="Texto" 
                                                                       class="w-1/2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-[11px]">
                                                                <input type="text" 
                                                                       wire:model.live.debounce.300ms="footer_blocks.{{ $bIdx }}.links.{{ $lIdx }}.url" 
                                                                       placeholder="URL (/propiedades)" 
                                                                       class="w-1/2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2 py-1 text-[11px]">
                                                                <button type="button" wire:click="removeFooterMenuLink({{ $bIdx }}, {{ $lIdx }})" class="text-rose-500 hover:text-rose-700 px-1">
                                                                    &times;
                                                                </button>
                                                            </div>
                                                        @endforeach
                                                    </div>

                                                <!-- 3. Campos para Sede & Contacto -->
                                                @elseif($bType === 'contact_hq')
                                                    <div>
                                                        <label class="block text-[10px] font-bold uppercase text-slate-400 mb-0.5">Dirección Física (Opcional)</label>
                                                        <input type="text" 
                                                               wire:model.live.debounce.300ms="footer_blocks.{{ $bIdx }}.address" 
                                                               placeholder="Si está vacío usa la de la agencia" 
                                                               class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1 text-xs">
                                                    </div>
                                                    <div>
                                                        <label class="block text-[10px] font-bold uppercase text-slate-400 mb-0.5">Teléfono Directo</label>
                                                        <input type="text" 
                                                               wire:model.live.debounce.300ms="footer_blocks.{{ $bIdx }}.phone" 
                                                               placeholder="Si está vacío usa el de la agencia" 
                                                               class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1 text-xs">
                                                    </div>
                                                    <div>
                                                        <label class="block text-[10px] font-bold uppercase text-slate-400 mb-0.5">Horarios de Atención</label>
                                                        <input type="text" 
                                                               wire:model.live.debounce.300ms="footer_blocks.{{ $bIdx }}.hours" 
                                                               placeholder="Lunes a Viernes: 09:30 - 20:00 h." 
                                                               class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1 text-xs">
                                                    </div>

                                                <!-- 4. Campos para Newsletter VIP -->
                                                @elseif($bType === 'newsletter_vip')
                                                    <div>
                                                        <label class="block text-[10px] font-bold uppercase text-slate-400 mb-0.5">Subtítulo / Promesa de Valor</label>
                                                        <textarea rows="2" 
                                                                  wire:model.live.debounce.300ms="footer_blocks.{{ $bIdx }}.subtitle" 
                                                                  class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1 text-xs"></textarea>
                                                    </div>
                                                    <div>
                                                        <label class="block text-[10px] font-bold uppercase text-slate-400 mb-0.5">Texto del Botón</label>
                                                        <input type="text" 
                                                               wire:model.live.debounce.300ms="footer_blocks.{{ $bIdx }}.button_text" 
                                                               class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1 text-xs">
                                                    </div>

                                                <!-- 5. Campos para Texto Libre -->
                                                @elseif($bType === 'custom_text')
                                                    <div>
                                                        <label class="block text-[10px] font-bold uppercase text-slate-400 mb-0.5">Contenido del Texto</label>
                                                        <textarea rows="4" 
                                                                  wire:model.live.debounce.300ms="footer_blocks.{{ $bIdx }}.content" 
                                                                  class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1 text-xs"></textarea>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @empty
                                        <div class="p-6 text-center border-2 border-dashed border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50/60 dark:bg-slate-950/40 space-y-3">
                                            <div class="w-10 h-10 rounded-full bg-amber-500/10 text-amber-500 mx-auto flex items-center justify-center">
                                                <span class="material-symbols-outlined text-[22px]">view_column</span>
                                            </div>
                                            <div class="space-y-1">
                                                <p class="text-xs font-bold text-slate-800 dark:text-white">El pie de página está vacío</p>
                                                <p class="text-[11px] text-slate-500 dark:text-slate-400 max-w-xs mx-auto leading-relaxed">
                                                    Crea la cuadrícula recomendada de 4 columnas (Identidad, Catálogo, Servicios y Contacto) en un instante.
                                                </p>
                                            </div>
                                            <button type="button" 
                                                    wire:click="restoreDefaultFooterBlocks" 
                                                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs shadow-sm hover:shadow transition-all duration-200 cursor-pointer">
                                                <span class="material-symbols-outlined text-[16px]">magic_button</span>
                                                <span>Crear las 4 Columnas (1 Clic)</span>
                                            </button>
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <!-- ========================================================= -->
                            <!-- SUB-PESTAÑA 2: ARQUETIPOS DE DISEÑO & FONDO               -->
                            <!-- ========================================================= -->
                            <div x-show="footerTab === 'layout'" x-cloak class="space-y-4">
                                <!-- Arquetipos de Estructura -->
                                <div>
                                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Arquetipo de Diseño</label>
                                    <div class="grid grid-cols-2 gap-2">
                                        <button type="button" wire:click="updateFooterPreset('grid_divided')" class="p-2.5 rounded-lg border text-left transition cursor-pointer {{ $footer_layout_preset === 'grid_divided' ? 'border-amber-500 bg-amber-500/10 text-slate-900 dark:text-white font-bold' : 'border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 text-slate-600 dark:text-slate-400' }}">
                                            <div class="flex items-center gap-1.5 mb-1">
                                                <span class="material-symbols-outlined text-[16px] text-amber-500">grid_view</span>
                                                <span class="text-xs">Cuadrícula Modular</span>
                                            </div>
                                            <span class="text-[10px] text-slate-400 block leading-tight font-normal">Columnas clásicas limpias sin líneas divisorias.</span>
                                        </button>

                                        <button type="button" wire:click="updateFooterPreset('monumental')" class="p-2.5 rounded-lg border text-left transition cursor-pointer {{ $footer_layout_preset === 'monumental' ? 'border-amber-500 bg-amber-500/10 text-slate-900 dark:text-white font-bold' : 'border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 text-slate-600 dark:text-slate-400' }}">
                                            <div class="flex items-center gap-1.5 mb-1">
                                                <span class="material-symbols-outlined text-[16px] text-amber-500">title</span>
                                                <span class="text-xs">Gran Editorial</span>
                                            </div>
                                            <span class="text-[10px] text-slate-400 block leading-tight font-normal">Titular monumental superior tipo revista.</span>
                                        </button>

                                        <button type="button" wire:click="updateFooterPreset('minimal_centered')" class="p-2.5 rounded-lg border text-left transition cursor-pointer {{ $footer_layout_preset === 'minimal_centered' ? 'border-amber-500 bg-amber-500/10 text-slate-900 dark:text-white font-bold' : 'border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 text-slate-600 dark:text-slate-400' }}">
                                            <div class="flex items-center gap-1.5 mb-1">
                                                <span class="material-symbols-outlined text-[16px] text-amber-500">format_align_center</span>
                                                <span class="text-xs">Minimalista Centrado</span>
                                            </div>
                                            <span class="text-[10px] text-slate-400 block leading-tight font-normal">Eje vertical limpio estilo boutique de lujo.</span>
                                        </button>

                                        <button type="button" wire:click="updateFooterPreset('asymmetric_split')" class="p-2.5 rounded-lg border text-left transition cursor-pointer {{ $footer_layout_preset === 'asymmetric_split' ? 'border-amber-500 bg-amber-500/10 text-slate-900 dark:text-white font-bold' : 'border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 text-slate-600 dark:text-slate-400' }}">
                                            <div class="flex items-center gap-1.5 mb-1">
                                                <span class="material-symbols-outlined text-[16px] text-amber-500">view_sidebar</span>
                                                <span class="text-xs">Asimétrico 60 / 40</span>
                                            </div>
                                            <span class="text-[10px] text-slate-400 block leading-tight font-normal">Marca amplia a un lado y enlaces al otro.</span>
                                        </button>
                                    </div>
                                </div>

                                @if($footer_layout_preset === 'monumental')
                                    <!-- Personalización para Arquetipo Gran Editorial -->
                                    <div class="p-3 bg-white dark:bg-slate-900 rounded-lg border border-amber-500/30 dark:border-amber-500/20 space-y-2.5 shadow-xs">
                                        <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-white border-b border-slate-200 dark:border-slate-800 pb-1.5">
                                            <span class="material-symbols-outlined text-amber-500 text-[16px]">title</span>
                                            <span>Textos del Arquetipo Gran Editorial</span>
                                        </div>

                                        <div>
                                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Texto Superior Derecho (Lema / Frase)</label>
                                            <textarea 
                                                rows="2"
                                                wire:model.live.debounce.300ms="footer_editorial_text"
                                                oninput="postUpdateHeaderFooter({ footer_editorial_text: this.value })"
                                                placeholder="El arte de vivir en las direcciones más codiciadas de España."
                                                class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-amber-500 shadow-xs resize-none"></textarea>
                                            <span class="text-[10px] text-slate-400 block mt-0.5">Frase o lema destacado arriba a la derecha.</span>
                                        </div>

                                        <div>
                                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Distintivo Superior Izquierdo</label>
                                            <input 
                                                type="text"
                                                wire:model.live.debounce.300ms="footer_editorial_badge"
                                                oninput="postUpdateHeaderFooter({ footer_editorial_badge: this.value })"
                                                placeholder="Firma Inmobiliaria Prime"
                                                class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-amber-500 shadow-xs">
                                            <span class="text-[10px] text-slate-400 block mt-0.5">Etiqueta dorada en mayúsculas sobre el nombre de la firma.</span>
                                        </div>
                                    </div>
                                @endif

                                <!-- Esquema de Color / Fondo -->
                                <div>
                                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Color de Fondo del Pie de Página</label>
                                    <div class="grid grid-cols-2 gap-2">
                                        <button type="button" 
                                                wire:click="updateFooterBgStyle('obsidian_dark')" 
                                                onclick="postUpdateHeaderFooter({ footer_bg_style: 'obsidian_dark' })"
                                                class="p-2 rounded border text-left text-xs transition cursor-pointer {{ $footer_bg_style === 'obsidian_dark' ? 'border-amber-500 bg-[#070b12] text-white font-bold ring-1 ring-amber-500' : 'border-slate-200 dark:border-slate-800 bg-[#070b12] text-slate-400 hover:text-white' }}">
                                            <span class="w-3.5 h-3.5 rounded-full bg-[#020617] border border-slate-600 inline-block mr-1.5 align-middle"></span>
                                            <span class="align-middle">Noche Obsidiana</span>
                                        </button>
                                        <button type="button" 
                                                wire:click="updateFooterBgStyle('navy_corporate')" 
                                                onclick="postUpdateHeaderFooter({ footer_bg_style: 'navy_corporate' })"
                                                class="p-2 rounded border text-left text-xs transition cursor-pointer {{ $footer_bg_style === 'navy_corporate' ? 'border-amber-500 bg-[#0c1e38] text-white font-bold ring-1 ring-amber-500' : 'border-slate-200 dark:border-slate-800 bg-[#0c1e38] text-blue-200 hover:text-white' }}">
                                            <span class="w-3.5 h-3.5 rounded-full bg-[#1d4ed8] border border-blue-400 inline-block mr-1.5 align-middle shadow-xs"></span>
                                            <span class="align-middle">Azul Marino</span>
                                        </button>
                                        <button type="button" 
                                                wire:click="updateFooterBgStyle('soft_white')" 
                                                onclick="postUpdateHeaderFooter({ footer_bg_style: 'soft_white' })"
                                                class="p-2 rounded border text-left text-xs transition cursor-pointer {{ $footer_bg_style === 'soft_white' ? 'border-amber-500 bg-slate-100 text-slate-900 font-bold' : 'border-slate-200 dark:border-slate-800 bg-slate-100 text-slate-600' }}">
                                            <span class="w-3 h-3 rounded-full bg-slate-200 border border-slate-400 inline-block mr-1"></span>
                                            <span>Blanco Tenue</span>
                                        </button>
                                        <button type="button" 
                                                wire:click="updateFooterBgStyle('brand_primary')" 
                                                onclick="postUpdateHeaderFooter({ footer_bg_style: 'brand_primary' })"
                                                class="p-2 rounded border text-left text-xs transition cursor-pointer {{ $footer_bg_style === 'brand_primary' ? 'border-amber-500 bg-amber-500/20 text-slate-900 dark:text-white font-bold' : 'border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400' }}">
                                            <span class="w-3 h-3 rounded-full bg-brand-primary inline-block mr-1"></span>
                                            <span>Color Primario</span>
                                        </button>
                                    </div>
                                </div>

                                <!-- Franja Pre-Footer Opcional -->
                                <div class="pt-2 border-t border-slate-200 dark:border-slate-800 space-y-3">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <label class="block text-xs font-bold text-slate-800 dark:text-white">Franja Pre-Footer</label>
                                            <span class="text-[10px] text-slate-400">Banda panorámica de impacto previa al pie</span>
                                        </div>
                                        <button type="button" wire:click="togglePrefooter" class="px-2.5 py-1 rounded-md text-xs font-bold transition cursor-pointer {{ $footer_prefooter_enabled ? 'bg-amber-500 text-slate-950' : 'bg-slate-200 dark:bg-slate-800 text-slate-600 dark:text-slate-400' }}">
                                            {{ $footer_prefooter_enabled ? 'Activada' : 'Desactivada' }}
                                        </button>
                                    </div>

                                    @if($footer_prefooter_enabled)
                                        <div class="p-3 bg-white dark:bg-slate-950 rounded-lg border border-slate-200 dark:border-slate-800 space-y-2 text-xs">
                                            <div>
                                                <label class="block text-[10px] font-bold uppercase text-slate-400 mb-0.5">Tipo de Franja Pre-Footer</label>
                                                <select wire:model.live="footer_prefooter_type" wire:change="$dispatch('refresh-preview-iframe')" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1 text-xs">
                                                    <option value="cta_banner">Banner CTA de Captación Confidencial</option>
                                                    <option value="zones_pills">Píldoras de Distritos & Zonas Prime</option>
                                                </select>
                                            </div>

                                            @if($footer_prefooter_type === 'cta_banner')
                                                <div>
                                                    <label class="block text-[10px] font-bold uppercase text-slate-400 mb-0.5">Titular del Banner</label>
                                                    <input type="text" wire:model.blur="footer_prefooter_title" wire:change="$dispatch('refresh-preview-iframe')" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1 text-xs">
                                                </div>
                                                <div>
                                                    <label class="block text-[10px] font-bold uppercase text-slate-400 mb-0.5">Texto del Botón</label>
                                                    <input type="text" wire:model.blur="footer_prefooter_btn_text" wire:change="$dispatch('refresh-preview-iframe')" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1 text-xs">
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                </div>

                                <!-- Línea Divisoria Inferior (Configurable) -->
                                <div class="pt-2 border-t border-slate-200 dark:border-slate-800 space-y-3">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <label class="block text-xs font-bold text-slate-800 dark:text-white">Línea Divisoria Inferior</label>
                                            <span class="text-[10px] text-slate-400">Separador sobre el copyright</span>
                                        </div>
                                        <button type="button" 
                                                wire:click="toggleFooterDivider" 
                                                onclick="postUpdateHeaderFooter({ footer_divider_enabled: {{ $footer_divider_enabled ? 'false' : 'true' }} })"
                                                class="px-2.5 py-1 rounded-md text-xs font-bold transition cursor-pointer {{ $footer_divider_enabled ? 'bg-amber-500 text-slate-950' : 'bg-slate-200 dark:bg-slate-800 text-slate-600 dark:text-slate-400' }}">
                                            {{ $footer_divider_enabled ? 'Activada' : 'Oculta' }}
                                        </button>
                                    </div>

                                    @if($footer_divider_enabled)
                                        <div class="p-3 bg-white dark:bg-slate-950 rounded-lg border border-slate-200 dark:border-slate-800 space-y-2.5 text-xs">
                                            <div class="flex items-center justify-between">
                                                <label class="block text-[10px] font-bold uppercase text-slate-400">Color de la Línea</label>
                                                <span class="text-[10px] font-mono text-slate-400">{{ $footer_divider_color }}</span>
                                            </div>

                                            <!-- Preajustes rápidos de color -->
                                            <div class="grid grid-cols-4 gap-1.5">
                                                <button type="button" 
                                                        wire:click="updateFooterDividerColor('#334155')" 
                                                        onclick="postUpdateHeaderFooter({ footer_divider_color: '#334155' })"
                                                        class="p-1.5 rounded border text-[10px] flex items-center justify-center gap-1 transition cursor-pointer {{ $footer_divider_color === '#334155' ? 'border-amber-500 bg-slate-800 font-bold text-white' : 'border-slate-300 dark:border-slate-800 bg-slate-800/80 text-slate-300' }}">
                                                    <span class="w-2.5 h-2.5 rounded-full bg-[#334155]"></span>
                                                    <span>Slate</span>
                                                </button>
                                                <button type="button" 
                                                        wire:click="updateFooterDividerColor('#1e293b')" 
                                                        onclick="postUpdateHeaderFooter({ footer_divider_color: '#1e293b' })"
                                                        class="p-1.5 rounded border text-[10px] flex items-center justify-center gap-1 transition cursor-pointer {{ $footer_divider_color === '#1e293b' ? 'border-amber-500 bg-slate-800 font-bold text-white' : 'border-slate-300 dark:border-slate-800 bg-slate-900 text-slate-300' }}">
                                                    <span class="w-2.5 h-2.5 rounded-full bg-[#1e293b]"></span>
                                                    <span>Oscuro</span>
                                                </button>
                                                <button type="button" 
                                                        wire:click="updateFooterDividerColor('#f59e0b')" 
                                                        onclick="postUpdateHeaderFooter({ footer_divider_color: '#f59e0b' })"
                                                        class="p-1.5 rounded border text-[10px] flex items-center justify-center gap-1 transition cursor-pointer {{ $footer_divider_color === '#f59e0b' ? 'border-amber-500 bg-slate-800 font-bold text-amber-300' : 'border-slate-300 dark:border-slate-800 bg-slate-900 text-slate-300' }}">
                                                    <span class="w-2.5 h-2.5 rounded-full bg-[#f59e0b]"></span>
                                                    <span>Dorado</span>
                                                </button>
                                                <button type="button" 
                                                        wire:click="updateFooterDividerColor('#ffffff20')" 
                                                        onclick="postUpdateHeaderFooter({ footer_divider_color: 'rgba(255,255,255,0.12)' })"
                                                        class="p-1.5 rounded border text-[10px] flex items-center justify-center gap-1 transition cursor-pointer {{ $footer_divider_color === '#ffffff20' ? 'border-amber-500 bg-slate-800 font-bold text-white' : 'border-slate-300 dark:border-slate-800 bg-slate-900 text-slate-300' }}">
                                                    <span class="w-2.5 h-2.5 rounded-full bg-white/40"></span>
                                                    <span>Sutil</span>
                                                </button>
                                            </div>

                                            <!-- Selector de Color Libre (HTML5 Color Picker + Hex Input) -->
                                            <div class="flex items-center gap-2 pt-1">
                                                <input type="color" 
                                                       wire:model.live.debounce.100ms="footer_divider_color" 
                                                       oninput="postUpdateHeaderFooter({ footer_divider_color: this.value })"
                                                       onchange="postUpdateHeaderFooter({ footer_divider_color: this.value })" 
                                                       class="w-8 h-8 rounded border border-slate-300 dark:border-slate-700 p-0.5 cursor-pointer bg-transparent">
                                                <input type="text" 
                                                       wire:model.live.debounce.250ms="footer_divider_color" 
                                                       wire:keydown.enter.prevent="updateFooterDividerColor($event.target.value)"
                                                       oninput="postUpdateHeaderFooter({ footer_divider_color: this.value })"
                                                       onkeydown="if(event.key === 'Enter'){ event.preventDefault(); postUpdateHeaderFooter({ footer_divider_color: this.value }); this.blur(); }"
                                                       placeholder="#334155" 
                                                       class="flex-1 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1 text-xs font-mono text-slate-800 dark:text-white uppercase focus:border-amber-500 focus:outline-none">
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- ========================================================= -->
                            <!-- SUB-PESTAÑA 3: LEGALES, RGPD & MARCA BLANCA               -->
                            <!-- ========================================================= -->
                            <div x-show="footerTab === 'legal'" x-cloak class="space-y-4">
                                <!-- Texto Copyright Personalizado -->
                                <div>
                                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Texto de Copyright Personalizado</label>
                                    <input type="text" 
                                           wire:model.live.debounce.300ms="footer_custom_copyright" 
                                           oninput="postUpdateHeaderFooter({ footer_custom_copyright: this.value })"
                                           placeholder="Ej: © {year} {agency}. Todos los derechos reservados."
                                           class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-amber-500 shadow-xs">
                                    <span class="text-[10px] text-slate-400 block mt-0.5">Comodines: <code>{year}</code> para año actual, <code>{agency}</code> para nombre comercial.</span>
                                </div>

                                <!-- Enlaces Legales en Footer -->
                                <div class="space-y-2.5">
                                    <div class="flex items-center justify-between">
                                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Módulos Legales & Cumplimiento RGPD</label>
                                        <span class="text-[10px] text-slate-400">Personaliza textos y destinos</span>
                                    </div>

                                    @php
                                        $legalConfig = [
                                            'legal' => [
                                                'default_label' => 'Aviso Legal',
                                                'icon' => 'gavel',
                                                'default_url' => '/aviso-legal',
                                                'desc' => 'Condiciones legales y datos registrales de la agencia'
                                            ],
                                            'privacy' => [
                                                'default_label' => 'Privacidad RGPD',
                                                'icon' => 'shield',
                                                'default_url' => '/privacidad',
                                                'desc' => 'Tratamiento de datos personales según RGPD y LOPDGDD'
                                            ],
                                            'cookies' => [
                                                'default_label' => 'Cookies',
                                                'icon' => 'cookie',
                                                'default_url' => '/cookies',
                                                'desc' => 'Política y gestión del banner de cookies'
                                            ],
                                            'pbc' => [
                                                'default_label' => 'Protocolo PBC',
                                                'icon' => 'policy',
                                                'default_url' => '/protocolo-pbc',
                                                'desc' => 'Prevención de Blanqueo de Capitales y financiación del terrorismo'
                                            ],
                                        ];
                                    @endphp

                                    <div class="space-y-2">
                                        @foreach($legalConfig as $legKey => $lMeta)
                                            @php
                                                $legItemData = $footer_legal_links[$legKey] ?? [];
                                                $isLegalActive = is_array($legItemData)
                                                    ? filter_var($legItemData['enabled'] ?? true, FILTER_VALIDATE_BOOLEAN)
                                                    : filter_var($legItemData, FILTER_VALIDATE_BOOLEAN);
                                                $currentLabel = is_array($legItemData) && !empty($legItemData['label']) 
                                                    ? $legItemData['label'] 
                                                    : $lMeta['default_label'];
                                                $currentUrl = is_array($legItemData) && !empty($legItemData['url']) 
                                                    ? $legItemData['url'] 
                                                    : $lMeta['default_url'];
                                            @endphp
                                            <div x-data="{ expanded: false }" class="border border-slate-200 dark:border-slate-800 rounded-lg overflow-hidden bg-white dark:bg-slate-900/60 transition shadow-xs">
                                                <!-- Barra Superior del Módulo Legal -->
                                                <div class="p-2.5 flex items-center justify-between gap-2 bg-slate-50/70 dark:bg-slate-800/40">
                                                    <button type="button" @click="expanded = !expanded" class="flex items-center gap-2 flex-1 text-left min-w-0 cursor-pointer">
                                                        <span class="material-symbols-outlined text-[17px] text-amber-500 shrink-0">{{ $lMeta['icon'] }}</span>
                                                        <div class="min-w-0 flex-1">
                                                            <div class="flex items-center gap-1.5 flex-wrap">
                                                                <span class="text-xs font-semibold text-slate-800 dark:text-slate-100 truncate">{{ $currentLabel }}</span>
                                                                <span class="text-[9px] px-1 py-0.2 rounded bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-300 font-mono">{{ $currentUrl }}</span>
                                                            </div>
                                                        </div>
                                                        <span class="material-symbols-outlined text-[16px] text-slate-400 transition-transform duration-200 shrink-0" :class="{ 'rotate-180': expanded }">expand_more</span>
                                                    </button>
                                                    <button type="button" 
                                                            wire:click="toggleLegalLink('{{ $legKey }}')"
                                                            onclick="postUpdateHeaderFooter({ footer_legal_links: { '{{ $legKey }}': { enabled: {{ $isLegalActive ? 'false' : 'true' }} } } })"
                                                            title="{{ $isLegalActive ? 'Visible en el pie de página (Clic para ocultar)' : 'Oculto (Clic para activar)' }}"
                                                            class="px-2 py-0.5 rounded text-[10px] font-bold transition flex items-center gap-1 cursor-pointer shrink-0 {{ $isLegalActive ? 'bg-amber-500 text-slate-950 font-bold' : 'bg-slate-200 dark:bg-slate-800 text-slate-600 dark:text-slate-400' }}">
                                                        <span class="material-symbols-outlined text-[13px]">{{ $isLegalActive ? 'visibility' : 'visibility_off' }}</span>
                                                        <span>{{ $isLegalActive ? 'Visible' : 'Oculto' }}</span>
                                                    </button>
                                                </div>

                                                <!-- Panel Expandible para Editar Texto y Destino -->
                                                <div x-show="expanded" x-collapse x-cloak class="p-3 border-t border-slate-200 dark:border-slate-800 space-y-2.5 bg-white dark:bg-slate-900">
                                                    <div>
                                                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Texto del Enlace</label>
                                                        <input type="text"
                                                               wire:model.live.debounce.300ms="footer_legal_links.{{ $legKey }}.label"
                                                               oninput="postUpdateHeaderFooter({ footer_legal_links: { '{{ $legKey }}': { label: this.value } } })"
                                                               placeholder="{{ $lMeta['default_label'] }}"
                                                               class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-amber-500 shadow-xs">
                                                    </div>

                                                    <div>
                                                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Página de Destino / URL</label>
                                                        <div class="relative">
                                                            <input type="text"
                                                                   wire:model.live.debounce.300ms="footer_legal_links.{{ $legKey }}.url"
                                                                   oninput="postUpdateHeaderFooter({ footer_legal_links: { '{{ $legKey }}': { url: this.value } } })"
                                                                   placeholder="{{ $lMeta['default_url'] }}"
                                                                   class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-900 dark:text-white font-mono focus:outline-none focus:border-amber-500 shadow-xs">
                                                        </div>
                                                        <div class="flex items-center gap-1.5 mt-1 text-[10px] text-slate-400">
                                                            <span>Sugerencias:</span>
                                                            <button type="button" 
                                                                    wire:click="setLegalLinkUrl('{{ $legKey }}', '{{ $lMeta['default_url'] }}')"
                                                                    onclick="postUpdateHeaderFooter({ footer_legal_links: { '{{ $legKey }}': { url: '{{ $lMeta['default_url'] }}' } } })"
                                                                    class="text-amber-600 dark:text-amber-400 underline cursor-pointer">{{ $lMeta['default_url'] }}</button>
                                                            <span>·</span>
                                                            <button type="button" 
                                                                    wire:click="setLegalLinkUrl('{{ $legKey }}', '#')"
                                                                    onclick="postUpdateHeaderFooter({ footer_legal_links: { '{{ $legKey }}': { url: '#' } } })"
                                                                    class="hover:underline cursor-pointer"># (ancla)</button>
                                                        </div>

                                                        @if(!empty($customPagesMeta))
                                                            <div class="mt-2 pt-2 border-t border-slate-100 dark:border-slate-800">
                                                                <span class="text-[9px] text-slate-400 font-semibold block mb-1">Vincular a página personalizada CMS:</span>
                                                                <div class="flex flex-wrap gap-1">
                                                                    @foreach($customPagesMeta as $cpSlug => $cpMeta)
                                                                        <button type="button" 
                                                                                wire:click="setLegalLinkUrl('{{ $legKey }}', '/p/{{ $cpSlug }}')"
                                                                                onclick="postUpdateHeaderFooter({ footer_legal_links: { '{{ $legKey }}': { url: '/p/{{ $cpSlug }}' } } })"
                                                                                class="text-[9px] bg-slate-100 hover:bg-amber-50 hover:text-amber-700 hover:border-amber-300 dark:bg-slate-800 dark:hover:bg-amber-950/40 dark:hover:text-amber-400 text-slate-600 dark:text-slate-300 px-1.5 py-0.5 rounded border border-slate-200 dark:border-slate-700 transition cursor-pointer flex items-center gap-1">
                                                                            <span class="material-symbols-outlined text-[11px]">description</span>
                                                                            <span>{{ $cpMeta['title'] ?? $cpSlug }}</span>
                                                                            <span class="text-[8px] text-slate-400 font-mono">(/p/{{ $cpSlug }})</span>
                                                                        </button>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        @endif

                                                        <!-- Editor de Contenido del Documento Legal (Nivel B) -->
                                                        <div class="mt-3 pt-3 border-t border-slate-200 dark:border-slate-800 space-y-2.5">
                                                            <div class="flex items-center justify-between">
                                                                <span class="text-[10px] font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400 flex items-center gap-1">
                                                                    <span class="material-symbols-outlined text-[13px]">edit_document</span>
                                                                    Contenido de la Página Legal
                                                                </span>
                                                                <a href="{{ $lMeta['default_url'] }}" target="_blank" class="text-[10px] text-slate-500 hover:text-amber-500 flex items-center gap-0.5 underline">
                                                                    <span>Abrir</span>
                                                                    <span class="material-symbols-outlined text-[12px]">open_in_new</span>
                                                                </a>
                                                            </div>
                                                            <div>
                                                                <label class="block text-[9px] font-bold uppercase text-slate-400 mb-0.5">Título del Documento</label>
                                                                <input type="text" wire:model.live.debounce.400ms="legal_pages_content.{{ $legKey }}.title"
                                                                       class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-amber-500">
                                                            </div>
                                                            <div>
                                                                <label class="block text-[9px] font-bold uppercase text-slate-400 mb-0.5">Subtítulo / Resumen</label>
                                                                <input type="text" wire:model.live.debounce.400ms="legal_pages_content.{{ $legKey }}.subtitle"
                                                                       class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-amber-500">
                                                            </div>
                                                            <div>
                                                                <label class="block text-[9px] font-bold uppercase text-slate-400 mb-0.5">Cuerpo Legal (Editable)</label>
                                                                <textarea rows="6" wire:model.live.debounce.500ms="legal_pages_content.{{ $legKey }}.body"
                                                                          class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-[11px] leading-relaxed text-slate-800 dark:text-slate-200 focus:outline-none focus:border-amber-500 font-sans"></textarea>
                                                            </div>
                                                            <div class="flex justify-end">
                                                                <button type="button" wire:click="resetLegalPageToDefault('{{ $legKey }}')"
                                                                        class="text-[10px] font-semibold text-slate-500 hover:text-amber-600 dark:hover:text-amber-400 flex items-center gap-1 cursor-pointer">
                                                                    <span class="material-symbols-outlined text-[13px]">restart_alt</span>
                                                                    <span>Restaurar texto oficial automático</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Control de Marca Blanca (Firma del CRM) -->
                                <div class="pt-3 border-t border-slate-200 dark:border-slate-800 space-y-2.5">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <label class="block text-xs font-bold text-slate-800 dark:text-white">Firma de Marca Blanca (CRM)</label>
                                            <span class="text-[10px] text-slate-400">Leyenda o atribución que acompaña al copyright</span>
                                        </div>
                                        <button type="button" 
                                                wire:click="toggleFooterWatermark" 
                                                onclick="postUpdateHeaderFooter({ footer_show_watermark: {{ $footer_show_watermark ? 'false' : 'true' }} })"
                                                class="px-2.5 py-1 rounded-md text-xs font-bold transition cursor-pointer {{ $footer_show_watermark ? 'bg-amber-500 text-slate-950 font-bold' : 'bg-slate-200 dark:bg-slate-800 text-slate-600 dark:text-slate-400' }}">
                                            {{ $footer_show_watermark ? 'Visible' : 'Oculto' }}
                                        </button>
                                    </div>

                                    @if($footer_show_watermark)
                                        <div>
                                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Texto de la Firma / Marca Blanca</label>
                                            <input type="text"
                                                   wire:model.live.debounce.300ms="footer_watermark_text"
                                                   oninput="postUpdateHeaderFooter({ footer_watermark_text: this.value })"
                                                   placeholder="Plataforma CRM Inmobiliario SaaS España."
                                                   class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-amber-500 shadow-xs">
                                            <span class="text-[10px] text-slate-400 block mt-0.5">Se mostrará junto al copyright en la barra inferior del pie de página.</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                
                <!-- ------------------------------------------------------------- -->
                <!-- PESTAÑA 2: DISEÑO GLOBAL (SITE SETTINGS ESTILO ELEMENTOR)     -->
                <!-- ------------------------------------------------------------- -->
                @elseif($active_tab === 'design')
                    <div class="space-y-4" x-data="{ 
                        openPresets: getAccordion('des_presets', true), 
                        openColors: getAccordion('des_colors', false), 
                        openTypography: getAccordion('des_typo', false), 
                        openButtons: getAccordion('des_buttons', false), 
                        openCards: getAccordion('des_cards', false), 
                        openCss: getAccordion('des_css', false),
                        toggle(prop, key) {
                            this[prop] = !this[prop];
                            setAccordion(key, this[prop]);
                        }
                    }">

                        <!-- Encabezado de la pestaña -->
                        <div>
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-amber-500 text-[18px]">brush</span>
                                    <span>Estilos Globales del Sitio</span>
                                </h3>
                                <span class="px-2 py-0.5 rounded text-[9px] font-mono font-bold bg-amber-500/10 border border-amber-500/30 text-amber-600 dark:text-amber-400 uppercase">
                                    Site Settings
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                                Define la coherencia de marca en toda la web: atmósfera, colores, tipografía y componentes.
                            </p>
                        </div>

                        <!-- ========================================================= -->
                        <!-- 1. ACORDEÓN: ATMÓSFERA & PLANTILLAS BASE                  -->
                        <!-- ========================================================= -->
                        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-xs overflow-hidden transition-all">
                            <button type="button" 
                                    @click="toggle('openPresets', 'des_presets')"
                                    class="w-full p-3.5 flex items-center justify-between text-left hover:bg-slate-50 dark:hover:bg-slate-800/60 transition cursor-pointer select-none">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-7 h-7 rounded-lg bg-amber-500/10 text-amber-500 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[17px]">apartment</span>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="text-xs font-bold text-slate-900 dark:text-white">Atmósfera & Plantilla Base</span>
                                            <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-amber-500/15 text-amber-600 dark:text-amber-400 border border-amber-500/30">
                                                {{ $presets[$theme_preset]['name'] ?? 'Personalizado' }}
                                            </span>
                                        </div>
                                        <span class="text-[10px] text-slate-400 block truncate">Conceptos integrales prediseñados a 1 clic</span>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-[18px] text-slate-400 transition-transform duration-200 shrink-0 ml-2" :class="openPresets ? 'rotate-180' : ''">expand_more</span>
                            </button>

                            <div x-show="openPresets" x-collapse class="p-3.5 border-t border-slate-100 dark:border-slate-800 space-y-2 bg-slate-50/50 dark:bg-slate-950/30">
                                <p class="text-[10px] text-slate-500 dark:text-slate-400">Aplica un concepto de diseño integral para toda la web.</p>
                                <div class="grid grid-cols-2 gap-2">
                                    @foreach($presets as $key => $preset)
                                        <button type="button" wire:click="applyPreset('{{ $key }}')" 
                                             onclick="const iframe = document.getElementById('preview-iframe'); if (iframe && iframe.contentWindow) { iframe.contentWindow.postMessage({ type: 'crm-customizer:update-theme', tokens: { color_primary: '{{ $preset['primary'] }}', color_secondary: '{{ $preset['secondary'] }}', color_accent: '{{ $preset['accent'] }}', color_surface: '{{ $preset['surface'] }}', color_surface_soft: '{{ $preset['surface_soft'] }}', font_heading: '{{ $preset['font_heading'] }}', font_body: '{{ $preset['font_body'] }}' } }, '*'); }"
                                             class="p-2.5 rounded-lg border text-left transition cursor-pointer flex flex-col justify-between group {{ $theme_preset === $key ? 'border-amber-500 bg-amber-50/60 dark:bg-amber-500/10 shadow-xs ring-1 ring-amber-500' : 'border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 hover:border-slate-300 dark:hover:border-slate-700 hover:bg-slate-100/50' }}">
                                            <div>
                                                <div class="flex items-center justify-between mb-1">
                                                    <strong class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ $preset['name'] }}</strong>
                                                    @if($theme_preset === $key)
                                                        <span class="w-2 h-2 rounded-full bg-amber-500 shrink-0"></span>
                                                    @endif
                                                </div>
                                                <p class="text-[10px] text-slate-500 dark:text-slate-400 line-clamp-2 leading-tight">{{ $preset['desc'] }}</p>
                                            </div>
                                            <div class="flex items-center space-x-1.5 pt-2 mt-1 border-t border-slate-200/60 dark:border-slate-800">
                                                <span class="w-3.5 h-3.5 rounded-full border border-black/15 shadow-xs" style="background-color: {{ $preset['primary'] }};"></span>
                                                <span class="w-3.5 h-3.5 rounded-full border border-black/15 shadow-xs" style="background-color: {{ $preset['accent'] }};"></span>
                                                <span class="text-[9px] text-slate-500 dark:text-slate-400 font-mono truncate ml-1">{{ $preset['font_heading'] }}</span>
                                            </div>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- ========================================================= -->
                        <!-- 2. ACORDEÓN: PALETAS CROMÁTICAS & COLORES DE MARCA        -->
                        <!-- ========================================================= -->
                        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-xs overflow-hidden transition-all" x-data="{ showCustomColors: false }">
                            <button type="button" 
                                    @click="toggle('openColors', 'des_colors')"
                                    class="w-full p-3.5 flex items-center justify-between text-left hover:bg-slate-50 dark:hover:bg-slate-800/60 transition cursor-pointer select-none">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-7 h-7 rounded-lg bg-amber-500/10 text-amber-500 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[17px]">palette</span>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="text-xs font-bold text-slate-900 dark:text-white">Paleta Cromática & Colores</span>
                                            <div class="flex items-center space-x-1 ml-1">
                                                <span class="w-3 h-3 rounded-full border border-black/15 shadow-xs" style="background-color: {{ $color_primary }};"></span>
                                                <span class="w-3 h-3 rounded-full border border-black/15 shadow-xs" style="background-color: {{ $color_accent }};"></span>
                                            </div>
                                        </div>
                                        <span class="text-[10px] text-slate-400 block truncate">Armonías cromáticas y variables personalizadas</span>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-[18px] text-slate-400 transition-transform duration-200 shrink-0 ml-2" :class="openColors ? 'rotate-180' : ''">expand_more</span>
                            </button>

                            <div x-show="openColors" x-collapse class="p-3.5 border-t border-slate-100 dark:border-slate-800 space-y-3 bg-slate-50/50 dark:bg-slate-950/30">
                                <p class="text-[10px] text-slate-500 dark:text-slate-400">Combinaciones cromáticas calibradas para el sector inmobiliario prime.</p>

                                <div class="grid grid-cols-2 gap-2">
                                    @foreach($smartPalettes as $pKey => $pal)
                                        <button type="button" wire:click="applyPalette('{{ $pKey }}')" 
                                                onclick="const iframe = document.getElementById('preview-iframe'); if (iframe && iframe.contentWindow) { iframe.contentWindow.postMessage({ type: 'crm-customizer:update-theme', tokens: { color_primary: '{{ $pal['primary'] }}', color_secondary: '{{ $pal['secondary'] }}', color_accent: '{{ $pal['accent'] }}', color_surface: '{{ $pal['surface'] }}', color_surface_soft: '{{ $pal['surface_soft'] }}' } }, '*'); }"
                                                class="p-2.5 rounded-lg border text-left transition-all group cursor-pointer {{ $color_primary === $pal['primary'] && $color_accent === $pal['accent'] ? 'border-amber-500 bg-amber-50/60 dark:bg-amber-500/10 ring-1 ring-amber-500 shadow-xs' : 'border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 hover:border-slate-300 dark:hover:border-slate-700 hover:bg-slate-100/50' }}">
                                            <div class="flex items-center space-x-1 mb-1.5">
                                                <span class="w-3.5 h-3.5 rounded-full border border-black/15 shrink-0" style="background-color: {{ $pal['primary'] }};"></span>
                                                <span class="w-3.5 h-3.5 rounded-full border border-black/15 shrink-0" style="background-color: {{ $pal['secondary'] }};"></span>
                                                <span class="w-3.5 h-3.5 rounded-full border border-black/15 shrink-0" style="background-color: {{ $pal['accent'] }};"></span>
                                                <span class="w-3.5 h-3.5 rounded-full border border-black/15 shrink-0" style="background-color: {{ $pal['surface_soft'] }};"></span>
                                            </div>
                                            <div class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ $pal['name'] }}</div>
                                            <div class="text-[9px] text-slate-500 dark:text-slate-400 truncate">{{ $pal['desc'] }}</div>
                                        </button>
                                    @endforeach
                                </div>

                                <!-- Botón Desplegable: Personalizar Colores a Medida -->
                                <div class="pt-1">
                                    <button type="button" 
                                            @click="showCustomColors = !showCustomColors"
                                            class="w-full py-2 px-3 rounded-lg border transition-all duration-200 flex items-center justify-between text-xs font-semibold cursor-pointer shadow-xs"
                                            :class="showCustomColors ? 'bg-amber-500/10 border-amber-500/40 text-amber-600 dark:text-amber-400' : 'bg-white hover:bg-slate-100 dark:bg-slate-900 dark:hover:bg-slate-850 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white'">
                                        <div class="flex items-center gap-2">
                                            <span class="material-symbols-outlined text-[16px] text-amber-500">tune</span>
                                            <span>Personalizar Colores a Medida</span>
                                        </div>
                                        <div class="flex items-center gap-1.5">
                                            <div class="flex items-center space-x-1 mr-1">
                                                <span class="w-3 h-3 rounded-full border border-black/15 shadow-xs" style="background-color: {{ $color_primary }};"></span>
                                                <span class="w-3 h-3 rounded-full border border-black/15 shadow-xs" style="background-color: {{ $color_accent }};"></span>
                                            </div>
                                            <span class="material-symbols-outlined text-[18px] transition-transform duration-200" :class="showCustomColors ? 'rotate-180' : ''">expand_more</span>
                                        </div>
                                    </button>

                                    <!-- Panel Acordeón de Controles Cromáticos Individuales -->
                                    <div x-show="showCustomColors" 
                                         x-cloak 
                                         class="mt-2 p-3 rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 space-y-3 shadow-xs">
                                        
                                        <div class="flex items-center justify-between border-b border-slate-200/80 dark:border-slate-800 pb-1.5">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Variables Cromáticas en Vivo</span>
                                            <span class="text-[10px] text-emerald-600 dark:text-emerald-400 font-semibold flex items-center gap-1">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                                <span>Sincronizado</span>
                                            </span>
                                        </div>

                                        <!-- 1. Color Primario -->
                                        <div class="flex items-center justify-between gap-2">
                                            <div class="min-w-0">
                                                <label class="block text-xs font-bold text-slate-800 dark:text-white">Color Primario</label>
                                                <span class="text-[10px] text-slate-500 dark:text-slate-400 block truncate">Cabeceras y tipografía principal</span>
                                            </div>
                                            <div class="flex items-center gap-2 shrink-0">
                                                <input type="color" 
                                                       wire:model.live.debounce.300ms="color_primary"
                                                       oninput="const iframe = document.getElementById('preview-iframe'); if (iframe && iframe.contentWindow) { iframe.contentWindow.postMessage({ type: 'crm-customizer:update-theme', tokens: { color_primary: this.value } }, '*'); }"
                                                       class="w-7 h-7 rounded border border-slate-300 dark:border-slate-600 cursor-pointer p-0.5 bg-white dark:bg-slate-800 shadow-xs">
                                                <input type="text" 
                                                       wire:model.live.debounce.300ms="color_primary"
                                                       oninput="const iframe = document.getElementById('preview-iframe'); if (iframe && iframe.contentWindow && this.value.length === 7) { iframe.contentWindow.postMessage({ type: 'crm-customizer:update-theme', tokens: { color_primary: this.value } }, '*'); }"
                                                       class="w-20 px-2 py-1 text-[11px] font-mono rounded bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-200 focus:outline-none focus:border-amber-500 text-center uppercase">
                                            </div>
                                        </div>

                                        <!-- 2. Color Secundario -->
                                        <div class="flex items-center justify-between gap-2">
                                            <div class="min-w-0">
                                                <label class="block text-xs font-bold text-slate-800 dark:text-white">Color Secundario</label>
                                                <span class="text-[10px] text-slate-500 dark:text-slate-400 block truncate">Subtítulos y elementos de apoyo</span>
                                            </div>
                                            <div class="flex items-center gap-2 shrink-0">
                                                <input type="color" 
                                                       wire:model.live.debounce.300ms="color_secondary"
                                                       oninput="const iframe = document.getElementById('preview-iframe'); if (iframe && iframe.contentWindow) { iframe.contentWindow.postMessage({ type: 'crm-customizer:update-theme', tokens: { color_secondary: this.value } }, '*'); }"
                                                       class="w-7 h-7 rounded border border-slate-300 dark:border-slate-600 cursor-pointer p-0.5 bg-white dark:bg-slate-800 shadow-xs">
                                                <input type="text" 
                                                       wire:model.live.debounce.300ms="color_secondary"
                                                       oninput="const iframe = document.getElementById('preview-iframe'); if (iframe && iframe.contentWindow && this.value.length === 7) { iframe.contentWindow.postMessage({ type: 'crm-customizer:update-theme', tokens: { color_secondary: this.value } }, '*'); }"
                                                       class="w-20 px-2 py-1 text-[11px] font-mono rounded bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-200 focus:outline-none focus:border-amber-500 text-center uppercase">
                                            </div>
                                        </div>

                                        <!-- 3. Color de Acento -->
                                        <div class="flex items-center justify-between gap-2">
                                            <div class="min-w-0">
                                                <label class="block text-xs font-bold text-slate-800 dark:text-white">Color de Acento</label>
                                                <span class="text-[10px] text-slate-500 dark:text-slate-400 block truncate">Botones CTA, precios y badges</span>
                                            </div>
                                            <div class="flex items-center gap-2 shrink-0">
                                                <input type="color" 
                                                       wire:model.live.debounce.300ms="color_accent"
                                                       oninput="const iframe = document.getElementById('preview-iframe'); if (iframe && iframe.contentWindow) { iframe.contentWindow.postMessage({ type: 'crm-customizer:update-theme', tokens: { color_accent: this.value } }, '*'); }"
                                                       class="w-7 h-7 rounded border border-slate-300 dark:border-slate-600 cursor-pointer p-0.5 bg-white dark:bg-slate-800 shadow-xs">
                                                <input type="text" 
                                                       wire:model.live.debounce.300ms="color_accent"
                                                       oninput="const iframe = document.getElementById('preview-iframe'); if (iframe && iframe.contentWindow && this.value.length === 7) { iframe.contentWindow.postMessage({ type: 'crm-customizer:update-theme', tokens: { color_accent: this.value } }, '*'); }"
                                                       class="w-20 px-2 py-1 text-[11px] font-mono rounded bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-200 focus:outline-none focus:border-amber-500 text-center uppercase">
                                            </div>
                                        </div>

                                        <!-- 4. Fondo Suave / Superficie -->
                                        <div class="flex items-center justify-between gap-2">
                                            <div class="min-w-0">
                                                <label class="block text-xs font-bold text-slate-800 dark:text-white">Fondo Suave / Superficie</label>
                                                <span class="text-[10px] text-slate-500 dark:text-slate-400 block truncate">Módulos alternos y tarjetas</span>
                                            </div>
                                            <div class="flex items-center gap-2 shrink-0">
                                                <input type="color" 
                                                       wire:model.live.debounce.300ms="color_surface_soft"
                                                       oninput="const iframe = document.getElementById('preview-iframe'); if (iframe && iframe.contentWindow) { iframe.contentWindow.postMessage({ type: 'crm-customizer:update-theme', tokens: { color_surface_soft: this.value } }, '*'); }"
                                                       class="w-7 h-7 rounded border border-slate-300 dark:border-slate-600 cursor-pointer p-0.5 bg-white dark:bg-slate-800 shadow-xs">
                                                <input type="text" 
                                                       wire:model.live.debounce.300ms="color_surface_soft"
                                                       oninput="const iframe = document.getElementById('preview-iframe'); if (iframe && iframe.contentWindow && this.value.length === 7) { iframe.contentWindow.postMessage({ type: 'crm-customizer:update-theme', tokens: { color_surface_soft: this.value } }, '*'); }"
                                                       class="w-20 px-2 py-1 text-[11px] font-mono rounded bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-200 focus:outline-none focus:border-amber-500 text-center uppercase">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ========================================================= -->
                        <!-- 3. ACORDEÓN: TIPOGRAFÍA & FUENTES GOOGLE FONTS            -->
                        <!-- ========================================================= -->
                        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-xs overflow-hidden transition-all">
                            <button type="button" 
                                    @click="toggle('openTypography', 'des_typo')"
                                    class="w-full p-3.5 flex items-center justify-between text-left hover:bg-slate-50 dark:hover:bg-slate-800/60 transition cursor-pointer select-none">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-7 h-7 rounded-lg bg-amber-500/10 text-amber-500 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[17px]">text_fields</span>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="text-xs font-bold text-slate-900 dark:text-white">Tipografía Global</span>
                                            <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-amber-500/15 text-amber-600 dark:text-amber-400 border border-amber-500/30">
                                                {{ $font_heading }} / {{ $font_body }}
                                            </span>
                                        </div>
                                        <span class="text-[10px] text-slate-400 block truncate">Fuentes para titulares, lectura y pares recomendados</span>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-[18px] text-slate-400 transition-transform duration-200 shrink-0 ml-2" :class="openTypography ? 'rotate-180' : ''">expand_more</span>
                            </button>

                            <div x-show="openTypography" x-collapse class="p-3.5 border-t border-slate-100 dark:border-slate-800 space-y-3 bg-slate-50/50 dark:bg-slate-950/30">
                                <!-- Selector Independiente: Fuente de Encabezados -->
                                <div class="p-3 bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-800 space-y-2">
                                    <div class="flex items-center justify-between">
                                        <label class="block text-xs font-bold text-slate-800 dark:text-white">Fuente de Titulares (H1, H2, H3)</label>
                                        <span class="text-[10px] text-amber-600 dark:text-amber-400 font-semibold">{{ $font_heading }}</span>
                                    </div>
                                    <select wire:model.live="font_heading" 
                                            onchange="const iframe = document.getElementById('preview-iframe'); if (iframe && iframe.contentWindow) { iframe.contentWindow.postMessage({ type: 'crm-customizer:update-theme', tokens: { font_heading: this.value } }, '*'); }"
                                            class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-amber-500 shadow-xs">
                                        <option value="Playfair Display">Playfair Display (Clásica & Señorial)</option>
                                        <option value="Cormorant Garamond">Cormorant Garamond (Aristocrática Fincas)</option>
                                        <option value="Cinzel">Cinzel (Romana Imperial / Palacetes)</option>
                                        <option value="Plus Jakarta Sans">Plus Jakarta Sans (Arquitectónica Moderna)</option>
                                        <option value="Space Grotesk">Space Grotesk (Vanguardista & Minimal)</option>
                                        <option value="Outfit">Outfit (Resort Contemporáneo)</option>
                                    </select>
                                </div>

                                <!-- Selector Independiente: Fuente de Cuerpo / Lectura -->
                                <div class="p-3 bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-800 space-y-2">
                                    <div class="flex items-center justify-between">
                                        <label class="block text-xs font-bold text-slate-800 dark:text-white">Fuente de Párrafos & Fichas</label>
                                        <span class="text-[10px] text-amber-600 dark:text-amber-400 font-semibold">{{ $font_body }}</span>
                                    </div>
                                    <select wire:model.live="font_body" 
                                            onchange="const iframe = document.getElementById('preview-iframe'); if (iframe && iframe.contentWindow) { iframe.contentWindow.postMessage({ type: 'crm-customizer:update-theme', tokens: { font_body: this.value } }, '*'); }"
                                            class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-amber-500 shadow-xs">
                                        <option value="Plus Jakarta Sans">Plus Jakarta Sans (Lectura Nítida)</option>
                                        <option value="Inter">Inter (Máxima Legibilidad Universal)</option>
                                        <option value="Lora">Lora (Serif Editorial Clásica)</option>
                                        <option value="Outfit">Outfit (Moderna y Amigable)</option>
                                    </select>
                                </div>

                                <!-- Botones Rápidos de Pares de Autor -->
                                <div class="pt-1">
                                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Pares Curados Recomendados</span>
                                    <div class="grid grid-cols-2 gap-1.5">
                                        <button type="button" wire:click="applyTypographyPair('Playfair Display', 'Plus Jakarta Sans')" 
                                                class="p-2 rounded border text-left text-[10px] font-semibold transition cursor-pointer {{ $font_heading === 'Playfair Display' && $font_body === 'Plus Jakarta Sans' ? 'border-amber-500 bg-amber-500/10 text-amber-600 dark:text-amber-400 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300' }}">
                                            Playfair + Jakarta
                                        </button>
                                        <button type="button" wire:click="applyTypographyPair('Plus Jakarta Sans', 'Inter')" 
                                                class="p-2 rounded border text-left text-[10px] font-semibold transition cursor-pointer {{ $font_heading === 'Plus Jakarta Sans' && $font_body === 'Inter' ? 'border-amber-500 bg-amber-500/10 text-amber-600 dark:text-amber-400 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300' }}">
                                            Jakarta + Inter
                                        </button>
                                        <button type="button" wire:click="applyTypographyPair('Cormorant Garamond', 'Lora')" 
                                                class="p-2 rounded border text-left text-[10px] font-semibold transition cursor-pointer {{ $font_heading === 'Cormorant Garamond' && $font_body === 'Lora' ? 'border-amber-500 bg-amber-500/10 text-amber-600 dark:text-amber-400 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300' }}">
                                            Cormorant + Lora
                                        </button>
                                        <button type="button" wire:click="applyTypographyPair('Space Grotesk', 'Inter')" 
                                                class="p-2 rounded border text-left text-[10px] font-semibold transition cursor-pointer {{ $font_heading === 'Space Grotesk' && $font_body === 'Inter' ? 'border-amber-500 bg-amber-500/10 text-amber-600 dark:text-amber-400 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300' }}">
                                            Space + Inter
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ========================================================= -->
                        <!-- 4. ACORDEÓN: BOTONERÍA GLOBAL & SILUETA                  -->
                        <!-- ========================================================= -->
                        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-xs overflow-hidden transition-all">
                            <button type="button" 
                                    @click="toggle('openButtons', 'des_buttons')"
                                    class="w-full p-3.5 flex items-center justify-between text-left hover:bg-slate-50 dark:hover:bg-slate-800/60 transition cursor-pointer select-none">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-7 h-7 rounded-lg bg-amber-500/10 text-amber-500 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[17px]">smart_button</span>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="text-xs font-bold text-slate-900 dark:text-white">Botonería Global (CTA)</span>
                                            <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-amber-500/15 text-amber-600 dark:text-amber-400 border border-amber-500/30 capitalize">
                                                {{ $button_radius === 'none' ? 'Recto 90°' : ($button_radius === 'subtle' ? 'Suave 4px' : ($button_radius === 'rounded' ? 'Moderno 8px' : 'Píldora')) }}
                                            </span>
                                        </div>
                                        <span class="text-[10px] text-slate-400 block truncate">Forma geométrica y bordes de los botones de acción</span>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-[18px] text-slate-400 transition-transform duration-200 shrink-0 ml-2" :class="openButtons ? 'rotate-180' : ''">expand_more</span>
                            </button>

                            <div x-show="openButtons" x-collapse class="p-3.5 border-t border-slate-100 dark:border-slate-800 space-y-2 bg-slate-50/50 dark:bg-slate-950/30">
                                <p class="text-[10px] text-slate-500 dark:text-slate-400">Silueta geométrica para todos los botones de acción del portal.</p>
                                <div class="grid grid-cols-4 gap-1.5">
                                    <button type="button" wire:click="setButtonRadius('none')" 
                                            onclick="const iframe = document.getElementById('preview-iframe'); if (iframe && iframe.contentWindow) { iframe.contentWindow.postMessage({ type: 'crm-customizer:update-theme', tokens: { button_radius: 'none' } }, '*'); }"
                                            class="py-1.5 px-2 rounded-none border text-[10px] font-semibold text-center transition cursor-pointer {{ $button_radius === 'none' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300' }}">
                                        Recto 90°
                                    </button>
                                    <button type="button" wire:click="setButtonRadius('subtle')" 
                                            onclick="const iframe = document.getElementById('preview-iframe'); if (iframe && iframe.contentWindow) { iframe.contentWindow.postMessage({ type: 'crm-customizer:update-theme', tokens: { button_radius: 'subtle' } }, '*'); }"
                                            class="py-1.5 px-2 rounded border text-[10px] font-semibold text-center transition cursor-pointer {{ $button_radius === 'subtle' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300' }}">
                                        Suave (4px)
                                    </button>
                                    <button type="button" wire:click="setButtonRadius('rounded')" 
                                            onclick="const iframe = document.getElementById('preview-iframe'); if (iframe && iframe.contentWindow) { iframe.contentWindow.postMessage({ type: 'crm-customizer:update-theme', tokens: { button_radius: 'rounded' } }, '*'); }"
                                            class="py-1.5 px-2 rounded-lg border text-[10px] font-semibold text-center transition cursor-pointer {{ $button_radius === 'rounded' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300' }}">
                                        Moderno (8px)
                                    </button>
                                    <button type="button" wire:click="setButtonRadius('pill')" 
                                            onclick="const iframe = document.getElementById('preview-iframe'); if (iframe && iframe.contentWindow) { iframe.contentWindow.postMessage({ type: 'crm-customizer:update-theme', tokens: { button_radius: 'pill' } }, '*'); }"
                                            class="py-1.5 px-2 rounded-full border text-[10px] font-semibold text-center transition cursor-pointer {{ $button_radius === 'pill' ? 'bg-amber-500 text-slate-950 border-amber-500 font-bold shadow-xs' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300' }}">
                                        Píldora
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- ========================================================= -->
                        <!-- 5. ACORDEÓN: TARJETAS DE INMUEBLE                         -->
                        <!-- ========================================================= -->
                        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-xs overflow-hidden transition-all">
                            <button type="button" 
                                    @click="toggle('openCards', 'des_cards')"
                                    class="w-full p-3.5 flex items-center justify-between text-left hover:bg-slate-50 dark:hover:bg-slate-800/60 transition cursor-pointer select-none">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-7 h-7 rounded-lg bg-amber-500/10 text-amber-500 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[17px]">view_agenda</span>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="text-xs font-bold text-slate-900 dark:text-white">Tarjetas de Inmuebles</span>
                                            <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-amber-500/15 text-amber-600 dark:text-amber-400 border border-amber-500/30 capitalize">
                                                {{ $card_style === 'shadow' ? 'Flotante' : ($card_style === 'bordered' ? 'Borde Fino' : 'Plana') }}
                                            </span>
                                        </div>
                                        <span class="text-[10px] text-slate-400 block truncate">Tratamiento visual de las fichas de propiedad</span>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-[18px] text-slate-400 transition-transform duration-200 shrink-0 ml-2" :class="openCards ? 'rotate-180' : ''">expand_more</span>
                            </button>

                            <div x-show="openCards" x-collapse class="p-3.5 border-t border-slate-100 dark:border-slate-800 space-y-2 bg-slate-50/50 dark:bg-slate-950/30">
                                <p class="text-[10px] text-slate-500 dark:text-slate-400">Tratamiento visual de las fichas de propiedad en la vitrina y catálogo.</p>
                                <div class="grid grid-cols-3 gap-1.5">
                                    <button type="button" wire:click="setCardStyle('shadow')" 
                                            class="p-2 rounded-lg border text-center transition cursor-pointer {{ $card_style === 'shadow' ? 'border-amber-500 bg-amber-500/10 text-amber-600 dark:text-amber-400 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300' }}">
                                        <span class="block text-[11px] font-bold">Flotante</span>
                                        <span class="text-[9px] text-slate-400">Con relieve</span>
                                    </button>
                                    <button type="button" wire:click="setCardStyle('bordered')" 
                                            class="p-2 rounded-lg border text-center transition cursor-pointer {{ $card_style === 'bordered' ? 'border-amber-500 bg-amber-500/10 text-amber-600 dark:text-amber-400 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300' }}">
                                        <span class="block text-[11px] font-bold">Borde Fino</span>
                                        <span class="text-[9px] text-slate-400">Contorno puro</span>
                                    </button>
                                    <button type="button" wire:click="setCardStyle('minimal')" 
                                            class="p-2 rounded-lg border text-center transition cursor-pointer {{ $card_style === 'minimal' ? 'border-amber-500 bg-amber-500/10 text-amber-600 dark:text-amber-400 font-bold' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300' }}">
                                        <span class="block text-[11px] font-bold">Plana</span>
                                        <span class="text-[9px] text-slate-400">Minimalista</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- ========================================================= -->
                        <!-- 6. ACORDEÓN: EDITOR DE CSS PERSONALIZADO                  -->
                        <!-- ========================================================= -->
                        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-xs overflow-hidden transition-all">
                            <button type="button" 
                                    @click="toggle('openCss', 'des_css')"
                                    class="w-full p-3.5 flex items-center justify-between text-left hover:bg-slate-50 dark:hover:bg-slate-800/60 transition cursor-pointer select-none">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-7 h-7 rounded-lg bg-amber-500/10 text-amber-500 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[17px]">code</span>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="text-xs font-bold text-slate-900 dark:text-white">Editor de CSS Personalizado</span>
                                            @if(!empty($custom_css))
                                                <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border border-emerald-500/30">
                                                    Código Activo
                                                </span>
                                            @endif
                                        </div>
                                        <span class="text-[10px] text-slate-400 block truncate">Inyección directa de reglas de estilo en vivo</span>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-[18px] text-slate-400 transition-transform duration-200 shrink-0 ml-2" :class="openCss ? 'rotate-180' : ''">expand_more</span>
                            </button>

                            <div x-show="openCss" x-collapse class="p-3.5 border-t border-slate-100 dark:border-slate-800 space-y-2 bg-slate-50/50 dark:bg-slate-950/30">
                                <div class="flex items-center justify-between text-[10px] text-slate-500">
                                    <span>Sintaxis CSS pura aplicada en vivo al portal</span>
                                    <button type="button" wire:click="$set('custom_css', '')" class="text-rose-500 hover:underline">Limpiar</button>
                                </div>
                                <textarea wire:model.live.debounce.400ms="custom_css"
                                          oninput="const iframe = document.getElementById('preview-iframe'); if (iframe && iframe.contentWindow) { iframe.contentWindow.postMessage({ type: 'crm-customizer:update-custom-css', css: this.value }, '*'); }"
                                          rows="6"
                                          placeholder="/* Reglas CSS adicionales */&#10;.custom-badge { text-transform: uppercase; }&#10;header { backdrop-filter: blur(12px); }"
                                          class="w-full p-2.5 rounded-lg bg-slate-950 border border-slate-800 text-amber-400 font-mono text-[11px] leading-relaxed focus:outline-none focus:border-amber-500 resize-y shadow-inner"></textarea>
                                <span class="text-[10px] text-emerald-600 dark:text-emerald-400 flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    <span>Compilación instantánea en el visor interactivo.</span>
                                </span>
                            </div>
                        </div>

                    </div>

                <!-- ------------------------------------------------------------- -->
                <!-- PESTAÑA 3: MARCA E IDENTIDAD (BRAND STUDIO & TRUST BADGES)     -->
                <!-- ------------------------------------------------------------- -->
                @elseif($active_tab === 'brand')
                    <div class="space-y-4" x-data="{ 
                        openLogo: getAccordion('br_logo', true), 
                        openFavicon: getAccordion('br_favicon', false), 
                        openBadges: getAccordion('br_badges', false), 
                        openContact: getAccordion('br_contact', false), 
                        openSeo: getAccordion('br_seo', false),
                        toggle(prop, key) {
                            this[prop] = !this[prop];
                            setAccordion(key, this[prop]);
                        }
                    }">

                        <!-- Encabezado de la pestaña -->
                        <div>
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-amber-500 text-[18px]">verified</span>
                                    <span>Identidad Visual & Marca</span>
                                </h3>
                                <span class="px-2 py-0.5 rounded text-[9px] font-mono font-bold bg-amber-500/10 border border-amber-500/30 text-amber-600 dark:text-amber-400 uppercase">
                                    Brand Studio
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                                Logotipos, escala visual, eslogan, sellos jurídicos y posicionamiento SEO.
                            </p>
                        </div>

                        <!-- ========================================================= -->
                        <!-- 1. ACORDEÓN: LOGOTIPO & IDENTIDAD CORPORATIVA            -->
                        <!-- ========================================================= -->
                        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-xs overflow-hidden transition-all">
                            <button type="button" 
                                    @click="toggle('openLogo', 'br_logo')"
                                    class="w-full p-3.5 flex items-center justify-between text-left hover:bg-slate-50 dark:hover:bg-slate-800/60 transition cursor-pointer select-none">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-7 h-7 rounded-lg bg-amber-500/10 text-amber-500 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[17px]">draw</span>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="text-xs font-bold text-slate-900 dark:text-white">Logotipo & Firma de Marca</span>
                                            <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-amber-500/15 text-amber-600 dark:text-amber-400 border border-amber-500/30 capitalize">
                                                {{ $logo_mode === 'typography' ? 'Firma Tipográfica' : 'Logotipo Gráfico' }}
                                            </span>
                                        </div>
                                        <span class="text-[10px] text-slate-400 block truncate">Modo de marca, archivos vectoriales y escala en navbar</span>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-[18px] text-slate-400 transition-transform duration-200 shrink-0 ml-2" :class="openLogo ? 'rotate-180' : ''">expand_more</span>
                            </button>

                            <div x-show="openLogo" x-collapse class="p-3.5 border-t border-slate-100 dark:border-slate-800 space-y-4 bg-slate-50/50 dark:bg-slate-950/30">
                                <!-- Selector de Modalidad: Tipográfica vs Gráfica -->
                                <div class="space-y-2">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Modalidad de Firma</span>
                                    <div class="grid grid-cols-2 gap-2">
                                        <button type="button" wire:click="setLogoMode('typography')" 
                                                class="p-2.5 rounded-lg border text-left transition cursor-pointer {{ $logo_mode === 'typography' ? 'border-amber-500 bg-amber-50/60 dark:bg-amber-500/10 shadow-xs ring-1 ring-amber-500' : 'border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 hover:border-slate-300 dark:hover:border-slate-700' }}">
                                            <div class="flex items-center justify-between mb-1">
                                                <strong class="text-xs font-bold text-slate-900 dark:text-white">Tipográfica</strong>
                                                @if($logo_mode === 'typography')
                                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                                @endif
                                            </div>
                                            <p class="text-[10px] text-slate-500 dark:text-slate-400 leading-tight">Monograma e iniciales con tipografía activa.</p>
                                        </button>

                                        <button type="button" wire:click="setLogoMode('image')" 
                                                class="p-2.5 rounded-lg border text-left transition cursor-pointer {{ $logo_mode === 'image' ? 'border-amber-500 bg-amber-50/60 dark:bg-amber-500/10 shadow-xs ring-1 ring-amber-500' : 'border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 hover:border-slate-300 dark:hover:border-slate-700' }}">
                                            <div class="flex items-center justify-between mb-1">
                                                <strong class="text-xs font-bold text-slate-900 dark:text-white">Logotipo Gráfico</strong>
                                                @if($logo_mode === 'image')
                                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                                @endif
                                            </div>
                                            <p class="text-[10px] text-slate-500 dark:text-slate-400 leading-tight">Archivos vectoriales SVG o PNG en alta resolución.</p>
                                        </button>
                                    </div>
                                </div>

                                <!-- PANEL A: FIRMA TIPOGRÁFICA -->
                                @if($logo_mode === 'typography')
                                <div class="p-3.5 bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-800 space-y-3">
                                    <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-2">
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Firma Tipográfica en Vivo</span>
                                        <span class="text-[10px] text-emerald-600 dark:text-emerald-400 font-semibold flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                            <span>Activa</span>
                                        </span>
                                    </div>

                                    <!-- Previsualización Tipográfica en vivo -->
                                    <div class="p-4 rounded-lg bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 flex items-center space-x-3 shadow-xs">
                                        <div class="w-10 h-10 rounded bg-slate-900 text-white font-bold text-xl flex items-center justify-center shrink-0 shadow-sm" style="background-color: {{ $color_primary }};">
                                            {{ substr(!empty($commercial_name) ? $commercial_name : (auth()->user()?->agency?->commercial_name ?? 'S'), 0, 1) }}
                                        </div>
                                        <div class="min-w-0">
                                            <span class="block text-base font-bold tracking-tight truncate leading-tight" style="font-family: '{{ $font_heading }}', Georgia, serif; color: {{ $color_primary }};">
                                                {{ !empty($commercial_name) ? $commercial_name : (auth()->user()?->agency?->commercial_name ?? 'Salamanca Luxury Real Estate') }}
                                            </span>
                                            <span class="block text-[10px] uppercase tracking-widest text-slate-400 font-medium truncate mt-0.5">
                                                {{ $brand_tagline }}
                                            </span>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Nombre Comercial de la Agencia</label>
                                        <input type="text" 
                                               wire:model.live.debounce.300ms="commercial_name" 
                                               oninput="const iframe = document.getElementById('preview-iframe'); if (iframe && iframe.contentWindow) { iframe.contentWindow.postMessage({ type: 'crm-customizer:update-brand', brand: { commercial_name: this.value } }, '*'); }"
                                               placeholder="Salamanca Luxury Real Estate"
                                               class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-amber-500 shadow-xs">
                                        <span class="text-[10px] text-slate-500 block mt-0.5">Nombre principal de la firma en la cabecera, monograma y portal.</span>
                                    </div>

                                    <div>
                                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Eslogan o Tagline de Marca</label>
                                        <input type="text" 
                                               wire:model.live.debounce.300ms="brand_tagline" 
                                               oninput="const iframe = document.getElementById('preview-iframe'); if (iframe && iframe.contentWindow) { iframe.contentWindow.postMessage({ type: 'crm-customizer:update-brand', brand: { brand_tagline: this.value } }, '*'); }"
                                               placeholder="Madrid • Luxury Real Estate"
                                               class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-amber-500 shadow-xs">
                                        <span class="text-[10px] text-slate-500 block mt-0.5">Aparece bajo el nombre comercial en la cabecera.</span>
                                    </div>
                                </div>
                                @endif

                                <!-- PANEL B: LOGOTIPO GRÁFICO (ARCHIVOS Y ESCALA) -->
                                @if($logo_mode === 'image')
                                <div class="space-y-4">
                                    <!-- Previsualización Dual en Vivo -->
                                    <div class="space-y-2">
                                        <div class="flex items-center justify-between">
                                            <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Previsualización Dual en Vivo</span>
                                            <span class="text-[9px] text-slate-400">Contraste diurno / nocturno</span>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2">
                                            <!-- Fondo Claro (Diurno) -->
                                            <div class="p-3 rounded-lg border border-slate-200 dark:border-slate-800 bg-white flex flex-col items-center justify-center min-h-[85px] shadow-xs relative">
                                                <span class="text-[9px] uppercase tracking-wider text-slate-400 font-semibold mb-1.5">Cabecera (Fondo Claro)</span>
                                                @if(!empty($logo_dark))
                                                    <div class="flex items-center justify-center max-h-12 w-full p-1">
                                                        <img src="{{ $logo_dark }}" alt="Logo Principal" style="height: {{ $logo_height }}px;" class="max-w-full max-h-12 object-contain">
                                                    </div>
                                                @else
                                                    <div class="flex flex-col items-center justify-center text-slate-400 py-1">
                                                        <span class="material-symbols-outlined text-[18px] opacity-40">hide_image</span>
                                                        <span class="text-[9px] italic text-slate-400">Sin archivo</span>
                                                    </div>
                                                @endif
                                            </div>

                                            <!-- Fondo Oscuro (Footer / Modo Noche) -->
                                            <div class="p-3 rounded-lg border border-slate-800 bg-slate-950 flex flex-col items-center justify-center min-h-[85px] shadow-xs relative">
                                                <span class="text-[9px] uppercase tracking-wider text-slate-500 font-semibold mb-1.5">Footer (Fondo Oscuro)</span>
                                                @if(!empty($logo_light))
                                                    <div class="flex items-center justify-center max-h-12 w-full p-1">
                                                        <img src="{{ $logo_light }}" alt="Logo Claro" style="height: {{ $logo_height }}px;" class="max-w-full max-h-12 object-contain">
                                                    </div>
                                                @elseif(!empty($logo_dark))
                                                    <div class="flex items-center justify-center max-h-12 w-full p-1">
                                                        <img src="{{ $logo_dark }}" alt="Logo Principal" style="height: {{ $logo_height }}px;" class="max-w-full max-h-12 object-contain brightness-200">
                                                    </div>
                                                @else
                                                    <div class="flex flex-col items-center justify-center text-slate-600 py-1">
                                                        <span class="material-symbols-outlined text-[18px] opacity-40">hide_image</span>
                                                        <span class="text-[9px] italic text-slate-600">Sin archivo</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Deslizador de Altura del Logo -->
                                    <div class="p-3 bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-800 space-y-1.5">
                                        <div class="flex items-center justify-between text-xs">
                                            <span class="font-bold text-slate-800 dark:text-white">Altura del Logotipo en Navbar</span>
                                            <span class="font-mono text-amber-500 font-bold">{{ $logo_height }} px</span>
                                        </div>
                                        <input type="range" min="24" max="64" step="2"
                                               wire:model.live="logo_height"
                                               oninput="const iframe = document.getElementById('preview-iframe'); if (iframe && iframe.contentWindow) { iframe.contentWindow.postMessage({ type: 'crm-customizer:update-brand', brand: { logo_height: this.value } }, '*'); }"
                                               class="w-full accent-amber-500 cursor-pointer">
                                        <div class="flex justify-between text-[9px] text-slate-400">
                                            <span>24px (Discreto)</span>
                                            <span>40px (Equilibrado)</span>
                                            <span>64px (Presencia VIP)</span>
                                        </div>
                                    </div>

                                    <!-- Carga y Gestión de Logotipos -->
                                    <div class="p-3 bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-800 space-y-3.5">
                                        <div>
                                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Nombre Comercial de la Agencia</label>
                                            <input type="text" 
                                                   wire:model.live.debounce.300ms="commercial_name" 
                                                   oninput="const iframe = document.getElementById('preview-iframe'); if (iframe && iframe.contentWindow) { iframe.contentWindow.postMessage({ type: 'crm-customizer:update-brand', brand: { commercial_name: this.value } }, '*'); }"
                                                   placeholder="Salamanca Luxury Real Estate"
                                                   class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-amber-500 shadow-xs">
                                            <span class="text-[10px] text-slate-500 block mt-0.5">Nombre corporativo y texto alternativo oficial de la firma.</span>
                                        </div>

                                        <!-- DROPZONE 1: LOGO PRINCIPAL (FONDO CLARO) -->
                                        <div>
                                            <div class="flex items-center justify-between mb-1.5">
                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                                                    Logo Principal (Para Fondo Claro)
                                                </label>
                                                @if(!empty($logo_dark))
                                                    <button type="button" 
                                                            wire:click="removeLogoDark" 
                                                            class="text-[9px] text-rose-500 hover:text-rose-600 hover:underline flex items-center gap-0.5 cursor-pointer z-30 relative">
                                                        <span class="material-symbols-outlined text-[12px]">delete</span> Eliminar
                                                    </button>
                                                @endif
                                            </div>

                                            <div x-data="{ isDropping: false }"
                                                 @dragover.prevent="isDropping = true"
                                                 @dragleave.prevent="isDropping = false"
                                                 @drop="isDropping = false"
                                                 :class="isDropping ? 'border-amber-500 bg-amber-50/50 dark:bg-amber-950/20 ring-2 ring-amber-500/30' : 'border-slate-300 dark:border-slate-700 hover:border-amber-500/60 bg-slate-50 dark:bg-slate-950/40'"
                                                 class="relative border-2 border-dashed rounded-xl p-3.5 transition-all text-center flex flex-col items-center justify-center cursor-pointer group">
                                                
                                                <input type="file" 
                                                       wire:model="uploaded_logo_dark" 
                                                       accept=".png,.jpg,.jpeg,.webp,.svg,image/png,image/jpeg,image/webp,image/svg+xml"
                                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20">

                                                <!-- Spinner de Carga -->
                                                <div wire:loading wire:target="uploaded_logo_dark" class="flex flex-col items-center justify-center py-2 text-amber-500">
                                                    <svg class="animate-spin h-5 w-5 mb-1 text-amber-500" fill="none" viewBox="0 0 24 24">
                                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                    </svg>
                                                    <span class="text-[10px] font-semibold">Procesando y guardando logotipo...</span>
                                                </div>

                                                <!-- Vista Normal -->
                                                <div wire:loading.remove wire:target="uploaded_logo_dark" class="w-full flex flex-col items-center">
                                                    @if(!empty($logo_dark))
                                                        <div class="flex items-center gap-2.5 w-full bg-white dark:bg-slate-900 p-2 rounded-lg border border-slate-200 dark:border-slate-800">
                                                            <div class="w-14 h-9 bg-slate-100 dark:bg-slate-800 rounded flex items-center justify-center p-1 shrink-0 overflow-hidden">
                                                                <img src="{{ $logo_dark }}" alt="Logo Principal" class="max-h-full max-w-full object-contain">
                                                            </div>
                                                            <div class="flex-1 min-w-0 text-left">
                                                                <span class="text-xs font-semibold text-slate-800 dark:text-slate-200 block truncate">Logotipo asignado</span>
                                                                <span class="text-[9px] text-amber-600 dark:text-amber-400 font-medium">Arrastra o pulsa para reemplazar</span>
                                                            </div>
                                                            <span class="material-symbols-outlined text-[18px] text-slate-400 group-hover:text-amber-500 transition-colors">cloud_sync</span>
                                                        </div>
                                                    @else
                                                        <div class="w-8 h-8 rounded-full bg-amber-500/10 text-amber-500 flex items-center justify-center mb-1 group-hover:scale-105 transition-transform">
                                                            <span class="material-symbols-outlined text-[18px]">cloud_upload</span>
                                                        </div>
                                                        <p class="text-[11px] font-semibold text-slate-700 dark:text-slate-300">
                                                            Arrastra tu logotipo o <span class="text-amber-600 dark:text-amber-400 underline font-bold">explora</span>
                                                        </p>
                                                        <p class="text-[9px] text-slate-400 mt-0.5">PNG transparente, SVG, WebP o JPG (Máx. 2 MB)</p>
                                                    @endif
                                                </div>
                                            </div>

                                            <!-- Opción secundaria para vincular URL -->
                                            <div x-data="{ showUrl: false }" class="mt-1">
                                                <button type="button" @click="showUrl = !showUrl" class="text-[9px] text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 flex items-center gap-1 transition-colors">
                                                    <span class="material-symbols-outlined text-[11px]" x-text="showUrl ? 'expand_less' : 'link'"></span>
                                                    <span x-text="showUrl ? 'Ocultar campo de URL directa' : 'O vincular mediante URL directa'"></span>
                                                </button>
                                                <div x-show="showUrl" x-cloak class="mt-1">
                                                    <input type="text" 
                                                           wire:model.live.debounce.300ms="logo_dark" 
                                                           oninput="const iframe = document.getElementById('preview-iframe'); if (iframe && iframe.contentWindow) { iframe.contentWindow.postMessage({ type: 'crm-customizer:update-brand', brand: { logo_dark: this.value } }, '*'); }"
                                                           placeholder="https://.../logo-dark.svg"
                                                           class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1 text-xs font-mono text-slate-900 dark:text-white focus:outline-none focus:border-amber-500 shadow-xs">
                                                </div>
                                            </div>

                                            @error('uploaded_logo_dark')
                                                <p class="text-[10px] text-rose-500 font-medium mt-1 flex items-center gap-1">
                                                    <span class="material-symbols-outlined text-[13px]">warning</span> {{ $message }}
                                                </p>
                                            @enderror
                                        </div>

                                        <!-- DROPZONE 2: LOGO ALTERNATIVO (FONDO OSCURO) -->
                                        <div>
                                            <div class="flex items-center justify-between mb-1.5">
                                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                                                    Logo Alternativo (Para Fondo Oscuro)
                                                </label>
                                                @if(!empty($logo_light))
                                                    <button type="button" 
                                                            wire:click="removeLogoLight" 
                                                            class="text-[9px] text-rose-500 hover:text-rose-600 hover:underline flex items-center gap-0.5 cursor-pointer z-30 relative">
                                                        <span class="material-symbols-outlined text-[12px]">delete</span> Eliminar
                                                    </button>
                                                @endif
                                            </div>

                                            <div x-data="{ isDropping: false }"
                                                 @dragover.prevent="isDropping = true"
                                                 @dragleave.prevent="isDropping = false"
                                                 @drop="isDropping = false"
                                                 :class="isDropping ? 'border-amber-500 bg-amber-50/50 dark:bg-amber-950/20 ring-2 ring-amber-500/30' : 'border-slate-300 dark:border-slate-700 hover:border-amber-500/60 bg-slate-50 dark:bg-slate-950/40'"
                                                 class="relative border-2 border-dashed rounded-xl p-3.5 transition-all text-center flex flex-col items-center justify-center cursor-pointer group">
                                                
                                                <input type="file" 
                                                       wire:model="uploaded_logo_light" 
                                                       accept=".png,.jpg,.jpeg,.webp,.svg,image/png,image/jpeg,image/webp,image/svg+xml"
                                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20">

                                                <!-- Spinner de Carga -->
                                                <div wire:loading wire:target="uploaded_logo_light" class="flex flex-col items-center justify-center py-2 text-amber-500">
                                                    <svg class="animate-spin h-5 w-5 mb-1 text-amber-500" fill="none" viewBox="0 0 24 24">
                                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                    </svg>
                                                    <span class="text-[10px] font-semibold">Procesando y guardando logotipo...</span>
                                                </div>

                                                <!-- Vista Normal -->
                                                <div wire:loading.remove wire:target="uploaded_logo_light" class="w-full flex flex-col items-center">
                                                    @if(!empty($logo_light))
                                                        <div class="flex items-center gap-2.5 w-full bg-slate-900 p-2 rounded-lg border border-slate-800">
                                                            <div class="w-14 h-9 bg-slate-950 rounded flex items-center justify-center p-1 shrink-0 overflow-hidden">
                                                                <img src="{{ $logo_light }}" alt="Logo Claro" class="max-h-full max-w-full object-contain">
                                                            </div>
                                                            <div class="flex-1 min-w-0 text-left">
                                                                <span class="text-xs font-semibold text-white block truncate">Logo claro asignado</span>
                                                                <span class="text-[9px] text-amber-400 font-medium">Arrastra o pulsa para reemplazar</span>
                                                            </div>
                                                            <span class="material-symbols-outlined text-[18px] text-slate-400 group-hover:text-amber-500 transition-colors">cloud_sync</span>
                                                        </div>
                                                    @else
                                                        <div class="w-8 h-8 rounded-full bg-amber-500/10 text-amber-500 flex items-center justify-center mb-1 group-hover:scale-105 transition-transform">
                                                            <span class="material-symbols-outlined text-[18px]">cloud_upload</span>
                                                        </div>
                                                        <p class="text-[11px] font-semibold text-slate-700 dark:text-slate-300">
                                                            Arrastra tu logotipo o <span class="text-amber-600 dark:text-amber-400 underline font-bold">explora</span>
                                                        </p>
                                                        <p class="text-[9px] text-slate-400 mt-0.5">Versión para pie de página y fondos oscuros (Máx. 2 MB)</p>
                                                    @endif
                                                </div>
                                            </div>

                                            <!-- Opción secundaria para vincular URL -->
                                            <div x-data="{ showUrl: false }" class="mt-1">
                                                <button type="button" @click="showUrl = !showUrl" class="text-[9px] text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 flex items-center gap-1 transition-colors">
                                                    <span class="material-symbols-outlined text-[11px]" x-text="showUrl ? 'expand_less' : 'link'"></span>
                                                    <span x-text="showUrl ? 'Ocultar campo de URL directa' : 'O vincular mediante URL directa'"></span>
                                                </button>
                                                <div x-show="showUrl" x-cloak class="mt-1">
                                                    <input type="text" 
                                                           wire:model.live.debounce.300ms="logo_light" 
                                                           oninput="const iframe = document.getElementById('preview-iframe'); if (iframe && iframe.contentWindow) { iframe.contentWindow.postMessage({ type: 'crm-customizer:update-brand', brand: { logo_light: this.value } }, '*'); }"
                                                           placeholder="https://.../logo-light.svg"
                                                           class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1 text-xs font-mono text-slate-900 dark:text-white focus:outline-none focus:border-amber-500 shadow-xs">
                                                </div>
                                            </div>

                                            @error('uploaded_logo_light')
                                                <p class="text-[10px] text-rose-500 font-medium mt-1 flex items-center gap-1">
                                                    <span class="material-symbols-outlined text-[13px]">warning</span> {{ $message }}
                                                </p>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- ========================================================= -->
                        <!-- 2. ACORDEÓN: FAVICON & PESTAÑA DEL NAVEGADOR              -->
                        <!-- ========================================================= -->
                        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-xs overflow-hidden transition-all">
                            <button type="button" 
                                    @click="toggle('openFavicon', 'br_favicon')"
                                    class="w-full p-3.5 flex items-center justify-between text-left hover:bg-slate-50 dark:hover:bg-slate-800/60 transition cursor-pointer select-none">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-7 h-7 rounded-lg bg-amber-500/10 text-amber-500 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[17px]">tab</span>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="text-xs font-bold text-slate-900 dark:text-white">Favicon & Pestaña</span>
                                            @if(!empty($favicon))
                                                <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border border-emerald-500/30">
                                                    Icono Personalizado
                                                </span>
                                            @else
                                                <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-slate-500/15 text-slate-600 dark:text-slate-400 border border-slate-500/30">
                                                    Por Defecto
                                                </span>
                                            @endif
                                        </div>
                                        <span class="text-[10px] text-slate-400 block truncate">Icono de la pestaña del navegador (.ico, .png, .svg)</span>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-[18px] text-slate-400 transition-transform duration-200 shrink-0 ml-2" :class="openFavicon ? 'rotate-180' : ''">expand_more</span>
                            </button>

                            <div x-show="openFavicon" x-collapse class="p-3.5 border-t border-slate-100 dark:border-slate-800 space-y-3.5 bg-slate-50/50 dark:bg-slate-950/30">
                                <!-- Simulación de pestaña de Chrome / Navegador -->
                                <div class="p-2.5 rounded-lg bg-slate-200/70 dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800">
                                    <div class="flex items-center justify-between mb-1.5 px-0.5">
                                        <span class="text-[9px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Previsualización de la Pestaña</span>
                                        <span class="inline-flex items-center gap-1 text-[9px] text-emerald-600 dark:text-emerald-400 font-semibold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> En vivo
                                        </span>
                                    </div>
                                    <div class="px-3 py-1.5 bg-white dark:bg-slate-950 rounded-md border border-slate-200 dark:border-slate-800 flex items-center space-x-2 shadow-xs max-w-full min-w-0">
                                        @if(!empty($favicon))
                                            <img src="{{ $favicon }}" alt="Favicon" class="w-4 h-4 object-contain shrink-0">
                                        @else
                                            <div class="w-4 h-4 rounded-full bg-amber-500 flex items-center justify-center text-[9px] font-bold text-slate-950 shrink-0">
                                                {{ substr(!empty($commercial_name) ? $commercial_name : (auth()->user()?->agency?->commercial_name ?? 'S'), 0, 1) }}
                                            </div>
                                        @endif
                                        <span class="text-[11px] font-medium text-slate-700 dark:text-slate-300 truncate">
                                            {{ !empty($seo_title) ? $seo_title : ((!empty($commercial_name) ? $commercial_name : (auth()->user()?->agency?->commercial_name ?? 'Salamanca Luxury')) . ' | Propiedades Exclusivas') }}
                                        </span>
                                        <span class="material-symbols-outlined text-[13px] text-slate-400 shrink-0 ml-auto">close</span>
                                    </div>
                                </div>

                                <!-- Título de la Pestaña (SEO Title) -->
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between">
                                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                                            Título de la Pestaña del Navegador
                                        </label>
                                        <span class="text-[9px] font-mono text-slate-400">
                                            {{ strlen($seo_title ?? '') }} / 60
                                        </span>
                                    </div>
                                    <div class="relative">
                                        <input type="text" 
                                               wire:model.live.debounce.300ms="seo_title" 
                                               placeholder="{{ !empty($commercial_name) ? $commercial_name : (auth()->user()?->agency?->commercial_name ?? 'Salamanca Luxury') }} | Propiedades Exclusivas"
                                               class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 shadow-xs transition-colors pr-7">
                                        @if(!empty($seo_title))
                                            <button type="button" 
                                                    wire:click="$set('seo_title', '')" 
                                                    title="Restablecer a título automático"
                                                    class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                                                <span class="material-symbols-outlined text-[14px]">close</span>
                                            </button>
                                        @endif
                                    </div>
                                    <p class="text-[10px] text-slate-400 dark:text-slate-500 leading-tight">
                                        Texto que verán tus visitantes en la pestaña del navegador y en los resultados de Google (SEO). Si lo dejas vacío, se usará automáticamente el nombre de tu agencia.
                                    </p>
                                </div>

                                <div class="space-y-1.5 pt-1">
                                    <div class="flex items-center justify-between mb-1">
                                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                                            Icono de la Pestaña (Favicon)
                                        </label>
                                        @if(!empty($favicon))
                                            <button type="button" 
                                                    wire:click="removeFavicon" 
                                                    class="text-[9px] text-rose-500 hover:text-rose-600 hover:underline flex items-center gap-0.5 cursor-pointer z-30 relative">
                                                <span class="material-symbols-outlined text-[12px]">delete</span> Eliminar
                                            </button>
                                        @endif
                                    </div>

                                    <!-- Dropzone Favicon -->
                                    <div x-data="{ isDropping: false }"
                                         @dragover.prevent="isDropping = true"
                                         @dragleave.prevent="isDropping = false"
                                         @drop="isDropping = false"
                                         :class="isDropping ? 'border-amber-500 bg-amber-50/50 dark:bg-amber-950/20 ring-2 ring-amber-500/30' : 'border-slate-300 dark:border-slate-700 hover:border-amber-500/60 bg-slate-50 dark:bg-slate-950/40'"
                                         class="relative border-2 border-dashed rounded-xl p-3.5 transition-all text-center flex flex-col items-center justify-center cursor-pointer group">
                                        
                                        <input type="file" 
                                               wire:model="uploaded_favicon" 
                                               accept=".ico,.png,.svg,image/x-icon,image/vnd.microsoft.icon,image/png,image/svg+xml"
                                               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20">

                                        <!-- Spinner de Carga -->
                                        <div wire:loading wire:target="uploaded_favicon" class="flex flex-col items-center justify-center py-2 text-amber-500">
                                            <svg class="animate-spin h-5 w-5 mb-1 text-amber-500" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            <span class="text-[10px] font-semibold">Procesando y guardando favicon...</span>
                                        </div>

                                        <!-- Vista Normal -->
                                        <div wire:loading.remove wire:target="uploaded_favicon" class="w-full flex flex-col items-center">
                                            @if(!empty($favicon))
                                                <div class="flex items-center gap-2.5 w-full bg-white dark:bg-slate-900 p-2 rounded-lg border border-slate-200 dark:border-slate-800">
                                                    <div class="w-10 h-10 bg-slate-100 dark:bg-slate-800 rounded flex items-center justify-center p-1.5 shrink-0 overflow-hidden">
                                                        <img src="{{ $favicon }}" alt="Favicon" class="max-h-full max-w-full object-contain">
                                                    </div>
                                                    <div class="flex-1 min-w-0 text-left">
                                                        <span class="text-xs font-semibold text-slate-800 dark:text-slate-200 block truncate">Favicon activo</span>
                                                        <span class="text-[9px] text-amber-600 dark:text-amber-400 font-medium">Arrastra o pulsa para reemplazar</span>
                                                    </div>
                                                    <span class="material-symbols-outlined text-[18px] text-slate-400 group-hover:text-amber-500 transition-colors">cloud_sync</span>
                                                </div>
                                            @else
                                                <div class="w-8 h-8 rounded-full bg-amber-500/10 text-amber-500 flex items-center justify-center mb-1 group-hover:scale-105 transition-transform">
                                                    <span class="material-symbols-outlined text-[18px]">tab</span>
                                                </div>
                                                <p class="text-[11px] font-semibold text-slate-700 dark:text-slate-300">
                                                    Arrastra tu favicon o <span class="text-amber-600 dark:text-amber-400 underline font-bold">explora</span>
                                                </p>
                                                <p class="text-[9px] text-slate-400 mt-0.5">Formatos: .ico, .png, .svg (Máx. 1 MB, recomendado &lt; 100 KB)</p>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Opción secundaria para vincular URL -->
                                    <div x-data="{ showUrl: false }" class="mt-1">
                                        <button type="button" @click="showUrl = !showUrl" class="text-[9px] text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 flex items-center gap-1 transition-colors">
                                            <span class="material-symbols-outlined text-[11px]" x-text="showUrl ? 'expand_less' : 'link'"></span>
                                            <span x-text="showUrl ? 'Ocultar campo de URL directa' : 'O vincular mediante URL directa'"></span>
                                        </button>
                                        <div x-show="showUrl" x-cloak class="mt-1">
                                            <input type="text" 
                                                   wire:model.live.debounce.300ms="favicon" 
                                                   placeholder="https://.../favicon.ico o png"
                                                   class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1 text-xs font-mono text-slate-900 dark:text-white focus:outline-none focus:border-amber-500 shadow-xs">
                                        </div>
                                    </div>

                                    @error('uploaded_favicon')
                                        <p class="text-[10px] text-rose-500 font-medium mt-1 flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[13px]">warning</span> {{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- ========================================================= -->
                        <!-- 3. ACORDEÓN: SELLOS DE CONFIANZA & ACREDITACIONES         -->
                        <!-- ========================================================= -->
                        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-xs overflow-hidden transition-all">
                            <button type="button" 
                                    @click="toggle('openBadges', 'br_badges')"
                                    class="w-full p-3.5 flex items-center justify-between text-left hover:bg-slate-50 dark:hover:bg-slate-800/60 transition cursor-pointer select-none">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-7 h-7 rounded-lg bg-amber-500/10 text-amber-500 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[17px]">verified_user</span>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="text-xs font-bold text-slate-900 dark:text-white">Garantía Jurídica & Colegiada</span>
                                            <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-amber-500/15 text-amber-600 dark:text-amber-400 border border-amber-500/30">
                                                Trust Badges
                                            </span>
                                        </div>
                                        <span class="text-[10px] text-slate-400 block truncate">COAPI, AICAT/RAIN y protocolos antiblanqueo SEPBLAC</span>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-[18px] text-slate-400 transition-transform duration-200 shrink-0 ml-2" :class="openBadges ? 'rotate-180' : ''">expand_more</span>
                            </button>

                            <div x-show="openBadges" x-collapse class="p-3.5 border-t border-slate-100 dark:border-slate-800 space-y-3 bg-slate-50/50 dark:bg-slate-950/30">
                                <p class="text-[10px] text-slate-500 dark:text-slate-400">Acreditaciones oficiales visibles en el pie de página del portal.</p>

                                <!-- CIF / NIF Identificación Fiscal -->
                                <div class="p-3 bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-800 space-y-2">
                                    <label class="block text-xs font-bold text-slate-800 dark:text-white">Identificación Fiscal (CIF / NIF)</label>
                                    <input type="text" wire:model.live.debounce.300ms="cif_nif" placeholder="Ej. B-87654321"
                                           class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-amber-500 shadow-xs">
                                </div>

                                <!-- COAPI Badge -->
                                <div class="p-3 bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-800 space-y-2">
                                    <label class="block text-xs font-bold text-slate-800 dark:text-white">Acreditación COAPI / API</label>
                                    <input type="text" wire:model.live.debounce.300ms="coapi_number" placeholder="Ej. Colegiado COAPI #2841"
                                           class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-amber-500 shadow-xs">
                                </div>

                                <!-- RAIN Autonómico -->
                                <div class="p-3 bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-800 space-y-2">
                                    <label class="block text-xs font-bold text-slate-800 dark:text-white">Registro Autonómico de Agentes (RAIN / AICAT)</label>
                                    <input type="text" wire:model.live.debounce.300ms="rain_number" placeholder="Ej. RAICV-0492/2023 o RAIN Madrid"
                                           class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-amber-500 shadow-xs">
                                </div>

                                <!-- Protocolo PBC / SEPBLAC -->
                                <div class="p-3 bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-800 flex items-center justify-between">
                                    <div>
                                        <span class="text-xs font-bold text-slate-800 dark:text-white block">Prevención de Blanqueo (PBC / SEPBLAC)</span>
                                        <span class="text-[10px] text-slate-500">Muestra el protocolo notarial en avisos legales.</span>
                                    </div>
                                    <input type="checkbox" wire:model.live="show_pbc_badge" class="rounded text-amber-500 focus:ring-0 text-sm">
                                </div>
                            </div>
                        </div>

                        <!-- ========================================================= -->
                        <!-- 4. ACORDEÓN: CONTACTO DIRECTO & REDES SOCIALES            -->
                        <!-- ========================================================= -->
                        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-xs overflow-hidden transition-all">
                            <button type="button" 
                                    @click="toggle('openContact', 'br_contact')"
                                    class="w-full p-3.5 flex items-center justify-between text-left hover:bg-slate-50 dark:hover:bg-slate-800/60 transition cursor-pointer select-none">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-7 h-7 rounded-lg bg-amber-500/10 text-amber-500 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[17px]">headset_mic</span>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="text-xs font-bold text-slate-900 dark:text-white">Canales de Contacto Directo</span>
                                            @if(!empty($whatsapp_number))
                                                <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border border-emerald-500/30">
                                                    WhatsApp Activo
                                                </span>
                                            @endif
                                        </div>
                                        <span class="text-[10px] text-slate-400 block truncate">WhatsApp Business e Instagram oficial</span>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-[18px] text-slate-400 transition-transform duration-200 shrink-0 ml-2" :class="openContact ? 'rotate-180' : ''">expand_more</span>
                            </button>

                            <div x-show="openContact" x-collapse class="p-3.5 border-t border-slate-100 dark:border-slate-800 space-y-3 bg-slate-50/50 dark:bg-slate-950/30">
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">WhatsApp Business</label>
                                        <input type="text" wire:model.live.debounce.300ms="whatsapp_number" placeholder="+34 600..."
                                               class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-amber-500 shadow-xs">
                                    </div>

                                    <div>
                                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Instagram (@)</label>
                                        <input type="text" wire:model.live.debounce.300ms="instagram_url" placeholder="@agencia_luxury"
                                               class="w-full bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-amber-500 shadow-xs">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ========================================================= -->
                        <!-- 5. ACORDEÓN: POSICIONAMIENTO SEO & OPEN GRAPH             -->
                        <!-- ========================================================= -->
                        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-xs overflow-hidden transition-all">
                            <button type="button" 
                                    @click="toggle('openSeo', 'br_seo')"
                                    class="w-full p-3.5 flex items-center justify-between text-left hover:bg-slate-50 dark:hover:bg-slate-800/60 transition cursor-pointer select-none">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-7 h-7 rounded-lg bg-amber-500/10 text-amber-500 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[17px]">share</span>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="text-xs font-bold text-slate-900 dark:text-white">SEO & Redes Sociales</span>
                                            <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-amber-500/15 text-amber-600 dark:text-amber-400 border border-amber-500/30">
                                                Open Graph
                                            </span>
                                        </div>
                                        <span class="text-[10px] text-slate-400 block truncate">Meta etiquetas y previsualización para Google y WhatsApp</span>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-[18px] text-slate-400 transition-transform duration-200 shrink-0 ml-2" :class="openSeo ? 'rotate-180' : ''">expand_more</span>
                            </button>

                            <div x-show="openSeo" x-collapse class="p-3.5 border-t border-slate-100 dark:border-slate-800 space-y-3 bg-slate-50/50 dark:bg-slate-950/30">
                                <p class="text-[10px] text-slate-500 dark:text-slate-400">Controla cómo se muestra tu portal al compartirse por WhatsApp, redes y en buscadores.</p>

                                <!-- Meta Title -->
                                <div class="p-3 bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-800 space-y-1.5">
                                    <div class="flex items-center justify-between">
                                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Meta Título (SEO Title)</label>
                                        <span class="text-[9px] font-mono text-slate-400">{{ strlen($seo_title ?? '') }} / 60</span>
                                    </div>
                                    <input type="text" wire:model.live.debounce.300ms="seo_title" 
                                           placeholder="{{ !empty($commercial_name) ? $commercial_name : (auth()->user()?->agency?->commercial_name ?? 'Salamanca Luxury') }} | Fincas y Propiedades Exclusivas"
                                           class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-amber-500 shadow-xs">
                                </div>

                                <!-- Meta Description -->
                                <div class="p-3 bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-800 space-y-1.5">
                                    <div class="flex items-center justify-between">
                                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Meta Descripción SEO</label>
                                        <span class="text-[9px] font-mono text-slate-400">{{ strlen($seo_description ?? '') }} / 160</span>
                                    </div>
                                    <textarea wire:model.live.debounce.300ms="seo_description" rows="2"
                                              placeholder="Agencia boutique especializada en propiedades de alto standing, áticos y villas en las zonas más cotizadas..."
                                              class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-amber-500 shadow-xs resize-none"></textarea>
                                </div>

                                <!-- Imagen Social (Open Graph) -->
                                <div class="p-3 bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-800 space-y-2">
                                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Imagen para Redes Sociales (1200x630)</label>
                                    <input type="text" wire:model.live.debounce.300ms="og_image" placeholder="https://.../social-share.jpg"
                                           class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded px-2.5 py-1.5 text-xs text-slate-900 dark:text-white font-mono focus:outline-none focus:border-amber-500 shadow-xs">
                                    
                                    <div class="flex items-center justify-between pt-1">
                                        <label class="text-[10px] text-slate-500 flex items-center gap-1 cursor-pointer">
                                            <span class="material-symbols-outlined text-[15px] text-amber-500">upload_file</span>
                                            <span>Subir imagen desde PC</span>
                                            <input type="file" wire:model="uploaded_og_image" accept="image/*" class="hidden">
                                        </label>
                                        <span wire:loading wire:target="uploaded_og_image" class="text-[10px] text-amber-500 font-medium flex items-center gap-1">
                                            <svg class="animate-spin h-3 w-3 text-amber-500" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                            <span>Subiendo...</span>
                                        </span>
                                    </div>
                                    <p class="text-[9px] text-slate-400 dark:text-slate-500 mt-0.5">Máx. 3 MB · Dimensiones óptimas: 1200×630px en JPG o WebP (&lt; 800 KB)</p>
                                    @error('uploaded_og_image')
                                        <p class="text-[10px] text-rose-500 font-medium mt-1 flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[13px]">warning</span> {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <!-- Simulación de Tarjeta en WhatsApp / Google -->
                                <div class="space-y-1.5 pt-1">
                                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Previsualización de Enlace (WhatsApp / Redes)</span>
                                    <div class="rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 overflow-hidden shadow-xs">
                                        <div class="h-28 bg-slate-200 dark:bg-slate-800 relative flex items-center justify-center overflow-hidden">
                                            @if(!empty($og_image))
                                                <img src="{{ $og_image }}" alt="Open Graph" class="w-full h-full object-cover">
                                            @else
                                                <div class="text-center p-2">
                                                    <span class="material-symbols-outlined text-[28px] text-slate-400">landscape</span>
                                                    <span class="block text-[10px] text-slate-400">Imagen 1200 x 630</span>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="p-2.5 space-y-1">
                                            <span class="block text-[10px] text-slate-400 uppercase font-mono">{{ parse_url(url('/'), PHP_URL_HOST) }}</span>
                                            <strong class="block text-xs font-bold text-slate-900 dark:text-white truncate">
                                                {{ $seo_title ?: ((auth()->user()?->agency?->commercial_name ?? 'Inmobiliaria Prime') . ' | Propiedades Exclusivas') }}
                                            </strong>
                                            <p class="text-[10px] text-slate-500 dark:text-slate-400 line-clamp-2 leading-relaxed">
                                                {{ $seo_description ?: 'Portal inmobiliario líder en propiedades exclusivas, áticos, villas y activos en rentabilidad.' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>         @endif

            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- 3. CANVAS DE PREVISUALIZACIÓN CENTRAL EN VIVO (RESPONSIVE VIEWPORT)      -->
        <!-- ========================================================================= -->
        @if($zen_mode)
            <!-- Pill flotante inferior de salida rápida -->
            <button type="button" wire:click="toggleZenMode" 
                    class="fixed bottom-6 left-6 z-50 bg-slate-900/90 hover:bg-slate-950 text-white border border-amber-500/50 backdrop-blur-md px-4 py-2.5 rounded-full shadow-2xl flex items-center gap-2 text-xs font-semibold cursor-pointer animate-pulse transition">
                <span class="material-symbols-outlined text-amber-400 text-[18px]">fullscreen_exit</span>
                <span>Salir del Modo Zen</span>
            </button>
        @endif

        <div class="flex-grow bg-slate-200/70 dark:bg-slate-950/80 p-3 sm:p-6 flex items-center justify-center overflow-hidden relative transition-colors duration-200">
            
            <div class="h-full rounded-xl overflow-hidden border border-slate-300 dark:border-slate-800 bg-white shadow-2xl transition-all duration-300 flex flex-col relative
                {{ $viewport === 'desktop' ? 'w-full' : '' }}
                {{ $viewport === 'tablet' ? 'w-[768px]' : '' }}
                {{ $viewport === 'mobile' ? 'w-[390px]' : '' }}">

                <!-- Barra de Navegador Falsa con URL Dinámica -->
                <div class="h-8 bg-slate-100 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 px-3 flex items-center justify-between text-[11px] text-slate-500 shrink-0 select-none transition-colors duration-200">
                    <div class="flex items-center space-x-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-rose-400"></span>
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                    </div>

                    <!-- Píldora de URL en Vivo -->
                    <div class="px-4 py-0.5 rounded bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 font-mono text-[10px] text-slate-600 dark:text-slate-400 truncate max-w-sm flex items-center gap-1.5 shadow-xs">
                        <span class="material-symbols-outlined text-[13px] text-emerald-600 dark:text-emerald-500">lock</span>
                        <span class="truncate">{{ $this->previewUrl }}</span>
                    </div>

                    <!-- Enlace para abrir en pestaña limpia -->
                    <a href="{{ $this->previewUrl }}" target="_blank" class="text-amber-600 dark:text-amber-400 font-semibold hover:underline flex items-center gap-1 text-[11px]" title="Abrir en pestaña nueva">
                        <span>Abrir</span>
                        <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                    </a>
                </div>

                <!-- Iframe con el Portal Público en Tiempo Real (ID para mensajes de Point & Click) -->
                <iframe id="preview-iframe" src="{{ $this->previewUrl }}" class="w-full flex-grow border-0"></iframe>
            </div>
        </div>

    </div>

    <!-- ========================================================================= -->
    <!-- 4. MODALES PRO (CATÁLOGO DE SECCIONES, RESTABLECER Y PUBLICAR)            -->
    <!-- ========================================================================= -->

    <!-- MODAL 1: CATÁLOGO DE SECCIONES (+ AÑADIR SECCIÓN) -->
    @if($showAddSectionModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 dark:bg-slate-950/85 backdrop-blur-sm">
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-700 max-w-2xl w-full p-6 space-y-5 text-xs text-slate-700 dark:text-slate-300 shadow-2xl transition-colors duration-200">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-3">
                    <div class="flex items-center space-x-2">
                        <span class="w-7 h-7 rounded bg-amber-500 text-slate-950 flex items-center justify-center font-bold shadow-xs">
                            <span class="material-symbols-outlined text-[18px]">add_circle</span>
                        </span>
                        <div>
                            <h3 class="text-base font-bold text-slate-900 dark:text-white ">Biblioteca de Bloques Pre-diseñados</h3>
                            <span class="text-[11px] text-slate-500 dark:text-slate-400">Selecciona el módulo que deseas insertar en la página activa</span>
                        </div>
                    </div>
                    <button wire:click="$set('showAddSectionModal', false)" class="text-slate-400 hover:text-slate-700 dark:hover:text-white text-lg cursor-pointer">&times;</button>
                </div>

                <div class="space-y-4 max-h-[65vh] overflow-y-auto customizer-scroll p-1">
                    @php
                        $blocksCatalog = $this->availableBlocksForCurrentPage;
                        $pageNames = [
                            'home' => 'Portada / Inicio',
                            'catalog' => 'Catálogo Residencial',
                            'property' => 'Ficha de Inmueble',
                            'valuation' => 'Tasación con IA',
                            'neighborhoods' => 'Zonas Prime',
                            'contact' => 'Contacto & Sede',
                        ];
                    @endphp

                    @if(!empty($blocksCatalog['specific']))
                        <div class="space-y-2">
                            <div class="flex items-center justify-between pb-1 border-b border-slate-200 dark:border-slate-800">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400 flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[15px]">auto_awesome</span>
                                    <span>Bloques Específicos de {{ $pageNames[$preview_page] ?? 'esta Página' }}</span>
                                </span>
                                <span class="text-[10px] text-slate-400">Recomendados para esta plantilla</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                @foreach($blocksCatalog['specific'] as $bId => $block)
                                    <div wire:click="addSection('{{ $bId }}')" 
                                         class="p-3 rounded-lg border border-amber-500/30 bg-amber-500/5 hover:border-amber-500 hover:bg-amber-500/10 dark:bg-amber-500/5 dark:hover:bg-amber-500/15 transition flex items-start space-x-3 cursor-pointer group shadow-xs">
                                        <div class="w-8 h-8 rounded-lg bg-amber-500 text-slate-950 flex items-center justify-center shrink-0 shadow-xs">
                                            <span class="material-symbols-outlined text-[18px]">{{ $block['icon'] }}</span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center justify-between gap-1">
                                                <strong class="text-xs font-bold text-slate-900 dark:text-white group-hover:text-amber-600 dark:group-hover:text-amber-400 transition truncate">{{ $block['name'] }}</strong>
                                                <span class="text-[9px] uppercase px-1.5 py-0.2 bg-amber-500/20 text-amber-700 dark:text-amber-300 rounded font-semibold shrink-0">{{ $block['category'] }}</span>
                                            </div>
                                            <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5 leading-snug line-clamp-2">{{ $block['desc'] }}</p>
                                            <span class="text-[10px] text-amber-600 dark:text-amber-400 font-semibold mt-1.5 inline-flex items-center gap-1">
                                                <span>+ Insertar bloque</span>
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if(!empty($blocksCatalog['universal']))
                        <div class="space-y-2 pt-2">
                            <div class="flex items-center justify-between pb-1 border-b border-slate-200 dark:border-slate-800">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[15px] text-slate-400">public</span>
                                    <span>Bloques Universales de Contenido (Disponibles en todo el portal)</span>
                                </span>
                                <span class="text-[10px] text-slate-400">Modulares y compatibles</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                @foreach($blocksCatalog['universal'] as $bId => $block)
                                    <div wire:click="addSection('{{ $bId }}')" 
                                         class="p-3 rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 hover:border-amber-500 hover:bg-white dark:hover:bg-slate-900 transition flex items-start space-x-3 cursor-pointer group shadow-xs">
                                        <div class="w-8 h-8 rounded-lg bg-white dark:bg-slate-900 group-hover:bg-amber-500/15 text-slate-700 dark:text-slate-300 group-hover:text-amber-600 dark:group-hover:text-amber-400 flex items-center justify-center shrink-0 border border-slate-200 dark:border-slate-800 transition shadow-xs">
                                            <span class="material-symbols-outlined text-[18px]">{{ $block['icon'] }}</span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center justify-between gap-1">
                                                <strong class="text-xs font-bold text-slate-900 dark:text-white group-hover:text-amber-600 dark:group-hover:text-amber-400 transition truncate">{{ $block['name'] }}</strong>
                                                <span class="text-[9px] uppercase px-1.5 py-0.2 bg-slate-200 dark:bg-slate-800 text-slate-600 dark:text-slate-400 rounded font-semibold shrink-0">{{ $block['category'] }}</span>
                                            </div>
                                            <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5 leading-snug line-clamp-2">{{ $block['desc'] }}</p>
                                            <span class="text-[10px] text-amber-600 dark:text-amber-400 font-semibold mt-1.5 inline-flex items-center gap-1">
                                                <span>+ Insertar bloque</span>
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="flex justify-end pt-3 border-t border-slate-200 dark:border-slate-800">
                    <button type="button" wire:click="$set('showAddSectionModal', false)" class="px-4 py-2 rounded border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer shadow-xs">
                        Cerrar Catálogo
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL: CREAR NUEVA PÁGINA A MEDIDA (CMS) -->
    @if($showCreatePageModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 dark:bg-slate-950/85 backdrop-blur-sm">
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-amber-300 dark:border-amber-700/60 max-w-md w-full p-6 space-y-4 text-xs text-slate-700 dark:text-slate-300 shadow-2xl">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-lg bg-amber-500/10 border border-amber-500/30 flex items-center justify-center text-amber-500">
                            <span class="material-symbols-outlined text-[20px]">note_add</span>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white">Crear Nueva Página a Medida</h3>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400">Construye una landing page con bloques modulares propios</p>
                        </div>
                    </div>
                    <button type="button" wire:click="$set('showCreatePageModal', false)" class="text-slate-400 hover:text-slate-700 dark:hover:text-white cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>

                <div class="space-y-3">
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400 mb-1">Título de la Página *</label>
                        <input type="text" wire:model.live.debounce.300ms="new_page_title"
                               placeholder="Ej: Inversores Internacionales, Golden Visa, Obra Nueva..."
                               class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 rounded-lg px-3 py-2 text-xs text-slate-900 dark:text-white focus:border-amber-500 focus:outline-none">
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400 mb-1">URL / Slug (/p/...)</label>
                            <input type="text" wire:model="new_page_slug"
                                   placeholder="inversores-vip"
                                   class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 rounded-lg px-2.5 py-1.5 text-xs font-mono text-slate-900 dark:text-white focus:border-amber-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400 mb-1">Supratítulo / Badge</label>
                            <input type="text" wire:model="new_page_badge"
                                   placeholder="Ej: División Patrimonial"
                                   class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-slate-900 dark:text-white focus:border-amber-500 focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400 mb-1">Subtítulo de Cabecera</label>
                        <textarea rows="2" wire:model="new_page_subtitle"
                                  placeholder="Breve descripción editorial que aparecerá bajo el título principal..."
                                  class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 rounded-lg p-2.5 text-xs text-slate-900 dark:text-white focus:border-amber-500 focus:outline-none"></textarea>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400 mb-1">Plantilla Inicial de Módulos</label>
                        <select wire:model="new_page_template"
                                class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 rounded-lg px-2.5 py-2 text-xs text-slate-900 dark:text-white focus:border-amber-500 focus:outline-none cursor-pointer">
                            <option value="landing">🚀 Landing Captación ( Estadísticas + Propiedades + CTA Captación )</option>
                            <option value="services">💼 Dossier de Servicios ( Grid Servicios + Proceso + FAQs + CTA )</option>
                            <option value="blank">📄 Lienzo Limpio ( Solo bloque de Estadísticas para empezar de cero )</option>
                        </select>
                    </div>

                    <label class="flex items-center justify-between p-2.5 rounded-lg bg-amber-50/70 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/60 cursor-pointer">
                        <div>
                            <span class="text-xs font-bold text-slate-800 dark:text-slate-200 block">Añadir automáticamente al Menú Superior</span>
                            <span class="text-[10px] text-slate-500 dark:text-slate-400">Creará un enlace directo en la barra de navegación principal</span>
                        </div>
                        <input type="checkbox" wire:model="new_page_add_to_menu" class="rounded text-amber-500">
                    </label>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-slate-200 dark:border-slate-800">
                    <button type="button" wire:click="$set('showCreatePageModal', false)" class="px-4 py-2 rounded-lg border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer">
                        Cancelar
                    </button>
                    <button type="button" wire:click="createCustomPage" class="px-4 py-2 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs shadow-md cursor-pointer flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">add_circle</span>
                        <span>Crear Página y Diseñar</span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL: CONFIRMAR ELIMINACIÓN DE PÁGINA A MEDIDA -->
    @if($showDeletePageModal && $pageToDeleteSlug)
        @php
            $delMeta = $customPagesMeta[$pageToDeleteSlug] ?? [];
            $delTitle = $delMeta['title'] ?? $pageToDeleteSlug;
        @endphp
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 dark:bg-slate-950/85 backdrop-blur-sm animate-fade-in">
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-rose-300 dark:border-rose-800/60 max-w-md w-full p-6 space-y-4 text-xs text-slate-700 dark:text-slate-300 shadow-2xl transition-colors duration-200">
                <div class="flex items-center space-x-3 text-rose-600 dark:text-rose-400">
                    <div class="w-10 h-10 rounded-full bg-rose-50 dark:bg-rose-950/80 border border-rose-200 dark:border-rose-800 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[24px]">delete_forever</span>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">¿Eliminar Página a Medida?</h3>
                        <span class="text-[11px] text-slate-500 dark:text-slate-400">Página: <strong>{{ $delTitle }}</strong></span>
                    </div>
                </div>

                <div class="p-3 bg-rose-50/70 dark:bg-rose-950/40 rounded-lg border border-rose-200 dark:border-rose-900/60 space-y-2 text-xs">
                    <p class="text-rose-800 dark:text-rose-200 leading-relaxed font-medium">
                        ¿Seguro que deseas eliminar la página personalizada <strong>"{{ $delTitle }}"</strong>?
                    </p>
                    <ul class="text-[11px] text-rose-700 dark:text-rose-300 space-y-1 list-disc list-inside">
                        <li>Se eliminarán todos sus bloques y contenidos asociados.</li>
                        <li>La dirección web <code class="font-mono bg-white dark:bg-slate-900 px-1 py-0.5 rounded border border-rose-200 dark:border-rose-800">/p/{{ $pageToDeleteSlug }}</code> dejará de estar accesible.</li>
                        <li>Si estaba vinculada en el menú superior, su enlace se desvinculará automáticamente.</li>
                    </ul>
                </div>

                <div class="flex justify-end space-x-3 pt-2">
                    <button type="button"
                            wire:click="cancelDeleteCustomPage"
                            class="px-4 py-2 rounded-lg border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer shadow-xs font-semibold">
                        Cancelar
                    </button>
                    <button type="button"
                            wire:click="deleteCustomPageConfirmed"
                            class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-500 text-white font-bold text-xs shadow-md cursor-pointer flex items-center gap-1.5 transition">
                        <span class="material-symbols-outlined text-[16px]">delete</span>
                        <span>Sí, Eliminar Página</span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 2: CONFIRMACIÓN DE RESTABLECIMIENTO DE FÁBRICA -->
    @if($showResetModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 dark:bg-slate-950/85 backdrop-blur-sm">
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-rose-300 dark:border-rose-800/60 max-w-md w-full p-6 space-y-4 text-xs text-slate-700 dark:text-slate-300 shadow-2xl transition-colors duration-200">
                <div class="flex items-center space-x-3 text-rose-600 dark:text-rose-400">
                    <div class="w-10 h-10 rounded-full bg-rose-50 dark:bg-rose-950/80 border border-rose-200 dark:border-rose-800 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[24px]">restart_alt</span>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">¿Restablecer a Valores de Fábrica?</h3>
                        <span class="text-[11px] text-slate-500 dark:text-slate-400">Esta acción restaurará la plantilla <strong>{{ $presets[$theme_preset]['name'] }}</strong></span>
                    </div>
                </div>

                <p class="text-slate-700 dark:text-slate-300 leading-relaxed text-xs bg-slate-50 dark:bg-slate-950 p-3 rounded border border-slate-200 dark:border-slate-800">
                    Se reestablecerán la paleta oficial, las tipografías originales y las 8 secciones de portada por defecto. 
                    <br><br>
                    <span class="text-emerald-600 dark:text-emerald-400 font-semibold">Nota de seguridad:</span> Podrás deshacer este cambio con <kbd class="px-1.5 py-0.5 bg-slate-200 dark:bg-slate-800 text-slate-800 dark:text-slate-200 rounded font-mono text-[10px]">Ctrl + Z</kbd> si cambias de opinión.
                </p>

                <div class="flex justify-end space-x-3 pt-2">
                    <button type="button" wire:click="$set('showResetModal', false)" class="px-4 py-2 rounded border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer shadow-xs">
                        Cancelar
                    </button>
                    <button type="button" wire:click="resetToFactoryDefaults" class="px-4 py-2 rounded bg-rose-600 hover:bg-rose-500 text-white font-bold uppercase tracking-wider text-xs shadow-md cursor-pointer">
                        Sí, Restablecer Todo
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 3: AUDITORÍA DE PUBLICACIÓN (DIFF INSPECTOR) -->
    @if($showPublishModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 dark:bg-slate-950/85 backdrop-blur-sm">
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-700 max-w-lg w-full p-6 space-y-5 text-xs text-slate-700 dark:text-slate-300 shadow-2xl transition-colors duration-200">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-3">
                    <div class="flex items-center space-x-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-ping"></span>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white ">Auditoría de Despliegue en Vivo</h3>
                    </div>
                    <button wire:click="$set('showPublishModal', false)" class="text-slate-400 hover:text-slate-700 dark:hover:text-white text-lg cursor-pointer">&times;</button>
                </div>

                <div class="space-y-3">
                    <p class="text-slate-600 dark:text-slate-300 text-xs">
                        Se actualizará el portal público de la agencia en milisegundos con los siguientes parámetros:
                    </p>

                    <div class="p-3 bg-slate-50 dark:bg-slate-950 rounded-lg border border-slate-200 dark:border-slate-800 font-mono space-y-1.5 text-[11px]">
                        <div><span class="text-slate-500">Plantilla activa:</span> <strong class="text-amber-600 dark:text-amber-400">{{ $presets[$theme_preset]['name'] ?? $theme_preset }}</strong></div>
                        <div class="flex items-center gap-2">
                            <span class="text-slate-500">Colores:</span>
                            <span class="w-3.5 h-3.5 rounded border border-slate-300 dark:border-slate-700" style="background-color: {{ $color_primary }};"></span>
                            <span class="w-3.5 h-3.5 rounded border border-slate-300 dark:border-slate-700" style="background-color: {{ $color_accent }};"></span>
                            <strong class="text-slate-900 dark:text-white font-mono text-[10px]">{{ $color_primary }} / {{ $color_accent }}</strong>
                        </div>
                        <div><span class="text-slate-500">Tipografías:</span> <strong class="text-slate-800 dark:text-slate-200">{{ $font_heading }} + {{ $font_body }}</strong></div>
                        <div><span class="text-slate-500">Módulos en Portada:</span> <strong class="text-emerald-600 dark:text-emerald-400">{{ collect($sections)->where('enabled', true)->count() }} activos de {{ count($sections) }}</strong></div>
                    </div>

                    <div class="p-3 rounded bg-amber-500/10 border border-amber-500/20 text-amber-800 dark:text-amber-200 text-[11px] flex items-center space-x-2">
                        <span class="material-symbols-outlined text-amber-500 text-[18px]">bolt</span>
                        <span>La purga de caché de variables CSS se aplicará en tiempo real sin corte de servicio.</span>
                    </div>
                </div>

                <div class="flex justify-end space-x-3 pt-3 border-t border-slate-200 dark:border-slate-800">
                    <button type="button" wire:click="$set('showPublishModal', false)" class="px-4 py-2 rounded border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer shadow-xs">
                        Seguir Editando
                    </button>
                    <button type="button" wire:click="publishChanges" wire:loading.attr="disabled" wire:target="publishChanges" class="px-5 py-2 rounded bg-amber-500 hover:bg-amber-400 disabled:opacity-50 text-slate-950 font-bold uppercase tracking-wider shadow-md cursor-pointer flex items-center gap-2 transition">
                        <span wire:loading.remove wire:target="publishChanges" class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[17px]">cloud_upload</span>
                            <span>Confirmar y Publicar en Vivo</span>
                        </span>
                        <span wire:loading wire:target="publishChanges" class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-slate-950" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>Publicando y Purgando Caché...</span>
                        </span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- NOTIFICACIONES TOAST FLOTANTES -->
    @if(session()->has('success') || session()->has('brand_msg') || session()->has('seo_msg'))
        <div x-data="{ show: true }" 
             x-show="show" 
             x-init="setTimeout(() => show = false, 4000)" 
             x-transition:enter="transition ease-out duration-300" 
             x-transition:enter-start="opacity-0 translate-y-3 scale-95" 
             x-transition:enter-end="opacity-100 translate-y-0 scale-100" 
             x-transition:leave="transition ease-in duration-200" 
             x-transition:leave-start="opacity-100 translate-y-0 scale-100" 
             x-transition:leave-end="opacity-0 translate-y-3 scale-95" 
             class="fixed bottom-6 right-6 z-50 flex items-center gap-3 px-4 py-3 rounded-xl bg-slate-900/95 dark:bg-slate-800/95 text-white border border-slate-700/80 shadow-2xl backdrop-blur-md text-xs font-medium">
            <span class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[16px]">check_circle</span>
            </span>
            <span>{{ session('success') ?? session('brand_msg') ?? session('seo_msg') }}</span>
            <button @click="show = false" class="text-slate-400 hover:text-white ml-2 text-sm font-bold">&times;</button>
        </div>
    @endif

    <!-- SCRIPT DE PUENTE BIDIRECCIONAL (POINT & CLICK Y MENSAJERÍA POSTMESSAGE) -->
    <script>
        
        // Función de despacho instantáneo para edición en vivo estilo Elementor (Zero-Lag)
        // Función de despacho instantáneo para Cabecera y Pie de Página (Zero-Lag)
        function postUpdateHeaderFooter(data) {
            const iframe = document.getElementById('preview-iframe');
            if (iframe && iframe.contentWindow) {
                iframe.contentWindow.postMessage({
                    type: 'crm-customizer:update-header-footer',
                    data: data
                }, '*');
            }
        }

        function scrollIframeToFooter() {
            const iframe = document.getElementById('preview-iframe');
            if (iframe && iframe.contentWindow) {
                iframe.contentWindow.postMessage({
                    type: 'crm-customizer:scroll-to-footer'
                }, '*');
            }
        }
        
        function uploadCustomizerImage(inputEl, sectionId, targetKey, itemIndex) {
            if (!inputEl.files || !inputEl.files[0]) return;
            const file = inputEl.files[0];
            const formData = new FormData();
            formData.append('image', file);

            const container = inputEl.closest('.image-uploader-box');
            const statusEl = container ? container.querySelector('.upload-status') : null;
            const previewEl = container ? container.querySelector('.upload-preview-img') : null;
            const originalStatus = statusEl ? statusEl.innerHTML : '';

            if (statusEl) {
                statusEl.innerHTML = '<span class="inline-flex items-center text-amber-500 font-medium text-[11px]"><svg class="animate-spin -ml-1 mr-1 h-3 w-3 text-amber-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Subiendo...</span>';
            }

            if (previewEl) {
                previewEl.src = URL.createObjectURL(file);
            }

            fetch('{{ route('admin.customizer.upload_image') }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(async res => {
                const data = await res.json().catch(() => ({ success: false, message: 'Respuesta inválida del servidor' }));
                if (!res.ok || !data.success) {
                    throw new Error(data.message || 'Error en la subida');
                }
                return data;
            })
            .then(data => {
                if (statusEl) {
                    statusEl.innerHTML = '<span class="text-emerald-500 font-bold text-[11px]">✓ Subida</span>';
                    setTimeout(() => { if (statusEl) statusEl.innerHTML = ''; }, 3000);
                }
                if (previewEl) {
                    previewEl.src = data.url;
                }

                if (itemIndex !== null && itemIndex !== undefined && itemIndex !== 'null') {
                    @this.updateRepeaterItem(sectionId, parseInt(itemIndex), targetKey, data.url);
                } else {
                    @this.updateSectionSetting(sectionId, targetKey, data.url);
                    postUpdateContent(sectionId, targetKey, data.url);
                }
            })
            .catch(err => {
                console.error(err);
                alert('Error al subir imagen: ' + (err.message || 'Error al contactar con el servidor.'));
                if (statusEl) statusEl.innerHTML = originalStatus;
            });
        }

        window.postUpdateGuarantee = function(sectionId, index, value) {
            const iframe = document.getElementById('preview-iframe');
            if (iframe && iframe.contentWindow) {
                iframe.contentWindow.postMessage({
                    type: 'crm-customizer:update-guarantee',
                    sectionId: sectionId,
                    index: index,
                    value: value
                }, '*');
            }
        };

        window.postRemoveGuarantee = function(sectionId, index) {
            const iframe = document.getElementById('preview-iframe');
            if (iframe && iframe.contentWindow) {
                iframe.contentWindow.postMessage({
                    type: 'crm-customizer:remove-guarantee',
                    sectionId: sectionId,
                    index: index
                }, '*');
            }
        };

        window.postAddGuarantee = function(sectionId) {
            const iframe = document.getElementById('preview-iframe');
            if (iframe && iframe.contentWindow) {
                iframe.contentWindow.postMessage({
                    type: 'crm-customizer:add-guarantee',
                    sectionId: sectionId,
                    value: 'Nueva Garantía de Valoración'
                }, '*');
            }
        };

        function postUpdateContent(sectionId, key, value) {
            const iframe = document.getElementById('preview-iframe');
            if (iframe && iframe.contentWindow) {
                iframe.contentWindow.postMessage({
                    type: 'crm-customizer:update-content',
                    sectionId: sectionId,
                    key: key,
                    value: value
                }, '*');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            // Escuchar clics realizados directamente dentro del iframe del portal
            window.addEventListener('message', (e) => {
                if (e.data && e.data.type === 'crm-customizer:select-section') {
                    @this.selectSection(e.data.sectionId);
                }
                if (e.data && (e.data.type === 'crm-customizer:navigate-page' || e.data.type === 'crm-customizer:page-loaded')) {
                    if (e.data.page) {
                        @this.setPreviewPage(e.data.page);
                    }
                }
            });
        });

        document.addEventListener('livewire:initialized', () => {
            // Enviar orden para actualizar colores y tipografías en tiempo real en el iframe
            // Escuchar cambios de Cabecera y Pie emitidos por Livewire
            Livewire.on('update-preview-header-footer', (event) => {
                const data = Array.isArray(event) ? event[0] : event;
                postUpdateHeaderFooter(data);
            });
            const handleFooterHtmlUpdate = (event) => {
                const data = (event && event.detail) ? event.detail : (Array.isArray(event) ? event[0] : event);
                const html = (data && data.html) ? data.html : (typeof data === 'string' ? data : null);
                const iframe = document.getElementById('preview-iframe');
                if (iframe && iframe.contentWindow && html) {
                    iframe.contentWindow.postMessage({
                        type: 'crm-customizer:update-footer-html',
                        html: html
                    }, '*');
                }
            };
            Livewire.on('update-preview-footer-html', handleFooterHtmlUpdate);
            window.addEventListener('update-preview-footer-html', handleFooterHtmlUpdate);
            Livewire.on('scroll-iframe-to-footer', () => {
                scrollIframeToFooter();
            });
            Livewire.on('update-preview-theme', (event) => {
                const data = Array.isArray(event) ? event[0] : event;
                const iframe = document.getElementById('preview-iframe');
                if (iframe && iframe.contentWindow) {
                    iframe.contentWindow.postMessage({
                        type: 'crm-customizer:update-theme',
                        tokens: data.tokens
                    }, '*');
                }
            });

            Livewire.on('update-preview-brand', (event) => {
                const data = Array.isArray(event) ? event[0] : event;
                const iframe = document.getElementById('preview-iframe');
                if (iframe && iframe.contentWindow && data) {
                    iframe.contentWindow.postMessage({
                        type: 'crm-customizer:update-brand',
                        brand: data
                    }, '*');
                }
                try {
                    const bc = new BroadcastChannel('crm-customizer-sync');
                    bc.postMessage({
                        type: 'crm-customizer:update-brand',
                        brand: data
                    });
                } catch (e) {}
            });

            Livewire.on('update-preview-content', (event) => {
                const data = Array.isArray(event) ? event[0] : event;
                postUpdateContent(data.sectionId, data.key, data.value);
            });

            Livewire.on('refresh-preview-iframe', () => {
                const iframe = document.getElementById('preview-iframe');
                if (iframe) {
                    try {
                        const win = iframe.contentWindow;
                        const url = new URL(win.location.href);
                        url.searchParams.set('customizer', '1');
                        url.searchParams.set('_t', Date.now());
                        win.location.href = url.toString();
                    } catch (e) {
                        iframe.src = iframe.src;
                    }
                }
            });

            Livewire.on('navigate-preview-iframe', (event) => {
                const data = Array.isArray(event) ? event[0] : event;
                const iframe = document.getElementById('preview-iframe');
                if (iframe && data && data.url) {
                    try {
                        const currentWin = iframe.contentWindow;
                        const currentUrl = new URL(currentWin.location.href);
                        const targetUrl = new URL(data.url, window.location.origin);
                        if (currentUrl.pathname !== targetUrl.pathname || currentUrl.search !== targetUrl.search) {
                            iframe.src = data.url;
                        }
                    } catch (e) {
                        iframe.src = data.url;
                    }
                }
            });

            Livewire.on('scroll-iframe-to-section', (event) => {
                const data = Array.isArray(event) ? event[0] : event;
                const iframe = document.getElementById('preview-iframe');
                if (iframe && iframe.contentWindow) {
                    iframe.contentWindow.postMessage({
                        type: 'crm-customizer:scroll-to',
                        sectionId: data.sectionId
                    }, '*');
                }
            });

            // Enviar orden inmediata de ocultar / mostrar sección en el iframe
            Livewire.on('reorder-sections', (event) => {
                const data = Array.isArray(event) ? event[0] : event;
                const iframe = document.getElementById('preview-iframe');
                if (iframe && iframe.contentWindow) {
                    iframe.contentWindow.postMessage({
                        type: 'crm-customizer:reorder-sections',
                        order: data.order
                    }, '*');
                }
            });

            Livewire.on('toggle-section-visibility', (event) => {
                const data = Array.isArray(event) ? event[0] : event;
                const iframe = document.getElementById('preview-iframe');
                if (iframe && iframe.contentWindow) {
                    iframe.contentWindow.postMessage({
                        type: 'crm-customizer:toggle-visibility',
                        sectionId: data.sectionId,
                        enabled: data.enabled
                    }, '*');
                }
            });
        });
    </script>
</div>

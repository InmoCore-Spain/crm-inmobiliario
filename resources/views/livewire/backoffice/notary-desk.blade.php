<div>
    <!-- Breadcrumb & Fast Deal Selector -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-label-sm font-label-sm text-secondary mb-4 pb-3 border-b border-outline-variant">
        <nav class="flex items-center gap-2">
            <span class="hover:text-primary transition-colors">Expedientes Legales</span>
            <span class="text-outline-variant">/</span>
            @if($activeTab === 'arras')
                <span class="hover:text-primary transition-colors font-medium text-amber-900">Contratos de Arras CC 1454</span>
            @elseif($activeTab === 'notaria')
                <span class="hover:text-primary transition-colors font-medium text-primary">Notaría y Cierres</span>
            @else
                <span class="hover:text-primary transition-colors font-medium text-primary">Expediente Jurídico 360°</span>
            @endif
            <span class="text-outline-variant">/</span>
            <span class="font-semibold text-primary bg-surface-container px-2 py-0.5 rounded border border-outline-variant font-mono">
                {{ $activeTab === 'arras' ? 'EXP-ARRAS-2026-0' : 'EXP-NOT-2026-0' }}{{ $selectedDeal->id ?? 42 }}
            </span>
        </nav>

        <!-- Selector rápido de expediente notarial -->
        <div class="flex items-center gap-2">
            <span class="font-semibold text-secondary">Cambiar Expediente:</span>
            <select wire:change="selectDeal($event.target.value)" class="py-1 px-3 bg-surface-container-lowest border border-outline-variant rounded font-label-md text-label-md text-primary focus:outline-none focus:border-primary shadow-2xs">
                @foreach($deals as $d)
                    <option value="{{ $d->id }}" {{ $selectedDealId == $d->id ? 'selected' : '' }}>
                        {{ $d->title }} (€{{ number_format($d->estimated_value, 0, ',', '.') }})
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    @if(session('success'))
        <div class="p-3 mb-6 rounded bg-emerald-50 border border-emerald-200 text-emerald-800 text-body-sm font-body-sm flex items-center justify-between shadow-2xs">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-base">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
            <button wire:click="$refresh" class="text-emerald-900 font-bold text-xs uppercase hover:underline">Cerrar</button>
        </div>
    @endif

    <!-- EXPEDIENT HEADER CARD (Modern Institutional Architecture) -->
    <div class="bg-surface-container-lowest border border-outline-variant rounded p-6 shadow-sm mb-6">
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-6 pb-5 border-b border-outline-variant">
            <!-- Título y datos catastrales -->
            <div class="flex flex-col gap-2">
                <div class="flex items-center gap-3 flex-wrap">
                    <h1 class="font-headline-lg text-headline-lg text-primary tracking-tight font-bold">
                        @if($activeTab === 'arras')
                            Contrato de Arras Penitenciales (CC 1454): {{ $selectedDeal->title ?? 'Compraventa Inmobiliaria' }}
                        @elseif($activeTab === 'notaria')
                            Mesa Notarial & Cierres: {{ $selectedDeal->title ?? 'Compraventa Inmobiliaria' }}
                        @else
                            Expediente Jurídico Integral: {{ $selectedDeal->title ?? 'Compraventa Inmobiliaria' }}
                        @endif
                    </h1>
                    <span class="bg-surface-container px-2 py-0.5 rounded text-label-sm font-label-sm text-secondary border border-outline-variant font-mono">
                        {{ $selectedDeal->property?->reference ?? 'REF-ALM-204' }}
                    </span>
                </div>

                <!-- Ubicación y Enlace Catastro -->
                <div class="flex items-center gap-2 text-body-md font-body-md text-secondary flex-wrap">
                    <span class="material-symbols-outlined text-[18px] text-secondary">location_on</span>
                    <span class="text-on-surface font-medium">
                        {{ $selectedDeal->property?->address ?? 'Calle Almagro 24' }}, {{ $selectedDeal->property?->postal_code ?? '28010' }} {{ $selectedDeal->property?->city ?? 'Madrid' }}
                    </span>
                    <span class="text-outline-variant">·</span>
                    <span>Ref Catastral: <strong class="font-mono text-on-surface font-semibold">{{ $selectedDeal->property?->cadastral_reference ?? '8492014VK4789B0001' }}</strong></span>
                    <a class="inline-flex items-center gap-1 text-primary hover:underline font-label-sm text-label-sm bg-surface-container-low px-2 py-0.5 rounded border border-outline-variant" href="{{ $selectedDeal->property?->catastro_url ?? 'https://www.sedecatastro.gob.es/' }}" target="_blank">
                        <span>Sede Electrónica Catastro</span>
                        <span class="material-symbols-outlined text-[13px]">open_in_new</span>
                    </a>
                </div>

                <!-- Badges Clave Obligatorios -->
                <div class="flex items-center gap-2.5 pt-2 flex-wrap">
                    <!-- Auditoría OK -->
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-emerald-50 text-emerald-800 border border-emerald-200 text-label-sm font-label-sm font-semibold tracking-wider">
                        <span class="material-symbols-outlined text-[15px] text-emerald-700">verified</span>
                        <span>AUDITORÍA JURÍDICA: 100% OK</span>
                    </span>

                    <!-- Arras CC 1454 -->
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A] text-label-sm font-label-sm font-semibold tracking-wider">
                        <span class="material-symbols-outlined text-[15px] text-[#92400E]">handshake</span>
                        <span>ARRAS FIRMADAS CC 1454</span>
                    </span>

                    <!-- Cita Notarial -->
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-surface-container-high text-primary border border-outline text-label-sm font-label-sm font-semibold tracking-wider">
                        <span class="material-symbols-outlined text-[15px] text-primary">calendar_clock</span>
                        <span>CITA NOTARIAL: JUEVES 5 NOV · 11:30h</span>
                    </span>
                </div>
            </div>

            <!-- Acciones Rápidas Superior -->
            <div class="flex items-center gap-2.5 shrink-0 flex-wrap">
                <button wire:click="downloadMinuta" class="h-9 px-3.5 bg-surface-container-lowest hover:bg-surface-container-low border border-outline-variant text-on-surface font-label-md text-label-md rounded flex items-center gap-1.5 transition-colors shadow-2xs" type="button">
                    <span class="material-symbols-outlined text-[16px] text-secondary">description</span>
                    <span>Minuta Notarial Word/PDF</span>
                </button>
                <a href="tel:+34914358812" class="h-9 px-3.5 bg-surface-container-lowest hover:bg-surface-container-low border border-outline-variant text-on-surface font-label-md text-label-md rounded flex items-center gap-1.5 transition-colors shadow-2xs">
                    <span class="material-symbols-outlined text-[16px] text-secondary">contact_phone</span>
                    <span>Contactar Notaría</span>
                </a>
                <button wire:click="confirmSignature" class="h-9 px-4 bg-primary text-on-primary hover:bg-neutral-800 font-label-md text-label-md font-semibold rounded flex items-center gap-2 transition-all shadow-sm" type="button">
                    <span class="material-symbols-outlined text-[17px]">check_circle</span>
                    <span>Confirmar Firma Notarial</span>
                </button>
            </div>
        </div>

        <!-- Barra de Resumen Financiero y Notarial -->
        <div class="pt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="flex items-center gap-3 p-3 rounded bg-surface-container-low border border-outline-variant">
                <div class="w-10 h-10 rounded bg-surface-container flex items-center justify-center text-primary border border-outline-variant">
                    <span class="material-symbols-outlined text-[20px]">payments</span>
                </div>
                <div>
                    <div class="text-label-sm font-label-sm text-secondary uppercase font-semibold">Precio de Venta Acordado</div>
                    <div class="font-headline-sm text-headline-sm font-semibold text-primary font-tabular-md">
                        €{{ number_format($salePrice, 2, ',', '.') }}
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3 p-3 rounded bg-surface-container-low border border-outline-variant">
                <div class="w-10 h-10 rounded bg-amber-50 flex items-center justify-center text-amber-800 border border-amber-200">
                    <span class="material-symbols-outlined text-[20px]">lock</span>
                </div>
                <div>
                    <div class="text-label-sm font-label-sm text-secondary uppercase font-semibold">Arras 10% (Escrow Custodiado OK)</div>
                    <div class="font-headline-sm text-headline-sm font-semibold text-amber-900 font-tabular-md">
                        €{{ number_format($arrasAmount, 2, ',', '.') }}
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3 p-3 rounded bg-surface-container-low border border-outline-variant">
                <div class="w-10 h-10 rounded bg-emerald-50 flex items-center justify-center text-emerald-800 border border-emerald-200">
                    <span class="material-symbols-outlined text-[20px]">account_balance_wallet</span>
                </div>
                <div>
                    <div class="text-label-sm font-label-sm text-secondary uppercase font-semibold">Resto a Liquidar en Mesa Notarial</div>
                    <div class="font-headline-sm text-headline-sm font-semibold text-emerald-900 font-tabular-md">
                        €{{ number_format($pendingAmount, 2, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

        <!-- PESTAÑAS INSTITUCIONALES (NOTARÍA / ARRAS CC 1454 / EXPEDIENTE INTEGRAL 360°) -->
    <div class="flex items-center gap-2 border-b border-outline-variant mb-6 pb-2 overflow-x-auto">
        <button wire:click="setTab('notaria')" type="button" class="flex items-center gap-2 px-4 py-2.5 rounded font-label-md text-label-md transition-all shrink-0 {{ $activeTab === 'notaria' ? 'bg-primary text-on-primary font-bold shadow-sm' : 'bg-surface-container-low text-secondary hover:text-primary hover:bg-surface-container' }}">
            <span class="material-symbols-outlined text-[18px]">history_edu</span>
            <span>Mesa Notarial & Cierres</span>
            <span class="px-1.5 py-0.2 rounded text-[10px] {{ $activeTab === 'notaria' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-900 border border-amber-300 font-semibold' }}">2 FIRMAS</span>
        </button>

        <button wire:click="setTab('arras')" type="button" class="flex items-center gap-2 px-4 py-2.5 rounded font-label-md text-label-md transition-all shrink-0 {{ $activeTab === 'arras' ? 'bg-primary text-on-primary font-bold shadow-sm' : 'bg-surface-container-low text-secondary hover:text-primary hover:bg-surface-container' }}">
            <span class="material-symbols-outlined text-[18px]">gavel</span>
            <span>Contratos de Arras CC 1454</span>
            <span class="px-1.5 py-0.2 rounded text-[10px] {{ $activeTab === 'arras' ? 'bg-white/20 text-white' : 'bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A] font-semibold' }}">EN VIGOR</span>
        </button>

        <button wire:click="setTab('integral')" type="button" class="flex items-center gap-2 px-4 py-2.5 rounded font-label-md text-label-md transition-all shrink-0 {{ $activeTab === 'integral' ? 'bg-primary text-on-primary font-bold shadow-sm' : 'bg-surface-container-low text-secondary hover:text-primary hover:bg-surface-container' }}">
            <span class="material-symbols-outlined text-[18px]">view_quilt</span>
            <span>Vista Integral 360° (Stitch)</span>
        </button>
    </div>

    @if($activeTab === 'arras')
        <!-- BANNER DE CONTEXTO ARRAS CC 1454 -->
        <div class="p-4 mb-6 rounded bg-[#FFFBEB] border border-[#FDE68A] text-[#92400E] flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-2xs">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-full bg-[#FEF3C7] border border-[#FDE68A] flex items-center justify-center shrink-0 text-[#92400E]">
                    <span class="material-symbols-outlined text-[22px]">gavel</span>
                </div>
                <div>
                    <div class="font-label-md text-label-md font-bold text-[#78350F]">
                        Régimen Jurídico: Contrato de Arras Penitenciales (Art. 1454 del Código Civil)
                    </div>
                    <p class="text-body-sm font-body-sm text-[#92400E] mt-0.5">
                        El depósito de garantía del 10% (€{{ number_format($arrasAmount, 2, ',', '.') }}) se encuentra formalizado y custodiado en cuenta fiduciaria Escrow notarial. Las partes cuentan con un plazo de vigencia perentorio con fecha límite el <strong>15 de Diciembre de 2026</strong>.
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <button wire:click="downloadMinuta" class="h-9 px-3.5 bg-white border border-[#FDE68A] text-[#78350F] text-label-sm font-label-sm font-semibold rounded hover:bg-[#FEF3C7] flex items-center gap-1.5 transition-colors shadow-2xs">
                    <span class="material-symbols-outlined text-[15px]">download</span>
                    <span>Minuta de Arras en PDF</span>
                </button>
                <button wire:click="setTab('notaria')" class="h-9 px-3.5 bg-[#92400E] text-white text-label-sm font-label-sm font-semibold rounded hover:bg-[#78350F] flex items-center gap-1.5 transition-colors shadow-2xs">
                    <span>Pasar a Notaría</span>
                    <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                </button>
            </div>
        </div>
    @elseif($activeTab === 'notaria')
        <!-- BANNER DE CONTEXTO NOTARÍA -->
        <div class="p-4 mb-6 rounded bg-emerald-50/80 border border-emerald-200 text-emerald-900 flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-2xs">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-full bg-emerald-100 border border-emerald-300 flex items-center justify-center shrink-0 text-emerald-800">
                    <span class="material-symbols-outlined text-[22px]">history_edu</span>
                </div>
                <div>
                    <div class="font-label-md text-label-md font-bold text-emerald-950">
                        Convocatoria Notarial Activa · Elevación a Escritura Pública
                    </div>
                    <p class="text-body-sm font-body-sm text-emerald-800 mt-0.5">
                        Cita formalizada para el <strong>Jueves 5 de Noviembre a las 11:30h</strong> en la Notaría de D. Juan García de Enterría (Oficial Carmen Serrano). Cheques conformados preparados y notas simples continuadas sin cargas.
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <button wire:click="setTab('arras')" class="h-9 px-3.5 bg-white border border-emerald-300 text-emerald-900 text-label-sm font-label-sm font-semibold rounded hover:bg-emerald-100 flex items-center gap-1.5 transition-colors shadow-2xs">
                    <span class="material-symbols-outlined text-[15px]">gavel</span>
                    <span>Ver Arras Previas</span>
                </button>
                <button wire:click="confirmSignature" class="h-9 px-3.5 bg-emerald-800 text-white text-label-sm font-label-sm font-semibold rounded hover:bg-emerald-900 flex items-center gap-1.5 transition-colors shadow-2xs">
                    <span class="material-symbols-outlined text-[15px]">check_circle</span>
                    <span>Autorizar Escritura</span>
                </button>
            </div>
        </div>
    @endif

    <!-- MAIN 2-COLUMN DOSSIER GRID (7 cols / 5 cols Layout) -->
    <div class="grid grid-cols-12 gap-6 items-start">

@if($activeTab === 'arras')
        <!-- ==================== VISTA DEDICADA ARRAS: COLUMNA IZQUIERDA (7 COLS) ==================== -->
        <div class="col-span-12 lg:col-span-7 flex flex-col gap-6">
            <!-- CARD 2: CONTRATO DE ARRAS PENITENCIALES (ART. 1454 CÓDIGO CIVIL) -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded p-5 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-outline-variant mb-4">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">gavel</span>
                        <h2 class="font-headline-sm text-headline-sm text-primary font-semibold">
                            Contrato de Arras Penitenciales (art. 1454 Código Civil)
                        </h2>
                    </div>
                    <span class="bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A] text-label-sm font-label-sm px-2 py-0.5 rounded font-semibold uppercase">
                        En vigor
                    </span>
                </div>

                <!-- Régimen Jurídico explicativo -->
                <div class="p-3 bg-surface-container-low rounded border border-outline-variant mb-4 text-body-sm font-body-sm text-secondary">
                    <strong class="text-on-surface font-semibold">Fundamento Jurídico:</strong> Las partes se sometieron expresamente al régimen de arras penitenciales del art. 1454 CC, permitiendo rescindir válidamente la compraventa allanándose el comprador a perderlas, o el vendedor a devolverlas duplicadas.
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-body-sm font-body-sm">
                    <div class="flex flex-col gap-1 p-3 bg-surface-container-lowest border border-outline-variant rounded">
                        <span class="text-label-sm font-label-sm text-secondary uppercase font-semibold">Firmante Vendedor</span>
                        <span class="font-bold text-primary">D. Fernando Gómez-Pardo</span>
                        <span class="text-secondary font-mono text-body-sm">DNI: 02.891.456-J</span>
                    </div>
                    <div class="flex flex-col gap-1 p-3 bg-surface-container-lowest border border-outline-variant rounded">
                        <span class="text-label-sm font-label-sm text-secondary uppercase font-semibold">Firmante Comprador</span>
                        <span class="font-bold text-primary">{{ $selectedDeal->contact?->full_name ?? 'D. Miguel Herranz García' }}</span>
                        <span class="text-secondary font-mono text-body-sm">DNI: {{ $selectedDeal->contact?->dni_nie_cif ?? '05.482.184-B' }}</span>
                    </div>
                    <div class="flex flex-col gap-1 p-3 bg-surface-container-lowest border border-outline-variant rounded">
                        <span class="text-label-sm font-label-sm text-secondary uppercase font-semibold">Fecha de Otorgamiento</span>
                        <span class="font-semibold text-primary">29 de Octubre de 2026</span>
                        <span class="text-secondary text-body-sm">Firma digital cotejada e-ID</span>
                    </div>
                    <div class="flex flex-col gap-1 p-3 bg-surface-container-lowest border border-outline-variant rounded">
                        <span class="text-label-sm font-label-sm text-secondary uppercase font-semibold">Plazo Límite de Escrituración</span>
                        <span class="font-semibold text-primary">15 de Diciembre de 2026</span>
                        <span class="text-emerald-700 text-body-sm font-medium">Convocatoria: 5 Noviembre 2026</span>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-outline-variant flex items-center justify-between text-body-sm">
                    <div class="flex items-center gap-2 text-secondary">
                        <span class="material-symbols-outlined text-emerald-600 text-[18px]">verified</span>
                        <span>Fondo de garantía en cuenta de custodia (Escrow): <strong class="text-on-surface">€{{ number_format($arrasAmount, 2, ',', '.') }}</strong> (10% certificado).</span>
                    </div>
                    <button class="text-label-sm font-label-sm font-semibold text-primary underline hover:text-secondary" type="button">
                        Ver Contrato Firmado (8 págs)
                    </button>
                </div>
            </div>

            <!-- CARD 3: COMPLIANCE PBC (LEY 10/2010 PREVENCIÓN DE BLANQUEO) -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded p-5 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-outline-variant mb-4">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">shield</span>
                        <h2 class="font-headline-sm text-headline-sm text-primary font-semibold">
                            Prevención de Blanqueo de Capitales (Ley 10/2010 PBC)
                        </h2>
                    </div>
                    <span class="bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] text-label-sm font-label-sm px-2 py-0.5 rounded font-semibold uppercase">
                        Nivel Riesgo: BAJO
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-4">
                    <div class="p-3 border border-outline-variant rounded bg-surface-container-low flex flex-col gap-1">
                        <div class="flex items-center justify-between">
                            <span class="text-label-sm font-label-sm font-bold text-primary">Identificación Formal DNI</span>
                            <span class="text-emerald-700 text-[11px] font-bold">100% COTEJADO</span>
                        </div>
                        <p class="text-body-sm text-secondary">
                            DNI escaneados y cotejados de ambas partes con validación telemática oficial y firma digital biométrica.
                        </p>
                    </div>

                    <div class="p-3 border border-outline-variant rounded bg-surface-container-low flex flex-col gap-1">
                        <div class="flex items-center justify-between">
                            <span class="text-label-sm font-label-sm font-bold text-primary">Titularidad Real</span>
                            <span class="text-emerald-700 text-[11px] font-bold">ACREDITADA</span>
                        </div>
                        <p class="text-body-sm text-secondary">
                            Declaración acreditada como persona física en nombre propio, sin interposición de sociedades mercantiles.
                        </p>
                    </div>

                    <div class="p-3 border border-outline-variant rounded bg-surface-container-low flex flex-col gap-1">
                        <div class="flex items-center justify-between">
                            <span class="text-label-sm font-label-sm font-bold text-primary">Origen de Fondos</span>
                            <span class="text-emerald-700 text-[11px] font-bold">VERIFICADO</span>
                        </div>
                        <p class="text-body-sm text-secondary">
                            Certificado bancario aportado: procedencia legítima mediante fondos propios de ahorro declarados en IRPF.
                        </p>
                    </div>

                    <div class="p-3 border border-outline-variant rounded bg-surface-container-low flex flex-col gap-1">
                        <div class="flex items-center justify-between">
                            <span class="text-label-sm font-label-sm font-bold text-primary">Filtrado PEP / Sanciones</span>
                            <span class="text-emerald-700 text-[11px] font-bold">NEGATIVO</span>
                        </div>
                        <p class="text-body-sm text-secondary">
                            Comprobación en base de datos internacional de personas expuestas políticamente (PEP) y listas GAFI con resultado limpio.
                        </p>
                    </div>
                </div>

                <div class="p-3 bg-surface-container rounded border border-outline-variant flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] text-primary">approval</span>
                        <span class="text-body-sm text-on-surface">
                            Expediente de Diligencia Debida validado por el Oficial de Cumplimiento Normativo (ID: PBC-ES-992).
                        </span>
                    </div>
                    <span class="text-label-sm font-label-sm font-mono text-secondary">Válido hasta 2027</span>
                </div>
            </div>

            <!-- CARD 1: CHECKLIST LEGAL OBLIGATORIO -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded p-5 shadow-sm">
                <div class="flex items-center justify-between pb-4 border-b border-outline-variant mb-4">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">folder_managed</span>
                        <h2 class="font-headline-sm text-headline-sm text-primary font-semibold">
                            Documentación Obligatoria del Inmueble (Checklist Legal)
                        </h2>
                    </div>
                    <span class="text-label-sm font-label-sm text-secondary font-mono font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 px-2 py-0.5 rounded">
                        6/6 Completos
                    </span>
                </div>

                <!-- Lista de 6 Documentos Obligatorios -->
                <div class="flex flex-col divide-y divide-outline-variant">
                    <!-- Doc 1: Nota Simple -->
                    <div class="py-3 flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[15px]">check</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-label-md text-label-md text-primary font-bold">Nota Simple Informativa Registral</span>
                                    <span class="bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] text-[10px] font-label-sm px-1.5 py-0.2 rounded font-semibold uppercase tracking-wider">
                                        Válida
                                    </span>
                                </div>
                                <p class="text-body-sm font-body-sm text-secondary mt-0.5">
                                    Registro Propiedad Madrid nº 4 · Finca 41.829 · Solicitada hace 14 días.
                                </p>
                                <p class="text-label-sm font-label-sm text-emerald-800 font-medium">
                                    ● Estado: Válida y Sin Cargas ni Hipotecas Pendientes.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button class="px-2.5 py-1 text-label-sm font-label-sm font-semibold bg-surface-container-low hover:bg-surface-container text-on-surface border border-outline-variant rounded flex items-center gap-1 transition-colors">
                                <span class="material-symbols-outlined text-[14px]">visibility</span>
                                <span>Ver Extracto PDF</span>
                            </button>
                        </div>
                    </div>

                    <!-- Doc 2: Referencia Catastral Oficial -->
                    <div class="py-3 flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[15px]">check</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-label-md text-label-md text-primary font-bold">Referencia Catastral Oficial</span>
                                    <span class="bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] text-[10px] font-label-sm px-1.5 py-0.2 rounded font-semibold uppercase tracking-wider">
                                        Verificada
                                    </span>
                                </div>
                                <p class="text-body-sm font-body-sm text-secondary mt-0.5">
                                    Ref: <span class="font-mono text-on-surface font-semibold">{{ $selectedDeal->property?->cadastral_reference ?? '8492014VK4789B0001' }}</span> · Certificación gráfica y descriptiva coincidente con linderos registrales.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <a href="{{ $selectedDeal->property?->catastro_url ?? 'https://www.sedecatastro.gob.es/' }}" target="_blank" class="px-2.5 py-1 text-label-sm font-label-sm font-semibold bg-surface-container-low hover:bg-surface-container text-on-surface border border-outline-variant rounded flex items-center gap-1 transition-colors">
                                <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                                <span>Catastro</span>
                            </a>
                        </div>
                    </div>

                    <!-- Doc 3: Certificado CEE RD 390/2021 -->
                    <div class="py-3 flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[15px]">check</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-label-md text-label-md text-primary font-bold">Certificado de Eficiencia Energética (RD 390/2021)</span>
                                    <span class="bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] text-[10px] font-label-sm px-1.5 py-0.2 rounded font-semibold uppercase tracking-wider">
                                        En Vigor
                                    </span>
                                </div>
                                <p class="text-body-sm font-body-sm text-secondary mt-0.5">
                                    Registro CEE-2023-089421 · Etiqueta <strong class="text-emerald-700 bg-emerald-100 px-1 py-0.2 rounded">B (48 kWh/m² año)</strong> · Vigencia hasta 2033.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button class="px-2.5 py-1 text-label-sm font-label-sm font-semibold bg-surface-container-low hover:bg-surface-container text-on-surface border border-outline-variant rounded flex items-center gap-1 transition-colors">
                                <span class="material-symbols-outlined text-[14px]">visibility</span>
                                <span>Ver Extracto PDF</span>
                            </button>
                        </div>
                    </div>

                    <!-- Doc 4: Certificado Comunidad Propietarios -->
                    <div class="py-3 flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[15px]">check</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-label-md text-label-md text-primary font-bold">Certificado de la Comunidad de Propietarios</span>
                                    <span class="bg-surface-container text-on-surface border border-outline-variant text-[10px] font-label-sm px-1.5 py-0.2 rounded font-semibold uppercase tracking-wider">
                                        Aportado
                                    </span>
                                </div>
                                <p class="text-body-sm font-body-sm text-secondary mt-0.5">
                                    Firmado por Administrador de Fincas colegiado (Art. 9.1e LPH). Al corriente de pago de cuotas ordinarias y sin derramas pendientes aprobadas (Saldo 0,00€).
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button class="px-2.5 py-1 text-label-sm font-label-sm font-semibold bg-surface-container-low hover:bg-surface-container text-on-surface border border-outline-variant rounded flex items-center gap-1 transition-colors">
                                <span class="material-symbols-outlined text-[14px]">download</span>
                                <span>Descargar</span>
                            </button>
                        </div>
                    </div>

                    <!-- Doc 5: Último Recibo IBI -->
                    <div class="py-3 flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[15px]">check</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-label-md text-label-md text-primary font-bold">Último Recibo IBI</span>
                                    <span class="bg-surface-container text-on-surface border border-outline-variant text-[10px] font-label-sm px-1.5 py-0.2 rounded font-semibold uppercase tracking-wider">
                                        Aportado
                                    </span>
                                </div>
                                <p class="text-body-sm font-body-sm text-secondary mt-0.5">
                                    Ayuntamiento de Madrid · Justificante bancario ejercicio 2026 pagado con adeudo en cuenta (€1.180,00).
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button class="px-2.5 py-1 text-label-sm font-label-sm font-semibold bg-surface-container-low hover:bg-surface-container text-on-surface border border-outline-variant rounded flex items-center gap-1 transition-colors">
                                <span class="material-symbols-outlined text-[14px]">download</span>
                                <span>Descargar</span>
                            </button>
                        </div>
                    </div>

                    <!-- Doc 6: ITE -->
                    <div class="pt-3 flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[15px]">check</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-label-md text-label-md text-primary font-bold">Inspección Técnica de Edificios (ITE)</span>
                                    <span class="bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] text-[10px] font-label-sm px-1.5 py-0.2 rounded font-semibold uppercase tracking-wider">
                                        Favorable
                                    </span>
                                </div>
                                <p class="text-body-sm font-body-sm text-secondary mt-0.5">
                                    Favorable con dictamen de conservación estructural positivo (Año 2022 · Próxima renovación reglamentaria: 2032).
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button class="px-2.5 py-1 text-label-sm font-label-sm font-semibold bg-surface-container-low hover:bg-surface-container text-on-surface border border-outline-variant rounded flex items-center gap-1 transition-colors">
                                <span class="material-symbols-outlined text-[14px]">visibility</span>
                                <span>Ver Extracto PDF</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== VISTA DEDICADA ARRAS: COLUMNA DERECHA (5 COLS) ==================== -->
        <div class="col-span-12 lg:col-span-5 flex flex-col gap-6">
            <!-- CARD: CUENTA ESCROW & DEPÓSITO FIDUCIARIO (EXCLUSIVA ARRAS) -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded p-5 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-outline-variant mb-4">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-amber-800">lock</span>
                        <h2 class="font-headline-sm text-headline-sm text-primary font-semibold">
                            Custodia Fiduciaria Escrow (Señal 10%)
                        </h2>
                    </div>
                    <span class="bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A] text-label-sm font-label-sm px-2 py-0.5 rounded font-semibold uppercase">
                        Depósito Bloqueado
                    </span>
                </div>

                <div class="flex flex-col gap-3 font-body-sm text-body-sm">
                    <div class="p-3 bg-surface-container-low rounded border border-outline-variant">
                        <div class="text-label-sm font-label-sm text-secondary uppercase font-semibold">Entidad Depositaria</div>
                        <div class="font-label-md text-label-md font-bold text-primary mt-0.5">Banco Santander · Cuenta Fiduciaria Colegiada COAPI</div>
                        <div class="text-secondary font-mono text-body-sm mt-0.5">IBAN: ES91 0049 1500 24 2110098412</div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-body-sm">
                        <div class="p-3 border border-outline-variant rounded bg-surface-container-lowest flex flex-col gap-1">
                            <span class="text-label-sm font-label-sm text-secondary uppercase font-semibold">Importe Custodiado</span>
                            <span class="font-headline-sm text-headline-sm font-bold text-amber-900 font-tabular-md">€{{ number_format($arrasAmount, 2, ',', '.') }}</span>
                            <span class="text-[11px] text-emerald-700 font-semibold">✓ Transferencia irrevocable cotejada</span>
                        </div>
                        <div class="p-3 border border-outline-variant rounded bg-surface-container-lowest flex flex-col gap-1">
                            <span class="text-label-sm font-label-sm text-secondary uppercase font-semibold">Destino de los Fondos</span>
                            <span class="font-semibold text-primary">Abono simultáneo a la firma</span>
                            <span class="text-[11px] text-secondary">Se deducirá del precio final en escritura</span>
                        </div>
                    </div>

                    <!-- Cláusula Penal Art. 1454 CC -->
                    <div class="p-3.5 bg-amber-50/60 rounded border border-amber-200 text-amber-950 flex flex-col gap-1.5">
                        <div class="flex items-center gap-2 font-bold text-label-md text-label-md text-amber-950">
                            <span class="material-symbols-outlined text-[17px] text-amber-800">balance</span>
                            <span>Régimen Sancionador Bilateral (Art. 1454 CC)</span>
                        </div>
                        <p class="text-body-sm text-amber-900 leading-relaxed">
                            • <strong>Desistimiento del Comprador:</strong> Perderá íntegramente la cantidad entregada (€{{ number_format($arrasAmount, 0, ',', '.') }}), que se transferirá a favor de la parte vendedora.<br>
                            • <strong>Desistimiento del Vendedor:</strong> Vendrá obligado a devolver el duplo de la cantidad recibida (€{{ number_format($arrasAmount * 2, 0, ',', '.') }}).
                        </p>
                    </div>
                </div>
            </div>

            <!-- CARD: PLAZOS, PRÓRROGAS Y CONVOCATORIA (EXCLUSIVA ARRAS) -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded p-5 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-outline-variant mb-4">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">event_upcoming</span>
                        <h2 class="font-headline-sm text-headline-sm text-primary font-semibold">
                            Plazos y Cuenta Regresiva de Escritura
                        </h2>
                    </div>
                    <span class="bg-surface-container text-primary border border-outline text-label-sm font-label-sm px-2 py-0.5 rounded font-mono font-bold">
                        42 Días Restantes
                    </span>
                </div>

                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 rounded bg-surface-container-low border border-outline-variant text-body-sm">
                        <div>
                            <span class="text-label-sm font-label-sm text-secondary uppercase font-semibold block">Firma de Arras Privadas</span>
                            <span class="font-bold text-primary">29 de Octubre de 2026</span>
                        </div>
                        <span class="text-emerald-700 font-bold text-label-sm font-label-sm">Completado ✓</span>
                    </div>

                    <div class="flex items-center justify-between p-3 rounded bg-[#FEF3C7] border border-[#FDE68A] text-body-sm">
                        <div>
                            <span class="text-label-sm font-label-sm text-[#92400E] uppercase font-semibold block">Plazo Improrrogable Pactado</span>
                            <span class="font-bold text-[#78350F]">15 de Diciembre de 2026</span>
                        </div>
                        <span class="text-[#92400E] font-bold text-label-sm font-label-sm font-mono">Límite Legal</span>
                    </div>

                    <div class="flex items-center justify-between p-3 rounded bg-surface-container-low border border-outline-variant text-body-sm">
                        <div>
                            <span class="text-label-sm font-label-sm text-secondary uppercase font-semibold block">Cita Notarial Fijada</span>
                            <span class="font-bold text-primary">Jueves, 5 de Noviembre (11:30h)</span>
                        </div>
                        <button wire:click="setTab('notaria')" class="text-primary hover:underline font-bold text-label-sm font-label-sm flex items-center gap-1">
                            <span>Ver Mesa</span>
                            <span class="material-symbols-outlined text-[13px]">arrow_forward</span>
                        </button>
                    </div>

                    <div class="pt-2">
                        <button class="w-full py-2 bg-surface-container-lowest hover:bg-surface-container-low border border-outline-variant rounded font-label-md text-label-md text-on-surface font-semibold flex items-center justify-center gap-2 transition-colors">
                            <span class="material-symbols-outlined text-[16px] text-secondary">post_add</span>
                            <span>Generar Anexo de Prórroga Justificada</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- CARD 2: INTERVINIENTES EN EL ACTO NOTARIAL -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded p-5 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-outline-variant mb-4">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">group</span>
                        <h2 class="font-headline-sm text-headline-sm text-primary font-semibold">
                            Intervinientes en el Acto Notarial
                        </h2>
                    </div>
                    <span class="text-label-sm font-label-sm text-secondary font-mono font-bold bg-surface-container px-2 py-0.5 rounded">
                        3 Comparecientes
                    </span>
                </div>

                <div class="flex flex-col gap-3">
                    <!-- Parte Vendedora -->
                    <div class="p-3 rounded border border-outline-variant bg-surface-container-low flex items-start justify-between">
                        <div>
                            <div class="text-[10px] font-label-sm text-secondary uppercase font-bold tracking-wider">Parte Vendedora (Propietario)</div>
                            <div class="font-label-md text-label-md font-bold text-primary mt-0.5">D. Fernando Gómez-Pardo</div>
                            <div class="text-body-sm text-secondary mt-0.5">Comparece en persona con DNI original en vigor (Separación de Bienes)</div>
                        </div>
                        <span class="bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] text-[10px] font-label-sm px-1.5 py-0.5 rounded font-bold">PRESENCIAL</span>
                    </div>

                    <!-- Parte Compradora -->
                    <div class="p-3 rounded border border-outline-variant bg-surface-container-low flex items-start justify-between">
                        <div>
                            <div class="text-[10px] font-label-sm text-secondary uppercase font-bold tracking-wider">Parte Compradora (Adquirente)</div>
                            <div class="font-label-md text-label-md font-bold text-primary mt-0.5">{{ $selectedDeal->contact?->full_name ?? 'D. Miguel Herranz García' }}</div>
                            <div class="text-body-sm text-secondary mt-0.5">Comparece en persona con DNI original en vigor (Fondos Santander)</div>
                        </div>
                        <span class="bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] text-[10px] font-label-sm px-1.5 py-0.5 rounded font-bold">PRESENCIAL</span>
                    </div>

                    <!-- Agencia Intermediaria -->
                    <div class="p-3 rounded border border-outline-variant bg-surface-container-lowest flex items-start justify-between">
                        <div>
                            <div class="text-[10px] font-label-sm text-secondary uppercase font-bold tracking-wider">Agencia Intermediaria Colegiada</div>
                            <div class="font-label-md text-label-md font-bold text-primary mt-0.5">{{ $selectedDeal->agent?->name ?? 'Carlos Mendoza (Salamanca Luxury)' }}</div>
                            <div class="text-body-sm text-secondary mt-0.5">Colegiado COAPI #2841 · Entrega de llaves y acta de firma</div>
                        </div>
                        <span class="bg-surface-container text-on-surface border border-outline-variant text-[10px] font-label-sm px-1.5 py-0.5 rounded font-bold">COLEGIADO</span>
                    </div>
                </div>
            </div>
        </div>

@elseif($activeTab === 'notaria')
        <!-- ==================== VISTA DEDICADA NOTARÍA: COLUMNA IZQUIERDA (7 COLS) ==================== -->
        <div class="col-span-12 lg:col-span-7 flex flex-col gap-6">
            <!-- CARD 1: MESA NOTARIAL ASIGNADA -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded p-5 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-outline-variant mb-4">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">account_balance</span>
                        <h2 class="font-headline-sm text-headline-sm text-primary font-semibold">
                            Mesa Notarial Asignada
                        </h2>
                    </div>
                    <span class="bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] text-label-sm font-label-sm px-2 py-0.5 rounded font-semibold uppercase">
                        Minuta Aprobada
                    </span>
                </div>

                <!-- Datos del Notario -->
                <div class="flex flex-col gap-3">
                    <div class="p-3.5 bg-surface-container-low rounded border border-outline-variant">
                        <div class="text-label-sm font-label-sm text-secondary uppercase font-semibold">Notario Titular</div>
                        <div class="font-headline-sm text-headline-sm font-bold text-primary mt-0.5">
                            D. Juan García de Enterría
                        </div>
                        <div class="text-body-sm text-secondary">
                            Ilustre Colegio Notarial de Madrid
                        </div>
                        <div class="mt-2 text-body-sm flex items-start gap-1.5 text-on-surface">
                            <span class="material-symbols-outlined text-[17px] text-secondary mt-0.5">pin_drop</span>
                            <span>Calle de Goya, 14, 2ª Planta, 28001 Madrid</span>
                        </div>
                    </div>

                    <!-- Oficial Asignada y Contacto Directo -->
                    <div class="p-3 border border-outline-variant rounded flex flex-col gap-2">
                        <div class="flex items-center justify-between">
                            <span class="text-label-sm font-label-sm text-secondary uppercase font-semibold">Oficial Tramitadora</span>
                            <span class="text-label-sm font-label-sm font-mono bg-surface-container px-1.5 py-0.2 rounded font-semibold">Ext. 204</span>
                        </div>
                        <div class="font-label-md text-label-md font-semibold text-primary">
                            Dña. Carmen Serrano
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-body-sm pt-1 border-t border-outline-variant">
                            <div class="flex items-center gap-1.5 text-secondary">
                                <span class="material-symbols-outlined text-[16px]">call</span>
                                <span>91 435 88 12</span>
                            </div>
                            <div class="flex items-center gap-1.5 text-secondary truncate">
                                <span class="material-symbols-outlined text-[16px]">mail</span>
                                <span class="truncate">notaria.goya@notariado.org</span>
                            </div>
                        </div>
                    </div>

                    <!-- Convocatoria y Sala -->
                    <div class="p-3.5 bg-surface-container-high rounded border border-outline flex items-center justify-between">
                        <div>
                            <div class="text-label-sm font-label-sm font-bold text-primary uppercase">Cita Presencial de Firma</div>
                            <div class="font-headline-sm text-headline-sm font-bold text-primary">
                                Jueves, 5 Noviembre 2026
                            </div>
                            <div class="text-body-sm text-secondary">11:30 horas · Sala Principal Notaría</div>
                        </div>
                        <div class="w-10 h-10 rounded bg-surface-container-lowest border border-outline-variant flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[22px]">event_available</span>
                        </div>
                    </div>

                    <!-- Acción de Minuta -->
                    <button wire:click="downloadMinuta" class="w-full h-9 bg-surface-container-lowest hover:bg-surface-container-low border border-outline-variant rounded text-label-md font-label-md font-semibold text-primary flex items-center justify-center gap-2 transition-colors" type="button">
                        <span class="material-symbols-outlined text-[16px]">visibility</span>
                        <span>Previsualizar Minuta Definitiva (18 Páginas)</span>
                    </button>
                </div>
            </div>

            <!-- CARD 2: INTERVINIENTES EN EL ACTO NOTARIAL -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded p-5 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-outline-variant mb-4">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">group</span>
                        <h2 class="font-headline-sm text-headline-sm text-primary font-semibold">
                            Intervinientes en el Acto Notarial
                        </h2>
                    </div>
                    <span class="text-label-sm font-label-sm text-secondary font-mono font-bold bg-surface-container px-2 py-0.5 rounded">
                        3 Comparecientes
                    </span>
                </div>

                <div class="flex flex-col gap-3">
                    <!-- Parte Vendedora -->
                    <div class="p-3 rounded border border-outline-variant bg-surface-container-low flex items-start justify-between">
                        <div>
                            <div class="text-[10px] font-label-sm text-secondary uppercase font-bold tracking-wider">Parte Vendedora (Propietario)</div>
                            <div class="font-label-md text-label-md font-bold text-primary mt-0.5">D. Fernando Gómez-Pardo</div>
                            <div class="text-body-sm text-secondary mt-0.5">Comparece en persona con DNI original en vigor (Separación de Bienes)</div>
                        </div>
                        <span class="bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] text-[10px] font-label-sm px-1.5 py-0.5 rounded font-bold">PRESENCIAL</span>
                    </div>

                    <!-- Parte Compradora -->
                    <div class="p-3 rounded border border-outline-variant bg-surface-container-low flex items-start justify-between">
                        <div>
                            <div class="text-[10px] font-label-sm text-secondary uppercase font-bold tracking-wider">Parte Compradora (Adquirente)</div>
                            <div class="font-label-md text-label-md font-bold text-primary mt-0.5">{{ $selectedDeal->contact?->full_name ?? 'D. Miguel Herranz García' }}</div>
                            <div class="text-body-sm text-secondary mt-0.5">Comparece en persona con DNI original en vigor (Fondos Santander)</div>
                        </div>
                        <span class="bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] text-[10px] font-label-sm px-1.5 py-0.5 rounded font-bold">PRESENCIAL</span>
                    </div>

                    <!-- Agencia Intermediaria -->
                    <div class="p-3 rounded border border-outline-variant bg-surface-container-lowest flex items-start justify-between">
                        <div>
                            <div class="text-[10px] font-label-sm text-secondary uppercase font-bold tracking-wider">Agencia Intermediaria Colegiada</div>
                            <div class="font-label-md text-label-md font-bold text-primary mt-0.5">{{ $selectedDeal->agent?->name ?? 'Carlos Mendoza (Salamanca Luxury)' }}</div>
                            <div class="text-body-sm text-secondary mt-0.5">Colegiado COAPI #2841 · Entrega de llaves y acta de firma</div>
                        </div>
                        <span class="bg-surface-container text-on-surface border border-outline-variant text-[10px] font-label-sm px-1.5 py-0.5 rounded font-bold">COLEGIADO</span>
                    </div>
                </div>
            </div>

            <!-- CARD 1: CHECKLIST LEGAL OBLIGATORIO -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded p-5 shadow-sm">
                <div class="flex items-center justify-between pb-4 border-b border-outline-variant mb-4">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">folder_managed</span>
                        <h2 class="font-headline-sm text-headline-sm text-primary font-semibold">
                            Documentación Obligatoria del Inmueble (Checklist Legal)
                        </h2>
                    </div>
                    <span class="text-label-sm font-label-sm text-secondary font-mono font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 px-2 py-0.5 rounded">
                        6/6 Completos
                    </span>
                </div>

                <!-- Lista de 6 Documentos Obligatorios -->
                <div class="flex flex-col divide-y divide-outline-variant">
                    <!-- Doc 1: Nota Simple -->
                    <div class="py-3 flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[15px]">check</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-label-md text-label-md text-primary font-bold">Nota Simple Informativa Registral</span>
                                    <span class="bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] text-[10px] font-label-sm px-1.5 py-0.2 rounded font-semibold uppercase tracking-wider">
                                        Válida
                                    </span>
                                </div>
                                <p class="text-body-sm font-body-sm text-secondary mt-0.5">
                                    Registro Propiedad Madrid nº 4 · Finca 41.829 · Solicitada hace 14 días.
                                </p>
                                <p class="text-label-sm font-label-sm text-emerald-800 font-medium">
                                    ● Estado: Válida y Sin Cargas ni Hipotecas Pendientes.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button class="px-2.5 py-1 text-label-sm font-label-sm font-semibold bg-surface-container-low hover:bg-surface-container text-on-surface border border-outline-variant rounded flex items-center gap-1 transition-colors">
                                <span class="material-symbols-outlined text-[14px]">visibility</span>
                                <span>Ver Extracto PDF</span>
                            </button>
                        </div>
                    </div>

                    <!-- Doc 2: Referencia Catastral Oficial -->
                    <div class="py-3 flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[15px]">check</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-label-md text-label-md text-primary font-bold">Referencia Catastral Oficial</span>
                                    <span class="bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] text-[10px] font-label-sm px-1.5 py-0.2 rounded font-semibold uppercase tracking-wider">
                                        Verificada
                                    </span>
                                </div>
                                <p class="text-body-sm font-body-sm text-secondary mt-0.5">
                                    Ref: <span class="font-mono text-on-surface font-semibold">{{ $selectedDeal->property?->cadastral_reference ?? '8492014VK4789B0001' }}</span> · Certificación gráfica y descriptiva coincidente con linderos registrales.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <a href="{{ $selectedDeal->property?->catastro_url ?? 'https://www.sedecatastro.gob.es/' }}" target="_blank" class="px-2.5 py-1 text-label-sm font-label-sm font-semibold bg-surface-container-low hover:bg-surface-container text-on-surface border border-outline-variant rounded flex items-center gap-1 transition-colors">
                                <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                                <span>Catastro</span>
                            </a>
                        </div>
                    </div>

                    <!-- Doc 3: Certificado CEE RD 390/2021 -->
                    <div class="py-3 flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[15px]">check</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-label-md text-label-md text-primary font-bold">Certificado de Eficiencia Energética (RD 390/2021)</span>
                                    <span class="bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] text-[10px] font-label-sm px-1.5 py-0.2 rounded font-semibold uppercase tracking-wider">
                                        En Vigor
                                    </span>
                                </div>
                                <p class="text-body-sm font-body-sm text-secondary mt-0.5">
                                    Registro CEE-2023-089421 · Etiqueta <strong class="text-emerald-700 bg-emerald-100 px-1 py-0.2 rounded">B (48 kWh/m² año)</strong> · Vigencia hasta 2033.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button class="px-2.5 py-1 text-label-sm font-label-sm font-semibold bg-surface-container-low hover:bg-surface-container text-on-surface border border-outline-variant rounded flex items-center gap-1 transition-colors">
                                <span class="material-symbols-outlined text-[14px]">visibility</span>
                                <span>Ver Extracto PDF</span>
                            </button>
                        </div>
                    </div>

                    <!-- Doc 4: Certificado Comunidad Propietarios -->
                    <div class="py-3 flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[15px]">check</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-label-md text-label-md text-primary font-bold">Certificado de la Comunidad de Propietarios</span>
                                    <span class="bg-surface-container text-on-surface border border-outline-variant text-[10px] font-label-sm px-1.5 py-0.2 rounded font-semibold uppercase tracking-wider">
                                        Aportado
                                    </span>
                                </div>
                                <p class="text-body-sm font-body-sm text-secondary mt-0.5">
                                    Firmado por Administrador de Fincas colegiado (Art. 9.1e LPH). Al corriente de pago de cuotas ordinarias y sin derramas pendientes aprobadas (Saldo 0,00€).
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button class="px-2.5 py-1 text-label-sm font-label-sm font-semibold bg-surface-container-low hover:bg-surface-container text-on-surface border border-outline-variant rounded flex items-center gap-1 transition-colors">
                                <span class="material-symbols-outlined text-[14px]">download</span>
                                <span>Descargar</span>
                            </button>
                        </div>
                    </div>

                    <!-- Doc 5: Último Recibo IBI -->
                    <div class="py-3 flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[15px]">check</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-label-md text-label-md text-primary font-bold">Último Recibo IBI</span>
                                    <span class="bg-surface-container text-on-surface border border-outline-variant text-[10px] font-label-sm px-1.5 py-0.2 rounded font-semibold uppercase tracking-wider">
                                        Aportado
                                    </span>
                                </div>
                                <p class="text-body-sm font-body-sm text-secondary mt-0.5">
                                    Ayuntamiento de Madrid · Justificante bancario ejercicio 2026 pagado con adeudo en cuenta (€1.180,00).
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button class="px-2.5 py-1 text-label-sm font-label-sm font-semibold bg-surface-container-low hover:bg-surface-container text-on-surface border border-outline-variant rounded flex items-center gap-1 transition-colors">
                                <span class="material-symbols-outlined text-[14px]">download</span>
                                <span>Descargar</span>
                            </button>
                        </div>
                    </div>

                    <!-- Doc 6: ITE -->
                    <div class="pt-3 flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[15px]">check</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-label-md text-label-md text-primary font-bold">Inspección Técnica de Edificios (ITE)</span>
                                    <span class="bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] text-[10px] font-label-sm px-1.5 py-0.2 rounded font-semibold uppercase tracking-wider">
                                        Favorable
                                    </span>
                                </div>
                                <p class="text-body-sm font-body-sm text-secondary mt-0.5">
                                    Favorable con dictamen de conservación estructural positivo (Año 2022 · Próxima renovación reglamentaria: 2032).
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button class="px-2.5 py-1 text-label-sm font-label-sm font-semibold bg-surface-container-low hover:bg-surface-container text-on-surface border border-outline-variant rounded flex items-center gap-1 transition-colors">
                                <span class="material-symbols-outlined text-[14px]">visibility</span>
                                <span>Ver Extracto PDF</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== VISTA DEDICADA NOTARÍA: COLUMNA DERECHA (5 COLS) ==================== -->
        <div class="col-span-12 lg:col-span-5 flex flex-col gap-6">
            <!-- CARD 3: DESGLOSE DE MEDIOS DE PAGO EN FIRMA NOTARIAL -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded p-5 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-outline-variant mb-4">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">receipt_long</span>
                        <h2 class="font-headline-sm text-headline-sm text-primary font-semibold">
                            Desglose de Medios de Pago en Firma
                        </h2>
                    </div>
                    <span class="bg-surface-container text-on-surface border border-outline text-label-sm font-label-sm px-2 py-0.5 rounded font-semibold uppercase">
                        Conforme Notaría
                    </span>
                </div>

                <!-- Tabla de desglose financiero -->
                <div class="flex flex-col divide-y divide-outline-variant font-tabular-md text-tabular-md">
                    <div class="py-2.5 flex items-center justify-between">
                        <span class="text-body-sm text-secondary font-body-sm">Importe Total Escritura:</span>
                        <span class="font-bold text-primary">€{{ number_format($salePrice, 2, ',', '.') }}</span>
                    </div>
                    <div class="py-2.5 flex items-center justify-between">
                        <div class="flex flex-col">
                            <span class="text-body-sm text-secondary font-body-sm">Señal Arras Deducida (Escrow):</span>
                            <span class="text-[11px] text-amber-800 font-label-sm font-normal">Liquidada en acto de arras</span>
                        </div>
                        <span class="font-semibold text-amber-900">-€{{ number_format($arrasAmount, 2, ',', '.') }}</span>
                    </div>
                    <div class="py-3 flex items-center justify-between bg-surface-container-low px-3 rounded mt-1">
                        <div class="flex flex-col">
                            <span class="font-label-md text-label-md font-bold text-primary">Cheque Bancario Conformado:</span>
                            <span class="text-[11px] text-secondary font-label-sm">A favor de la parte vendedora</span>
                        </div>
                        <span class="font-headline-sm text-headline-sm font-bold text-emerald-900">€{{ number_format($pendingAmount, 2, ',', '.') }}</span>
                    </div>
                    <div class="py-2.5 flex items-center justify-between">
                        <div class="flex flex-col">
                            <span class="text-body-sm text-secondary font-body-sm">Honorarios Agencia (3.5% + 21% IVA):</span>
                            <span class="text-[11px] text-secondary font-label-sm">Base: €{{ number_format($agencyFeeBase, 2, ',', '.') }} · IVA: €{{ number_format($agencyFeeIva, 2, ',', '.') }}</span>
                        </div>
                        <span class="font-bold text-primary">€{{ number_format($agencyFeeTotal, 2, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Aviso formal de cheques bancarios emitidos -->
                <div class="mt-4 p-3 bg-emerald-50 rounded border border-emerald-200 flex items-start gap-2.5 text-body-sm">
                    <span class="material-symbols-outlined text-emerald-800 text-[18px] mt-0.5">check_box</span>
                    <p class="text-emerald-950 font-body-sm">
                        <strong>Cheques conformados emitidos y cotejados:</strong> Certificación de emisión por Banco Santander y Banco Sabadell listos para entrega simultánea en la mesa notarial.
                    </p>
                </div>
            </div>

            <!-- CARD 2: CONTRATO DE ARRAS PENITENCIALES (ART. 1454 CÓDIGO CIVIL) -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded p-5 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-outline-variant mb-4">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">gavel</span>
                        <h2 class="font-headline-sm text-headline-sm text-primary font-semibold">
                            Contrato de Arras Penitenciales (art. 1454 Código Civil)
                        </h2>
                    </div>
                    <span class="bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A] text-label-sm font-label-sm px-2 py-0.5 rounded font-semibold uppercase">
                        En vigor
                    </span>
                </div>

                <!-- Régimen Jurídico explicativo -->
                <div class="p-3 bg-surface-container-low rounded border border-outline-variant mb-4 text-body-sm font-body-sm text-secondary">
                    <strong class="text-on-surface font-semibold">Fundamento Jurídico:</strong> Las partes se sometieron expresamente al régimen de arras penitenciales del art. 1454 CC, permitiendo rescindir válidamente la compraventa allanándose el comprador a perderlas, o el vendedor a devolverlas duplicadas.
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-body-sm font-body-sm">
                    <div class="flex flex-col gap-1 p-3 bg-surface-container-lowest border border-outline-variant rounded">
                        <span class="text-label-sm font-label-sm text-secondary uppercase font-semibold">Firmante Vendedor</span>
                        <span class="font-bold text-primary">D. Fernando Gómez-Pardo</span>
                        <span class="text-secondary font-mono text-body-sm">DNI: 02.891.456-J</span>
                    </div>
                    <div class="flex flex-col gap-1 p-3 bg-surface-container-lowest border border-outline-variant rounded">
                        <span class="text-label-sm font-label-sm text-secondary uppercase font-semibold">Firmante Comprador</span>
                        <span class="font-bold text-primary">{{ $selectedDeal->contact?->full_name ?? 'D. Miguel Herranz García' }}</span>
                        <span class="text-secondary font-mono text-body-sm">DNI: {{ $selectedDeal->contact?->dni_nie_cif ?? '05.482.184-B' }}</span>
                    </div>
                    <div class="flex flex-col gap-1 p-3 bg-surface-container-lowest border border-outline-variant rounded">
                        <span class="text-label-sm font-label-sm text-secondary uppercase font-semibold">Fecha de Otorgamiento</span>
                        <span class="font-semibold text-primary">29 de Octubre de 2026</span>
                        <span class="text-secondary text-body-sm">Firma digital cotejada e-ID</span>
                    </div>
                    <div class="flex flex-col gap-1 p-3 bg-surface-container-lowest border border-outline-variant rounded">
                        <span class="text-label-sm font-label-sm text-secondary uppercase font-semibold">Plazo Límite de Escrituración</span>
                        <span class="font-semibold text-primary">15 de Diciembre de 2026</span>
                        <span class="text-emerald-700 text-body-sm font-medium">Convocatoria: 5 Noviembre 2026</span>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-outline-variant flex items-center justify-between text-body-sm">
                    <div class="flex items-center gap-2 text-secondary">
                        <span class="material-symbols-outlined text-emerald-600 text-[18px]">verified</span>
                        <span>Fondo de garantía en cuenta de custodia (Escrow): <strong class="text-on-surface">€{{ number_format($arrasAmount, 2, ',', '.') }}</strong> (10% certificado).</span>
                    </div>
                    <button class="text-label-sm font-label-sm font-semibold text-primary underline hover:text-secondary" type="button">
                        Ver Contrato Firmado (8 págs)
                    </button>
                </div>
            </div>

            <!-- CARD 3: COMPLIANCE PBC (LEY 10/2010 PREVENCIÓN DE BLANQUEO) -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded p-5 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-outline-variant mb-4">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">shield</span>
                        <h2 class="font-headline-sm text-headline-sm text-primary font-semibold">
                            Prevención de Blanqueo de Capitales (Ley 10/2010 PBC)
                        </h2>
                    </div>
                    <span class="bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] text-label-sm font-label-sm px-2 py-0.5 rounded font-semibold uppercase">
                        Nivel Riesgo: BAJO
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-4">
                    <div class="p-3 border border-outline-variant rounded bg-surface-container-low flex flex-col gap-1">
                        <div class="flex items-center justify-between">
                            <span class="text-label-sm font-label-sm font-bold text-primary">Identificación Formal DNI</span>
                            <span class="text-emerald-700 text-[11px] font-bold">100% COTEJADO</span>
                        </div>
                        <p class="text-body-sm text-secondary">
                            DNI escaneados y cotejados de ambas partes con validación telemática oficial y firma digital biométrica.
                        </p>
                    </div>

                    <div class="p-3 border border-outline-variant rounded bg-surface-container-low flex flex-col gap-1">
                        <div class="flex items-center justify-between">
                            <span class="text-label-sm font-label-sm font-bold text-primary">Titularidad Real</span>
                            <span class="text-emerald-700 text-[11px] font-bold">ACREDITADA</span>
                        </div>
                        <p class="text-body-sm text-secondary">
                            Declaración acreditada como persona física en nombre propio, sin interposición de sociedades mercantiles.
                        </p>
                    </div>

                    <div class="p-3 border border-outline-variant rounded bg-surface-container-low flex flex-col gap-1">
                        <div class="flex items-center justify-between">
                            <span class="text-label-sm font-label-sm font-bold text-primary">Origen de Fondos</span>
                            <span class="text-emerald-700 text-[11px] font-bold">VERIFICADO</span>
                        </div>
                        <p class="text-body-sm text-secondary">
                            Certificado bancario aportado: procedencia legítima mediante fondos propios de ahorro declarados en IRPF.
                        </p>
                    </div>

                    <div class="p-3 border border-outline-variant rounded bg-surface-container-low flex flex-col gap-1">
                        <div class="flex items-center justify-between">
                            <span class="text-label-sm font-label-sm font-bold text-primary">Filtrado PEP / Sanciones</span>
                            <span class="text-emerald-700 text-[11px] font-bold">NEGATIVO</span>
                        </div>
                        <p class="text-body-sm text-secondary">
                            Comprobación en base de datos internacional de personas expuestas políticamente (PEP) y listas GAFI con resultado limpio.
                        </p>
                    </div>
                </div>

                <div class="p-3 bg-surface-container rounded border border-outline-variant flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] text-primary">approval</span>
                        <span class="text-body-sm text-on-surface">
                            Expediente de Diligencia Debida validado por el Oficial de Cumplimiento Normativo (ID: PBC-ES-992).
                        </span>
                    </div>
                    <span class="text-label-sm font-label-sm font-mono text-secondary">Válido hasta 2027</span>
                </div>
            </div>
        </div>

@else
        <!-- ==================== VISTA INTEGRAL 360° (STITCH 06): COLUMNA IZQUIERDA (7 COLS) ==================== -->
        <div class="col-span-12 lg:col-span-7 flex flex-col gap-6">
            <!-- CARD 1: CHECKLIST LEGAL OBLIGATORIO -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded p-5 shadow-sm">
                <div class="flex items-center justify-between pb-4 border-b border-outline-variant mb-4">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">folder_managed</span>
                        <h2 class="font-headline-sm text-headline-sm text-primary font-semibold">
                            Documentación Obligatoria del Inmueble (Checklist Legal)
                        </h2>
                    </div>
                    <span class="text-label-sm font-label-sm text-secondary font-mono font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 px-2 py-0.5 rounded">
                        6/6 Completos
                    </span>
                </div>

                <!-- Lista de 6 Documentos Obligatorios -->
                <div class="flex flex-col divide-y divide-outline-variant">
                    <!-- Doc 1: Nota Simple -->
                    <div class="py-3 flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[15px]">check</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-label-md text-label-md text-primary font-bold">Nota Simple Informativa Registral</span>
                                    <span class="bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] text-[10px] font-label-sm px-1.5 py-0.2 rounded font-semibold uppercase tracking-wider">
                                        Válida
                                    </span>
                                </div>
                                <p class="text-body-sm font-body-sm text-secondary mt-0.5">
                                    Registro Propiedad Madrid nº 4 · Finca 41.829 · Solicitada hace 14 días.
                                </p>
                                <p class="text-label-sm font-label-sm text-emerald-800 font-medium">
                                    ● Estado: Válida y Sin Cargas ni Hipotecas Pendientes.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button class="px-2.5 py-1 text-label-sm font-label-sm font-semibold bg-surface-container-low hover:bg-surface-container text-on-surface border border-outline-variant rounded flex items-center gap-1 transition-colors">
                                <span class="material-symbols-outlined text-[14px]">visibility</span>
                                <span>Ver Extracto PDF</span>
                            </button>
                        </div>
                    </div>

                    <!-- Doc 2: Referencia Catastral Oficial -->
                    <div class="py-3 flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[15px]">check</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-label-md text-label-md text-primary font-bold">Referencia Catastral Oficial</span>
                                    <span class="bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] text-[10px] font-label-sm px-1.5 py-0.2 rounded font-semibold uppercase tracking-wider">
                                        Verificada
                                    </span>
                                </div>
                                <p class="text-body-sm font-body-sm text-secondary mt-0.5">
                                    Ref: <span class="font-mono text-on-surface font-semibold">{{ $selectedDeal->property?->cadastral_reference ?? '8492014VK4789B0001' }}</span> · Certificación gráfica y descriptiva coincidente con linderos registrales.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <a href="{{ $selectedDeal->property?->catastro_url ?? 'https://www.sedecatastro.gob.es/' }}" target="_blank" class="px-2.5 py-1 text-label-sm font-label-sm font-semibold bg-surface-container-low hover:bg-surface-container text-on-surface border border-outline-variant rounded flex items-center gap-1 transition-colors">
                                <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                                <span>Catastro</span>
                            </a>
                        </div>
                    </div>

                    <!-- Doc 3: Certificado CEE RD 390/2021 -->
                    <div class="py-3 flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[15px]">check</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-label-md text-label-md text-primary font-bold">Certificado de Eficiencia Energética (RD 390/2021)</span>
                                    <span class="bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] text-[10px] font-label-sm px-1.5 py-0.2 rounded font-semibold uppercase tracking-wider">
                                        En Vigor
                                    </span>
                                </div>
                                <p class="text-body-sm font-body-sm text-secondary mt-0.5">
                                    Registro CEE-2023-089421 · Etiqueta <strong class="text-emerald-700 bg-emerald-100 px-1 py-0.2 rounded">B (48 kWh/m² año)</strong> · Vigencia hasta 2033.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button class="px-2.5 py-1 text-label-sm font-label-sm font-semibold bg-surface-container-low hover:bg-surface-container text-on-surface border border-outline-variant rounded flex items-center gap-1 transition-colors">
                                <span class="material-symbols-outlined text-[14px]">visibility</span>
                                <span>Ver Extracto PDF</span>
                            </button>
                        </div>
                    </div>

                    <!-- Doc 4: Certificado Comunidad Propietarios -->
                    <div class="py-3 flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[15px]">check</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-label-md text-label-md text-primary font-bold">Certificado de la Comunidad de Propietarios</span>
                                    <span class="bg-surface-container text-on-surface border border-outline-variant text-[10px] font-label-sm px-1.5 py-0.2 rounded font-semibold uppercase tracking-wider">
                                        Aportado
                                    </span>
                                </div>
                                <p class="text-body-sm font-body-sm text-secondary mt-0.5">
                                    Firmado por Administrador de Fincas colegiado (Art. 9.1e LPH). Al corriente de pago de cuotas ordinarias y sin derramas pendientes aprobadas (Saldo 0,00€).
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button class="px-2.5 py-1 text-label-sm font-label-sm font-semibold bg-surface-container-low hover:bg-surface-container text-on-surface border border-outline-variant rounded flex items-center gap-1 transition-colors">
                                <span class="material-symbols-outlined text-[14px]">download</span>
                                <span>Descargar</span>
                            </button>
                        </div>
                    </div>

                    <!-- Doc 5: Último Recibo IBI -->
                    <div class="py-3 flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[15px]">check</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-label-md text-label-md text-primary font-bold">Último Recibo IBI</span>
                                    <span class="bg-surface-container text-on-surface border border-outline-variant text-[10px] font-label-sm px-1.5 py-0.2 rounded font-semibold uppercase tracking-wider">
                                        Aportado
                                    </span>
                                </div>
                                <p class="text-body-sm font-body-sm text-secondary mt-0.5">
                                    Ayuntamiento de Madrid · Justificante bancario ejercicio 2026 pagado con adeudo en cuenta (€1.180,00).
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button class="px-2.5 py-1 text-label-sm font-label-sm font-semibold bg-surface-container-low hover:bg-surface-container text-on-surface border border-outline-variant rounded flex items-center gap-1 transition-colors">
                                <span class="material-symbols-outlined text-[14px]">download</span>
                                <span>Descargar</span>
                            </button>
                        </div>
                    </div>

                    <!-- Doc 6: ITE -->
                    <div class="pt-3 flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[15px]">check</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-label-md text-label-md text-primary font-bold">Inspección Técnica de Edificios (ITE)</span>
                                    <span class="bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] text-[10px] font-label-sm px-1.5 py-0.2 rounded font-semibold uppercase tracking-wider">
                                        Favorable
                                    </span>
                                </div>
                                <p class="text-body-sm font-body-sm text-secondary mt-0.5">
                                    Favorable con dictamen de conservación estructural positivo (Año 2022 · Próxima renovación reglamentaria: 2032).
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button class="px-2.5 py-1 text-label-sm font-label-sm font-semibold bg-surface-container-low hover:bg-surface-container text-on-surface border border-outline-variant rounded flex items-center gap-1 transition-colors">
                                <span class="material-symbols-outlined text-[14px]">visibility</span>
                                <span>Ver Extracto PDF</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CARD 2: CONTRATO DE ARRAS PENITENCIALES (ART. 1454 CÓDIGO CIVIL) -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded p-5 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-outline-variant mb-4">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">gavel</span>
                        <h2 class="font-headline-sm text-headline-sm text-primary font-semibold">
                            Contrato de Arras Penitenciales (art. 1454 Código Civil)
                        </h2>
                    </div>
                    <span class="bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A] text-label-sm font-label-sm px-2 py-0.5 rounded font-semibold uppercase">
                        En vigor
                    </span>
                </div>

                <!-- Régimen Jurídico explicativo -->
                <div class="p-3 bg-surface-container-low rounded border border-outline-variant mb-4 text-body-sm font-body-sm text-secondary">
                    <strong class="text-on-surface font-semibold">Fundamento Jurídico:</strong> Las partes se sometieron expresamente al régimen de arras penitenciales del art. 1454 CC, permitiendo rescindir válidamente la compraventa allanándose el comprador a perderlas, o el vendedor a devolverlas duplicadas.
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-body-sm font-body-sm">
                    <div class="flex flex-col gap-1 p-3 bg-surface-container-lowest border border-outline-variant rounded">
                        <span class="text-label-sm font-label-sm text-secondary uppercase font-semibold">Firmante Vendedor</span>
                        <span class="font-bold text-primary">D. Fernando Gómez-Pardo</span>
                        <span class="text-secondary font-mono text-body-sm">DNI: 02.891.456-J</span>
                    </div>
                    <div class="flex flex-col gap-1 p-3 bg-surface-container-lowest border border-outline-variant rounded">
                        <span class="text-label-sm font-label-sm text-secondary uppercase font-semibold">Firmante Comprador</span>
                        <span class="font-bold text-primary">{{ $selectedDeal->contact?->full_name ?? 'D. Miguel Herranz García' }}</span>
                        <span class="text-secondary font-mono text-body-sm">DNI: {{ $selectedDeal->contact?->dni_nie_cif ?? '05.482.184-B' }}</span>
                    </div>
                    <div class="flex flex-col gap-1 p-3 bg-surface-container-lowest border border-outline-variant rounded">
                        <span class="text-label-sm font-label-sm text-secondary uppercase font-semibold">Fecha de Otorgamiento</span>
                        <span class="font-semibold text-primary">29 de Octubre de 2026</span>
                        <span class="text-secondary text-body-sm">Firma digital cotejada e-ID</span>
                    </div>
                    <div class="flex flex-col gap-1 p-3 bg-surface-container-lowest border border-outline-variant rounded">
                        <span class="text-label-sm font-label-sm text-secondary uppercase font-semibold">Plazo Límite de Escrituración</span>
                        <span class="font-semibold text-primary">15 de Diciembre de 2026</span>
                        <span class="text-emerald-700 text-body-sm font-medium">Convocatoria: 5 Noviembre 2026</span>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-outline-variant flex items-center justify-between text-body-sm">
                    <div class="flex items-center gap-2 text-secondary">
                        <span class="material-symbols-outlined text-emerald-600 text-[18px]">verified</span>
                        <span>Fondo de garantía en cuenta de custodia (Escrow): <strong class="text-on-surface">€{{ number_format($arrasAmount, 2, ',', '.') }}</strong> (10% certificado).</span>
                    </div>
                    <button class="text-label-sm font-label-sm font-semibold text-primary underline hover:text-secondary" type="button">
                        Ver Contrato Firmado (8 págs)
                    </button>
                </div>
            </div>

            <!-- CARD 3: COMPLIANCE PBC (LEY 10/2010 PREVENCIÓN DE BLANQUEO) -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded p-5 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-outline-variant mb-4">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">shield</span>
                        <h2 class="font-headline-sm text-headline-sm text-primary font-semibold">
                            Prevención de Blanqueo de Capitales (Ley 10/2010 PBC)
                        </h2>
                    </div>
                    <span class="bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] text-label-sm font-label-sm px-2 py-0.5 rounded font-semibold uppercase">
                        Nivel Riesgo: BAJO
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-4">
                    <div class="p-3 border border-outline-variant rounded bg-surface-container-low flex flex-col gap-1">
                        <div class="flex items-center justify-between">
                            <span class="text-label-sm font-label-sm font-bold text-primary">Identificación Formal DNI</span>
                            <span class="text-emerald-700 text-[11px] font-bold">100% COTEJADO</span>
                        </div>
                        <p class="text-body-sm text-secondary">
                            DNI escaneados y cotejados de ambas partes con validación telemática oficial y firma digital biométrica.
                        </p>
                    </div>

                    <div class="p-3 border border-outline-variant rounded bg-surface-container-low flex flex-col gap-1">
                        <div class="flex items-center justify-between">
                            <span class="text-label-sm font-label-sm font-bold text-primary">Titularidad Real</span>
                            <span class="text-emerald-700 text-[11px] font-bold">ACREDITADA</span>
                        </div>
                        <p class="text-body-sm text-secondary">
                            Declaración acreditada como persona física en nombre propio, sin interposición de sociedades mercantiles.
                        </p>
                    </div>

                    <div class="p-3 border border-outline-variant rounded bg-surface-container-low flex flex-col gap-1">
                        <div class="flex items-center justify-between">
                            <span class="text-label-sm font-label-sm font-bold text-primary">Origen de Fondos</span>
                            <span class="text-emerald-700 text-[11px] font-bold">VERIFICADO</span>
                        </div>
                        <p class="text-body-sm text-secondary">
                            Certificado bancario aportado: procedencia legítima mediante fondos propios de ahorro declarados en IRPF.
                        </p>
                    </div>

                    <div class="p-3 border border-outline-variant rounded bg-surface-container-low flex flex-col gap-1">
                        <div class="flex items-center justify-between">
                            <span class="text-label-sm font-label-sm font-bold text-primary">Filtrado PEP / Sanciones</span>
                            <span class="text-emerald-700 text-[11px] font-bold">NEGATIVO</span>
                        </div>
                        <p class="text-body-sm text-secondary">
                            Comprobación en base de datos internacional de personas expuestas políticamente (PEP) y listas GAFI con resultado limpio.
                        </p>
                    </div>
                </div>

                <div class="p-3 bg-surface-container rounded border border-outline-variant flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] text-primary">approval</span>
                        <span class="text-body-sm text-on-surface">
                            Expediente de Diligencia Debida validado por el Oficial de Cumplimiento Normativo (ID: PBC-ES-992).
                        </span>
                    </div>
                    <span class="text-label-sm font-label-sm font-mono text-secondary">Válido hasta 2027</span>
                </div>
            </div>
        </div>

        <!-- ==================== VISTA INTEGRAL 360° (STITCH 06): COLUMNA DERECHA (5 COLS) ==================== -->
        <div class="col-span-12 lg:col-span-5 flex flex-col gap-6">
            <!-- CARD 1: MESA NOTARIAL ASIGNADA -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded p-5 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-outline-variant mb-4">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">account_balance</span>
                        <h2 class="font-headline-sm text-headline-sm text-primary font-semibold">
                            Mesa Notarial Asignada
                        </h2>
                    </div>
                    <span class="bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] text-label-sm font-label-sm px-2 py-0.5 rounded font-semibold uppercase">
                        Minuta Aprobada
                    </span>
                </div>

                <!-- Datos del Notario -->
                <div class="flex flex-col gap-3">
                    <div class="p-3.5 bg-surface-container-low rounded border border-outline-variant">
                        <div class="text-label-sm font-label-sm text-secondary uppercase font-semibold">Notario Titular</div>
                        <div class="font-headline-sm text-headline-sm font-bold text-primary mt-0.5">
                            D. Juan García de Enterría
                        </div>
                        <div class="text-body-sm text-secondary">
                            Ilustre Colegio Notarial de Madrid
                        </div>
                        <div class="mt-2 text-body-sm flex items-start gap-1.5 text-on-surface">
                            <span class="material-symbols-outlined text-[17px] text-secondary mt-0.5">pin_drop</span>
                            <span>Calle de Goya, 14, 2ª Planta, 28001 Madrid</span>
                        </div>
                    </div>

                    <!-- Oficial Asignada y Contacto Directo -->
                    <div class="p-3 border border-outline-variant rounded flex flex-col gap-2">
                        <div class="flex items-center justify-between">
                            <span class="text-label-sm font-label-sm text-secondary uppercase font-semibold">Oficial Tramitadora</span>
                            <span class="text-label-sm font-label-sm font-mono bg-surface-container px-1.5 py-0.2 rounded font-semibold">Ext. 204</span>
                        </div>
                        <div class="font-label-md text-label-md font-semibold text-primary">
                            Dña. Carmen Serrano
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-body-sm pt-1 border-t border-outline-variant">
                            <div class="flex items-center gap-1.5 text-secondary">
                                <span class="material-symbols-outlined text-[16px]">call</span>
                                <span>91 435 88 12</span>
                            </div>
                            <div class="flex items-center gap-1.5 text-secondary truncate">
                                <span class="material-symbols-outlined text-[16px]">mail</span>
                                <span class="truncate">notaria.goya@notariado.org</span>
                            </div>
                        </div>
                    </div>

                    <!-- Convocatoria y Sala -->
                    <div class="p-3.5 bg-surface-container-high rounded border border-outline flex items-center justify-between">
                        <div>
                            <div class="text-label-sm font-label-sm font-bold text-primary uppercase">Cita Presencial de Firma</div>
                            <div class="font-headline-sm text-headline-sm font-bold text-primary">
                                Jueves, 5 Noviembre 2026
                            </div>
                            <div class="text-body-sm text-secondary">11:30 horas · Sala Principal Notaría</div>
                        </div>
                        <div class="w-10 h-10 rounded bg-surface-container-lowest border border-outline-variant flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[22px]">event_available</span>
                        </div>
                    </div>

                    <!-- Acción de Minuta -->
                    <button wire:click="downloadMinuta" class="w-full h-9 bg-surface-container-lowest hover:bg-surface-container-low border border-outline-variant rounded text-label-md font-label-md font-semibold text-primary flex items-center justify-center gap-2 transition-colors" type="button">
                        <span class="material-symbols-outlined text-[16px]">visibility</span>
                        <span>Previsualizar Minuta Definitiva (18 Páginas)</span>
                    </button>
                </div>
            </div>

            <!-- CARD 2: INTERVINIENTES EN EL ACTO NOTARIAL -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded p-5 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-outline-variant mb-4">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">group</span>
                        <h2 class="font-headline-sm text-headline-sm text-primary font-semibold">
                            Intervinientes en el Acto Notarial
                        </h2>
                    </div>
                    <span class="text-label-sm font-label-sm text-secondary font-mono font-bold bg-surface-container px-2 py-0.5 rounded">
                        3 Comparecientes
                    </span>
                </div>

                <div class="flex flex-col gap-3">
                    <!-- Parte Vendedora -->
                    <div class="p-3 rounded border border-outline-variant bg-surface-container-low flex items-start justify-between">
                        <div>
                            <div class="text-[10px] font-label-sm text-secondary uppercase font-bold tracking-wider">Parte Vendedora (Propietario)</div>
                            <div class="font-label-md text-label-md font-bold text-primary mt-0.5">D. Fernando Gómez-Pardo</div>
                            <div class="text-body-sm text-secondary mt-0.5">Comparece en persona con DNI original en vigor (Separación de Bienes)</div>
                        </div>
                        <span class="bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] text-[10px] font-label-sm px-1.5 py-0.5 rounded font-bold">PRESENCIAL</span>
                    </div>

                    <!-- Parte Compradora -->
                    <div class="p-3 rounded border border-outline-variant bg-surface-container-low flex items-start justify-between">
                        <div>
                            <div class="text-[10px] font-label-sm text-secondary uppercase font-bold tracking-wider">Parte Compradora (Adquirente)</div>
                            <div class="font-label-md text-label-md font-bold text-primary mt-0.5">{{ $selectedDeal->contact?->full_name ?? 'D. Miguel Herranz García' }}</div>
                            <div class="text-body-sm text-secondary mt-0.5">Comparece en persona con DNI original en vigor (Fondos Santander)</div>
                        </div>
                        <span class="bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] text-[10px] font-label-sm px-1.5 py-0.5 rounded font-bold">PRESENCIAL</span>
                    </div>

                    <!-- Agencia Intermediaria -->
                    <div class="p-3 rounded border border-outline-variant bg-surface-container-lowest flex items-start justify-between">
                        <div>
                            <div class="text-[10px] font-label-sm text-secondary uppercase font-bold tracking-wider">Agencia Intermediaria Colegiada</div>
                            <div class="font-label-md text-label-md font-bold text-primary mt-0.5">{{ $selectedDeal->agent?->name ?? 'Carlos Mendoza (Salamanca Luxury)' }}</div>
                            <div class="text-body-sm text-secondary mt-0.5">Colegiado COAPI #2841 · Entrega de llaves y acta de firma</div>
                        </div>
                        <span class="bg-surface-container text-on-surface border border-outline-variant text-[10px] font-label-sm px-1.5 py-0.5 rounded font-bold">COLEGIADO</span>
                    </div>
                </div>
            </div>

            <!-- CARD 3: DESGLOSE DE MEDIOS DE PAGO EN FIRMA NOTARIAL -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded p-5 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-outline-variant mb-4">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">receipt_long</span>
                        <h2 class="font-headline-sm text-headline-sm text-primary font-semibold">
                            Desglose de Medios de Pago en Firma
                        </h2>
                    </div>
                    <span class="bg-surface-container text-on-surface border border-outline text-label-sm font-label-sm px-2 py-0.5 rounded font-semibold uppercase">
                        Conforme Notaría
                    </span>
                </div>

                <!-- Tabla de desglose financiero -->
                <div class="flex flex-col divide-y divide-outline-variant font-tabular-md text-tabular-md">
                    <div class="py-2.5 flex items-center justify-between">
                        <span class="text-body-sm text-secondary font-body-sm">Importe Total Escritura:</span>
                        <span class="font-bold text-primary">€{{ number_format($salePrice, 2, ',', '.') }}</span>
                    </div>
                    <div class="py-2.5 flex items-center justify-between">
                        <div class="flex flex-col">
                            <span class="text-body-sm text-secondary font-body-sm">Señal Arras Deducida (Escrow):</span>
                            <span class="text-[11px] text-amber-800 font-label-sm font-normal">Liquidada en acto de arras</span>
                        </div>
                        <span class="font-semibold text-amber-900">-€{{ number_format($arrasAmount, 2, ',', '.') }}</span>
                    </div>
                    <div class="py-3 flex items-center justify-between bg-surface-container-low px-3 rounded mt-1">
                        <div class="flex flex-col">
                            <span class="font-label-md text-label-md font-bold text-primary">Cheque Bancario Conformado:</span>
                            <span class="text-[11px] text-secondary font-label-sm">A favor de la parte vendedora</span>
                        </div>
                        <span class="font-headline-sm text-headline-sm font-bold text-emerald-900">€{{ number_format($pendingAmount, 2, ',', '.') }}</span>
                    </div>
                    <div class="py-2.5 flex items-center justify-between">
                        <div class="flex flex-col">
                            <span class="text-body-sm text-secondary font-body-sm">Honorarios Agencia (3.5% + 21% IVA):</span>
                            <span class="text-[11px] text-secondary font-label-sm">Base: €{{ number_format($agencyFeeBase, 2, ',', '.') }} · IVA: €{{ number_format($agencyFeeIva, 2, ',', '.') }}</span>
                        </div>
                        <span class="font-bold text-primary">€{{ number_format($agencyFeeTotal, 2, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Aviso formal de cheques bancarios emitidos -->
                <div class="mt-4 p-3 bg-emerald-50 rounded border border-emerald-200 flex items-start gap-2.5 text-body-sm">
                    <span class="material-symbols-outlined text-emerald-800 text-[18px] mt-0.5">check_box</span>
                    <p class="text-emerald-950 font-body-sm">
                        <strong>Cheques conformados emitidos y cotejados:</strong> Certificación de emisión por Banco Santander y Banco Sabadell listos para entrega simultánea en la mesa notarial.
                    </p>
                </div>
            </div>
        </div>
@endif

    </div>

<!-- PIE INSTITUCIONAL DE CUMPLIMIENTO -->
    <footer class="mt-10 pt-6 border-t border-outline-variant flex flex-col md:flex-row items-center justify-between gap-4 text-label-sm font-label-sm text-secondary">
        <div class="flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-emerald-700"></span>
            <span>Conexión telemática cifrada con Ilustre Colegio Notarial de Madrid · Consejo General del Notariado · COAPI</span>
        </div>
        <div class="flex items-center gap-4">
            <span>Protocolo Notarial Art. 1454 CC & Ley 10/2010 PBC</span>
            <span class="text-outline-variant">·</span>
            <span>Auditoría Certificada ISO 27001</span>
        </div>
    </footer>
</div>

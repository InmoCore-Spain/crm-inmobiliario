<div>
    <!-- BREADCRUMB -->
    <nav class="flex items-center gap-2 font-label-sm text-label-sm text-secondary mb-3">
        <a class="hover:text-primary transition-colors" href="{{ route('admin.properties') }}">Cartera de Inmuebles</a>
        <span class="material-symbols-outlined text-xs">chevron_right</span>
        <span class="hover:text-primary transition-colors">{{ $property->neighborhood ?? $property->district ?? 'Madrid Prime' }}</span>
        <span class="material-symbols-outlined text-xs">chevron_right</span>
        <span class="text-on-surface font-semibold">{{ $property->reference }}</span>
    </nav>

    <!-- PROPERTY HEADER TITLE BLOCK -->
    <section class="flex flex-col lg:flex-row lg:items-start justify-between gap-6 pb-6 border-b border-surface-dim">
        <div class="space-y-2.5 max-w-3xl">
            <div class="flex flex-wrap items-center gap-2">
                <!-- Institutional Status Badges -->
                @if($property->is_exclusive)
                    <span class="px-2.5 py-0.5 rounded text-[11px] font-label-sm font-bold tracking-wider bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0]">
                        EN EXCLUSIVA
                    </span>
                @endif
                <span class="px-2.5 py-0.5 rounded text-[11px] font-label-sm font-bold tracking-wider
                    {{ $property->status === 'disponible' ? 'bg-[#EFF6FF] text-[#1E40AF] border border-[#BFDBFE]' : '' }}
                    {{ $property->status === 'arras' ? 'bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A]' : '' }}
                    {{ in_array($property->status, ['reservado', 'notaria']) ? 'bg-[#F3E8FF] text-[#6B21A8] border border-[#E9D5FF]' : '' }}">
                    {{ strtoupper($property->operation_type) }} {{ strtoupper($property->status) }}
                </span>
                <span class="px-2.5 py-0.5 rounded text-[11px] font-label-sm font-bold tracking-wider bg-[#F0FDF4] text-[#166534] border border-[#BBF7D0]">
                    CEE: {{ $property->energy_certificate_rating ?? 'B' }} ({{ $property->energy_consumption ? number_format($property->energy_consumption, 0) : '48' }} kWh)
                </span>
                <span class="px-2.5 py-0.5 rounded text-[11px] font-label-sm font-bold tracking-wider bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A]">
                    NOTA SIMPLE: VIGENTE (14 DÍAS)
                </span>
            </div>

            <h1 class="font-headline-xl text-headline-xl font-bold tracking-tight text-primary leading-tight">
                {{ $property->title }}
            </h1>

            <div class="flex flex-wrap items-center gap-y-1 gap-x-4 font-body-md text-body-md text-secondary">
                <span class="flex items-center gap-1.5 text-on-surface">
                    <span class="material-symbols-outlined text-secondary">location_on</span>
                    {{ $property->address }} {{ $property->street_number ? ', ' . $property->street_number : '' }} · {{ $property->floor ?? 'Planta Principal' }} · {{ $property->postal_code }} {{ $property->city }} (Distrito {{ $property->district }})
                </span>
                @if($property->cadastral_reference)
                    <span class="hidden sm:inline text-outline-variant">|</span>
                    <span class="flex items-center gap-1.5">
                        <span class="text-secondary">Ref. Catastral:</span>
                        <span class="font-catastro font-semibold text-on-surface">{{ $property->cadastral_reference }}</span>
                        <a class="text-secondary hover:text-primary inline-flex items-center gap-0.5 ml-1 text-xs underline underline-offset-2" href="{{ $property->catastro_url }}" target="_blank">
                            <span>Sede Electrónica del Catastro</span>
                            <span class="material-symbols-outlined text-xs">open_in_new</span>
                        </a>
                    </span>
                @endif
            </div>
        </div>

        <!-- Action Buttons Row -->
        <div class="flex flex-wrap items-center gap-2.5 shrink-0 pt-1">
            <a href="{{ route('admin.matching') }}" class="px-3.5 py-2 bg-[#EFF6FF] border border-[#BFDBFE] text-[#1D4ED8] rounded font-label-md text-label-md font-semibold hover:bg-[#DBEAFE] transition-colors flex items-center gap-2 shadow-sm">
                <span class="material-symbols-outlined text-base">bolt</span>
                <span>Cruce IA: {{ $matchingDemands->count() }} Compradores Afines</span>
            </a>
            <a href="{{ route('portal.property', $property->slug) }}" target="_blank" class="px-3.5 py-2 bg-surface-container-lowest border border-outline-variant text-on-surface rounded font-label-md text-label-md font-medium hover:bg-surface-container-low transition-colors flex items-center gap-2 shadow-sm">
                <span class="material-symbols-outlined text-secondary">visibility</span>
                <span>Ver en Portal Público</span>
            </a>
            <a href="{{ route('admin.visits') }}" class="px-3.5 py-2 bg-primary text-on-primary rounded font-label-md text-label-md font-semibold hover:bg-surface-tint transition-colors flex items-center gap-1.5 shadow-sm">
                <span class="material-symbols-outlined text-base">assignment</span>
                <span>Hoja de Visita Digital</span>
            </a>
        </div>
    </section>

    <!-- HORIZONTAL SUB-NAVIGATION TABS -->
    <div class="border-b border-surface-dim mt-4 mb-6 flex items-center gap-8 overflow-x-auto">
        <button class="py-3 font-label-md text-label-md font-semibold text-primary border-b-2 border-primary -mb-[1px] whitespace-nowrap">
            Resumen General & Dossier
        </button>
        <button class="py-3 font-label-md text-label-md font-medium text-secondary hover:text-primary transition-colors whitespace-nowrap">
            Características & Calidades
        </button>
        <button class="py-3 font-label-md text-label-md font-medium text-secondary hover:text-primary transition-colors whitespace-nowrap">
            Datos Económicos & Fiscalidad
        </button>
        <button class="py-3 font-label-md text-label-md font-medium text-secondary hover:text-primary transition-colors whitespace-nowrap">
            Expediente Legal & Documentación
        </button>
        <button class="py-3 font-label-md text-label-md font-medium text-secondary hover:text-primary transition-colors whitespace-nowrap flex items-center gap-2">
            <span>Operaciones Vinculadas</span>
            <span class="px-1.5 py-0.5 rounded text-[11px] font-tabular-sm bg-surface-container-high text-primary font-bold">2</span>
        </button>
        <button class="py-3 font-label-md text-label-md font-medium text-secondary hover:text-primary transition-colors whitespace-nowrap">
            Matching & Difusión Portales
        </button>
    </div>

    <!-- ======================================================================= -->
    <!-- 2-COLUMN DOSSIER GRID (65% / 35%)                                       -->
    <!-- ======================================================================= -->
    <div class="grid grid-cols-12 gap-6">

        <!-- ===================================================================== -->
        <!-- LEFT COLUMN: 8 of 12 columns (~66.7%)                                 -->
        <!-- ===================================================================== -->
        <div class="col-span-12 lg:col-span-8 space-y-6">

            <!-- 1. MULTIMEDIA SHOWCASE WITH ARCHITECTURAL DETAIL -->
            <div class="bg-surface-container-lowest border border-[#E2E8F0] rounded p-3 shadow-[0_1px_3px_0_rgba(15,23,42,0.04)]">
                <!-- Large Featured Image -->
                <div class="h-96 w-full rounded overflow-hidden relative group">
                    @php
                        $mainImg = $property->mainImage?->image_path ?? $property->images->first()?->image_path;
                        if (!$mainImg) {
                            $mainImg = 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1400&q=80';
                        }
                    @endphp
                    <img src="{{ $mainImg }}" alt="{{ $property->title }}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent pointer-events-none"></div>

                    <!-- Architectural Badges Overlay -->
                    <div class="absolute top-3 left-3 flex items-center gap-2">
                        <span class="px-2.5 py-1 bg-surface-container-lowest/90 backdrop-blur-md rounded text-label-sm font-label-sm text-primary font-semibold flex items-center gap-1.5 shadow">
                            <span class="w-2 h-2 rounded-full bg-[#10B981]"></span>
                            Tour Virtual 360º Activo
                        </span>
                        <span class="px-2.5 py-1 bg-primary/80 backdrop-blur-md text-on-primary rounded text-label-sm font-label-sm tracking-wide flex items-center gap-1.5 shadow">
                            <span class="material-symbols-outlined text-sm">architecture</span>
                            Plano Cotizado Adjunto
                        </span>
                    </div>
                    <div class="absolute bottom-3 right-3">
                        <button class="px-3 py-1.5 bg-surface/90 hover:bg-surface text-on-surface rounded font-label-sm text-label-sm font-semibold backdrop-blur-sm border border-outline-variant flex items-center gap-1.5 shadow-sm">
                            <span class="material-symbols-outlined text-sm">photo_library</span>
                            <span>Ver {{ $property->images->count() > 0 ? $property->images->count() : 24 }} Fotografías</span>
                        </button>
                    </div>
                </div>

                <!-- 3 Gallery Thumbnails -->
                <div class="grid grid-cols-3 gap-3 mt-3">
                    <div class="h-24 rounded overflow-hidden relative border border-outline-variant/60 group cursor-pointer">
                        <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=600&q=80" alt="Terraza exterior" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <span class="absolute bottom-1 left-1.5 px-1.5 py-0.5 bg-primary/75 text-on-primary rounded text-[10px] font-label-sm">Terraza & Vistas</span>
                    </div>
                    <div class="h-24 rounded overflow-hidden relative border border-outline-variant/60 group cursor-pointer">
                        <img src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=600&q=80" alt="Master Suite con vestidor" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <span class="absolute bottom-1 left-1.5 px-1.5 py-0.5 bg-primary/75 text-on-primary rounded text-[10px] font-label-sm">Master Suite & Salón</span>
                    </div>
                    <div class="h-24 rounded overflow-hidden relative border border-outline-variant/60 group cursor-pointer bg-surface-container flex items-center justify-center">
                        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=600&q=80" alt="Plano arquitectónico 2D" class="w-full h-full object-cover opacity-90 group-hover:scale-105 transition-transform duration-300">
                        <span class="absolute bottom-1 left-1.5 px-1.5 py-0.5 bg-primary/75 text-on-primary rounded text-[10px] font-label-sm">Plano Arquitectónico 2D</span>
                    </div>
                </div>
            </div>

            <!-- 2. RESUMEN EJECUTIVO (4 KEY METRIC CARDS GRID) -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <!-- Precio -->
                <div class="bg-surface-container-lowest border border-[#E2E8F0] rounded p-4 shadow-[0_1px_3px_0_rgba(15,23,42,0.04)]">
                    <span class="font-label-sm text-label-sm text-secondary uppercase font-semibold block">Precio Venta</span>
                    <div class="mt-1 font-headline-md text-headline-md font-bold text-primary tracking-tight">{{ $property->formatted_price }}</div>
                    <span class="font-tabular-sm text-tabular-sm text-secondary block mt-0.5 font-medium">{{ $property->price_per_meter }}</span>
                </div>
                <!-- Superficie -->
                <div class="bg-surface-container-lowest border border-[#E2E8F0] rounded p-4 shadow-[0_1px_3px_0_rgba(15,23,42,0.04)]">
                    <span class="font-label-sm text-label-sm text-secondary uppercase font-semibold block">Superficie</span>
                    <div class="mt-1 font-headline-md text-headline-md font-bold text-primary tracking-tight">{{ $property->built_meters }} m²</div>
                    <span class="font-tabular-sm text-tabular-sm text-secondary block mt-0.5 font-medium">{{ $property->usable_meters ?? ($property->built_meters - 20) }} m² útiles</span>
                </div>
                <!-- Distribución -->
                <div class="bg-surface-container-lowest border border-[#E2E8F0] rounded p-4 shadow-[0_1px_3px_0_rgba(15,23,42,0.04)]">
                    <span class="font-label-sm text-label-sm text-secondary uppercase font-semibold block">Distribución</span>
                    <div class="mt-1 font-headline-md text-headline-md font-bold text-primary tracking-tight">{{ $property->bedrooms }} Hab · {{ $property->bathrooms }} Baños</div>
                    <span class="font-tabular-sm text-tabular-sm text-secondary block mt-0.5 font-medium">{{ $property->floor ?? 'Planta Noble' }}</span>
                </div>
                <!-- Finca -->
                <div class="bg-surface-container-lowest border border-[#E2E8F0] rounded p-4 shadow-[0_1px_3px_0_rgba(15,23,42,0.04)]">
                    <span class="font-label-sm text-label-sm text-secondary uppercase font-semibold block">Finca Señorial</span>
                    <div class="mt-1 font-headline-md text-headline-md font-bold text-primary tracking-tight">Año {{ $property->year_built ?? 1928 }}</div>
                    <span class="font-tabular-sm text-tabular-sm text-secondary block mt-0.5 font-medium">{{ $property->has_elevator ? 'Ascensor de época' : 'Sin ascensor' }}</span>
                </div>
            </div>

            <!-- 3. DESCRIPCIÓN & ATRIBUTOS DE LA PROPIEDAD -->
            <div class="bg-surface-container-lowest border border-[#E2E8F0] rounded shadow-[0_1px_3px_0_rgba(15,23,42,0.04)] overflow-hidden">
                <div class="px-5 py-3.5 border-b border-surface-container-high bg-surface flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-secondary">notes</span>
                        <h2 class="font-headline-sm text-headline-sm font-semibold text-primary">Memoria Descriptiva & Calidades</h2>
                    </div>
                    <span class="font-label-sm text-label-sm text-secondary">Tipología: {{ ucfirst($property->property_type) }}</span>
                </div>
                <div class="p-5 space-y-4">
                    <p class="font-body-md text-body-md text-on-surface leading-relaxed">
                        {{ $property->description }}
                    </p>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-3 border-t border-surface-container-high">
                        <div class="flex items-center gap-2 text-body-sm font-body-sm text-on-surface">
                            <span class="material-symbols-outlined text-secondary text-base">balcony</span>
                            <span>{{ $property->has_terrace ? 'Terraza privada' : 'Balcones a calle' }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-body-sm font-body-sm text-on-surface">
                            <span class="material-symbols-outlined text-secondary text-base">elevator</span>
                            <span>{{ $property->has_elevator ? 'Ascensor principal' : 'Sin ascensor' }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-body-sm font-body-sm text-on-surface">
                            <span class="material-symbols-outlined text-secondary text-base">directions_car</span>
                            <span>{{ $property->has_parking ? 'Plaza de garaje' : 'Sin garaje' }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-body-sm font-body-sm text-on-surface">
                            <span class="material-symbols-outlined text-secondary text-base">ac_unit</span>
                            <span>{{ $property->has_air_conditioning ? 'Climatización indep.' : 'Calefacción central' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. DATOS ECONÓMICOS Y FISCALIDAD (SPANISH STANDARDS CARD) -->
            <div class="bg-surface-container-lowest border border-[#E2E8F0] rounded shadow-[0_1px_3px_0_rgba(15,23,42,0.04)] overflow-hidden">
                <div class="px-5 py-3.5 border-b border-surface-container-high bg-surface flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-secondary">account_balance_wallet</span>
                        <h2 class="font-headline-sm text-headline-sm font-semibold text-primary">Datos Económicos, Gastos y Fiscalidad de la Propiedad</h2>
                    </div>
                    <span class="font-label-sm text-label-sm text-secondary">Actualizado hace 48h</span>
                </div>
                <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-5 font-body-md text-body-md">
                    <!-- Comunidad -->
                    <div class="flex items-start gap-3 p-3 bg-surface-container-low rounded border border-outline-variant/40">
                        <div class="p-2 bg-surface-container rounded text-primary">
                            <span class="material-symbols-outlined text-xl">apartment</span>
                        </div>
                        <div class="flex-1">
                            <div class="text-secondary font-label-sm text-label-sm">Gastos de Comunidad Ordinarios</div>
                            <div class="font-headline-sm text-headline-sm font-bold text-on-surface">
                                {{ $property->community_fee_monthly ? number_format($property->community_fee_monthly, 0) . ' €/mes' : '210 €/mes' }}
                            </div>
                            <p class="font-body-sm text-body-sm text-secondary mt-0.5">Incluye portero físico 8h en finca, recogida de basura y mantenimiento de caldera central.</p>
                        </div>
                    </div>
                    <!-- IBI -->
                    <div class="flex items-start gap-3 p-3 bg-surface-container-low rounded border border-outline-variant/40">
                        <div class="p-2 bg-surface-container rounded text-primary">
                            <span class="material-symbols-outlined text-xl">receipt_long</span>
                        </div>
                        <div class="flex-1">
                            <div class="text-secondary font-label-sm text-label-sm">IBI Anual (Ayuntamiento de Madrid)</div>
                            <div class="font-headline-sm text-headline-sm font-bold text-on-surface">
                                {{ $property->ibi_annual ? number_format($property->ibi_annual, 0) . ' €/año' : '1.180 €/año' }}
                            </div>
                            <p class="font-body-sm text-body-sm text-[#065F46] font-medium mt-0.5 flex items-center gap-1">
                                <span class="material-symbols-outlined text-xs">check_circle</span>
                                Al corriente de pago (Justificante cotejado)
                            </p>
                        </div>
                    </div>
                    <!-- Honorarios -->
                    <div class="flex items-start gap-3 p-3 bg-surface-container-low rounded border border-outline-variant/40">
                        <div class="p-2 bg-surface-container rounded text-primary">
                            <span class="material-symbols-outlined text-xl">real_estate_agent</span>
                        </div>
                        <div class="flex-1">
                            <div class="text-secondary font-label-sm text-label-sm">Honorarios de Intermediación (Encargo)</div>
                            <div class="font-headline-sm text-headline-sm font-bold text-on-surface">
                                {{ $property->agency_fee_percentage ?? 3 }}% + IVA (€{{ number_format(($property->price * ($property->agency_fee_percentage ?? 3)) / 100, 0, ',', '.') }} + IVA)
                            </div>
                            <p class="font-body-sm text-body-sm text-secondary mt-0.5">A cargo de la parte vendedora según contrato de exclusividad firmado en sede.</p>
                        </div>
                    </div>
                    <!-- Rentabilidad -->
                    <div class="flex items-start gap-3 p-3 bg-surface-container-low rounded border border-outline-variant/40">
                        <div class="p-2 bg-surface-container rounded text-primary">
                            <span class="material-symbols-outlined text-xl">trending_up</span>
                        </div>
                        <div class="flex-1">
                            <div class="text-secondary font-label-sm text-label-sm">Rendimiento Estimado (Inversor)</div>
                            <div class="font-headline-sm text-headline-sm font-bold text-on-surface">4.8% Bruto Anual</div>
                            <p class="font-body-sm text-body-sm text-secondary mt-0.5">Yield alquiler prime corporativo / diplomático estimado en zona prime Madrid.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 5. EXPEDIENTE JURÍDICO Y NORMATIVO ESPAÑOL (AUDITORÍA CARD) -->
            <div class="bg-surface-container-lowest border border-[#E2E8F0] rounded shadow-[0_1px_3px_0_rgba(15,23,42,0.04)] overflow-hidden">
                <div class="px-5 py-3.5 border-b border-surface-container-high bg-surface flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-secondary">verified</span>
                        <h2 class="font-headline-sm text-headline-sm font-semibold text-primary">Expediente Jurídico, Registral y Normativo Español</h2>
                    </div>
                    <span class="px-2 py-0.5 bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] rounded font-label-sm text-label-sm font-semibold">
                        Auditoría Legal OK
                    </span>
                </div>
                <div class="p-5 space-y-4">
                    <!-- Nota Simple -->
                    <div class="border border-outline-variant/60 rounded p-3.5 bg-surface flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="font-label-md text-label-md font-bold text-on-surface">Nota Simple del Registro de la Propiedad</span>
                                <span class="px-2 py-0.2 rounded font-label-sm text-[11px] bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0]">Vigente (14 días)</span>
                            </div>
                            <p class="font-body-sm text-body-sm text-secondary">
                                {{ $property->registry_number ?? 'Finca Registral Nº 41.829 · Registro de la Propiedad Nº 4 de Madrid · Tomo 2.140, Libro 892, Folio 114' }}
                            </p>
                            <p class="font-body-sm text-body-sm text-on-surface font-medium">
                                Cargas: <span class="text-[#065F46]">Libre de cargas hipotecarias, embargos y servidumbres limitativas.</span>
                            </p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <button class="px-3 py-1.5 bg-surface-container-lowest border border-outline-variant rounded font-label-sm text-label-sm text-on-surface hover:bg-surface-container transition-colors flex items-center gap-1 shadow-sm">
                                <span class="material-symbols-outlined text-sm">description</span>
                                <span>Ver Extracto PDF</span>
                            </button>
                        </div>
                    </div>

                    <!-- CEE & ITE Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- CEE -->
                        <div class="border border-outline-variant/60 rounded p-3.5 bg-surface space-y-1.5">
                            <div class="flex items-center justify-between">
                                <span class="font-label-md text-label-md font-bold text-on-surface">Eficiencia Energética (RD 390/2021)</span>
                                <span class="px-2 py-0.5 rounded font-tabular-sm text-tabular-sm font-bold bg-[#16A34A] text-white">Letra {{ $property->energy_certificate_rating ?? 'B' }}</span>
                            </div>
                            <div class="font-body-sm text-body-sm text-secondary">
                                Consumo: <span class="font-tabular-sm font-semibold text-on-surface">{{ $property->energy_consumption ?? '48.2' }} kWh/m² año</span> · Emisiones: <span class="font-tabular-sm font-semibold text-on-surface">{{ $property->energy_emissions ?? '10.1' }} kg CO₂/m²</span>
                            </div>
                            <div class="font-body-sm text-body-sm text-secondary">
                                Expediente: <span class="font-catastro text-xs">CEE-2023-{{ rand(100000, 999999) }}-CAM</span> (Validez hasta 2033)
                            </div>
                        </div>

                        <!-- ITE / IEE -->
                        <div class="border border-outline-variant/60 rounded p-3.5 bg-surface space-y-1.5">
                            <div class="flex items-center justify-between">
                                <span class="font-label-md text-label-md font-bold text-on-surface">ITE / IEE (Inspección Técnica Edificio)</span>
                                <span class="px-2 py-0.5 rounded font-label-sm text-label-sm font-bold bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0]">Favorable</span>
                            </div>
                            <div class="font-body-sm text-body-sm text-secondary">
                                Inspección realizada por el Ayto. de Madrid con subsanación de cubiertas favorable.
                            </div>
                            <div class="font-body-sm text-body-sm text-secondary">
                                Próxima ITE reglamentaria: <span class="font-semibold text-on-surface">Año 2032</span>
                            </div>
                        </div>
                    </div>

                    <!-- Encargo de Exclusiva -->
                    <div class="p-3 bg-surface-container-low rounded border border-outline-variant/40 flex items-center justify-between font-body-sm text-body-sm">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-secondary">history_edu</span>
                            <div>
                                <span class="font-semibold text-on-surface">Encargo de Venta en Exclusiva Colegiada:</span> Titular verificado mediante nota registral y DNI.
                                <span class="text-secondary block">Vigencia 6 meses (Restan 4 meses de exclusividad garantizada MLS).</span>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 bg-surface-container-lowest border border-outline-variant rounded font-label-sm text-label-sm font-medium">Contrato #ENC-492</span>
                    </div>
                </div>
            </div>

            <!-- 6. MÓDULO DESTACADO: MÚLTIPLES OPERACIONES VINCULADAS AL INMUEBLE -->
            <div class="bg-surface-container-lowest border-2 border-primary/20 rounded shadow-[0_4px_6px_-1px_rgba(15,23,42,0.07)] overflow-hidden">
                <div class="px-5 py-4 border-b border-surface-container-high bg-primary-container text-on-primary flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-on-primary">alt_route</span>
                        <div>
                            <h2 class="font-headline-sm text-headline-sm font-semibold text-white">Operaciones Transaccionales Vinculadas</h2>
                            <p class="font-body-sm text-body-sm text-secondary-fixed text-xs mt-0.5">Gestión transaccional múltiple unificada bajo el mismo activo inmobiliario</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 bg-primary text-white rounded font-label-sm text-label-sm font-semibold border border-white/20">
                        2 Expedientes Registrados
                    </span>
                </div>
                <div class="p-5 space-y-4">
                    <!-- OPERACIÓN 1: VENTA ACTIVA EN ARRAS -->
                    <div class="border-l-4 border-l-[#D97706] border border-outline-variant rounded p-4 bg-surface space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded text-[11px] font-label-sm font-bold bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A]">
                                    OPERACIÓN ACTIVA #OP-2026-88
                                </span>
                                <span class="font-headline-sm text-headline-sm font-bold text-primary">Compraventa Residencial</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-1 rounded font-label-sm text-label-sm font-semibold bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A] flex items-center gap-1">
                                    <span class="material-symbols-outlined text-sm">hourglass_top</span>
                                    Fase: Arras Penitenciales CC Art. 1454
                                </span>
                            </div>
                        </div>

                        <!-- Deal Financial Breakdown -->
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 py-2 border-y border-outline-variant/60 font-body-sm text-body-sm">
                            <div>
                                <span class="text-secondary text-xs block">Comprador Oferente:</span>
                                <span class="font-semibold text-on-surface">D. Miguel Herranz García</span>
                                <span class="text-xs text-secondary block">DNI: ***5912* (PBC OK)</span>
                            </div>
                            <div>
                                <span class="text-secondary text-xs block">Oferta Aceptada:</span>
                                <span class="font-headline-sm text-headline-sm font-bold text-primary">{{ number_format($property->price * 0.98, 0, ',', '.') }} €</span>
                                <span class="text-xs text-[#065F46] font-medium block">(-2.0% s/ precio salida)</span>
                            </div>
                            <div>
                                <span class="text-secondary text-xs block">Depósito Arras (10%):</span>
                                <span class="font-headline-sm text-headline-sm font-bold text-on-surface">{{ number_format($property->price * 0.098, 0, ',', '.') }} €</span>
                                <span class="text-xs text-secondary block">En cuenta Escrow notarial</span>
                            </div>
                            <div>
                                <span class="text-secondary text-xs block">Límite Escritura Notarial:</span>
                                <span class="font-semibold text-on-surface">15 Diciembre 2026</span>
                                <span class="text-xs text-[#D97706] font-medium block">Restan 42 días naturales</span>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                            <div class="flex items-center gap-2 text-body-sm font-body-sm text-secondary">
                                <span class="material-symbols-outlined text-base">gavel</span>
                                <span>Notaría Asignada: D. Juan García de la Rosa (Calle Serrano 45, Madrid)</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.notary') }}" class="px-3 py-1.5 bg-surface-container-lowest border border-outline-variant rounded font-label-sm text-label-sm text-on-surface hover:bg-surface-container transition-colors shadow-sm">
                                    Mesa Notarial
                                </a>
                                <a href="{{ route('admin.pipeline') }}" class="px-3 py-1.5 bg-primary text-on-primary rounded font-label-sm text-label-sm font-semibold hover:bg-surface-tint transition-colors shadow-sm">
                                    Gestionar en Pipeline
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- OPERACIÓN 2: HISTÓRICO ARRENDAMIENTO ANTERIOR -->
                    <div class="border-l-4 border-l-outline-variant border border-outline-variant rounded p-4 bg-surface-container-low opacity-80 hover:opacity-100 transition-opacity space-y-2">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded text-[11px] font-label-sm font-bold bg-surface-container-high text-secondary border border-outline-variant">
                                    HISTÓRICO CERRADO #ARR-2023-14
                                </span>
                                <span class="font-label-md text-label-md font-bold text-on-surface">Arrendamiento Urbano de Vivienda (LAU)</span>
                            </div>
                            <span class="px-2 py-0.5 bg-surface-container text-secondary text-xs font-semibold rounded">
                                Finalizado / Resuelto
                            </span>
                        </div>
                        <div class="flex flex-wrap items-center justify-between text-body-sm font-body-sm text-secondary">
                            <span>Inquilino: Dña. Carmen Sotelo (Embajada de Francia) · Renta: 5.200 €/mes</span>
                            <span>Fianza IVIMA devuelta con acta de entrega de llaves conforme</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- ===================================================================== -->
        <!-- RIGHT COLUMN: 4 of 12 columns (~33.3%)                                -->
        <!-- ===================================================================== -->
        <div class="col-span-12 lg:col-span-4 space-y-6">

            <!-- 1. PROPIETARIO & MANDATO DE VENTA (TITULAR REAL KYC) -->
            <div class="bg-surface-container-lowest border border-[#E2E8F0] rounded shadow-[0_1px_3px_0_rgba(15,23,42,0.04)] overflow-hidden">
                <div class="px-4 py-3 border-b border-surface-container-high bg-surface flex items-center justify-between">
                    <span class="font-label-sm text-label-sm font-semibold text-secondary uppercase tracking-wider">Titular Real & Mandato</span>
                    <span class="px-2 py-0.5 bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] rounded text-[10px] font-bold">
                        KYC PBC Ley 10/2010 OK
                    </span>
                </div>
                <div class="p-4 space-y-3.5">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded bg-surface-container flex items-center justify-center font-headline-sm font-bold text-primary border border-outline-variant">
                            FG
                        </div>
                        <div>
                            <h3 class="font-headline-sm text-headline-sm font-bold text-on-surface leading-tight">
                                D. Fernando Gómez-Pardo
                            </h3>
                            <span class="font-body-sm text-body-sm text-secondary">Propietario Único (100% Pleno Dominio)</span>
                        </div>
                    </div>
                    <div class="bg-surface-container-low rounded p-2.5 space-y-1.5 font-body-sm text-body-sm">
                        <div class="flex justify-between">
                            <span class="text-secondary">DNI / NIF:</span>
                            <span class="font-catastro font-semibold text-on-surface">05***482K</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-secondary">Estado Civil:</span>
                            <span class="text-on-surface font-medium">Separación de Bienes</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-secondary">Régimen Exclusiva:</span>
                            <span class="text-on-surface font-medium">MLS Exclusiva ({{ $property->agency_fee_percentage ?? 3 }}% Honorarios)</span>
                        </div>
                    </div>
                    <!-- Quick Contacts -->
                    <div class="grid grid-cols-3 gap-2">
                        <button class="py-2 px-2 bg-surface-container-lowest border border-outline-variant rounded font-label-sm text-label-sm hover:bg-surface-container transition-colors flex flex-col items-center justify-center gap-1 text-on-surface shadow-sm">
                            <span class="material-symbols-outlined text-base text-secondary">call</span>
                            <span>Llamar</span>
                        </button>
                        <button class="py-2 px-2 bg-surface-container-lowest border border-outline-variant rounded font-label-sm text-label-sm hover:bg-surface-container transition-colors flex flex-col items-center justify-center gap-1 text-on-surface shadow-sm">
                            <span class="material-symbols-outlined text-base text-[#16A34A]">chat</span>
                            <span>WhatsApp</span>
                        </button>
                        <button class="py-2 px-2 bg-surface-container-lowest border border-outline-variant rounded font-label-sm text-label-sm hover:bg-surface-container transition-colors flex flex-col items-center justify-center gap-1 text-on-surface shadow-sm">
                            <span class="material-symbols-outlined text-base text-secondary">mail</span>
                            <span>Email</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- 2. AGENTE RESPONSABLE Y AGENDA VISITAS -->
            <div class="bg-surface-container-lowest border border-[#E2E8F0] rounded shadow-[0_1px_3px_0_rgba(15,23,42,0.04)] overflow-hidden">
                <div class="px-4 py-3 border-b border-surface-container-high bg-surface flex items-center justify-between">
                    <span class="font-label-sm text-label-sm font-semibold text-secondary uppercase tracking-wider">Agente Asignado</span>
                    <span class="font-label-sm text-label-sm text-secondary">Sede Madrid Centro</span>
                </div>
                <div class="p-4 space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center font-bold">
                            {{ substr($property->agent?->name ?? 'CM', 0, 2) }}
                        </div>
                        <div>
                            <h3 class="font-label-md text-label-md font-bold text-on-surface">{{ $property->agent?->name ?? 'Carlos Mendoza' }}</h3>
                            <span class="font-body-sm text-body-sm text-secondary">Colegiado COAPI #2841 Madrid</span>
                        </div>
                    </div>
                    <!-- Próximas Visitas Agendadas -->
                    <div class="border-t border-outline-variant/60 pt-3">
                        <span class="font-label-sm text-label-sm font-bold text-on-surface uppercase tracking-wide block mb-2">
                            Próximas Visitas Agendadas (2)
                        </span>
                        <div class="space-y-2">
                            <div class="p-2.5 bg-surface-container-low rounded border border-outline-variant/40 flex items-start justify-between font-body-sm text-body-sm">
                                <div>
                                    <span class="font-semibold text-on-surface block">Miércoles 13 Nov · 16:30h</span>
                                    <span class="text-secondary text-xs">Visita Segunda Vuelta (Familia Aranguren)</span>
                                </div>
                                <span class="px-2 py-0.5 bg-surface-container-highest text-secondary text-[10px] font-bold rounded">Confirmada</span>
                            </div>
                            <div class="p-2.5 bg-surface-container-low rounded border border-outline-variant/40 flex items-start justify-between font-body-sm text-body-sm">
                                <div>
                                    <span class="font-semibold text-on-surface block">Viernes 15 Nov · 11:00h</span>
                                    <span class="text-secondary text-xs">Peritaje Técnico de Tasación (TINSA)</span>
                                </div>
                                <span class="px-2 py-0.5 bg-surface-container-highest text-secondary text-[10px] font-bold rounded">Técnico</span>
                            </div>
                        </div>
                        <div class="mt-3 text-right">
                            <a href="{{ route('admin.visits') }}" class="text-xs text-primary font-semibold hover:underline inline-flex items-center gap-1">
                                <span>Ver Agenda Completa & Hoja de Visita</span>
                                <span class="material-symbols-outlined text-xs">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. CRUCE INTELIGENTE IA: COMPRADORES CUALIFICADOS -->
            <div class="bg-surface-container-lowest border border-[#E2E8F0] rounded shadow-[0_1px_3px_0_rgba(15,23,42,0.04)] overflow-hidden">
                <div class="px-4 py-3 border-b border-surface-container-high bg-surface flex items-center justify-between">
                    <div class="flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[#1D4ED8]" data-icon="bolt">bolt</span>
                        <span class="font-label-sm text-label-sm font-semibold text-primary uppercase tracking-wider">Cruce IA de Compradores</span>
                    </div>
                    <span class="px-2 py-0.5 bg-[#EFF6FF] text-[#1E40AF] border border-[#BFDBFE] rounded text-xs font-bold">
                        {{ $matchingDemands->count() }} Matches
                    </span>
                </div>
                <div class="p-4 space-y-3">
                    @forelse($matchingDemands as $index => $demand)
                        <div class="p-3 rounded border border-outline-variant/70 bg-surface space-y-1.5">
                            <div class="flex items-center justify-between">
                                <span class="font-label-md text-label-md font-bold text-on-surface">
                                    {{ $demand->contact?->full_name ?? 'Inversor VIP ' . ($index + 1) }}
                                </span>
                                <span class="px-2 py-0.5 rounded text-xs font-bold
                                    {{ $index === 0 ? 'bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0]' : 'bg-[#EFF6FF] text-[#1E40AF] border border-[#BFDBFE]' }}">
                                    {{ 96 - ($index * 4) }}% Match
                                </span>
                            </div>
                            <div class="font-body-sm text-body-sm text-secondary">
                                Presupuesto: <span class="font-semibold text-on-surface">{{ $demand->max_price ? number_format($demand->max_price / 1000000, 2) . 'M €' : 'Sin límite' }}</span> · Fondos Auditados
                            </div>
                            <div class="flex items-center justify-between text-xs pt-1">
                                <span class="text-[#D97706] font-semibold">
                                    {{ $index === 0 ? '● Arras en redacción' : '● Interés confirmado' }}
                                </span>
                                <a class="text-secondary hover:text-primary underline" href="{{ route('admin.matching') }}">
                                    Ver Cruce
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="p-3 rounded border border-outline-variant/70 bg-surface text-center text-secondary text-xs">
                            No hay demandas coincidentes registradas.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- 4. GESTIÓN DE LLAVES & SEGURIDAD -->
            <div class="bg-surface-container-lowest border border-[#E2E8F0] rounded shadow-[0_1px_3px_0_rgba(15,23,42,0.04)] overflow-hidden">
                <div class="px-4 py-3 border-b border-surface-container-high bg-surface flex items-center justify-between">
                    <span class="font-label-sm text-label-sm font-semibold text-secondary uppercase tracking-wider">Custodia de Llaves & Alarma</span>
                    <span class="material-symbols-outlined text-secondary text-sm">key</span>
                </div>
                <div class="p-4 space-y-2.5 font-body-sm text-body-sm">
                    <div class="flex justify-between items-center py-1 border-b border-surface-container-high">
                        <span class="text-secondary">Ubicación Copia A:</span>
                        <span class="font-bold text-on-surface">Caja Fuerte Sede #B-14</span>
                    </div>
                    <div class="flex justify-between items-center py-1 border-b border-surface-container-high">
                        <span class="text-secondary">Portería de la Finca:</span>
                        <span class="font-medium text-on-surface">Manuel (08:00 - 20:00h)</span>
                    </div>
                    <div class="flex justify-between items-center py-1">
                        <span class="text-secondary">Sistema de Alarma:</span>
                        <span class="font-medium text-emerald-700 flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                            Conectada Securitas Direct
                        </span>
                    </div>
                </div>
            </div>

            <!-- 5. DIFUSIÓN EN PORTALES & MARKETING MLS -->
            <div class="bg-surface-container-lowest border border-[#E2E8F0] rounded shadow-[0_1px_3px_0_rgba(15,23,42,0.04)] overflow-hidden">
                <div class="px-4 py-3 border-b border-surface-container-high bg-surface flex items-center justify-between">
                    <span class="font-label-sm text-label-sm font-semibold text-secondary uppercase tracking-wider">Difusión en Portales</span>
                    <span class="w-2 h-2 rounded-full bg-[#10B981]"></span>
                </div>
                <div class="p-4 space-y-3 font-body-sm text-body-sm">
                    <!-- Idealista -->
                    <div class="flex items-center justify-between p-2.5 bg-surface-container-low rounded border border-outline-variant/40">
                        <div class="flex items-center gap-2.5">
                            <div class="w-6 h-6 rounded bg-[#E4007C] text-white font-bold text-xs flex items-center justify-center">i</div>
                            <div>
                                <span class="font-semibold text-on-surface block">Idealista</span>
                                <span class="text-secondary text-xs">Publicado Premium</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="font-tabular-sm text-tabular-sm font-bold text-on-surface block">42 leads</span>
                            <span class="text-xs text-[#065F46] font-medium">3 visitas gen.</span>
                        </div>
                    </div>
                    <!-- Fotocasa -->
                    <div class="flex items-center justify-between p-2.5 bg-surface-container-low rounded border border-outline-variant/40">
                        <div class="flex items-center gap-2.5">
                            <div class="w-6 h-6 rounded bg-[#2D73FA] text-white font-bold text-xs flex items-center justify-center">f</div>
                            <div>
                                <span class="font-semibold text-on-surface block">Fotocasa</span>
                                <span class="text-secondary text-xs">Publicado Destacado</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="font-tabular-sm text-tabular-sm font-bold text-on-surface block">18 leads</span>
                            <span class="text-xs text-secondary">Activo</span>
                        </div>
                    </div>
                    <!-- Web Corporativa -->
                    <div class="flex items-center justify-between p-2.5 bg-surface-container-low rounded border border-outline-variant/40">
                        <div class="flex items-center gap-2.5">
                            <div class="w-6 h-6 rounded bg-primary text-white font-bold text-xs flex items-center justify-center">E</div>
                            <div>
                                <span class="font-semibold text-on-surface block">Web Corporativa</span>
                                <span class="text-secondary text-xs">Portada Exclusiva</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="font-tabular-sm text-tabular-sm font-bold text-on-surface block">115 visitas</span>
                            <span class="text-xs text-[#065F46] font-medium">360º Activo</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


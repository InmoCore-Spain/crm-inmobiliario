<div>
    <!-- BREADCRUMB & SELECTOR DE PROPIETARIO -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 py-3 border-b border-outline-variant mb-6">
        <nav aria-label="Breadcrumb" class="flex items-center space-x-2 text-secondary font-label-md text-label-md">
            <span class="text-secondary font-semibold">Propietarios & Captación</span>
            <span class="material-symbols-outlined text-sm">chevron_right</span>
            <span class="text-secondary">Propietarios VIP</span>
            <span class="material-symbols-outlined text-sm">chevron_right</span>
            <span class="text-on-surface font-bold">PROP-2026-0{{ $selectedOwner->id }}</span>
        </nav>

        <!-- Selector rápido de propietario activo -->
        <div class="flex items-center gap-2">
            <span class="text-label-sm font-label-sm text-secondary font-semibold">Cambiar Propietario:</span>
            <select wire:change="selectOwner($event.target.value)" class="py-1 px-3 bg-surface-container-lowest border border-outline-variant rounded font-label-md text-label-md text-primary focus:outline-none focus:border-primary shadow-2xs">
                @foreach($owners as $o)
                    <option value="{{ $o->id }}" {{ $selectedOwnerId == $o->id ? 'selected' : '' }}>
                        {{ $o->full_name }} ({{ $o->dni_nie_cif ?: 'NIF OK' }})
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

    <!-- OWNER HERO CARD -->
    <section class="bg-surface-container-lowest border border-outline-variant rounded-lg p-6 mb-8 shadow-sm">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <!-- Left: Profile and Identification -->
            <div class="flex items-start space-x-4">
                <!-- Monogram Badge -->
                <div class="w-16 h-16 rounded-lg bg-primary text-white flex items-center justify-center font-headline-md text-headline-md font-bold tracking-tight shadow-sm shrink-0">
                    {{ substr($selectedOwner->first_name, 0, 1) }}{{ substr($selectedOwner->last_name, 0, 1) }}
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <h1 class="font-headline-lg text-headline-lg font-bold text-on-surface">
                            {{ $selectedOwner->full_name }}
                        </h1>
                        <span class="font-label-sm text-label-sm text-secondary bg-surface-container px-2 py-0.5 rounded font-semibold">
                            Propietario / Vendedor Titular
                        </span>
                    </div>

                    <!-- Badges and Verification Indicators -->
                    <div class="flex flex-wrap items-center gap-2 my-2">
                        <span class="inline-flex items-center space-x-1 px-2.5 py-0.5 rounded text-label-sm font-label-sm font-semibold bg-surface-container-low text-on-surface border border-outline-variant">
                            <span class="material-symbols-outlined text-sm text-secondary">badge</span>
                            <span>NIF: {{ $selectedOwner->dni_nie_cif ?? '02891456-J' }} Verificado</span>
                        </span>
                        <span class="inline-flex items-center space-x-1 px-2.5 py-0.5 rounded text-label-sm font-label-sm font-bold bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0]">
                            <span class="material-symbols-outlined text-sm">verified</span>
                            <span>ENCARGO EN EXCLUSIVA VIGENTE</span>
                        </span>
                        <span class="inline-flex items-center space-x-1 px-2.5 py-0.5 rounded text-label-sm font-label-sm font-bold bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0]">
                            <span class="material-symbols-outlined text-sm">shield</span>
                            <span>KYC PBC Ley 10/2010: Válido</span>
                        </span>
                        <span class="inline-flex items-center space-x-1 px-2 py-0.5 rounded text-label-sm font-label-sm font-medium bg-surface-container-low text-secondary border border-outline-variant">
                            <span class="material-symbols-outlined text-sm text-secondary">draw</span>
                            <span>RGPD Firmado</span>
                        </span>
                    </div>

                    <!-- Asset Portfolio Summary -->
                    <p class="font-body-md text-body-md text-secondary mt-1">
                        <strong class="text-on-surface font-semibold">2 Inmuebles en Cartera</strong> (€2.34M valor total) · <span class="text-primary font-medium">1 en Venta Activa (Fase Arras)</span> / <span class="text-secondary">1 Arrendado</span>
                    </p>
                </div>
            </div>

            <!-- Right: Fast Actions -->
            <div class="flex flex-wrap items-center gap-2.5 self-start lg:self-center">
                <a class="flex items-center space-x-1.5 px-3 py-2 bg-[#ECFDF5] hover:bg-[#D1FAE5] text-[#065F46] border border-[#A7F3D0] rounded-lg font-label-md text-label-md font-semibold transition-colors" href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $selectedOwner->phone ?? '34600123456') }}" target="_blank">
                    <span class="material-symbols-outlined text-base">chat</span>
                    <span>WhatsApp Propietario</span>
                </a>
                <a class="flex items-center space-x-1.5 px-3 py-2 bg-surface-container-lowest hover:bg-surface-container-low text-on-surface border border-outline-variant rounded-lg font-label-md text-label-md font-semibold transition-colors shadow-sm" href="tel:{{ $selectedOwner->phone ?? '+34600123456' }}">
                    <span class="material-symbols-outlined text-base text-secondary">call</span>
                    <span>Llamar</span>
                </a>
                <button wire:click="sendReport" class="flex items-center space-x-1.5 px-3 py-2 bg-surface-container-lowest hover:bg-surface-container-low text-on-surface border border-outline-variant rounded-lg font-label-md text-label-md font-semibold transition-colors shadow-sm" type="button">
                    <span class="material-symbols-outlined text-base text-secondary">analytics</span>
                    <span>Enviar Informe Actividad</span>
                </button>
                <button wire:click="renewContract" class="flex items-center space-x-1.5 px-3.5 py-2 bg-primary hover:bg-neutral-800 text-on-primary rounded-lg font-label-md text-label-md font-semibold transition-colors shadow-sm" type="button">
                    <span class="material-symbols-outlined text-base">edit_document</span>
                    <span>Renovar / Modificar Encargo</span>
                </button>
            </div>
        </div>
    </section>

    <!-- WORKSPACE 2-COLUMN GRID (45% Left / 55% Right) -->
    <div class="grid grid-cols-12 gap-8">

        <!-- ========================================================================= -->
        <!-- LEFT COLUMN: 45% (Legal, Contract & Fiscal Dossier)                       -->
        <!-- ========================================================================= -->
        <div class="col-span-12 xl:col-span-5 space-y-6">

            <!-- CARD 1: Contrato de Encargo de Venta -->
            <article class="bg-surface-container-lowest border border-outline-variant rounded-lg overflow-hidden shadow-sm">
                <div class="border-t-2 border-primary px-5 py-4 border-b border-outline-variant flex items-center justify-between bg-surface">
                    <div class="flex items-center space-x-2">
                        <span class="material-symbols-outlined text-primary text-xl">contract</span>
                        <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface">Contrato de Encargo de Venta (Condiciones Comerciales)</h2>
                    </div>
                    <span class="font-label-sm text-label-sm px-2 py-0.5 rounded bg-surface-container text-primary font-semibold">Exclusiva Compartida</span>
                </div>

                <div class="p-5 space-y-4">
                    <div class="grid grid-cols-2 gap-4 pb-4 border-b border-outline-variant">
                        <div>
                            <span class="font-label-sm text-label-sm text-secondary uppercase block">Modalidad de Venta</span>
                            <span class="font-body-md text-body-md text-on-surface font-semibold block mt-0.5">Exclusiva Compartida (MLS Madrid)</span>
                        </div>
                        <div>
                            <span class="font-label-sm text-label-sm text-secondary uppercase block">Vigencia y Plazo</span>
                            <span class="font-body-md text-body-md text-on-surface font-semibold block mt-0.5">6 meses (Vence 1 Mar 2027)</span>
                            <span class="font-tabular-sm text-tabular-sm text-emerald-700 font-medium">120 días de vigencia restantes</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 pb-4 border-b border-outline-variant">
                        <div>
                            <span class="font-label-sm text-label-sm text-secondary uppercase block">Honorarios Pactados</span>
                            <span class="font-headline-sm text-headline-sm text-on-surface font-bold block mt-0.5">3.0% + IVA</span>
                            <span class="font-tabular-sm text-tabular-sm text-secondary">€43,500 + IVA sobre PVP €1,450,000</span>
                        </div>
                        <div>
                            <span class="font-label-sm text-label-sm text-secondary uppercase block">Custodia de Llaves</span>
                            <div class="flex items-center space-x-1.5 mt-0.5">
                                <span class="material-symbols-outlined text-emerald-600 text-lg">vpn_key</span>
                                <span class="font-body-md text-body-md text-on-surface font-semibold">SÍ (Llavero #14)</span>
                            </div>
                            <span class="font-body-sm text-body-sm text-secondary">Caja fuerte Sede Salamanca</span>
                        </div>
                    </div>

                    <div class="p-3 bg-surface-container-low rounded-lg border border-outline-variant space-y-1">
                        <div class="flex justify-between items-center">
                            <span class="font-body-sm text-body-sm text-secondary font-medium">Precio de Salida Autorizado:</span>
                            <span class="font-headline-sm text-headline-sm font-bold text-on-surface font-tabular-md">€1,450,000</span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <span class="font-body-sm text-body-sm text-secondary">Mínimo aceptable fijado por contrato:</span>
                            <span class="font-tabular-sm text-tabular-sm font-semibold text-secondary">€1,400,000</span>
                        </div>
                    </div>

                    <div class="pt-2">
                        <a href="{{ route('admin.properties') }}" class="flex items-center justify-center space-x-2 w-full py-2 px-3 bg-surface-container-low hover:bg-surface-container text-on-surface border border-outline-variant rounded-lg font-label-md text-label-md font-semibold transition-colors">
                            <span class="material-symbols-outlined text-base text-primary">description</span>
                            <span>Ver Documento Firmado Digitalmente (Encargo_Exclusiva_Firmado.pdf)</span>
                        </a>
                    </div>
                </div>
            </article>

            <!-- CARD 2: Cumplimiento Normativo y Titularidad (Ley 10/2010 PBC) -->
            <article class="bg-surface-container-lowest border border-outline-variant rounded-lg overflow-hidden shadow-sm">
                <div class="border-t-2 border-emerald-600 px-5 py-4 border-b border-outline-variant flex items-center justify-between bg-surface">
                    <div class="flex items-center space-x-2">
                        <span class="material-symbols-outlined text-emerald-700 text-xl">policy</span>
                        <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface">Cumplimiento Normativo y Titularidad (Ley 10/2010 PBC)</h2>
                    </div>
                    <span class="inline-flex items-center space-x-1 px-2 py-0.5 rounded text-label-sm font-label-sm font-bold bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0]">
                        <span class="material-symbols-outlined text-xs">verified_user</span>
                        <span>PBC OK</span>
                    </span>
                </div>

                <div class="p-5 space-y-4">
                    <!-- Título Adquisición -->
                    <div class="flex items-start space-x-3 pb-3 border-b border-outline-variant">
                        <span class="material-symbols-outlined text-secondary text-lg mt-0.5">history_edu</span>
                        <div>
                            <span class="font-label-sm text-label-sm text-secondary uppercase font-semibold block">Título de Adquisición</span>
                            <p class="font-body-md text-body-md text-on-surface mt-0.5">
                                Escritura de Herencia autorizada ante Notario de Madrid, protocolo 1.482. Inmueble libre de cargas litigiosas.
                            </p>
                        </div>
                    </div>

                    <!-- Titular Registral -->
                    <div class="flex items-start space-x-3 pb-3 border-b border-outline-variant">
                        <span class="material-symbols-outlined text-secondary text-lg mt-0.5">domain_verification</span>
                        <div>
                            <span class="font-label-sm text-label-sm text-secondary uppercase font-semibold block">Titular Registral & Nota Simple</span>
                            <p class="font-body-md text-body-md text-on-surface mt-0.5">
                                <strong class="font-semibold">100% pleno dominio</strong> acreditado con Nota Simple del Registro de la Propiedad nº 4 de Madrid emitida con vigencia registral.
                            </p>
                        </div>
                    </div>

                    <!-- PBC Flags -->
                    <div class="bg-surface-container-low p-3 rounded-lg border border-outline-variant space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="font-label-sm text-label-sm text-secondary font-semibold">Prevención Blanqueo de Capitales (PBC)</span>
                            <span class="font-tabular-sm text-tabular-sm text-emerald-700 font-bold">Riesgo Bajo / PEP Limpio</span>
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface">
                            Identificación formal validada, declaración jurada de titular real firmada y origen patrimonial acreditado vía sucesión legítima.
                        </p>
                    </div>

                    <!-- RGPD Status -->
                    <div class="flex items-center justify-between text-body-sm font-body-sm pt-1">
                        <span class="text-secondary">Consentimiento RGPD Venta Multicanal:</span>
                        <span class="font-semibold text-emerald-700 flex items-center space-x-1">
                            <span class="material-symbols-outlined text-sm">check_circle</span>
                            <span>Autorizado en portales & MLS</span>
                        </span>
                    </div>
                </div>
            </article>

            <!-- CARD 3: Estimación Fiscal Preliminar para el Vendedor -->
            <article class="bg-surface-container-lowest border border-outline-variant rounded-lg overflow-hidden shadow-sm">
                <div class="border-t-2 border-secondary px-5 py-4 border-b border-outline-variant flex items-center justify-between bg-surface">
                    <div class="flex items-center space-x-2">
                        <span class="material-symbols-outlined text-secondary text-xl">calculate</span>
                        <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface">Estimación Fiscal Preliminar para el Vendedor (Orientativa)</h2>
                    </div>
                    <span class="font-label-sm text-label-sm text-secondary bg-surface-container px-2 py-0.5 rounded font-semibold">No Vinculante</span>
                </div>

                <div class="p-5 space-y-4">
                    <!-- Plusvalía Municipal -->
                    <div class="p-3.5 bg-surface-container-low rounded-lg border border-outline-variant">
                        <div class="flex justify-between items-start mb-1">
                            <div>
                                <h4 class="font-headline-sm text-headline-sm font-semibold text-on-surface">Plusvalía Municipal (IIVTNU)</h4>
                                <span class="font-body-sm text-body-sm text-secondary">Ayuntamiento de Madrid · Período de tenencia de 12 años</span>
                            </div>
                            <span class="font-tabular-md text-tabular-md font-bold text-on-surface">~ €8,400</span>
                        </div>
                        <p class="font-body-sm text-body-sm text-secondary mt-2">
                            Estimación calculada por el método objetivo sobre el valor catastral del suelo. Se contrastará con la fórmula real en notaría.
                        </p>
                    </div>

                    <!-- Ganancia Patrimonial IRPF -->
                    <div class="p-3.5 bg-surface-container-low rounded-lg border border-outline-variant">
                        <div class="flex justify-between items-start mb-1">
                            <div>
                                <h4 class="font-headline-sm text-headline-sm font-semibold text-on-surface">Ganancia Patrimonial IRPF</h4>
                                <span class="font-body-sm text-body-sm text-secondary">Transmisión estimada: €1,420,000</span>
                            </div>
                            <span class="font-tabular-md text-tabular-md font-bold text-on-surface">Tramos Ahorro 19%-28%</span>
                        </div>
                        <div class="space-y-1 mt-2 text-body-sm font-body-sm">
                            <div class="flex justify-between text-secondary">
                                <span>Valor de Adquisición Declarado en Herencia:</span>
                                <span class="font-tabular-sm text-tabular-sm text-on-surface font-semibold">€850,000</span>
                            </div>
                            <div class="flex justify-between text-secondary">
                                <span>Base Imponible Estimada de Ganancia:</span>
                                <span class="font-tabular-sm text-tabular-sm text-on-surface font-semibold">€570,000 (previa deducción gastos)</span>
                            </div>
                        </div>
                    </div>

                    <p class="font-body-sm text-body-sm text-secondary italic">
                        * Nota de asesoría: Los honorarios profesionales de la agencia y los tributos satisfechos son deducibles fiscalmente de la base imponible del transmitente.
                    </p>
                </div>
            </article>

        </div>

        <!-- ========================================================================= -->
        <!-- RIGHT COLUMN: 55% (Properties, Pipeline, Visits & Reports)                -->
        <!-- ========================================================================= -->
        <div class="col-span-12 xl:col-span-7 space-y-6">

            <!-- CARD 1: Inmuebles en Propiedad en la Agencia (2 Activos) -->
            <article class="bg-surface-container-lowest border border-outline-variant rounded-lg overflow-hidden shadow-sm">
                <div class="border-t-2 border-primary px-5 py-4 border-b border-outline-variant flex items-center justify-between bg-surface">
                    <div class="flex items-center space-x-2">
                        <span class="material-symbols-outlined text-primary text-xl">apartment</span>
                        <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface">Inmuebles en Propiedad en la Agencia (2 Activos)</h2>
                    </div>
                    <span class="font-label-sm text-label-sm font-semibold text-secondary">Gestión Activa COAPI</span>
                </div>

                <div class="p-5 space-y-5">
                    <!-- Inmueble 1: Ático Dúplex en Almagro (En Venta - Fase Arras) -->
                    <div class="border border-outline-variant rounded-lg p-4 bg-surface-container-low hover:border-primary transition-colors">
                        <div class="flex flex-col sm:flex-row justify-between sm:items-start gap-2 mb-3">
                            <div>
                                <div class="flex items-center space-x-2">
                                    <h3 class="font-headline-md text-headline-md font-bold text-on-surface">Ático Dúplex en Almagro, Chamberí</h3>
                                    <span class="font-label-sm text-label-sm bg-surface-container px-2 py-0.5 rounded text-secondary font-mono font-semibold">REF-ALM-204</span>
                                </div>
                                <p class="font-body-sm text-body-sm text-secondary mt-0.5">Calle de Zurbano 64, Planta 7ª · 28010 Madrid</p>
                            </div>
                            <div class="text-right">
                                <span class="font-headline-md text-headline-md font-bold text-on-surface font-tabular-md">€1,450,000</span>
                                <span class="font-body-sm text-body-sm text-secondary block font-tabular-sm">€7,837 / m²</span>
                            </div>
                        </div>

                        <!-- Property Features + Energy Label -->
                        <div class="flex flex-wrap items-center gap-3 py-2 border-y border-outline-variant text-body-sm font-body-sm text-secondary">
                            <span class="flex items-center space-x-1">
                                <span class="material-symbols-outlined text-base">square_foot</span>
                                <strong class="text-on-surface font-semibold">185 m²</strong> constr.
                            </span>
                            <span>•</span>
                            <span class="flex items-center space-x-1">
                                <span class="material-symbols-outlined text-base">bed</span>
                                <strong class="text-on-surface font-semibold">3</strong> hab.
                            </span>
                            <span>•</span>
                            <span class="flex items-center space-x-1">
                                <span class="material-symbols-outlined text-base">balcony</span>
                                <strong class="text-on-surface font-semibold">Terraza 35 m²</strong>
                            </span>
                            <span>•</span>
                            <!-- Energy Certificate Badge -->
                            <div class="flex items-center space-x-1">
                                <span class="font-label-sm text-label-sm text-secondary font-semibold">CEE:</span>
                                <span class="px-1.5 py-0.5 rounded bg-emerald-700 text-white font-label-sm text-xs font-bold leading-none">B</span>
                                <span class="font-tabular-sm text-tabular-sm text-secondary">42 kWh/m²a</span>
                            </div>
                        </div>

                        <!-- Status Pipeline Alert -->
                        <div class="mt-3 bg-[#FEF3C7] border border-[#FDE68A] text-[#92400E] p-2.5 rounded flex items-start space-x-2">
                            <span class="material-symbols-outlined text-lg shrink-0 mt-0.5">handshake</span>
                            <div class="text-body-sm font-body-sm">
                                <strong class="font-semibold block">Oferta formal de €1,420,000 Aceptada</strong>
                                <span>Arras CC 1454 en redacción por la asesoría jurídica. Firma prevista en 72 horas.</span>
                            </div>
                        </div>

                        <!-- Metrics & Dossier CTA -->
                        <div class="mt-3 flex items-center justify-between pt-1">
                            <div class="flex items-center space-x-4 text-secondary font-tabular-sm text-tabular-sm">
                                <span class="flex items-center space-x-1">
                                    <span class="material-symbols-outlined text-base">visibility</span>
                                    <strong>8 visitas</strong> realizadas
                                </span>
                                <span class="flex items-center space-x-1">
                                    <span class="material-symbols-outlined text-base">interests</span>
                                    <strong>42 interesados</strong> en portales
                                </span>
                            </div>
                            <a href="{{ route('admin.properties.show', 1) }}" class="px-3 py-1.5 bg-surface-container-lowest hover:bg-surface-container border border-outline-variant rounded font-label-md text-label-md text-on-surface font-semibold transition-colors shadow-2xs">
                                Ver Expediente del Inmueble
                            </a>
                        </div>
                    </div>

                    <!-- Inmueble 2: Piso en Recoletos (Alquiler Histórico) -->
                    <div class="border border-outline-variant rounded-lg p-4 bg-surface-container-low hover:border-primary transition-colors">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <div class="flex items-center space-x-2">
                                    <h3 class="font-headline-sm text-headline-sm font-bold text-on-surface">Piso Señorial en Recoletos</h3>
                                    <span class="font-label-sm text-label-sm bg-surface-container px-2 py-0.5 rounded text-secondary font-mono font-semibold">REF-REC-042</span>
                                </div>
                                <p class="font-body-sm text-body-sm text-secondary mt-0.5">Calle de Serrano 28, Planta 3ª · 28001 Madrid</p>
                            </div>
                            <div class="text-right">
                                <span class="font-headline-sm text-headline-sm font-bold text-on-surface font-tabular-md">€4,200 / mes</span>
                                <span class="inline-block mt-0.5 px-2 py-0.5 rounded text-label-sm font-label-sm font-bold bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0]">
                                    Alquilado en Vigor
                                </span>
                            </div>
                        </div>
                        <p class="font-body-sm text-body-sm text-secondary mt-2">
                            Contrato de arrendamiento LAU en vigor (vto. Octubre 2028). Gestión integral de cobro y administración de rentas bajo custodia COAPI.
                        </p>
                    </div>
                </div>
            </article>

            <!-- CARD 2: Historial de Visitas y Feedback de Compradores -->
            <article class="bg-surface-container-lowest border border-outline-variant rounded-lg overflow-hidden shadow-sm">
                <div class="border-t-2 border-primary px-5 py-4 border-b border-outline-variant flex items-center justify-between bg-surface">
                    <div class="flex items-center space-x-2">
                        <span class="material-symbols-outlined text-primary text-xl">assignment_ind</span>
                        <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface">Historial de Visitas y Feedback de Compradores</h2>
                    </div>
                    <span class="font-tabular-sm text-tabular-sm text-secondary font-semibold">Total: 8 visitas registradas</span>
                </div>

                <div class="p-5">
                    <div class="relative border-l-2 border-outline-variant ml-3 space-y-5">
                        <!-- Visita 8 (Oferta Aceptada) -->
                        <div class="relative pl-6">
                            <span class="absolute -left-[9px] top-1 w-4 h-4 rounded-full bg-emerald-600 border-2 border-surface-container-lowest"></span>
                            <div class="flex justify-between items-baseline">
                                <span class="font-label-md text-label-md font-bold text-on-surface">Visita 8 · 29 Octubre 2026</span>
                                <span class="font-tabular-sm text-tabular-sm text-emerald-800 font-bold bg-[#ECFDF5] px-2 py-0.5 rounded border border-[#A7F3D0]">Oferta Aceptada</span>
                            </div>
                            <p class="font-body-sm text-body-sm text-secondary mt-0.5">
                                <strong class="text-on-surface font-semibold">D. Miguel Herranz</strong> (acompañado por arquitecto técnico)
                            </p>
                            <div class="mt-1.5 p-2.5 bg-surface-container-low rounded border border-outline-variant font-body-sm text-body-sm text-on-surface">
                                "Excelente valoración técnica de las vigas y luminosidad en la planta superior. Presenta oferta en firme de €1,420,000 aceptada por D. Fernando."
                            </div>
                        </div>

                        <!-- Visita 7 -->
                        <div class="relative pl-6">
                            <span class="absolute -left-[9px] top-1 w-4 h-4 rounded-full bg-secondary border-2 border-surface-container-lowest"></span>
                            <div class="flex justify-between items-baseline">
                                <span class="font-label-md text-label-md font-bold text-on-surface">Visita 7 · 28 Octubre 2026</span>
                                <span class="font-tabular-sm text-tabular-sm text-secondary font-medium">Búsqueda otra zona</span>
                            </div>
                            <p class="font-body-sm text-body-sm text-secondary mt-0.5">
                                <strong class="text-on-surface font-semibold">Dña. Carmen Serrano</strong>
                            </p>
                            <div class="mt-1.5 p-2.5 bg-surface-container-low rounded border border-outline-variant font-body-sm text-body-sm text-on-surface">
                                "Le gustó notablemente el ático y las calidades del edificio, pero su preferencia prioritaria de compra se centra en la zona de El Viso."
                            </div>
                        </div>

                        <!-- Visita 6 -->
                        <div class="relative pl-6">
                            <span class="absolute -left-[9px] top-1 w-4 h-4 rounded-full bg-secondary border-2 border-surface-container-lowest"></span>
                            <div class="flex justify-between items-baseline">
                                <span class="font-label-md text-label-md font-bold text-on-surface">Visita 6 · 24 Octubre 2026</span>
                                <span class="font-tabular-sm text-tabular-sm text-secondary font-medium">Presupuesto no coincidente</span>
                            </div>
                            <p class="font-body-sm text-body-sm text-secondary mt-0.5">
                                <strong class="text-on-surface font-semibold">Familia Martínez</strong>
                            </p>
                            <div class="mt-1.5 p-2.5 bg-surface-container-low rounded border border-outline-variant font-body-sm text-body-sm text-on-surface">
                                "Interés elevado en la terraza de 35 m², pero presupuesto insuficiente (€1.30M máximo disponible con hipoteca preconcedida)."
                            </div>
                        </div>
                    </div>
                </div>
            </article>

            <!-- CARD 3: Informes Periódicos de Actividad Enviados al Propietario -->
            <article class="bg-surface-container-lowest border border-outline-variant rounded-lg overflow-hidden shadow-sm">
                <div class="border-t-2 border-primary px-5 py-4 border-b border-outline-variant flex items-center justify-between bg-surface">
                    <div class="flex items-center space-x-2">
                        <span class="material-symbols-outlined text-primary text-xl">send</span>
                        <h2 class="font-headline-sm text-headline-sm font-bold text-on-surface">Informes Periódicos de Actividad Enviados al Propietario</h2>
                    </div>
                    <span class="font-label-sm text-label-sm text-emerald-700 font-semibold">Transparencia Total</span>
                </div>

                <div class="p-5 space-y-4">
                    <!-- Latest Report Item -->
                    <div class="p-3.5 bg-surface-container-low rounded-lg border border-outline-variant flex items-start justify-between">
                        <div class="flex items-start space-x-3">
                            <span class="material-symbols-outlined text-primary text-xl mt-0.5">mark_email_read</span>
                            <div>
                                <h4 class="font-headline-sm text-headline-sm font-semibold text-on-surface">Informe Quincenal Octubre 2026</h4>
                                <p class="font-body-sm text-body-sm text-secondary mt-0.5">
                                    Enviado por WhatsApp y email el 25/10/2026 · <strong class="text-emerald-700 font-semibold">Abierto y leído por el propietario</strong>
                                </p>
                                <span class="font-tabular-sm text-tabular-sm text-secondary block mt-1">Métricas incluidas: 42 contactos web · 3 ofertas filtradas · Comparativa de mercado Almagro</span>
                            </div>
                        </div>
                        <button wire:click="sendReport" class="text-secondary hover:text-on-surface p-1" title="Descargar copia del informe">
                            <span class="material-symbols-outlined text-lg">download</span>
                        </button>
                    </div>

                    <!-- Next Scheduled Report -->
                    <div class="p-3.5 bg-surface-container-low rounded-lg border border-outline-variant flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <span class="material-symbols-outlined text-secondary text-xl">event</span>
                            <div>
                                <h4 class="font-body-md text-body-md font-semibold text-on-surface">Próximo Informe de Seguimiento Programado</h4>
                                <p class="font-body-sm text-body-sm text-secondary">
                                    Fecha estimada: <strong class="text-on-surface font-semibold">5 Noviembre 2026</strong> (Convocatoria de firma en Notaría y cierre de Arras)
                                </p>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 rounded text-label-sm font-label-sm font-bold bg-surface-container text-secondary">Programado</span>
                    </div>

                    <!-- Action Button -->
                    <div class="pt-2 flex justify-end">
                        <button wire:click="sendReport" class="flex items-center space-x-2 px-4 py-2 bg-primary hover:bg-neutral-800 text-on-primary rounded-lg font-label-md text-label-md font-semibold transition-colors shadow-sm" type="button">
                            <span class="material-symbols-outlined text-base">post_add</span>
                            <span>Generar Nuevo Informe de Actividad</span>
                        </button>
                    </div>
                </div>
            </article>

        </div>
    </div>
</div>


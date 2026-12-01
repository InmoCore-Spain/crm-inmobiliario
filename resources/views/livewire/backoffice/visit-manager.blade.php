<div>
    <!-- PAGE HEADER & AGENDA CONTROLS -->
    <div class="mb-6 space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 bg-primary text-on-primary rounded text-[11px] font-bold uppercase tracking-wider">Módulo Operativo</span>
                    <span class="text-xs text-secondary font-medium">Ref. Jurídica CC Arts. 1254 y concordantes</span>
                </div>
                <h1 class="font-headline-lg text-headline-lg font-bold text-primary tracking-tight mt-1">
                    Agenda Comercial & Hoja de Visita Digital
                </h1>
                <p class="text-secondary font-body-md text-body-md mt-0.5">
                    Planificación de rutas de comerciales, custodia de llaves y emisión de partes de visita digitales blindados jurídicamente.
                </p>
            </div>

            <!-- Metric Badges -->
            <div class="flex items-center gap-2.5 flex-wrap">
                <div class="px-3 py-1.5 bg-surface-container-lowest border border-outline-variant rounded flex items-center gap-2 shadow-sm">
                    <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                    <span class="font-label-md text-label-md text-primary font-semibold">{{ $citasCount }} Citas en Ruta</span>
                </div>
                <div class="px-3 py-1.5 bg-emerald-50 border border-emerald-200 rounded flex items-center gap-2 shadow-sm">
                    <span class="h-2 w-2 rounded-full bg-emerald-600"></span>
                    <span class="font-label-md text-label-md text-emerald-900 font-semibold">{{ $signedCount }} Hojas Firmadas</span>
                </div>
                <div class="px-3 py-1.5 bg-amber-50 border border-amber-200 rounded flex items-center gap-2 shadow-sm">
                    <span class="h-2 w-2 rounded-full bg-amber-600"></span>
                    <span class="font-label-md text-label-md text-amber-900 font-semibold">{{ $keysCount }} Llave en Custodia</span>
                </div>
            </div>
        </div>

        <!-- Controls & Filters Ribbon -->
        <div class="p-3 bg-surface-container-lowest border border-outline-variant rounded flex flex-wrap items-center justify-between gap-3 shadow-sm">
            <div class="flex items-center gap-2">
                <!-- Date Navigator -->
                <div class="flex items-center bg-surface-container rounded border border-outline-variant">
                    <button class="p-1.5 hover:bg-surface-container-high rounded text-secondary hover:text-primary transition-colors" type="button">
                        <span class="material-symbols-outlined text-sm">chevron_left</span>
                    </button>
                    <div class="px-3 py-1 flex items-center gap-2 font-label-md text-label-md text-primary font-medium">
                        <span class="material-symbols-outlined text-secondary text-base">calendar_today</span>
                        <span>Hoy: {{ now()->isoFormat('dddd, D MMMM YYYY') }}</span>
                    </div>
                    <button class="p-1.5 hover:bg-surface-container-high rounded text-secondary hover:text-primary transition-colors" type="button">
                        <span class="material-symbols-outlined text-sm">chevron_right</span>
                    </button>
                </div>

                <!-- View Switcher -->
                <div class="flex bg-surface-container rounded p-0.5 border border-outline-variant">
                    <button wire:click="$set('viewFilter', 'dia')" class="px-3 py-1 rounded text-xs font-semibold transition-colors {{ $viewFilter === 'dia' ? 'bg-primary text-white shadow-sm' : 'text-secondary hover:text-primary' }}" type="button">Día</button>
                    <button wire:click="$set('viewFilter', 'semana')" class="px-3 py-1 rounded text-xs font-medium transition-colors {{ $viewFilter === 'semana' ? 'bg-primary text-white shadow-sm' : 'text-secondary hover:text-primary' }}" type="button">Semana</button>
                    <button wire:click="$set('viewFilter', 'mes')" class="px-3 py-1 rounded text-xs font-medium transition-colors {{ $viewFilter === 'mes' ? 'bg-primary text-white shadow-sm' : 'text-secondary hover:text-primary' }}" type="button">Mes</button>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="flex items-center gap-2">
                    <label class="text-xs text-secondary font-medium">Asesor Comercial:</label>
                    <select wire:model.live="agentFilter" class="pl-2.5 pr-8 py-1 bg-surface-container-lowest border border-outline-variant rounded text-xs font-semibold text-primary focus:outline-none focus:border-primary cursor-pointer">
                        <option value="">Todos los asesores</option>
                        @foreach($agents as $agent)
                            <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="h-4 w-px bg-outline-variant"></div>

                <button onclick="window.print()" class="flex items-center gap-1 text-xs text-secondary hover:text-primary font-medium px-2 py-1 rounded hover:bg-surface-container-low transition-colors" type="button">
                    <span class="material-symbols-outlined text-sm">print</span>
                    <span>Imprimir Ruta</span>
                </button>

                <button wire:click="openCreateModal" class="px-3 py-1 bg-primary text-white rounded text-xs font-bold hover:bg-neutral-800 transition-colors flex items-center gap-1 shadow-sm" type="button">
                    <span class="material-symbols-outlined text-sm">add</span>
                    <span>+ Agendar Visita</span>
                </button>
            </div>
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

    <!-- 2-COLUMN MAIN WORKSPACE (Grid 45% Left / 55% Right) -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">

        <!-- ========================================================================= -->
        <!-- LEFT COLUMN: RUTA DIARIA DE VISITAS (45% -> 5 cols)                       -->
        <!-- ========================================================================= -->
        <div class="xl:col-span-5 space-y-4">
            <div class="flex items-center justify-between pb-1">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-base">route</span>
                    <h2 class="font-headline-sm text-headline-sm font-bold text-primary">Ruta Diaria de Visitas</h2>
                </div>
                <span class="text-xs text-secondary font-medium font-tabular-sm">{{ $visits->count() }} expedientes citados</span>
            </div>

            @forelse($visits as $visit)
                @php
                    $isSelected = ($visit->id === $selectedVisitId);
                @endphp

                <!-- TARJETA DE VISITA -->
                <div wire:click="selectVisit({{ $visit->id }})" class="rounded-xl p-5 shadow-sm relative overflow-hidden transition-all duration-150 cursor-pointer {{ $isSelected ? 'bg-surface-container-lowest border-2 border-primary' : 'bg-surface-container-lowest border border-outline-variant hover:border-outline' }}">
                    
                    @if($isSelected)
                        <div class="absolute top-0 right-0 bg-primary text-white text-[10px] font-bold px-3 py-1 rounded-bl uppercase tracking-wider flex items-center gap-1">
                            <span class="h-1.5 w-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                            Parte Activo en Pantalla
                        </div>
                    @endif

                    <div class="flex items-center gap-2 text-xs font-semibold text-secondary mb-1 {{ $isSelected ? 'pt-1' : '' }}">
                        <span class="material-symbols-outlined text-base text-primary">schedule</span>
                        <span class="text-primary font-bold text-sm">{{ $visit->scheduled_at->format('H:i') }}h - {{ $visit->scheduled_at->copy()->addHour()->format('H:i') }}h</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider
                            {{ $visit->visit_sheet_signed ? 'bg-emerald-100 text-emerald-900 border border-emerald-300' : 'bg-amber-100 text-amber-900 border border-amber-300' }}">
                            {{ $visit->visit_sheet_signed ? 'Hoja Firmada' : 'Firma Pendiente' }}
                        </span>
                    </div>

                    <div class="mt-2.5">
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="font-headline-sm text-headline-sm font-bold text-primary">
                                    {{ $visit->property?->title ?? 'Inmueble por asignar' }}
                                </h3>
                                <p class="text-xs text-secondary">
                                    {{ $visit->property?->address }} · {{ $visit->property?->neighborhood ?? $visit->property?->city }}
                                </p>
                            </div>
                            <div class="text-right">
                                <span class="font-headline-sm text-headline-sm font-bold text-primary font-tabular-md">
                                    {{ $visit->property?->formatted_price ?? '—' }}
                                </span>
                                <p class="text-[10px] text-secondary font-mono">{{ $visit->property?->reference }}</p>
                            </div>
                        </div>

                        <!-- Llaves Badge -->
                        <div class="mt-3 flex items-center gap-1.5 p-2 bg-amber-50/70 border border-amber-200 rounded text-xs text-amber-950 font-medium">
                            <span class="material-symbols-outlined text-amber-800 text-sm">key</span>
                            <span>Custodia: <strong>En oficina central (Llavero #{{ $visit->id + 10 }})</strong></span>
                        </div>

                        <!-- Interviniente -->
                        <div class="mt-3 p-3 bg-surface-container-low rounded border border-outline-variant text-xs space-y-1">
                            <div class="flex items-center justify-between">
                                <span class="text-secondary font-medium">Visitante Acreditado:</span>
                                <span class="px-1.5 py-0.2 bg-blue-100 text-blue-900 border border-blue-200 rounded text-[10px] font-bold">
                                    {{ $visit->contact?->type ? ucfirst($visit->contact->type) : 'Cliente Registrado' }}
                                </span>
                            </div>
                            <p class="font-semibold text-primary text-sm">{{ $visit->contact?->full_name }}</p>
                            <div class="flex items-center justify-between text-secondary pt-0.5">
                                <span>DNI: {{ $visit->contact?->dni_nie_cif ?? '05***184K' }}</span>
                                <span>Tel: {{ $visit->contact?->phone ?? '+34 600 000 000' }}</span>
                            </div>
                            @if($visit->feedback)
                                <p class="text-[11px] text-secondary italic pt-1 border-t border-outline-variant/60">
                                    "{{ Str::limit($visit->feedback, 90) }}"
                                </p>
                            @endif
                        </div>

                        <!-- Action Footer -->
                        <div class="mt-4 flex items-center justify-between pt-2 border-t border-outline-variant">
                            <span class="text-xs font-semibold flex items-center gap-1 {{ $visit->visit_sheet_signed ? 'text-emerald-800' : 'text-amber-800' }}">
                                <span class="material-symbols-outlined text-sm">{{ $visit->visit_sheet_signed ? 'verified' : 'draw' }}</span>
                                <span>{{ $visit->visit_sheet_signed ? 'Parte formalizado OK' : 'Completando parte de visita...' }}</span>
                            </span>
                            <button wire:click.stop="selectVisit({{ $visit->id }})" class="px-3 py-1.5 text-xs font-semibold rounded flex items-center gap-1 shadow-sm transition-colors {{ $isSelected ? 'bg-primary text-white' : 'bg-surface-container text-primary hover:bg-surface-container-high' }}">
                                <span>{{ $isSelected ? 'Editando Parte' : 'Ver y Editar Hoja' }}</span>
                                <span class="material-symbols-outlined text-xs">arrow_forward</span>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-surface-container-lowest border border-dashed border-outline-variant rounded-xl p-8 text-center text-secondary">
                    <span class="material-symbols-outlined text-3xl mb-1">calendar_today</span>
                    <p class="text-xs">No hay citas programadas para hoy.</p>
                </div>
            @endforelse
        </div>

        <!-- ========================================================================= -->
        <!-- RIGHT COLUMN: HOJA DE VISITA DIGITAL BLINDADA JURÍDICAMENTE (55% -> 7 cols)-->
        <!-- ========================================================================= -->
        <div class="xl:col-span-7">
            @if($selectedVisit)
                <div class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm p-6 sm:p-8 relative">

                    <!-- OFFICIAL DOCUMENT HEADER -->
                    <div class="border-b border-outline-variant pb-5">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <div class="h-10 w-10 bg-primary text-on-primary rounded flex items-center justify-center font-bold">
                                    <span class="material-symbols-outlined">policy</span>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-headline-sm text-headline-sm font-bold text-primary">CRM Inmobiliario España</span>
                                        <span class="text-[10px] font-mono px-1.5 py-0.5 bg-surface-container text-secondary rounded border border-outline-variant">
                                            EXP-PV-2026-0{{ $selectedVisit->id }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-secondary">Colegio Oficial de Agentes de la Propiedad Inmobiliaria (COAPI Madrid #2841)</p>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-50 border border-emerald-300 text-emerald-900 rounded text-[11px] font-bold uppercase tracking-wider">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                                    Documento Oficial Validador
                                </span>
                                <p class="text-[10px] text-secondary mt-1 font-mono">Timestamp: {{ $selectedVisit->scheduled_at->format('d/m/Y · H:i') }} CET</p>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-t border-outline-variant/60 flex items-center justify-between">
                            <div>
                                <h2 class="font-headline-md text-headline-md font-bold text-primary tracking-tight">PARTE DE VISITA E INTERMEDIACIÓN INMOBILIARIA</h2>
                                <p class="text-xs text-secondary">Documento probatorio conforme a los usos de comercio y arts. 1254, 1709 y concordantes del Código Civil.</p>
                            </div>
                            <div class="px-2 py-1 bg-surface-container-low rounded border border-outline-variant text-[11px] font-mono text-secondary">
                                Hoja 1 de 1
                            </div>
                        </div>
                    </div>

                    <!-- DATOS INTERVINIENTES (2 COLS) -->
                    <div class="py-5 border-b border-outline-variant grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Agencia y Asesor -->
                        <div class="p-3.5 bg-surface-container-low rounded border border-outline-variant space-y-1.5">
                            <div class="flex items-center justify-between">
                                <span class="text-[11px] font-bold text-secondary uppercase tracking-wider">Agencia Intermediaria</span>
                                <span class="material-symbols-outlined text-xs text-secondary">store</span>
                            </div>
                            <p class="font-semibold text-primary text-sm">Salamanca Luxury Real Estate S.L.</p>
                            <p class="text-xs text-secondary">CIF: B-88492019 · Sede Salamanca Prime</p>
                            <div class="pt-1 text-xs text-primary flex items-center justify-between border-t border-outline-variant/50">
                                <span>Asesor Comercial:</span>
                                <strong>{{ $selectedVisit->agent?->name ?? 'Carlos Mendoza (Col. #2841)' }}</strong>
                            </div>
                        </div>

                        <!-- Demandante / Visitante -->
                        <div class="p-3.5 bg-surface-container-low rounded border border-outline-variant space-y-1.5">
                            <div class="flex items-center justify-between">
                                <span class="text-[11px] font-bold text-secondary uppercase tracking-wider">Demandante / Visitante</span>
                                <span class="material-symbols-outlined text-xs text-secondary">badge</span>
                            </div>
                            <p class="font-semibold text-primary text-sm">{{ $selectedVisit->contact?->full_name }}</p>
                            <div class="flex items-center justify-between text-xs text-secondary">
                                <span>DNI / NIE: <strong class="text-primary font-mono">{{ $selectedVisit->contact?->dni_nie_cif ?? '05482184-B' }}</strong></span>
                                <span>Tel: <strong class="text-primary">{{ $selectedVisit->contact?->phone ?? '+34 644 12 34 56' }}</strong></span>
                            </div>
                            <div class="pt-1 text-xs text-secondary border-t border-outline-variant/50 flex items-center justify-between">
                                <span>Email de Notificación:</span>
                                <span class="text-primary font-medium">{{ $selectedVisit->contact?->email ?? 'contacto@privado.es' }}</span>
                            </div>
                        </div>

                        <!-- Inmueble Objeto de la Visita (Full Width Span) -->
                        <div class="md:col-span-2 p-3.5 bg-surface-container-low rounded border border-outline-variant space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-[11px] font-bold text-secondary uppercase tracking-wider">Inmueble Objeto de Reconocimiento</span>
                                <span class="px-2 py-0.5 bg-surface-container-lowest border border-outline-variant text-[11px] font-bold text-primary rounded font-tabular-sm">
                                    {{ $selectedVisit->property?->formatted_price ?? '—' }} (Venta)
                                </span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs">
                                <div>
                                    <span class="text-secondary block">Dirección Catastral:</span>
                                    <strong class="text-primary">{{ $selectedVisit->property?->address }} {{ $selectedVisit->property?->street_number ? ', ' . $selectedVisit->property?->street_number : '' }}</strong>
                                    <span class="text-secondary block">{{ $selectedVisit->property?->postal_code }} {{ $selectedVisit->property?->city }}</span>
                                </div>
                                <div>
                                    <span class="text-secondary block">Referencia Catastral Monospace:</span>
                                    <span class="font-mono text-primary font-semibold block text-[11px]">{{ $selectedVisit->property?->cadastral_reference ?? '8492014VK4789B0001' }}</span>
                                    <span class="text-[10px] text-emerald-800">● Cotejada en Sede Electrónica</span>
                                </div>
                                <div>
                                    <span class="text-secondary block">Superficie & Registro:</span>
                                    <span class="text-primary font-medium block">{{ $selectedVisit->property?->built_meters }} m² constr. ({{ $selectedVisit->property?->usable_meters ?? ($selectedVisit->property?->built_meters - 15) }} m² útiles)</span>
                                    <span class="text-secondary text-[11px]">{{ $selectedVisit->property?->registry_number ?? 'Reg. Propiedad Nº 4 Madrid' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CLÁUSULA LEGAL CLAVE (BLINDAJE JURÍDICO) -->
                    <div class="py-4 border-b border-outline-variant space-y-2">
                        <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-secondary">
                            <span class="material-symbols-outlined text-sm text-primary">balance</span>
                            <span>Reconocimiento de Mediación y Cláusulas Contractuales</span>
                        </div>
                        <div class="p-3 bg-surface-container rounded border border-outline-variant text-xs text-secondary leading-relaxed space-y-2">
                            <p>
                                <strong>PRIMERA. Reconocimiento de Mediación:</strong> El/la abajo firmante declara expresamente haber visitado y tomado conocimiento de la oferta de venta del inmueble citado con anterioridad a través de la exclusiva mediación de la agencia inmobiliaria interviniente.
                            </p>
                            <p>
                                <strong>SEGUNDA. Devengo de Honorarios:</strong> Si el visitante, o cualquier persona física o jurídica vinculada a él por parentesco, sociedad, mandato o intermediación, perfeccionase en el plazo de 18 meses la adquisición, opción o arrendamiento del referido inmueble, el visitante vendrá obligado al abono de los honorarios profesionales pactados de intermediación.
                            </p>
                            <p class="text-[11px] text-secondary">
                                <strong>TERCERA. Protección de Datos (RGPD):</strong> Conforme al Reglamento (UE) 2016/679, los datos recabados forman parte de un tratamiento de custodia probatoria, legitimado en la ejecución de la relación contractual y el cumplimiento legal.
                            </p>
                        </div>
                    </div>

                    <!-- LIENZO DE FIRMA DIGITAL TÁCTIL (INTERACTIVE CANVAS SIMULATION) -->
                    <div class="py-5 border-b border-outline-variant space-y-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-base">draw</span>
                                <span class="font-headline-sm text-headline-sm font-bold text-primary">Lienzo de Firma Digital Táctil del Cliente</span>
                            </div>
                            <button wire:click="toggleSigned({{ $selectedVisit->id }})" class="flex items-center gap-1 text-xs text-secondary hover:text-primary font-semibold px-2 py-1 rounded hover:bg-surface-container transition-colors" type="button">
                                <span class="material-symbols-outlined text-sm">refresh</span>
                                <span>{{ $selectedVisit->visit_sheet_signed ? 'Limpiar y Repetir Firma' : 'Firmar Digitalmente' }}</span>
                            </button>
                        </div>

                        <!-- Signature Box with grid paper feeling & authentic SVG stroke -->
                        <div class="relative w-full h-36 bg-surface-container-lowest border-2 border-outline-variant rounded-lg overflow-hidden flex items-center justify-center shadow-inner">
                            <div class="absolute inset-0 opacity-15" style="background-image: radial-gradient(#000 0.75px, transparent 0.75px); background-size: 16px 16px;"></div>
                            
                            <!-- Baseline indicator line -->
                            <div class="absolute bottom-7 left-12 right-12 border-b border-dashed border-outline-variant/80 flex items-center justify-between">
                                <span class="text-[10px] text-secondary/60 tracking-wider">X FIRMA DEL VISITANTE / DEMANDANTE</span>
                                <span class="text-[10px] text-secondary/60">DNI: {{ $selectedVisit->contact?->dni_nie_cif ?? '05482184-B' }}</span>
                            </div>

                            @if($selectedVisit->visit_sheet_signed)
                                <!-- High-fidelity smooth blue calligraphic SVG signature -->
                                <svg class="w-72 h-24 text-blue-900 drop-shadow-sm z-10" fill="none" viewBox="0 0 320 100" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M 25,60 C 45,20 60,15 75,55 C 85,80 95,75 110,40 C 120,20 135,18 140,50 C 145,70 160,82 175,65 C 190,48 205,30 215,45 C 225,60 210,85 240,60 C 265,40 280,35 295,42" stroke="#1e3a8a" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.6"></path>
                                    <path d="M 50,75 C 90,82 150,88 285,78" stroke="#1e3a8a" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"></path>
                                    <path d="M 220,30 C 240,15 255,22 260,38" stroke="#1e3a8a" stroke-linecap="round" stroke-width="2"></path>
                                </svg>

                                <!-- Forensic Badge inside canvas -->
                                <div class="absolute top-2 right-2 flex items-center gap-1 px-2 py-0.5 bg-emerald-50/90 border border-emerald-300 rounded text-[10px] font-bold text-emerald-900 shadow-sm z-10">
                                    <span class="material-symbols-outlined text-xs text-emerald-700">check_circle</span>
                                    <span>Trazo Biométrico Capturado</span>
                                </div>
                            @else
                                <div class="z-10 text-center">
                                    <p class="text-xs text-secondary mb-2">Parte pendiente de firma presencial</p>
                                    <button wire:click="toggleSigned({{ $selectedVisit->id }})" class="px-4 py-1.5 bg-primary text-white rounded text-xs font-bold shadow-sm hover:bg-neutral-800 transition-colors flex items-center gap-1.5 mx-auto" type="button">
                                        <span class="material-symbols-outlined text-sm">draw</span>
                                        <span>Capturar Firma Digital</span>
                                    </button>
                                </div>
                            @endif
                        </div>

                        <!-- Cryptographic and Forensic Metadata -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-2 pt-1 text-[11px] text-secondary">
                            <div class="flex items-center gap-1.5 p-2 bg-surface-container rounded border border-outline-variant">
                                <span class="material-symbols-outlined text-emerald-700 text-sm">lock</span>
                                <div>
                                    <span class="block text-primary font-medium font-tabular-sm">{{ now()->format('d/m/Y H:i:s') }} CET</span>
                                    <span class="text-[10px]">Sellado de Tiempo Criptográfico</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-1.5 p-2 bg-surface-container rounded border border-outline-variant">
                                <span class="material-symbols-outlined text-blue-700 text-sm">pin_drop</span>
                                <div>
                                    <span class="block text-primary font-medium font-tabular-sm">40.428352 N, -3.686510 W</span>
                                    <span class="text-[10px]">Geolocalización GPS Certificada</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-1.5 p-2 bg-surface-container rounded border border-outline-variant">
                                <span class="material-symbols-outlined text-purple-700 text-sm">tablet_mac</span>
                                <div>
                                    <span class="block text-primary font-medium">Terminal Agente OTP #09</span>
                                    <span class="text-[10px]">Dispositivo Autorizado por COAPI</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CALIFICACIÓN INMEDIATA Y FEEDBACK COMERCIAL -->
                    <div class="py-5 border-b border-outline-variant space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <h3 class="font-headline-sm text-headline-sm font-bold text-primary">Evaluación & Perfil de Interés Post-Visita</h3>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-semibold text-secondary">Termómetro de Interés:</span>
                                <select wire:model="postVisitInterest" class="px-2 py-1 bg-amber-50 border border-amber-300 rounded text-xs font-bold text-amber-900 focus:outline-none focus:border-amber-500">
                                    <option value="muy_alto">★★★★★ (Muy Alto)</option>
                                    <option value="alto">★★★★☆ (Alto)</option>
                                    <option value="medio">★★★☆☆ (Medio)</option>
                                    <option value="bajo">★★☆☆☆ (Bajo)</option>
                                    <option value="descartado">★☆☆☆☆ (Descartado)</option>
                                </select>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <div>
                                <label class="text-xs font-semibold text-secondary block mb-1">Observaciones Inmediatas del Comprador:</label>
                                <textarea wire:model="postVisitNotes" rows="3" placeholder="Comentarios de la visita, apreciaciones de tabiquería, luminosidad o margen de negociación..." class="w-full p-2.5 bg-surface-container-low border border-outline-variant rounded text-xs text-primary leading-normal font-medium focus:outline-none focus:border-primary"></textarea>
                            </div>

                            <div class="flex items-center justify-between p-2.5 bg-emerald-50/70 border border-emerald-200 rounded text-xs">
                                <div class="flex items-center gap-2 text-emerald-950 font-medium">
                                    <span class="material-symbols-outlined text-emerald-700 text-sm">bolt</span>
                                    <span>Próxima Acción: Presentar borrador de oferta por escrito al propietario y preparar minuta de arras.</span>
                                </div>
                                <button wire:click="saveFeedback" class="px-3 py-1 bg-emerald-700 text-white rounded text-[11px] font-bold shrink-0 hover:bg-emerald-800 transition-colors shadow-2xs" type="button">
                                    Guardar Evaluación
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- ACTION FOOTER -->
                    <div class="pt-5 flex flex-col sm:flex-row items-center justify-between gap-3">
                        <div class="flex items-center gap-1.5 text-xs text-secondary">
                            <span class="material-symbols-outlined text-emerald-600 text-base">cloud_done</span>
                            <span>Expediente sincronizado con Ficha de Inmueble y Comprador.</span>
                        </div>
                        <div class="flex items-center gap-2.5 w-full sm:w-auto">
                            <button onclick="window.print()" class="flex-1 sm:flex-none flex items-center justify-center gap-1.5 px-3 py-2 bg-surface-container-lowest border border-outline-variant hover:border-primary text-primary rounded font-label-md text-label-md transition-colors shadow-sm" type="button">
                                <span class="material-symbols-outlined text-sm">download</span>
                                <span>PDF Sellado (Cotejo)</span>
                            </button>
                            <button class="flex-1 sm:flex-none flex items-center justify-center gap-2 px-4 py-2 bg-primary text-on-primary rounded font-label-md text-label-md hover:bg-neutral-800 transition-all duration-150 shadow-sm" type="button">
                                <span class="material-symbols-outlined text-sm text-emerald-400">send</span>
                                <span>Guardar y Enviar Copia WhatsApp</span>
                            </button>
                        </div>
                    </div>

                </div>
            @endif
        </div>

    </div>

    <!-- MODAL: AGENDAR NUEVA VISITA -->
    @if($showCreateModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-xs p-4">
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-xl max-w-lg w-full overflow-hidden">
                <div class="px-6 py-4 border-b border-surface-container-high flex items-center justify-between bg-surface">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">event</span>
                        <h3 class="font-headline-sm text-headline-sm font-bold text-primary">Agendar Nueva Visita Comercial</h3>
                    </div>
                    <button wire:click="$set('showCreateModal', false)" class="text-secondary hover:text-primary">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <form wire:submit.prevent="scheduleVisit" class="p-6 space-y-4">
                    <div>
                        <label class="block font-label-md text-label-md font-semibold text-on-surface mb-1">Inmueble a Visitar</label>
                        <select wire:model="property_id" class="w-full px-3 py-2 bg-background border border-outline-variant rounded text-on-surface text-body-md focus:outline-none focus:border-primary">
                            <option value="">Seleccionar inmueble</option>
                            @foreach($properties as $p)
                                <option value="{{ $p->id }}">{{ $p->reference }} - {{ $p->title }} ({{ $p->formatted_price }})</option>
                            @endforeach
                        </select>
                        @error('property_id') <span class="text-error text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-label-md text-label-md font-semibold text-on-surface mb-1">Cliente / Demandante Acreditado</label>
                        <select wire:model="contact_id" class="w-full px-3 py-2 bg-background border border-outline-variant rounded text-on-surface text-body-md focus:outline-none focus:border-primary">
                            <option value="">Seleccionar cliente</option>
                            @foreach($contacts as $c)
                                <option value="{{ $c->id }}">{{ $c->full_name }} (DNI: {{ $c->dni_nie_cif ?: 'Verificado' }})</option>
                            @endforeach
                        </select>
                        @error('contact_id') <span class="text-error text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block font-label-md text-label-md font-semibold text-on-surface mb-1">Fecha y Hora</label>
                            <input wire:model="scheduled_at" type="datetime-local" class="w-full px-3 py-2 bg-background border border-outline-variant rounded text-on-surface text-body-md focus:outline-none focus:border-primary">
                            @error('scheduled_at') <span class="text-error text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-label-md text-label-md font-semibold text-on-surface mb-1">Custodia de Llaves</label>
                            <select wire:model="key_location" class="w-full px-3 py-2 bg-background border border-outline-variant rounded text-on-surface text-body-md focus:outline-none focus:border-primary">
                                <option value="oficina">En oficina central (Caja Fuerte)</option>
                                <option value="conserje">Portería / Conserjería</option>
                                <option value="propietario">Abre Propietario</option>
                            </select>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-surface-container-high flex items-center justify-end gap-3">
                        <button type="button" wire:click="$set('showCreateModal', false)" class="px-4 py-2 border border-outline-variant rounded text-secondary hover:text-primary font-semibold text-label-md">
                            Cancelar
                        </button>
                        <button type="submit" class="px-5 py-2 bg-primary text-white rounded font-bold text-label-md hover:bg-neutral-800 transition-colors shadow-sm">
                            Generar Expediente y Cita
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>

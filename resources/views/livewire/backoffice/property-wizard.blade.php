<div>
    @if(session('success'))
        <div class="p-3 mb-6 rounded bg-emerald-50 border border-emerald-200 text-emerald-800 text-body-sm font-body-sm flex items-center justify-between shadow-2xs">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-base">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" wire:click="$refresh" class="text-emerald-900 font-bold text-xs uppercase hover:underline cursor-pointer">Cerrar</button>
        </div>
    @endif

    @if($errors->any())
        <div class="p-3 mb-6 rounded bg-red-50 border border-red-200 text-red-900 text-body-sm font-body-sm">
            <div class="font-semibold flex items-center gap-1.5 mb-1">
                <span class="material-symbols-outlined text-base">error</span>
                <span>Revisa los campos obligatorios antes de continuar:</span>
            </div>
            <ul class="list-disc list-inside text-xs space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- 4. FILA DE TÍTULO Y STEPPER WIZARD -->
    <div class="mb-8">
        <div class="flex items-center justify-between gap-4 flex-wrap mb-2">
            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-surface-container border border-outline-variant rounded font-label-sm text-label-sm text-secondary tracking-wider uppercase">
                <span class="material-symbols-outlined text-[14px] text-primary">auto_awesome</span>
                <span>Nueva Captación · Asistente Guiado de 5 Pasos</span>
            </div>
            <a href="{{ route('admin.properties') }}" class="text-label-md font-label-md text-secondary hover:text-primary flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span>Volver a Cartera</span>
            </a>
        </div>

        <h1 class="font-headline-xl text-headline-xl text-on-surface tracking-tight mb-1">
            Alta de Inmueble en Cartera
        </h1>
        <p class="font-body-md text-body-md text-secondary max-w-4xl">
            Incorporación oficial de propiedad con validación catastral, características técnicas, condiciones económicas, expediente legal CEE RD 390/2021 y reportaje multimedia.
        </p>

        <!-- Stepper Conectado de 5 Pasos (100% interactivo) -->
        @php
            $steps = [
                1 => 'Localización & Catastro',
                2 => 'Características Técnicas',
                3 => 'Condiciones Económicas',
                4 => 'Expediente Legal & CEE',
                5 => 'Multimedia & Portales',
            ];
        @endphp
        <div class="mt-6 bg-surface-container-lowest border border-outline-variant rounded p-3 shadow-sm">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-2">
                @foreach($steps as $stepNum => $stepLabel)
                    @php $isActive = $currentStep === $stepNum; @endphp
                    <button
                        type="button"
                        wire:click="setStep({{ $stepNum }})"
                        class="flex items-center justify-between p-2.5 rounded border text-left transition-all cursor-pointer {{ $isActive ? 'bg-primary-container text-on-primary border-primary-container shadow-sm' : 'bg-surface-container-low text-secondary hover:bg-surface-container border-outline-variant/50' }}"
                    >
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="w-6 h-6 rounded-full font-tabular-sm text-tabular-sm font-bold flex items-center justify-center shrink-0 {{ $isActive ? 'bg-on-primary text-primary-container' : ($completion[$stepNum] === 100 ? 'bg-emerald-600 text-white' : 'bg-surface-container text-secondary') }}">
                                @if(!$isActive && $completion[$stepNum] === 100)
                                    <span class="material-symbols-outlined text-[14px]">check</span>
                                @else
                                    {{ $stepNum }}
                                @endif
                            </span>
                            <span class="font-label-md text-label-md truncate {{ $isActive ? 'font-bold' : '' }}">{{ $stepLabel }}</span>
                        </div>
                        @if($isActive)
                            <span class="font-tabular-sm text-[10px] bg-white/20 px-1.5 py-0.5 rounded text-on-primary shrink-0 ml-1">Activo</span>
                        @endif
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 5. ESPACIO DE TRABAJO PRINCIPAL (Layout 2 Columnas: 68% / 32%)            -->
    <!-- ========================================================================= -->
    <div class="grid grid-cols-12 gap-6 items-start">
        <!-- COLUMNA IZQUIERDA (68% - 8 de 12 columnas) -->
        <div class="col-span-12 lg:col-span-8 space-y-6">

            {{-- ============================================================= --}}
            {{-- PESTAÑA 1: LOCALIZACIÓN & CATASTRO                            --}}
            {{-- ============================================================= --}}
            @if($currentStep === 1)
                <!-- Tarjeta 1: Sede del Catastro y Referencia -->
                <div class="bg-surface-container-lowest border border-outline-variant rounded p-6 shadow-sm">
                    <div class="flex items-center justify-between pb-4 border-b border-outline-variant mb-5 flex-wrap gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded bg-surface-container flex items-center justify-center text-primary">
                                <span class="material-symbols-outlined text-[18px]">account_balance</span>
                            </span>
                            <h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">
                                Identificación Catastral y Ubicación
                            </h2>
                        </div>
                        <a
                            href="{{ strlen(trim($cadastral_reference)) > 0 ? 'https://www1.sedecatastro.gob.es/CYCElectronico/OVCConsultaNumeroFinca.aspx?refcat=' . urlencode(strtoupper(trim($cadastral_reference))) : 'https://www1.sedecatastro.gob.es/' }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="px-2.5 py-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-300 rounded font-label-sm text-label-sm uppercase flex items-center gap-1.5 transition-colors"
                        >
                            <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                            <span>Abrir Sede del Catastro</span>
                        </a>
                    </div>

                    <div class="bg-surface-container-low p-4 rounded border border-outline-variant mb-5">
                        <label class="block font-label-md text-label-md text-on-surface mb-1.5">
                            Referencia Catastral Oficial (20 caracteres)
                        </label>
                        <div class="flex flex-col sm:flex-row items-stretch gap-3">
                            <input
                                wire:model.live.debounce.300ms="cadastral_reference"
                                maxlength="20"
                                placeholder="Ej: 8492014VK4789B0001TR"
                                class="flex-1 font-tabular-md text-tabular-md uppercase tracking-wider font-mono px-3.5 py-2 bg-surface-container-lowest border border-outline-variant rounded text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container"
                                type="text"
                            />
                            <button
                                type="button"
                                wire:click="validateCatastro"
                                class="flex items-center justify-center gap-2 px-4 py-2 bg-primary-container text-on-primary hover:bg-primary font-label-md text-label-md rounded shadow-sm transition-colors shrink-0 cursor-pointer"
                            >
                                <span class="material-symbols-outlined text-[16px]">verified</span>
                                <span>Validar Formato Catastral</span>
                            </button>
                        </div>
                        @error('cadastral_reference')
                            <p class="mt-2 text-xs text-red-700 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">Referencia Interna *</label>
                            <input type="text" wire:model.live="reference" class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded font-mono text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container">
                        </div>
                        <div>
                            <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">Título Comercial (opcional)</label>
                            <input type="text" wire:model.live="title" placeholder="Se autogenera si lo dejas vacío" class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container">
                        </div>
                        <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-4 gap-3">
                            <div class="sm:col-span-3">
                                <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">Dirección (Calle / Avenida)</label>
                                <input type="text" wire:model.live="address" placeholder="Ej: Calle de Almagro" class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container">
                            </div>
                            <div>
                                <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">Número / Portal</label>
                                <input type="text" wire:model.live="street_number" placeholder="24" class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container">
                            </div>
                        </div>
                        <div>
                            <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">Barrio</label>
                            <input type="text" wire:model.live="neighborhood" placeholder="Ej: Almagro, Salamanca..." class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container">
                        </div>
                        <div>
                            <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">Distrito</label>
                            <input type="text" wire:model.live="district" placeholder="Ej: Chamberí" class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container">
                        </div>
                        <div>
                            <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">Ciudad *</label>
                            <input type="text" wire:model.live="city" class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">Provincia</label>
                                <input type="text" wire:model.live="province" class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container">
                            </div>
                            <div>
                                <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">C. Postal</label>
                                <input type="text" wire:model.live="postal_code" placeholder="28010" maxlength="10" class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tarjeta 2: Clasificación Comercial -->
                <div class="bg-surface-container-lowest border border-outline-variant rounded p-6 shadow-sm">
                    <div class="pb-3 border-b border-outline-variant mb-5">
                        <h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">
                            Clasificación Comercial y Tipología
                        </h2>
                    </div>

                    @php
                        $types = [
                            'piso' => 'Piso',
                            'atico' => 'Ático',
                            'duplex' => 'Dúplex',
                            'chalet' => 'Chalet',
                            'villa' => 'Villa',
                            'finca' => 'Finca',
                            'oficina' => 'Oficina',
                            'local' => 'Local',
                            'edificio' => 'Edificio',
                        ];
                        $operations = [
                            'venta' => 'Venta',
                            'alquiler' => 'Alquiler',
                            'traspaso' => 'Traspaso',
                        ];
                    @endphp

                    <div class="mb-5">
                        <label class="block font-label-md text-label-md text-on-surface mb-2 font-semibold">Tipología Principal *</label>
                        <div class="flex flex-wrap gap-2">
                            @foreach($types as $typeKey => $typeLabel)
                                <button
                                    type="button"
                                    wire:click="$set('property_type', '{{ $typeKey }}')"
                                    class="px-3.5 py-1.5 rounded font-label-md text-label-md transition-colors cursor-pointer flex items-center gap-1 {{ $property_type === $typeKey ? 'border-2 border-primary bg-surface-container text-primary font-bold shadow-xs' : 'border border-outline-variant bg-surface-container-lowest text-secondary hover:bg-surface-container-low' }}"
                                >
                                    <span>{{ $typeLabel }}</span>
                                    @if($property_type === $typeKey)
                                        <span class="material-symbols-outlined text-[16px] text-primary">check</span>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label class="block font-label-md text-label-md text-on-surface mb-2 font-semibold">Régimen de Operación *</label>
                        <div class="flex flex-wrap gap-2">
                            @foreach($operations as $opKey => $opLabel)
                                <button
                                    type="button"
                                    wire:click="$set('operation_type', '{{ $opKey }}')"
                                    class="px-3.5 py-1.5 rounded font-label-md text-label-md transition-colors cursor-pointer flex items-center gap-1 {{ $operation_type === $opKey ? 'border-2 border-primary bg-primary text-on-primary font-bold shadow-xs' : 'border border-outline-variant bg-surface-container-lowest text-secondary hover:bg-surface-container-low' }}"
                                >
                                    <span>{{ $opLabel }}</span>
                                    @if($operation_type === $opKey)
                                        <span class="material-symbols-outlined text-[16px]">check</span>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            {{-- ============================================================= --}}
            {{-- PESTAÑA 2: CARACTERÍSTICAS TÉCNICAS                           --}}
            {{-- ============================================================= --}}
            @if($currentStep === 2)
                <div class="bg-surface-container-lowest border border-outline-variant rounded p-6 shadow-sm space-y-6">
                    <div class="pb-3 border-b border-outline-variant">
                        <h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">
                            Superficies, Distribución y Antigüedad
                        </h2>
                        <p class="font-body-sm text-body-sm text-secondary mt-0.5">
                            Datos técnicos reales del inmueble para ficha comercial y cálculo de €/m².
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">Superficie Construida (m²) *</label>
                            <input type="number" min="1" wire:model.live="built_meters" placeholder="185" class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded font-mono text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container">
                        </div>
                        <div>
                            <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">Superficie Útil (m²)</label>
                            <input type="number" min="0" wire:model.live="usable_meters" placeholder="160" class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded font-mono text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container">
                        </div>
                        <div>
                            <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">Superficie Parcela (m²)</label>
                            <input type="number" min="0" wire:model.live="plot_meters" placeholder="Opcional" class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded font-mono text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div>
                            <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">Dormitorios *</label>
                            <input type="number" min="0" wire:model.live="bedrooms" class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded font-mono text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container">
                        </div>
                        <div>
                            <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">Baños *</label>
                            <input type="number" min="0" wire:model.live="bathrooms" class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded font-mono text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container">
                        </div>
                        <div>
                            <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">Planta</label>
                            <input type="text" wire:model.live="floor" placeholder="Ej: 5ª Exterior" class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container">
                        </div>
                        <div>
                            <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">Año Construcción</label>
                            <input type="number" min="1800" max="{{ date('Y') + 5 }}" wire:model.live="year_built" placeholder="1985" class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded font-mono text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container">
                        </div>
                    </div>

                    <div>
                        <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">Estado de Conservación</label>
                        <select wire:model="conservation_status" class="w-full sm:w-1/2 px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container">
                            <option value="a_estrenar">A estrenar / Obra nueva</option>
                            <option value="muy_bueno">Muy bueno / Reformado</option>
                            <option value="buen_estado">Buen estado</option>
                            <option value="a_reformar">A reformar</option>
                        </select>
                    </div>

                    <div class="pt-4 border-t border-outline-variant">
                        <label class="block font-label-md text-label-md text-on-surface mb-3 font-semibold">Equipamiento y Dotaciones</label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            <label class="flex items-center gap-2 p-2.5 bg-surface-container-low border border-outline-variant rounded cursor-pointer">
                                <input type="checkbox" wire:model="has_elevator" class="rounded text-primary">
                                <span class="text-label-md text-on-surface">Ascensor</span>
                            </label>
                            <label class="flex items-center gap-2 p-2.5 bg-surface-container-low border border-outline-variant rounded cursor-pointer">
                                <input type="checkbox" wire:model="has_terrace" class="rounded text-primary">
                                <span class="text-label-md text-on-surface">Terraza</span>
                            </label>
                            <label class="flex items-center gap-2 p-2.5 bg-surface-container-low border border-outline-variant rounded cursor-pointer">
                                <input type="checkbox" wire:model="has_parking" class="rounded text-primary">
                                <span class="text-label-md text-on-surface">Garaje / Parking</span>
                            </label>
                            <label class="flex items-center gap-2 p-2.5 bg-surface-container-low border border-outline-variant rounded cursor-pointer">
                                <input type="checkbox" wire:model="has_storage_room" class="rounded text-primary">
                                <span class="text-label-md text-on-surface">Trastero</span>
                            </label>
                            <label class="flex items-center gap-2 p-2.5 bg-surface-container-low border border-outline-variant rounded cursor-pointer">
                                <input type="checkbox" wire:model="has_swimming_pool" class="rounded text-primary">
                                <span class="text-label-md text-on-surface">Piscina</span>
                            </label>
                            <label class="flex items-center gap-2 p-2.5 bg-surface-container-low border border-outline-variant rounded cursor-pointer">
                                <input type="checkbox" wire:model="has_air_conditioning" class="rounded text-primary">
                                <span class="text-label-md text-on-surface">Aire Acondicionado</span>
                            </label>
                        </div>
                    </div>
                </div>
            @endif

            {{-- ============================================================= --}}
            {{-- PESTAÑA 3: CONDICIONES ECONÓMICAS                             --}}
            {{-- ============================================================= --}}
            @if($currentStep === 3)
                <div class="bg-surface-container-lowest border border-outline-variant rounded p-6 shadow-sm space-y-6">
                    <div class="pb-3 border-b border-outline-variant">
                        <h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">
                            Valoración, Honorarios y Mandato de Comercialización
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">
                                Precio de Salida (€) *
                            </label>
                            <input type="number" step="0.01" min="1" wire:model.live="price" placeholder="850000" class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded font-mono text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container">
                        </div>
                        <div>
                            <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">
                                Precio Original (opcional)
                            </label>
                            <input type="number" step="0.01" min="0" wire:model="original_price" placeholder="Para mostrar bajada de precio" class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded font-mono text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container">
                        </div>
                        <div>
                            <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">
                                Honorarios Agencia (%)
                            </label>
                            <input type="number" step="0.01" min="0" max="100" wire:model="agency_fee_percentage" class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded font-mono text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container">
                        </div>
                        <div>
                            <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">
                                Honorarios Fijos (€, opcional)
                            </label>
                            <input type="number" step="0.01" min="0" wire:model="agency_fee_fixed" placeholder="Si aplica tarifa fija" class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded font-mono text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container">
                        </div>
                        <div>
                            <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">
                                Comunidad Mensual (€/mes)
                            </label>
                            <input type="number" step="0.01" min="0" wire:model="community_fee_monthly" placeholder="180" class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded font-mono text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container">
                        </div>
                        <div>
                            <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">
                                IBI Anual (€/año)
                            </label>
                            <input type="number" step="0.01" min="0" wire:model="ibi_annual" placeholder="950" class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded font-mono text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container">
                        </div>
                    </div>

                    <div class="pt-4 border-t border-outline-variant grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                        <div>
                            <label class="flex items-center gap-2 p-2.5 bg-surface-container-low border border-outline-variant rounded cursor-pointer">
                                <input type="checkbox" wire:model.live="is_exclusive" class="rounded text-primary">
                                <span class="text-label-md font-semibold text-on-surface">Captación en Exclusiva</span>
                            </label>
                        </div>
                        @if($is_exclusive)
                            <div>
                                <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">Vencimiento Exclusiva</label>
                                <input type="date" wire:model="exclusive_expires_at" class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-md text-on-surface">
                            </div>
                        @endif
                        <div>
                            <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">Estado Inicial</label>
                            <select wire:model="status" class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-md text-on-surface">
                                <option value="disponible">Disponible</option>
                                <option value="reservado">Reservado</option>
                                <option value="arras">Arras</option>
                                <option value="vendido">Vendido</option>
                                <option value="alquilado">Alquilado</option>
                                <option value="baja">Baja</option>
                            </select>
                        </div>
                    </div>
                </div>
            @endif

            {{-- ============================================================= --}}
            {{-- PESTAÑA 4: EXPEDIENTE LEGAL & CEE                             --}}
            {{-- ============================================================= --}}
            @if($currentStep === 4)
                <div class="bg-surface-container-lowest border border-outline-variant rounded p-6 shadow-sm space-y-6">
                    <div class="pb-3 border-b border-outline-variant">
                        <h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">
                            Certificación Energética (RD 390/2021) y Datos Registrales
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">Calificación CEE</label>
                            <select wire:model.live="energy_certificate_rating" class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-md text-on-surface">
                                <option value="en_tramite">En trámite</option>
                                <option value="A">A (Muy Eficiente)</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                                <option value="E">E</option>
                                <option value="F">F</option>
                                <option value="G">G</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">Consumo (kWh/m² año)</label>
                            <input type="number" step="0.01" min="0" wire:model="energy_consumption" placeholder="48.5" class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded font-mono text-body-md text-on-surface">
                        </div>
                        <div>
                            <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">Emisiones (kg CO₂/m² año)</label>
                            <input type="number" step="0.01" min="0" wire:model="energy_emissions" placeholder="12.3" class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded font-mono text-body-md text-on-surface">
                        </div>
                    </div>

                    <div>
                        <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">Finca Registral / Nota Simple (Tomo, Libro, Folio, Finca)</label>
                        <input type="text" wire:model.live="registry_number" placeholder="Ej: Registro Nº 4 Madrid · Finca 18.420 · Tomo 2.110" class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-md text-on-surface">
                    </div>

                    <div>
                        <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">Descripción Comercial y Memoria de Calidades</label>
                        <textarea wire:model="description" rows="5" placeholder="Describe las características principales, orientación, reforma, calidades y entorno..." class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-md text-on-surface"></textarea>
                    </div>
                </div>
            @endif

            {{-- ============================================================= --}}
            {{-- PESTAÑA 5: MULTIMEDIA & PORTALES                              --}}
            {{-- ============================================================= --}}
            @if($currentStep === 5)
                <div class="bg-surface-container-lowest border border-outline-variant rounded p-6 shadow-sm space-y-6">
                    <div class="pb-3 border-b border-outline-variant">
                        <h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">
                            Reportaje Fotográfico y Publicación en Portal
                        </h2>
                    </div>

                    <div>
                        <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1.5">Subir Fotografías desde tu Equipo (máx. 5 MB por imagen)</label>
                        <input type="file" wire:model="uploadedImages" multiple accept="image/*" class="w-full text-sm text-secondary file:mr-4 file:py-2 file:px-4 file:rounded file:border file:border-outline-variant file:text-xs file:font-semibold file:bg-surface-container file:text-primary hover:file:bg-surface-container-high cursor-pointer">
                        <div wire:loading wire:target="uploadedImages" class="text-xs text-primary mt-2">Cargando imágenes...</div>

                        @if(count($uploadedImages) > 0)
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-4">
                                @foreach($uploadedImages as $img)
                                    <div class="relative h-24 rounded overflow-hidden border border-outline-variant">
                                        <img src="{{ $img->temporaryUrl() }}" alt="Vista previa" class="w-full h-full object-cover">
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div>
                        <label class="block font-label-sm text-label-sm text-secondary uppercase font-semibold mb-1">O URL de Fotografía Principal (si no subes archivos)</label>
                        <input type="url" wire:model.live="mainImageUrl" placeholder="https://..." class="w-full px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded text-body-md text-on-surface">
                    </div>

                    <div class="pt-4 border-t border-outline-variant flex flex-wrap gap-4">
                        <label class="flex items-center gap-2 p-3 bg-surface-container-low border border-outline-variant rounded cursor-pointer">
                            <input type="checkbox" wire:model="is_public" class="rounded text-primary">
                            <span class="text-label-md font-semibold text-on-surface">Publicar en Portal Web</span>
                        </label>
                        <label class="flex items-center gap-2 p-3 bg-surface-container-low border border-outline-variant rounded cursor-pointer">
                            <input type="checkbox" wire:model="is_featured" class="rounded text-amber-600">
                            <span class="text-label-md font-semibold text-amber-800">Destacar en Portada</span>
                        </label>
                    </div>
                </div>
            @endif
        </div>

        <!-- COLUMNA DERECHA (32% - 4 de 12 columnas: Previsualización en Vivo & Checklist) -->
        <div class="col-span-12 lg:col-span-4 space-y-6">
            <div class="bg-surface-container-lowest border border-outline-variant rounded p-5 shadow-md sticky top-24">
                <div class="flex items-center justify-between pb-3 border-b border-outline-variant mb-4">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-[18px]">visibility</span>
                        <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">
                            Ficha en Construcción
                        </h3>
                    </div>
                    <span class="px-2 py-0.5 bg-surface-container font-label-sm text-[11px] text-secondary rounded uppercase">
                        Paso {{ $currentStep }} / 5
                    </span>
                </div>

                <!-- Mini-Card de Propiedad EN VIVO -->
                <div class="border border-outline-variant rounded overflow-hidden bg-surface-container-low mb-5 shadow-xs">
                    <div class="relative h-36 w-full overflow-hidden bg-surface-container flex items-center justify-center">
                        @if(count($uploadedImages) > 0)
                            <img class="w-full h-full object-cover" src="{{ $uploadedImages[0]->temporaryUrl() }}" alt="Vista previa"/>
                        @elseif(trim($mainImageUrl) !== '')
                            <img class="w-full h-full object-cover" src="{{ $mainImageUrl }}" alt="Vista previa"/>
                        @else
                            <div class="text-center text-secondary">
                                <span class="material-symbols-outlined text-4xl">home_work</span>
                                <span class="block text-[11px]">Sin fotografía aún</span>
                            </div>
                        @endif
                        <div class="absolute top-2 left-2 bg-primary-container/90 text-on-primary font-label-sm text-[11px] px-2 py-0.5 rounded shadow-sm uppercase">
                            {{ $property_type }} · {{ $operation_type }}
                        </div>
                        <div class="absolute bottom-2 right-2 bg-surface/90 text-on-surface font-tabular-sm text-tabular-sm px-2 py-0.5 rounded shadow-sm font-semibold">
                            {{ $reference ?: 'SIN REF' }}
                        </div>
                    </div>
                    <div class="p-3.5 bg-surface-container-lowest">
                        <div class="font-headline-sm text-headline-sm font-bold text-on-surface leading-snug truncate">
                            {{ trim($title) !== '' ? $title : ucfirst($property_type) . ' en ' . ($neighborhood ?: $city) }}
                        </div>
                        <div class="font-tabular-sm text-tabular-sm text-secondary mt-1 flex items-center gap-2 flex-wrap">
                            <span>{{ $built_meters ? $built_meters . ' m²' : '— m²' }}</span>
                            <span>•</span>
                            <span>{{ $bedrooms }} hab · {{ $bathrooms }} bñ</span>
                            @if($year_built)
                                <span>•</span>
                                <span>Año {{ $year_built }}</span>
                            @endif
                        </div>
                        <div class="mt-2.5 pt-2 border-t border-outline-variant/60 flex items-center justify-between">
                            <span class="font-label-sm text-label-sm text-secondary">
                                {{ $is_exclusive ? 'Exclusiva' : 'Cartera Abierta' }}
                            </span>
                            <span class="font-label-md text-label-md font-bold text-primary tabular-nums">
                                {{ $price ? '€' . number_format((float) $price, 0, ',', '.') : 'Precio pendiente' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Checklist Real de Avance -->
                <div class="space-y-3 mb-6">
                    <div class="flex items-center justify-between text-secondary font-label-sm text-label-sm pb-1">
                        <span class="uppercase tracking-wider font-semibold">Progreso de Expediente</span>
                        <span class="font-tabular-sm text-tabular-sm font-bold text-primary">{{ $completion['total'] }}% Completado</span>
                    </div>
                    @foreach($steps as $stepNum => $stepLabel)
                        @php $pct = $completion[$stepNum]; @endphp
                        <div class="space-y-1 {{ $pct === 0 && $currentStep !== $stepNum ? 'opacity-70' : '' }}">
                            <div class="flex items-center justify-between font-label-md text-label-md">
                                <button type="button" wire:click="setStep({{ $stepNum }})" class="text-left flex items-center gap-1.5 hover:underline cursor-pointer {{ $pct === 100 ? 'text-on-surface font-semibold' : 'text-secondary' }}">
                                    <span class="material-symbols-outlined text-[16px] {{ $pct === 100 ? 'text-emerald-700' : 'text-outline' }}">
                                        {{ $pct === 100 ? 'check_circle' : 'radio_button_unchecked' }}
                                    </span>
                                    <span>{{ $stepNum }}. {{ $stepLabel }}</span>
                                </button>
                                <span class="font-tabular-sm text-tabular-sm {{ $pct === 100 ? 'text-emerald-800 font-semibold' : 'text-outline' }}">{{ $pct }}%</span>
                            </div>
                            <div class="w-full bg-surface-container rounded-full h-1.5 overflow-hidden">
                                <div class="{{ $pct === 100 ? 'bg-emerald-600' : 'bg-primary' }} h-1.5 rounded-full transition-all" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Acciones de Navegación -->
                <div class="space-y-2 pt-2 border-t border-outline-variant">
                    <div class="flex items-center gap-2">
                        @if($currentStep > 1)
                            <button type="button" wire:click="previousStep" class="py-2.5 px-3 bg-surface-container-lowest border border-outline-variant text-secondary hover:text-primary font-label-md text-label-md rounded transition-colors cursor-pointer">
                                Anterior
                            </button>
                        @endif
                        <button type="button" wire:click="nextStep" class="flex-1 py-2.5 px-4 bg-primary-container text-on-primary hover:bg-primary font-label-md text-label-md font-bold rounded shadow transition-all flex items-center justify-center gap-2 cursor-pointer">
                            @if($currentStep < 5)
                                <span>Siguiente: {{ $steps[$currentStep + 1] }}</span>
                                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                            @else
                                <span class="material-symbols-outlined text-[18px]">save</span>
                                <span>Guardar y Publicar Inmueble</span>
                            @endif
                        </button>
                    </div>

                    <button type="button" wire:click="saveDraft" class="w-full py-2 px-4 bg-surface-container-lowest border border-outline-variant text-secondary hover:text-primary hover:bg-surface-container-low font-label-md text-label-md rounded transition-colors text-center cursor-pointer">
                        Guardar como Borrador (Oculto)
                    </button>
                </div>

                <div class="mt-4 pt-3 border-t border-outline-variant/60 flex items-start gap-2 text-secondary font-label-sm text-[11px] leading-tight">
                    <span class="material-symbols-outlined text-[15px] text-outline shrink-0 mt-0.5">verified_user</span>
                    <span>Registro conforme con la normativa COAPI y RD 390/2021 de Certificación Energética.</span>
                </div>
            </div>
        </div>
    </div>
</div>

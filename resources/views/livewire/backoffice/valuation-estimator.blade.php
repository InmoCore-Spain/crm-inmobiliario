<div>
    @if(session('success'))
        <div class="p-3 mb-6 rounded bg-emerald-50 border border-emerald-200 text-emerald-800 text-body-sm font-body-sm flex items-center justify-between shadow-2xs">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-base">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
            <button wire:click="$refresh" class="text-emerald-900 font-bold text-xs uppercase hover:underline">Cerrar</button>
        </div>
    @endif

<!-- 1. PAGE HEADER & CONTEXT ROW -->
<section class="mb-8">
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
<div>
<!-- Category Pill -->
<div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-surface-container border border-outline-variant text-label-sm font-label-sm text-secondary mb-2">
<span class="w-2 h-2 rounded-full bg-amber-600 inline-block animate-pulse"></span>
<span class="tracking-wide uppercase font-semibold text-on-surface">INTELIGENCIA ARTIFICIAL &amp; TASACIÓN INMOBILIARIA</span>
</div>
<!-- Title H1 -->
<h1 class="font-headline-xl text-headline-xl text-primary tracking-tight">
            Análisis Comparativo de Mercado (ACM con IA)
          </h1>
<p class="font-body-md text-body-md text-secondary mt-1 max-w-4xl">
            Valoración automatizada de inmuebles para captación de exclusivas cruzando la Sede Electrónica del Catastro con transacciones del Colegio de Registradores.
          </p>
</div>
<!-- Toolbar Actions -->
<div class="flex flex-wrap items-center gap-2.5 self-start lg:self-auto">
<button class="inline-flex items-center gap-2 px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded-lg text-label-md font-label-md text-on-surface hover:bg-surface-container-low transition-colors shadow-sm">
<span class="material-symbols-outlined text-[18px] text-secondary" data-icon="refresh">refresh</span>
<span>Re-calcular Algoritmo IA</span>
</button>
<button class="inline-flex items-center gap-2 px-3 py-2 bg-surface-container-lowest border border-outline-variant rounded-lg text-label-md font-label-md text-on-surface hover:bg-surface-container-low transition-colors shadow-sm">
<span class="material-symbols-outlined text-[18px] text-emerald-700" data-icon="chat">chat</span>
<span>Enviar ACM por WhatsApp al Propietario</span>
</button>
<button class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-on-primary rounded-lg text-label-md font-label-md hover:bg-inverse-surface transition-all shadow-sm">
<span class="material-symbols-outlined text-[18px]" data-icon="description">description</span>
<span>Vincular a Encargo de Venta</span>
</button>
</div>
</div>
<!-- Quick Cadastral Context Bar -->
<div class="mt-4 flex items-center gap-3 p-3 bg-surface-container-lowest border border-outline-variant rounded-lg shadow-sm">
<span class="material-symbols-outlined text-secondary" data-icon="pin_drop">pin_drop</span>
<span class="font-label-md text-label-md text-secondary">Inmueble Seleccionado:</span>
<span class="font-catastro font-semibold text-on-surface bg-surface-container px-2 py-0.5 rounded text-tabular-md">
          Ref. Catastral: 8492014VK4789B0001
        </span>
<span class="text-secondary font-label-sm">·</span>
<span class="font-label-md text-label-md text-on-surface">Calle Almagro 24, Planta 6ª B (Barrio de Almagro, Chamberí, 28010 Madrid)</span>
</div>
</section>
<!-- 2. HERO VALUATION BANNER -->
<section class="mb-8">
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 shadow-sm relative overflow-hidden">
<!-- Accent top border for operational stage: Valuation Complete -->
<div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-primary via-slate-700 to-amber-600"></div>
<div class="grid grid-cols-1 xl:grid-cols-12 gap-8 items-center">
<!-- Main Recommended Price Metric (5 cols) -->
<div class="xl:col-span-5 pr-0 xl:pr-6 xl:border-r border-outline-variant">
<div class="flex items-center gap-2 mb-2">
<span class="font-label-sm text-label-sm tracking-wider uppercase text-secondary font-semibold">VALOR DE MERCADO RECOMENDADO</span>
<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-emerald-50 text-emerald-800 border border-emerald-200 text-label-sm font-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px]" data-icon="verified">verified</span>
<span>94% Índice de Precisión IA</span>
</span>
</div>
<div class="flex items-baseline gap-3">
<div class="font-headline-xl text-[44px] leading-tight font-extrabold text-primary tracking-tight">
                €1,450,000
              </div>
<div class="font-tabular-md text-tabular-md font-semibold text-secondary">
                (7,837 €/m²)
              </div>
</div>
<div class="mt-2 text-body-sm text-secondary">
<span class="font-medium text-on-surface">Horquilla de Mercado Estimada:</span>
<span class="font-tabular-sm text-tabular-sm"> €1,380,000 (€7,459/m²) — €1,520,000 (€8,216/m²)</span>
</div>
<div class="mt-3 flex items-center gap-2 text-label-sm text-secondary">
<span class="material-symbols-outlined text-[16px] text-emerald-600" data-icon="check_circle">check_circle</span>
<span>18 Testigos Validados (8 Registrales Directos + 10 Oferta Portales)</span>
</div>
</div>
<!-- 3 Predictive KPI Cards (7 cols) -->
<div class="xl:col-span-7 grid grid-cols-1 md:grid-cols-3 gap-4">
<!-- KPI 1: Tiempo Estimado -->
<div class="p-4 bg-surface-container-low border border-outline-variant rounded-lg flex flex-col justify-between">
<div>
<div class="flex items-center justify-between text-secondary mb-1">
<span class="font-label-sm text-label-sm uppercase font-semibold">Tiempo Est. de Venta</span>
<span class="material-symbols-outlined text-[18px]" data-icon="schedule">schedule</span>
</div>
<div class="font-headline-md text-headline-md text-primary font-bold">
                  42 Días
                </div>
</div>
<div class="mt-3 pt-2 border-t border-outline-variant text-[11px] leading-tight text-secondary">
<span class="text-emerald-700 font-semibold font-tabular-sm">Óptimo a €1.45M</span> vs 115 días si se publica a €1.60M
              </div>
</div>
<!-- KPI 2: Demanda Cualificada -->
<div class="p-4 bg-surface-container-low border border-outline-variant rounded-lg flex flex-col justify-between">
<div>
<div class="flex items-center justify-between text-secondary mb-1">
<span class="font-label-sm text-label-sm uppercase font-semibold">Demanda Cualificada</span>
<span class="material-symbols-outlined text-[18px]" data-icon="how_to_reg">how_to_reg</span>
</div>
<div class="font-headline-md text-headline-md text-primary font-bold">
                  14 Compradores
                </div>
</div>
<div class="mt-3 pt-2 border-t border-outline-variant text-[11px] leading-tight text-secondary">
                Fondos acreditados &gt;€1.4M en cartera Almagro/Chamberí
              </div>
</div>
<!-- KPI 3: Rentabilidad Alquiler -->
<div class="p-4 bg-surface-container-low border border-outline-variant rounded-lg flex flex-col justify-between">
<div>
<div class="flex items-center justify-between text-secondary mb-1">
<span class="font-label-sm text-label-sm uppercase font-semibold">Yield Bruto Alquiler</span>
<span class="material-symbols-outlined text-[18px]" data-icon="trending_up">trending_up</span>
</div>
<div class="font-headline-md text-headline-md text-primary font-bold">
                  4.8% Anual
                </div>
</div>
<div class="mt-3 pt-2 border-t border-outline-variant text-[11px] leading-tight text-secondary">
                Estimado: €3,800 - €4,200/mes (residencial prime corporativo)
              </div>
</div>
</div>
</div>
</div>
</section>
<!-- 3. TWO-COLUMN MAIN WORKSPACE SPLIT (62% Left, 38% Right) -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
<!-- ===================================================================== -->
<!-- LEFT COLUMN: Testigos Registrales, Oferta & Ponderaciones (approx 62%)-->
<!-- ===================================================================== -->
<div class="lg:col-span-7 space-y-6">
<!-- CARD 1: Testigos Registrales Reales -->
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 shadow-sm">
<div class="flex items-center justify-between pb-4 border-b border-outline-variant">
<div class="flex items-center gap-2.5">
<span class="material-symbols-outlined text-primary text-[22px]" data-icon="account_balance">account_balance</span>
<div>
<h2 class="font-headline-sm text-headline-sm text-primary">Testigos Registrales Reales</h2>
<p class="font-label-sm text-label-sm text-secondary">Colegio de Registradores de la Propiedad de España</p>
</div>
</div>
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-surface-container-high border border-outline-variant text-label-sm font-label-sm font-semibold text-on-surface">
<span class="material-symbols-outlined text-[14px] text-emerald-700" data-icon="verified_user">verified_user</span>
<span>Escrituras Públicas Cotejadas</span>
</span>
</div>
<!-- Transaction List -->
<div class="mt-4 space-y-3">
<!-- Testigo 1 -->
<div class="p-3.5 bg-surface-container-low rounded-lg border border-outline-variant hover:border-slate-400 transition-colors">
<div class="flex items-start justify-between">
<div>
<div class="flex items-center gap-2">
<span class="font-label-md text-label-md text-on-surface font-bold">Calle Almagro 18</span>
<span class="px-1.5 py-0.5 rounded bg-surface-container-high text-[11px] font-label-sm text-secondary">Piso · 175 m²</span>
</div>
<p class="font-body-sm text-body-sm text-secondary mt-0.5">Notaría Goya · Protocolo Verificado #1.284 · Hace 3 meses</p>
</div>
<div class="text-right">
<div class="font-headline-sm text-headline-sm text-primary font-bold">€1,390,000</div>
<div class="font-tabular-sm text-tabular-sm text-secondary">7,942 €/m²</div>
</div>
</div>
</div>
<!-- Testigo 2 -->
<div class="p-3.5 bg-surface-container-low rounded-lg border border-outline-variant hover:border-slate-400 transition-colors">
<div class="flex items-start justify-between">
<div>
<div class="flex items-center gap-2">
<span class="font-label-md text-label-md text-on-surface font-bold">Calle Zurbano 42</span>
<span class="px-1.5 py-0.5 rounded bg-surface-container-high text-[11px] font-label-sm text-secondary">Ático · 190 m²</span>
</div>
<p class="font-body-sm text-body-sm text-secondary mt-0.5">Notaría Martínez-Echevarría · Protocolo #912 · Hace 5 meses</p>
</div>
<div class="text-right">
<div class="font-headline-sm text-headline-sm text-primary font-bold">€1,510,000</div>
<div class="font-tabular-sm text-tabular-sm text-secondary">7,947 €/m²</div>
</div>
</div>
</div>
<!-- Testigo 3 -->
<div class="p-3.5 bg-surface-container-low rounded-lg border border-outline-variant hover:border-slate-400 transition-colors">
<div class="flex items-start justify-between">
<div>
<div class="flex items-center gap-2">
<span class="font-label-md text-label-md text-on-surface font-bold">Calle Fortuny 12</span>
<span class="px-1.5 py-0.5 rounded bg-surface-container-high text-[11px] font-label-sm text-secondary">Piso · 160 m²</span>
</div>
<p class="font-body-sm text-body-sm text-secondary mt-0.5">Notaría Serrano · Protocolo #645 · Hace 6 meses</p>
</div>
<div class="text-right">
<div class="font-headline-sm text-headline-sm text-primary font-bold">€1,240,000</div>
<div class="font-tabular-sm text-tabular-sm text-secondary">7,750 €/m²</div>
</div>
</div>
</div>
</div>
<div class="mt-3.5 pt-3 border-t border-outline-variant flex items-center justify-between text-body-sm text-secondary">
<span class="text-[12px] italic">
              * Transacciones oficiales registradas en el Registro de la Propiedad nº 4 de Madrid conforme al Libro de Inscripciones.
            </span>
<button class="font-label-sm text-label-sm font-semibold text-primary hover:underline flex items-center gap-1">
<span>Ver 5 más</span>
<span class="material-symbols-outlined text-[16px]" data-icon="arrow_forward">arrow_forward</span>
</button>
</div>
</div>
<!-- CARD 2: Testigos de Oferta Activa (Competencia Directa) -->
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 shadow-sm">
<div class="flex items-center justify-between pb-4 border-b border-outline-variant">
<div class="flex items-center gap-2.5">
<span class="material-symbols-outlined text-primary text-[22px]" data-icon="travel_explore">travel_explore</span>
<div>
<h2 class="font-headline-sm text-headline-sm text-primary">Testigos de Oferta Activa</h2>
<p class="font-label-sm text-label-sm text-secondary">Competencia en Portales Inmobiliarios (Idealista / Fotocasa)</p>
</div>
</div>
<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-amber-50 text-amber-900 border border-amber-200 text-label-sm font-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px]" data-icon="compare_arrows">compare_arrows</span>
<span>10 Inmuebles Activos en Radio 400m</span>
</span>
</div>
<div class="mt-4 space-y-3">
<!-- Oferta 1 -->
<div class="p-3.5 bg-surface-container-low rounded-lg border border-outline-variant flex items-center justify-between">
<div>
<div class="flex items-center gap-2">
<span class="font-label-md text-label-md text-on-surface font-bold">Calle Monte Esquinza</span>
<span class="px-1.5 py-0.5 rounded bg-surface-container-high text-[11px] font-label-sm text-secondary">Piso · 180 m²</span>
<span class="px-1.5 py-0.5 rounded bg-red-50 text-red-700 text-[11px] font-label-sm font-semibold">Competencia directa</span>
</div>
<p class="font-body-sm text-body-sm text-secondary mt-0.5">48 días publicado · Portal Idealista · Sin garaje</p>
</div>
<div class="text-right">
<div class="font-headline-sm text-headline-sm text-primary font-bold">€1,480,000</div>
<div class="font-tabular-sm text-tabular-sm text-secondary">8,222 €/m²</div>
</div>
</div>
<!-- Oferta 2 -->
<div class="p-3.5 bg-surface-container-low rounded-lg border border-outline-variant flex items-center justify-between">
<div>
<div class="flex items-center gap-2">
<span class="font-label-md text-label-md text-on-surface font-bold">Calle Eduardo Dato</span>
<span class="px-1.5 py-0.5 rounded bg-surface-container-high text-[11px] font-label-sm text-secondary">Piso · 165 m²</span>
<span class="px-1.5 py-0.5 rounded bg-amber-50 text-amber-800 text-[11px] font-label-sm font-semibold">En ajuste de precio (-4%)</span>
</div>
<p class="font-body-sm text-body-sm text-secondary mt-0.5">62 días publicado · Fotocasa · Bajada de €1.38M a €1.32M</p>
</div>
<div class="text-right">
<div class="font-headline-sm text-headline-sm text-primary font-bold">€1,320,000</div>
<div class="font-tabular-sm text-tabular-sm text-secondary">8,000 €/m²</div>
</div>
</div>
</div>
</div>
<!-- CARD 3: Factores de Ponderación Algorítmica Aplicados por la IA -->
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 shadow-sm">
<div class="flex items-center justify-between pb-4 border-b border-outline-variant">
<div class="flex items-center gap-2.5">
<span class="material-symbols-outlined text-primary text-[22px]" data-icon="tune">tune</span>
<div>
<h2 class="font-headline-sm text-headline-sm text-primary">Factores de Ponderación Algorítmica</h2>
<p class="font-label-sm text-label-sm text-secondary">Desglose analítico de variables específicas del activo sobre la media de zona</p>
</div>
</div>
<span class="font-label-sm text-label-sm text-secondary font-semibold">Base Media Zona: 7,200 €/m²</span>
</div>
<div class="mt-4 space-y-3">
<!-- Factor 1: Terraza -->
<div class="flex items-center justify-between p-3 rounded-lg bg-surface-container-low border border-outline-variant">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-amber-600 text-[20px]" data-icon="deck">deck</span>
<div>
<div class="font-label-md text-label-md text-on-surface font-semibold">Terraza Privada 35 m² con Orientación Sur</div>
<div class="font-body-sm text-body-sm text-secondary">Activo singular escaso en Almagro central</div>
</div>
</div>
<div class="flex items-center gap-3">
<span class="px-2 py-0.5 rounded bg-surface-container-high text-label-sm font-label-sm text-on-surface font-semibold">Alta Demanda</span>
<span class="font-tabular-md text-tabular-md font-bold text-emerald-700">+8.5% (+€115,000)</span>
</div>
</div>
<!-- Factor 2: Reforma -->
<div class="flex items-center justify-between p-3 rounded-lg bg-surface-container-low border border-outline-variant">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-emerald-700 text-[20px]" data-icon="handyman">handyman</span>
<div>
<div class="font-label-md text-label-md text-on-surface font-semibold">Estado de Conservación: Reforma Integral de Lujo (2023)</div>
<div class="font-body-sm text-body-sm text-secondary">Aislamiento acústico, climatización por aerotermia y carpintería de roble</div>
</div>
</div>
<div class="flex items-center gap-3">
<span class="px-2 py-0.5 rounded bg-surface-container-high text-label-sm font-label-sm text-on-surface font-semibold">Passivhaus Ready</span>
<span class="font-tabular-md text-tabular-md font-bold text-emerald-700">+12.0% (+€155,000)</span>
</div>
</div>
<!-- Factor 3: CEE -->
<div class="flex items-center justify-between p-3 rounded-lg bg-surface-container-low border border-outline-variant">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-blue-600 text-[20px]" data-icon="bolt">bolt</span>
<div>
<div class="font-label-md text-label-md text-on-surface font-semibold">Eficiencia Energética (Etiqueta CEE B vs Media Sectorial E)</div>
<div class="font-body-sm text-body-sm text-secondary">Consumo anual 42 kWh/m² · Reducción gasto suministros</div>
</div>
</div>
<div class="flex items-center gap-3">
<span class="px-2 py-0.5 rounded bg-surface-container-high text-label-sm font-label-sm text-on-surface font-semibold">RD 390/2021</span>
<span class="font-tabular-md text-tabular-md font-bold text-emerald-700">+3.5% (+€48,000)</span>
</div>
</div>
<!-- Factor 4: Planta 6a -->
<div class="flex items-center justify-between p-3 rounded-lg bg-surface-container-low border border-outline-variant">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-purple-600 text-[20px]" data-icon="wb_sunny">wb_sunny</span>
<div>
<div class="font-label-md text-label-md text-on-surface font-semibold">Planta 6ª Exterior con 2 Ascensores</div>
<div class="font-body-sm text-body-sm text-secondary">Luminosidad sin obstáculos frente a arbolado urbano</div>
</div>
</div>
<div class="flex items-center gap-3">
<span class="px-2 py-0.5 rounded bg-surface-container-high text-label-sm font-label-sm text-on-surface font-semibold">Luminosidad Óptima</span>
<span class="font-tabular-md text-tabular-md font-bold text-emerald-700">+5.0% (+€68,000)</span>
</div>
</div>
<!-- Factor 5: ITE -->
<div class="flex items-center justify-between p-3 rounded-lg bg-surface-container-low border border-outline-variant">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-secondary text-[20px]" data-icon="apartment">apartment</span>
<div>
<div class="font-label-md text-label-md text-on-surface font-semibold">Finca Clásica de 1955 con ITE Favorable</div>
<div class="font-body-sm text-body-sm text-secondary">Portal representativo, conserje físico, sin derramas aprobadas</div>
</div>
</div>
<div class="flex items-center gap-3">
<span class="px-2 py-0.5 rounded bg-surface-container-high text-label-sm font-label-sm text-secondary font-semibold">Auditado</span>
<span class="font-tabular-md text-tabular-md font-bold text-secondary">Factor Neutro (0.0%)</span>
</div>
</div>
</div>
</div>
</div>
<!-- ===================================================================== -->
<!-- RIGHT COLUMN: Catastro Oficial & Redactor de Textos IA (approx 38%)   -->
<!-- ===================================================================== -->
<div class="lg:col-span-5 space-y-6">
<!-- CARD 1: Ficha Oficial de Catastro -->
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 shadow-sm">
<div class="flex items-center justify-between pb-4 border-b border-outline-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[22px]" data-icon="assured_workload">assured_workload</span>
<div>
<h2 class="font-headline-sm text-headline-sm text-primary">Ficha Oficial de Catastro</h2>
<p class="font-label-sm text-label-sm text-secondary">Sede Electrónica de la D.G. de Catastro (Ministerio de Hacienda)</p>
</div>
</div>
<a class="text-label-sm font-label-sm text-primary font-semibold hover:underline flex items-center gap-1" href="https://www.sedecatastro.gob.es" target="_blank">
<span>Sede Electrónica</span>
<span class="material-symbols-outlined text-[14px]" data-icon="open_in_new">open_in_new</span>
</a>
</div>
<!-- Cadastral Attributes Grid -->
<div class="mt-4 space-y-3.5">
<!-- Ref Catastral Box -->
<div class="p-3 bg-surface-container-low rounded-lg border border-outline-variant">
<div class="text-label-sm font-label-sm text-secondary mb-1">REFERENCIA CATASTRAL (20 CARACTERES)</div>
<div class="flex items-center justify-between">
<span class="font-catastro font-bold text-primary text-body-lg tracking-wider" id="refCatastralText">8492014VK4789B0001</span>
<button class="p-1.5 hover:bg-surface-container-high rounded text-secondary hover:text-primary transition-colors" onclick="copiarRef()" title="Copiar referencia">
<span class="material-symbols-outlined text-[18px]" data-icon="content_copy">content_copy</span>
</button>
</div>
</div>
<!-- Two Column Details -->
<div class="grid grid-cols-2 gap-3">
<div class="p-3 bg-surface-container-low rounded-lg border border-outline-variant">
<span class="font-label-sm text-label-sm text-secondary block">Superficie Construida</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold">185 m²</span>
<span class="text-[11px] text-secondary block mt-0.5">160 m² vivienda + 25 m² comunes</span>
</div>
<div class="p-3 bg-surface-container-low rounded-lg border border-outline-variant">
<span class="font-label-sm text-label-sm text-secondary block">Año Construcción / ITE</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold">1955</span>
<span class="text-[11px] text-emerald-700 block mt-0.5 font-semibold">ITE Favorable (2021)</span>
</div>
</div>
<div class="p-3 bg-surface-container-low rounded-lg border border-outline-variant space-y-2">
<div class="flex justify-between items-center text-body-sm">
<span class="text-secondary font-label-sm">Localización:</span>
<span class="font-medium text-on-surface text-right">Cl Almagro 24 Pl:06 Pt:B 28010 Madrid</span>
</div>
<div class="flex justify-between items-center text-body-sm">
<span class="text-secondary font-label-sm">Uso Principal:</span>
<span class="font-medium text-on-surface">Residencial / Colectivo</span>
</div>
<div class="flex justify-between items-center text-body-sm">
<span class="text-secondary font-label-sm">Coeficiente Participación:</span>
<span class="font-tabular-sm text-tabular-sm text-on-surface font-semibold">4.85% en régimen horizontal</span>
</div>
</div>
<!-- Valor de Referencia Oficial de Catastro -->
<div class="p-3.5 bg-amber-50/70 border border-amber-200/80 rounded-lg">
<div class="flex items-center justify-between">
<div>
<span class="font-label-sm text-label-sm text-amber-900 font-bold block uppercase">Valor de Referencia Catastral Oficial</span>
<span class="font-headline-sm text-headline-sm text-amber-950 font-bold">€1,042,000</span>
</div>
<span class="material-symbols-outlined text-amber-800 text-[24px]" data-icon="info">info</span>
</div>
<p class="text-[11px] text-amber-900 mt-1.5 leading-snug">
                Base imponible mínima legal fijada por Hacienda para liquidación del Impuesto de Transmisiones Patrimoniales (ITP / AJD) en la Comunidad de Madrid.
              </p>
</div>
</div>
</div>
<!-- CARD 2: Redactor de Anuncios Inmobiliarios con IA (Copywriting) -->
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 shadow-sm">
<div class="flex items-center justify-between pb-3 border-b border-outline-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[22px]" data-icon="auto_awesome">auto_awesome</span>
<div>
<h2 class="font-headline-sm text-headline-sm text-primary">Redactor Comercial con IA</h2>
<p class="font-label-sm text-label-sm text-secondary">Generación de copywriting para portales y dossier</p>
</div>
</div>
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-label-sm text-secondary font-semibold">GPT-4 Real Estate</span>
</div>
<!-- Tone Selector Tabs -->
<div class="mt-4">
<label class="font-label-sm text-label-sm text-secondary font-semibold block mb-1.5 uppercase">Tono del Anuncio:</label>
<div class="flex items-center gap-2">
<button class="px-3 py-1.5 rounded-lg text-label-md font-label-md bg-primary text-on-primary font-semibold transition-all">
                Editorial de Lujo
              </button>
<button class="px-3 py-1.5 rounded-lg text-label-md font-label-md bg-surface-container-low border border-outline-variant text-secondary hover:text-on-surface hover:bg-surface-container transition-all">
                Inversor Patrimonial
              </button>
<button class="px-3 py-1.5 rounded-lg text-label-md font-label-md bg-surface-container-low border border-outline-variant text-secondary hover:text-on-surface hover:bg-surface-container transition-all">
                Familiar
              </button>
</div>
</div>
<!-- Generated Content Container -->
<div class="mt-4 space-y-3">
<div>
<label class="font-label-sm text-label-sm text-secondary font-semibold block mb-1 uppercase">Titular Recomendado:</label>
<div class="p-3 bg-surface-container-low rounded-lg border border-outline-variant font-headline-sm text-headline-sm text-on-surface">
                “Ático Dúplex de Autor con Terraza Panorámica en el Corazón Clásico de Almagro”
              </div>
</div>
<div>
<label class="font-label-sm text-label-sm text-secondary font-semibold block mb-1 uppercase">Cuerpo de Texto Comercial:</label>
<div class="p-3.5 bg-surface-container-low rounded-lg border border-outline-variant text-body-sm text-on-surface leading-relaxed max-h-48 overflow-y-auto font-normal italic select-all" id="aiListingCopy">
                “En una de las calles más aristocráticas y señoriales de Chamberí, este ático dúplex combina la prestancia de una finca clásica de 1955 con una reforma integral de vanguardia de calidades superlativas. Con 185 m² construidos, su salón bañado en luz conecta directamente con una espectacular terraza privativa de 35 m² orientada al mediodía con vistas despejadas a las copas de los árboles de Almagro. Certificación energética B, climatización invisible por aerotermia y máxima tranquilidad a escasos metros de la Glorieta de Rubén Darío.”
              </div>
</div>
</div>
<!-- Copywriting Action Buttons -->
<div class="mt-4 pt-3 border-t border-outline-variant flex flex-col sm:flex-row items-center gap-2.5">
<button class="w-full sm:flex-1 py-2 px-3 bg-surface-container-lowest border border-outline-variant hover:bg-surface-container-low text-on-surface rounded-lg text-label-md font-label-md flex items-center justify-center gap-2 transition-colors" id="btnCopiarCopy" onclick="copiarTextoAnuncio()">
<span class="material-symbols-outlined text-[18px] text-secondary" data-icon="content_copy">content_copy</span>
<span>Copiar Texto para Portales</span>
</button>
<button class="w-full sm:w-auto py-2 px-3 bg-surface-container-lowest border border-outline-variant hover:bg-surface-container-low text-on-surface rounded-lg text-label-md font-label-md flex items-center justify-center gap-1.5 transition-colors">
<span class="material-symbols-outlined text-[18px] text-secondary" data-icon="refresh">refresh</span>
<span>Regenerar con IA</span>
</button>
</div>
</div>
</div>
</div>
</div>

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

<div class="max-w-[1600px] mx-auto space-y-6">
<!-- Breadcrumb & Status Row -->
<div class="flex flex-col gap-2">
<nav aria-label="Ruta de navegación" class="flex items-center gap-2 font-label-sm text-label-sm text-secondary">
<span>Expedientes Legales</span>
<span class="text-outline">/</span>
<span>Arrendamientos Urbanos</span>
<span class="text-outline">/</span>
<span class="font-semibold text-primary">EXP-ALQ-2026-088</span>
</nav>
<!-- Expedient Title & Top Action Bar -->
<div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 pt-1">
<div>
<div class="flex flex-wrap items-center gap-3">
<h1 class="font-headline-lg text-headline-lg font-semibold text-primary tracking-tight">
                Expediente de Arrendamiento: Piso de Diseño en Recoletos
              </h1>
<!-- Domain Status Badges -->
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] font-label-sm text-label-sm uppercase">
<span class="material-symbols-outlined text-[15px]" data-icon="check_circle">check_circle</span>
                CONTRATO LAU FIRMADO
              </span>
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-[#EFF6FF] text-[#1E40AF] border border-[#BFDBFE] font-label-sm text-label-sm uppercase">
<span class="material-symbols-outlined text-[15px]" data-icon="verified">verified</span>
                SOLVENCIA: APROBADA 100%
              </span>
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A] font-label-sm text-label-sm uppercase">
<span class="material-symbols-outlined text-[15px]" data-icon="hourglass_top">hourglass_top</span>
                FIANZA IVIMA EN TRÁMITE
              </span>
</div>
<p class="font-body-md text-body-md text-secondary mt-1 flex items-center gap-2">
<span class="material-symbols-outlined text-outline" data-icon="location_on">location_on</span>
              Calle de Claudio Coello 34, 4º Ext, 28001 Madrid · Ref: REF-REC-042 · 
              <span class="inline-flex items-center gap-1 bg-surface-container px-1.5 py-0.5 rounded border border-outline-variant font-tabular-sm text-tabular-sm">
                CEE: Etiqueta B (45 kWh/m²a)
              </span>
</p>
</div>
<!-- Title Actions -->
<div class="flex flex-wrap items-center gap-2.5">
<button wire:click="downloadContract" type="button" class="flex items-center gap-1.5 px-3 py-2 rounded bg-surface-container-lowest border border-outline-variant hover:bg-surface-container-low text-primary font-label-md text-label-md transition-colors duration-150" type="button"><span class="material-symbols-outlined" data-icon="description">description</span><span>Descargar Contrato Firmado</span></button>
<button wire:click="downloadIvimaReceipt" type="button" class="flex items-center gap-1.5 px-3 py-2 rounded bg-surface-container-lowest border border-outline-variant hover:bg-surface-container-low text-primary font-label-md text-label-md transition-colors duration-150" type="button"><span class="material-symbols-outlined" data-icon="receipt_long">receipt_long</span><span>Resguardo Fianza IVIMA</span></button>
<button class="flex items-center gap-1.5 px-4 py-2 rounded bg-primary text-on-primary hover:bg-surface-container-high hover:text-primary border border-primary transition-colors duration-150 font-label-md text-label-md shadow-sm" type="button">
<span class="material-symbols-outlined text-emerald-400" data-icon="key">key</span>
<span>Confirmar Entrega de Llaves</span>
</button>
</div>
</div>
</div>
<!-- ================= FINANCIAL SUMMARY BANNER ================= -->
<section aria-label="Resumen Económico del Arrendamiento" class="bg-surface-container-lowest rounded border border-outline-variant p-4 shadow-sm">
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 divide-y sm:divide-y-0 sm:divide-x divide-outline-variant">
<!-- Metric 1: Renta Mensual -->
<div class="flex items-start gap-3.5 pt-2 sm:pt-0 sm:px-3 first:pl-0">
<div class="w-10 h-10 rounded bg-surface-container flex items-center justify-center text-primary shrink-0 border border-outline-variant">
<span class="material-symbols-outlined" data-icon="euro">euro</span>
</div>
<div>
<span class="font-label-sm text-label-sm uppercase text-secondary block">Renta Mensual</span>
<span class="font-headline-sm text-headline-sm font-semibold text-primary block">€4,200.00 / mes</span>
<span class="font-tabular-sm text-tabular-sm text-secondary block mt-0.5">Vencimiento del 1 al 5</span>
</div>
</div>
<!-- Metric 2: Fianza Legal Obligatoria -->
<div class="flex items-start gap-3.5 pt-3 sm:pt-0 sm:px-3">
<div class="w-10 h-10 rounded bg-[#FEF3C7] text-[#92400E] flex items-center justify-center shrink-0 border border-[#FDE68A]">
<span class="material-symbols-outlined" data-icon="account_balance">account_balance</span>
</div>
<div>
<span class="font-label-sm text-label-sm uppercase text-secondary block">Fianza Legal (1 mes)</span>
<span class="font-headline-sm text-headline-sm font-semibold text-primary block">€4,200.00</span>
<span class="font-tabular-sm text-tabular-sm text-[#92400E] font-medium block mt-0.5">Custodiada en agencia</span>
</div>
</div>
<!-- Metric 3: Garantía Adicional -->
<div class="flex items-start gap-3.5 pt-3 sm:pt-0 sm:px-3">
<div class="w-10 h-10 rounded bg-surface-container flex items-center justify-center text-primary shrink-0 border border-outline-variant">
<span class="material-symbols-outlined" data-icon="shield">shield</span>
</div>
<div>
<span class="font-label-sm text-label-sm uppercase text-secondary block">Garantía Adicional (2 meses)</span>
<span class="font-headline-sm text-headline-sm font-semibold text-primary block">€8,400.00</span>
<span class="font-tabular-sm text-tabular-sm text-secondary block mt-0.5">Depósito en Escrow</span>
</div>
</div>
<!-- Metric 4: Honorarios Agencia -->
<div class="flex items-start gap-3.5 pt-3 sm:pt-0 sm:px-3">
<div class="w-10 h-10 rounded bg-[#ECFDF5] text-[#065F46] flex items-center justify-center shrink-0 border border-[#A7F3D0]">
<span class="material-symbols-outlined" data-icon="verified">verified</span>
</div>
<div>
<span class="font-label-sm text-label-sm uppercase text-secondary block">Honorarios Agencia</span>
<span class="font-headline-sm text-headline-sm font-semibold text-primary block">€4,200.00 + IVA</span>
<span class="font-tabular-sm text-tabular-sm text-[#065F46] font-medium block mt-0.5">Liquidado formalmente</span>
</div>
</div>
</div>
</section>
<!-- ================= 2-COLUMN DOSSIER WORKSPACE ================= -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
<!-- ================= LEFT COLUMN: SOLVENCIA Y CONTRATACIÓN (55%) ================= -->
<div class="lg:col-span-7 space-y-6">
<!-- CARD 1: Estudio de Solvencia del Inquilino y Filtro de Morosidad -->
<div class="bg-surface-container-lowest rounded border border-outline-variant overflow-hidden shadow-sm">
<div class="border-b border-outline-variant px-5 py-3.5 bg-surface-container-low flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary" data-icon="fact_check">fact_check</span>
<h2 class="font-headline-sm text-headline-sm font-semibold text-primary">
                  Estudio de Solvencia del Inquilino y Filtro de Morosidad
                </h2>
</div>
<span class="font-label-sm text-label-sm bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] px-2 py-0.5 rounded font-semibold">
                SCORING ÓPTIMO: 98/100
              </span>
</div>
<div class="p-5 space-y-5">
<!-- Tenant Profile Header Card -->
<div class="p-4 rounded bg-surface-container border border-outline-variant flex items-start gap-4">
<div class="w-12 h-12 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-bold text-lg shrink-0">
                  DT
                </div>
<div class="flex-1">
<div class="flex items-center justify-between">
<div>
<h3 class="font-headline-sm text-headline-sm font-semibold text-primary">D. David Thorne</h3>
<p class="font-body-sm text-body-sm text-secondary">Directivo multinacional tecnológica · Sector FinTech Madrid</p>
</div>
<span class="inline-flex items-center gap-1 font-label-sm text-label-sm bg-[#ECFDF5] text-[#065F46] px-2 py-0.5 rounded border border-[#A7F3D0]">
<span class="material-symbols-outlined text-sm" data-icon="check">check</span>
                      Identidad Verificada
                    </span>
</div>
<div class="mt-2 pt-2 border-t border-outline-variant/60 grid grid-cols-2 gap-2 font-tabular-sm text-tabular-sm">
<div><span class="text-secondary">NIE:</span> <span class="font-mono text-primary font-medium">Y-8912450-K</span> (Cotejado Pasaporte UK)</div>
<div><span class="text-secondary">Antigüedad laboral:</span> <span class="text-primary font-medium">6 años continuados</span></div>
</div>
</div>
</div>
<!-- Solvency Metrics Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<!-- Metric 1: Ingresos -->
<div class="p-3.5 rounded border border-outline-variant bg-surface-bright">
<div class="flex items-center justify-between text-secondary">
<span class="font-label-sm text-label-sm uppercase">Ingresos Netos Justificados</span>
<span class="material-symbols-outlined text-outline" data-icon="payments">payments</span>
</div>
<span class="font-headline-sm text-headline-sm font-semibold text-primary block mt-1">€18,500.00 / mes</span>
<p class="font-body-sm text-body-sm text-secondary mt-1">
                    Contrato indefinido alta dirección + 3 últimas nóminas aportadas + IRPF mod. 100.
                  </p>
</div>
<!-- Metric 2: Ratio de Esfuerzo -->
<div class="p-3.5 rounded border border-outline-variant bg-surface-bright">
<div class="flex items-center justify-between text-secondary">
<span class="font-label-sm text-label-sm uppercase">Ratio de Esfuerzo Financiero</span>
<span class="material-symbols-outlined text-outline" data-icon="speed">speed</span>
</div>
<div class="flex items-baseline gap-2 mt-1">
<span class="font-headline-sm text-headline-sm font-semibold text-[#065F46]">22.7%</span>
<span class="font-label-sm text-label-sm text-secondary">(Umbral prudencial: 35%)</span>
</div>
<p class="font-body-sm text-body-sm text-secondary mt-1">
                    Excelente margen de liquidez disponible tras repercusión de renta pactada.
                  </p>
</div>
</div>
<!-- Scoring & Risk Files Breakdown -->
<div class="p-3.5 rounded border border-outline-variant bg-surface-container-low space-y-3">
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-emerald-700 mt-0.5" data-icon="security">security</span>
<div class="flex-1">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-primary font-semibold">Scoring Aseguradora de Alquiler e Impago (ARAG / DAS)</span>
<span class="font-tabular-sm text-tabular-sm text-[#065F46] font-semibold">98 / 100 (Aprobado)</span>
</div>
<p class="font-body-sm text-body-sm text-secondary mt-0.5">
                      Póliza aprobada de forma directa sin requerir avalista bancario adicional ni fiador solidario.
                    </p>
</div>
</div>
<div class="flex items-start gap-3 pt-2 border-t border-outline-variant/60">
<span class="material-symbols-outlined text-emerald-700 mt-0.5" data-icon="search_check">search_check</span>
<div class="flex-1">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-primary font-semibold">Ficheros de Morosidad (ASNEF, Experian, FIM)</span>
<span class="font-tabular-sm text-tabular-sm text-[#065F46] font-semibold">0 Incidencias Registradas</span>
</div>
<p class="font-body-sm text-body-sm text-secondary mt-0.5">
                      Certificado de solvencia sin anotaciones negativas expedido telemáticamente el 24/10/2026.
                    </p>
</div>
</div>
</div>
<!-- Landlord Validation Notice -->
<div class="p-3 rounded border border-outline-variant bg-surface-container flex items-center justify-between">
<div class="flex items-center gap-2.5">
<span class="material-symbols-outlined text-primary" data-icon="fingerprint">fingerprint</span>
<div>
<span class="font-label-md text-label-md text-primary font-semibold">Validación y Consentimiento del Propietario</span>
<p class="font-body-sm text-body-sm text-secondary">D. Fernando Gómez-Pardo autorizó formalmente el perfil vía firma OTP</p>
</div>
</div>
<span class="font-tabular-sm text-tabular-sm text-primary font-medium px-2 py-0.5 bg-surface-container-lowest rounded border border-outline-variant">
                  26/10/2026 18:42
                </span>
</div>
</div>
</div>
<!-- CARD 2: Contrato de Arrendamiento Residencial (LAU) -->
<div class="bg-surface-container-lowest rounded border border-outline-variant overflow-hidden shadow-sm">
<div class="border-b border-outline-variant px-5 py-3.5 bg-surface-container-low flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary" data-icon="gavel">gavel</span>
<h2 class="font-headline-sm text-headline-sm font-semibold text-primary">
                  Contrato de Arrendamiento Residencial (Conforme a la LAU y Ley 12/2023)
                </h2>
</div>
<span class="font-label-sm text-label-sm bg-surface-container text-primary border border-outline-variant px-2 py-0.5 rounded font-mono">
                REG-LAU-2026-MAD
              </span>
</div>
<div class="p-5 space-y-4">
<!-- Contract Metadata Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div class="p-3 rounded border border-outline-variant bg-surface-bright space-y-1">
<span class="font-label-sm text-label-sm uppercase text-secondary">Modalidad Contractual</span>
<p class="font-body-md text-body-md text-primary font-medium">Arrendamiento de Vivienda Habitual</p>
<p class="font-body-sm text-body-sm text-secondary">Sujeto con carácter preceptivo a la Ley de Arrendamientos Urbanos.</p>
</div>
<div class="p-3 rounded border border-outline-variant bg-surface-bright space-y-1">
<span class="font-label-sm text-label-sm uppercase text-secondary">Duración y Prórrogas</span>
<p class="font-body-md text-body-md text-primary font-medium">5 años obligatorios (Art. 9 LAU)</p>
<p class="font-body-sm text-body-sm text-secondary">Prórroga legal tácita de 3 años adicionales · Efectos: 01/11/2026.</p>
</div>
<div class="p-3 rounded border border-outline-variant bg-surface-bright space-y-1">
<span class="font-label-sm text-label-sm uppercase text-secondary">Renta Pactada y Forma de Pago</span>
<p class="font-headline-sm text-headline-sm font-semibold text-primary">€4,200.00 / mes</p>
<p class="font-body-sm text-body-sm text-secondary">Transferencia dentro de los primeros 5 días naturales del mes.</p>
</div>
<div class="p-3 rounded border border-outline-variant bg-surface-bright space-y-1">
<span class="font-label-sm text-label-sm uppercase text-secondary">Cláusula de Actualización de Renta</span>
<p class="font-body-md text-body-md text-primary font-medium">Tope legal anual IRAV / IPC</p>
<p class="font-body-sm text-body-sm text-secondary">Revisión en el mes 12 conforme al índice oficial publicado por el INE.</p>
</div>
</div>
<!-- Cargas y Suministros Breakdown -->
<div class="border border-outline-variant rounded p-4 bg-surface-container space-y-3">
<h3 class="font-label-md text-label-md text-primary font-semibold flex items-center gap-2">
<span class="material-symbols-outlined text-outline" data-icon="tune">tune</span>
                  Pactos Expresos sobre Cargas, Impuestos y Suministros
                </h3>
<div class="grid grid-cols-1 md:grid-cols-2 gap-3 font-body-sm text-body-sm">
<div class="p-2.5 bg-surface-container-lowest rounded border border-outline-variant">
<span class="font-semibold text-primary block">Comunidad e Impuesto IBI:</span>
<span class="text-secondary">Soportados íntegramente por la parte arrendadora (propiedad).</span>
</div>
<div class="p-2.5 bg-surface-container-lowest rounded border border-outline-variant">
<span class="font-semibold text-primary block">Tasa de Basuras y Vados:</span>
<span class="text-secondary">Repercusión conforme a cuota trimestral Ayuntamiento de Madrid.</span>
</div>
<div class="p-2.5 bg-surface-container-lowest rounded border border-outline-variant md:col-span-2">
<span class="font-semibold text-primary block">Suministros Domiciliarios:</span>
<span class="text-secondary">
                      Electricidad (Iberdrola Clientes), Agua (Canal de Isabel II), Gas Natural y Conexión de Fibra Simétrica 1Gb. Gestoría tramita el cambio directo de domiciliación bancaria al arrendatario.
                    </span>
</div>
</div>
</div>
<!-- Legal Disclaimer Banner -->
<div class="flex items-center gap-3 p-3 bg-surface-container rounded border border-outline-variant font-body-sm text-body-sm text-secondary">
<span class="material-symbols-outlined text-primary" data-icon="policy">policy</span>
<span>Cláusulas redactadas y supervisadas por la Asesoría Jurídica del Colegio de Administradores de Fincas y COAPI Madrid conforme al Real Decreto-ley 7/2019.</span>
</div>
</div>
</div>
</div>
<!-- ================= RIGHT COLUMN: IVIMA, INVENTARIO Y SEGUROS (45%) ================= -->
<div class="lg:col-span-5 space-y-6">
<!-- CARD 1: Depósito Legal de Fianza en el IVIMA -->
<div class="bg-surface-container-lowest rounded border border-outline-variant overflow-hidden shadow-sm">
<div class="border-b border-outline-variant px-5 py-3.5 bg-surface-container-low flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary" data-icon="account_balance">account_balance</span>
<h2 class="font-headline-sm text-headline-sm font-semibold text-primary">
                  Depósito Legal de Fianza en el IVIMA
                </h2>
</div>
<span class="font-label-sm text-label-sm bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A] px-2 py-0.5 rounded font-semibold">
                TRÁMITE TELEMÁTICO
              </span>
</div>
<div class="p-5 space-y-4">
<!-- Regulatory header info -->
<div class="p-3 bg-surface-container rounded border border-outline-variant flex items-start gap-3">
<span class="material-symbols-outlined text-[#92400E] mt-0.5" data-icon="info">info</span>
<div class="font-body-sm text-body-sm">
<span class="font-semibold text-primary block">Instituto de la Vivienda de Madrid (Comunidad de Madrid)</span>
<span class="text-secondary block">Decreto 181/1996 · Régimen General Telemático de Depósito de Fianzas.</span>
</div>
</div>
<!-- IVIMA Financial Values -->
<div class="space-y-2.5 font-tabular-sm text-tabular-sm">
<div class="flex items-center justify-between p-2.5 bg-surface-bright rounded border border-outline-variant">
<span class="text-secondary">Fianza Legal Obligatoria (1 mes):</span>
<span class="font-headline-sm text-headline-sm font-semibold text-primary">€4,200.00</span>
</div>
<div class="flex items-center justify-between p-2.5 bg-surface-bright rounded border border-outline-variant">
<span class="text-secondary">Garantía Complementaria (Art. 36.5 LAU):</span>
<span class="font-headline-sm text-headline-sm font-semibold text-primary">€8,400.00</span>
</div>
<div class="flex items-center justify-between p-2.5 bg-surface-bright rounded border border-outline-variant">
<span class="text-secondary">Custodia de Fondos de Garantía:</span>
<span class="font-medium text-primary">Cuenta Fiduciaria Segregada</span>
</div>
</div>
<!-- Filing Deadlines & Reference -->
<div class="p-3 bg-[#FFFBEB] rounded border border-[#FDE68A] space-y-1.5 font-body-sm text-body-sm">
<div class="flex items-center justify-between">
<span class="font-semibold text-[#92400E] flex items-center gap-1">
<span class="material-symbols-outlined text-sm" data-icon="schedule">schedule</span>
                    Plazo Límite de Ingreso:
                  </span>
<span class="font-mono font-semibold text-[#92400E]">30/11/2026 (30 días hábiles)</span>
</div>
<div class="flex items-center justify-between text-secondary">
<span>Código Solicitud Telemática:</span>
<span class="font-mono text-primary font-medium">SOL-IVIMA-2026-94819</span>
</div>
<p class="text-[11px] text-[#92400E] pt-1 border-t border-[#FDE68A]/60">
                  Pendiente de asignación de NRC bancario de liquidación y Código Registral Definitivo tras ingreso.
                </p>
</div>
<!-- IVIMA Action Button -->
<button class="w-full flex items-center justify-center gap-2 py-2 px-4 rounded bg-primary text-on-primary hover:bg-neutral-800 transition-colors duration-150 font-label-md text-label-md shadow-sm" type="button">
<span class="material-symbols-outlined text-white" data-icon="send">send</span>
<span>Tramitar Modelo Telemático IVIMA</span>
</button>
</div>
</div>
<!-- CARD 2: Acta de Entrega de Llaves e Inventario Fotográfico -->
<div class="bg-surface-container-lowest rounded border border-outline-variant overflow-hidden shadow-sm">
<div class="border-b border-outline-variant px-5 py-3.5 bg-surface-container-low flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary" data-icon="inventory_2">inventory_2</span>
<h2 class="font-headline-sm text-headline-sm font-semibold text-primary">
                  Inventario y Entrega de Llaves
                </h2>
</div>
<span class="font-label-sm text-label-sm bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] px-2 py-0.5 rounded font-semibold">
                36 FOTOS ADJUNTAS
              </span>
</div>
<div class="p-5 space-y-4">
<!-- Verification Notice -->
<div class="flex items-center justify-between p-2.5 bg-surface-container rounded border border-outline-variant font-body-sm text-body-sm">
<span class="text-secondary">Inspección conjunta:</span>
<span class="font-medium text-primary">30/10/2026 por Carlos Mendoza &amp; Inquilino</span>
</div>
<!-- Zone breakdown -->
<div class="space-y-2.5">
<div class="p-3 bg-surface-bright rounded border border-outline-variant space-y-1">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-primary font-semibold flex items-center gap-1.5">
<span class="material-symbols-outlined text-outline" data-icon="chair">chair</span>
                      Zona Salón Principal
                    </span>
<span class="font-label-sm text-label-sm text-[#065F46] bg-[#ECFDF5] px-1.5 py-0.2 rounded border border-[#A7F3D0]">Impecable</span>
</div>
<p class="font-body-sm text-body-sm text-secondary">
                    Sofá esquinero de diseño italiano en lino, mesa comedor de roble macizo y Smart TV OLED 75".
                  </p>
</div>
<div class="p-3 bg-surface-bright rounded border border-outline-variant space-y-1">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-primary font-semibold flex items-center gap-1.5">
<span class="material-symbols-outlined text-outline" data-icon="kitchen">kitchen</span>
                      Cocina y Electrodomésticos
                    </span>
<span class="font-label-sm text-label-sm text-[#065F46] bg-[#ECFDF5] px-1.5 py-0.2 rounded border border-[#A7F3D0]">Verificado Miele</span>
</div>
<p class="font-body-sm text-body-sm text-secondary">
                    Conjunto integral Miele (horno pirolítico, placa inducción, lavavajillas) + Vinoteca Liebherr con manuales.
                  </p>
</div>
<div class="p-3 bg-surface-bright rounded border border-outline-variant space-y-1">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-primary font-semibold flex items-center gap-1.5">
<span class="material-symbols-outlined text-outline" data-icon="bed">bed</span>
                      Dormitorios y Vestidores
                    </span>
<span class="font-label-sm text-label-sm text-[#065F46] bg-[#ECFDF5] px-1.5 py-0.2 rounded border border-[#A7F3D0]">A Estrenar</span>
</div>
<p class="font-body-sm text-body-sm text-secondary">
                    Colchones viscoelásticos nuevos con protectores precintados y carpintería artesanal a medida.
                  </p>
</div>
</div>
<!-- Keys Dotation -->
<div class="p-3 bg-surface-container rounded border border-outline-variant">
<span class="font-label-md text-label-md text-primary font-semibold block mb-1">Dotación de Llaves y Accesos Entregados:</span>
<ul class="font-body-sm text-body-sm text-secondary space-y-1 list-disc list-inside">
<li>3 juegos completos con bombín de alta seguridad antibumping.</li>
<li>2 mandos codificados de garaje con acceso a plaza nº 14.</li>
<li>1 tarjeta magnética de proximidad para portal representativo.</li>
</ul>
</div>
</div>
</div>
<!-- CARD 3: Pólizas de Seguro del Inmueble y Asistencia -->
<div class="bg-surface-container-lowest rounded border border-outline-variant overflow-hidden shadow-sm">
<div class="border-b border-outline-variant px-5 py-3.5 bg-surface-container-low flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary" data-icon="health_and_safety">health_and_safety</span>
<h2 class="font-headline-sm text-headline-sm font-semibold text-primary">
                  Pólizas de Seguro y Coberturas
                </h2>
</div>
<span class="font-label-sm text-label-sm bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] px-2 py-0.5 rounded font-semibold">
                COBERTURA 100%
              </span>
</div>
<div class="p-5 space-y-3">
<!-- Owner Insurance -->
<div class="p-3 bg-surface-bright rounded border border-outline-variant space-y-1">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-primary font-semibold">Seguro Continente (Propietario)</span>
<span class="font-tabular-sm text-tabular-sm font-mono text-secondary">Mapfre Platino Nº 481920-88</span>
</div>
<p class="font-body-sm text-body-sm text-secondary">
                  Cobertura 100% frente a siniestros por agua, incendio, daños estructurales y defensa jurídica arrendador.
                </p>
</div>
<!-- Tenant Insurance -->
<div class="p-3 bg-surface-bright rounded border border-outline-variant space-y-1">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-primary font-semibold">Seguro Contenido &amp; RC (Inquilino)</span>
<span class="font-tabular-sm text-tabular-sm font-mono text-secondary">Allianz Plus Nº 99214-B</span>
</div>
<p class="font-body-sm text-body-sm text-secondary">
                  Responsabilidad Civil cruzada de €300,000 frente a terceros y cobertura de €45,000 en enseres personales.
                </p>
</div>
</div>
</div>
</div>
</div>
</div>
</div>

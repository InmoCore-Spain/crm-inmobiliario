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

<!-- PAGE TITLE & CONTROLS -->
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 pb-6 mb-8 border-b border-outline-variant">
<div>
<div class="inline-flex items-center gap-1.5 px-2 py-0.5 mb-2 bg-surface-container border border-outline-variant rounded text-[10px] font-bold tracking-wider text-secondary uppercase">
<span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
          GESTIÓN FINANCIERA &amp; FACTURACIÓN OFICIAL
        </div>
<h1 class="font-headline-xl text-headline-xl font-bold text-primary tracking-tight">
          Gestión Económica, Honorarios y Comisiones
        </h1>
<p class="font-body-md text-body-md text-secondary mt-1 max-w-3xl">
          Control de rentabilidad de agencia, facturas oficiales de honorarios con IVA, liquidación a comerciales y comisiones compartidas MLS.
        </p>
</div>
<!-- Action Controls -->
<div class="flex items-center flex-wrap gap-2.5 shrink-0">
<select class="px-3 py-1.5 bg-surface-container-lowest border border-outline-variant text-body-sm font-body-sm text-on-surface rounded focus:outline-none focus:ring-1 focus:ring-primary">
<option>Ejercicio Fiscal: 2026</option>
<option>Ejercicio Fiscal: 2025</option>
</select>
<select class="px-3 py-1.5 bg-surface-container-lowest border border-outline-variant text-body-sm font-body-sm text-on-surface rounded focus:outline-none focus:ring-1 focus:ring-primary">
<option>Trimestre: 4T 2026</option>
<option>Trimestre: 3T 2026</option>
<option>Trimestre: 2T 2026</option>
<option>Trimestre: 1T 2026</option>
</select>
<button wire:click="liquidateCommissions" type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-surface-container-lowest border border-outline-variant hover:bg-surface-container-low text-on-surface rounded text-label-md font-label-md transition-colors shadow-sm"><span class="material-symbols-outlined text-sm">equalizer</span> Liquidar Comisiones</button>
<button wire:click="createInvoice" type="button" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-primary text-on-primary hover:bg-surface-tint border border-primary rounded text-label-md font-label-md transition-colors shadow-sm"><span class="material-symbols-outlined text-sm">add</span> Nueva Factura</button>
</div>
</div>
<!-- TOP FINANCIAL METRICS (4 CARDS GRID) -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
<!-- Card 1 -->
<div class="bg-surface-container-lowest p-5 rounded border border-outline-variant shadow-sm relative overflow-hidden">
<div class="flex items-center justify-between text-secondary mb-2">
<span class="font-label-md text-label-md font-medium">Honorarios Facturados (Año 2026)</span>
<span class="material-symbols-outlined text-primary text-xl">receipt_long</span>
</div>
<div class="font-headline-lg text-headline-lg font-bold text-primary tracking-tight">
          €482,400 <span class="text-xs font-normal text-secondary">+ IVA</span>
</div>
<div class="mt-2.5 flex items-center gap-2 text-label-sm font-label-sm">
<span class="inline-flex items-center text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded font-medium border border-emerald-200">
<span class="material-symbols-outlined text-xs mr-0.5">trending_up</span> +24.8%
          </span>
<span class="text-secondary">34 operaciones cerradas</span>
</div>
</div>
<!-- Card 2 -->
<div class="bg-surface-container-lowest p-5 rounded border border-outline-variant shadow-sm relative overflow-hidden">
<div class="flex items-center justify-between text-secondary mb-2">
<span class="font-label-md text-label-md font-medium">Previsión en Pipeline</span>
<span class="material-symbols-outlined text-primary text-xl">insights</span>
</div>
<div class="font-headline-lg text-headline-lg font-bold text-primary tracking-tight">
          €184,500 <span class="text-xs font-normal text-secondary">previstos</span>
</div>
<div class="mt-2.5 flex items-center gap-1.5 text-label-sm font-label-sm text-secondary">
<span class="w-2 h-2 rounded-full bg-amber-500"></span>
<span>6 operaciones en arras/notaría</span>
</div>
</div>
<!-- Card 3 -->
<div class="bg-surface-container-lowest p-5 rounded border border-outline-variant shadow-sm relative overflow-hidden">
<div class="flex items-center justify-between text-secondary mb-2">
<span class="font-label-md text-label-md font-medium">Cobros Pendientes Notaría</span>
<span class="material-symbols-outlined text-amber-700 text-xl">history_edu</span>
</div>
<div class="font-headline-lg text-headline-lg font-bold text-amber-800 tracking-tight">
          €70,200
        </div>
<div class="mt-2.5 text-label-sm font-label-sm text-secondary truncate">
          Ático Almagro (€43.5k) + Claudio Coello (€26.7k)
        </div>
</div>
<!-- Card 4 -->
<div class="bg-surface-container-lowest p-5 rounded border border-outline-variant shadow-sm relative overflow-hidden">
<div class="flex items-center justify-between text-secondary mb-2">
<span class="font-label-md text-label-md font-medium">Margen Neto de Agencia</span>
<span class="material-symbols-outlined text-primary text-xl">account_balance_wallet</span>
</div>
<div class="font-headline-lg text-headline-lg font-bold text-primary tracking-tight">
          68.5% <span class="font-headline-sm text-headline-sm text-secondary font-medium">€330,444</span>
</div>
<div class="mt-2.5 text-label-sm font-label-sm text-secondary">
          Neto tras comisiones de asesores y portales
        </div>
</div>
</div>
<!-- MAIN WORKSPACE: 2-COLUMN SPLIT (62% Left / 38% Right) -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
<!-- ================= LEFT COLUMN (approx 62% -> 7 cols) ================= -->
<div class="lg:col-span-7 space-y-6">
<!-- 1. LIQUIDACIÓN DE COMISIONES POR ASESOR -->
<section class="bg-surface-container-lowest rounded border border-outline-variant shadow-sm overflow-hidden">
<div class="px-5 py-4 border-b border-outline-variant flex items-center justify-between bg-surface-container-low">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary">groups</span>
<h2 class="font-headline-sm text-headline-sm font-semibold text-primary">
                Liquidación de Comisiones por Asesor Comercial (4T 2026)
              </h2>
</div>
<span class="text-label-sm font-label-sm px-2 py-0.5 bg-surface-container border border-outline-variant rounded text-secondary font-medium">
              3 Asesores Activos
            </span>
</div>
<div class="p-5 space-y-4">
<!-- Asesor 1: Carlos Mendoza -->
<div class="p-4 rounded border border-outline-variant bg-surface hover:border-outline transition-colors">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2.5">
<div>
<div class="flex items-center gap-2">
<span class="font-headline-sm text-headline-sm font-bold text-on-surface">Carlos Mendoza</span>
<span class="px-2 py-0.5 bg-surface-container text-secondary text-label-sm font-label-sm rounded font-medium border border-outline-variant">
                      Senior COAPI #2841
                    </span>
<span class="text-label-sm font-label-sm text-secondary">Split 50%</span>
</div>
<div class="text-body-sm font-body-sm text-secondary mt-0.5">
                    14 operaciones formalizadas · Honorarios generados: <span class="font-tabular-sm text-tabular-sm font-semibold text-on-surface">€248,000.00</span>
</div>
</div>
<div class="text-right">
<div class="text-label-sm font-label-sm text-secondary">Comisión Devengada:</div>
<div class="font-headline-sm text-headline-sm font-bold text-primary">€124,000.00</div>
</div>
</div>
<!-- Progress bar: Liquidados vs Pendientes -->
<div class="space-y-1.5 mb-3">
<div class="flex justify-between text-label-sm font-label-sm text-secondary">
<span>€98,000.00 Liquidados (79%)</span>
<span class="text-amber-700 font-medium">€26,000.00 Pendiente Notaría</span>
</div>
<div class="w-full bg-surface-container-high h-2 rounded overflow-hidden flex">
<div class="bg-primary h-full" style="width: 79%;"></div>
<div class="bg-amber-500 h-full" style="width: 21%;"></div>
</div>
</div>
<div class="flex items-center justify-between pt-2 border-t border-outline-variant">
<span class="text-body-sm font-body-sm text-secondary">Liquidación programada tras firma notarial del 5 Nov</span>
<button class="px-3 py-1 bg-primary text-on-primary hover:bg-surface-tint border border-primary rounded text-label-md font-label-md transition-colors shadow-sm">
                  Liquidar Periodo
                </button>
</div>
</div>
<!-- Asesor 2: Laura Santamaría -->
<div class="p-4 rounded border border-outline-variant bg-surface hover:border-outline transition-colors">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
<div>
<div class="flex items-center gap-2">
<span class="font-headline-sm text-headline-sm font-bold text-on-surface">Laura Santamaría</span>
<span class="px-2 py-0.5 bg-surface-container text-secondary text-label-sm font-label-sm rounded font-medium border border-outline-variant">
                      Residencial
                    </span>
<span class="text-label-sm font-label-sm text-secondary">Split 45%</span>
</div>
<div class="text-body-sm font-body-sm text-secondary mt-0.5">
                    11 operaciones · Honorarios generados: <span class="font-tabular-sm text-tabular-sm font-semibold text-on-surface">€132,000.00</span>
</div>
</div>
<div class="text-right">
<div class="text-label-sm font-label-sm text-secondary">Comisión Devengada:</div>
<div class="font-headline-sm text-headline-sm font-bold text-primary">€59,400.00</div>
</div>
</div>
<!-- Progress bar -->
<div class="space-y-1 mb-2">
<div class="flex justify-between text-label-sm font-label-sm text-secondary">
<span>100% Abonado</span>
<span class="text-emerald-700 font-semibold flex items-center gap-1">
<span class="material-symbols-outlined text-xs">check_circle</span> Al día
                  </span>
</div>
<div class="w-full bg-surface-container-high h-2 rounded overflow-hidden">
<div class="bg-primary h-full w-full"></div>
</div>
</div>
</div>
<!-- Asesor 3: Elena Prieto -->
<div class="p-4 rounded border border-outline-variant bg-surface hover:border-outline transition-colors">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
<div>
<div class="flex items-center gap-2">
<span class="font-headline-sm text-headline-sm font-bold text-on-surface">Elena Prieto</span>
<span class="px-2 py-0.5 bg-surface-container text-secondary text-label-sm font-label-sm rounded font-medium border border-outline-variant">
                      Lujo &amp; Alquiler
                    </span>
<span class="text-label-sm font-label-sm text-secondary">Split 40%</span>
</div>
<div class="text-body-sm font-body-sm text-secondary mt-0.5">
                    9 operaciones · Honorarios generados: <span class="font-tabular-sm text-tabular-sm font-semibold text-on-surface">€102,400.00</span>
</div>
</div>
<div class="text-right">
<div class="text-label-sm font-label-sm text-secondary">Comisión Devengada:</div>
<div class="font-headline-sm text-headline-sm font-bold text-primary">€40,960.00</div>
</div>
</div>
<div class="space-y-1 mb-1">
<div class="flex justify-between text-label-sm font-label-sm text-secondary">
<span>100% Abonado</span>
<span class="text-emerald-700 font-semibold flex items-center gap-1">
<span class="material-symbols-outlined text-xs">check_circle</span> Al día
                  </span>
</div>
<div class="w-full bg-surface-container-high h-2 rounded overflow-hidden">
<div class="bg-primary h-full w-full"></div>
</div>
</div>
</div>
</div>
</section>
<!-- 2. REGISTRO OFICIAL DE FACTURAS EMITIDAS -->
<section class="bg-surface-container-lowest rounded border border-outline-variant shadow-sm overflow-hidden">
<div class="px-5 py-4 border-b border-outline-variant flex items-center justify-between bg-surface-container-low">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary">receipt</span>
<div>
<h2 class="font-headline-sm text-headline-sm font-semibold text-primary">
                  Registro Oficial de Facturas Emitidas
                </h2>
<span class="text-body-sm font-body-sm text-secondary">Libro de Ingresos de Honorarios con Desglose de IVA (21%)</span>
</div>
</div>
<button class="text-body-sm font-body-sm text-primary hover:underline font-semibold flex items-center gap-1">
              Ver Libro Completo <span class="material-symbols-outlined text-sm">arrow_forward</span>
</button>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="border-b border-outline-variant bg-surface text-label-sm font-label-sm text-secondary">
<th class="py-2.5 px-4 font-semibold">Nº Factura</th>
<th class="py-2.5 px-3 font-semibold">Fecha</th>
<th class="py-2.5 px-3 font-semibold">Concepto / Operación</th>
<th class="py-2.5 px-3 font-semibold">Cliente / NIF</th>
<th class="py-2.5 px-3 font-semibold text-right">Base Imp.</th>
<th class="py-2.5 px-3 font-semibold text-right">IVA (21%)</th>
<th class="py-2.5 px-3 font-semibold text-right">Total</th>
<th class="py-2.5 px-4 font-semibold text-center">Estado</th>
<th class="py-2.5 px-3 font-semibold text-center">Acciones</th>
</tr>
</thead>
<tbody class="divide-y divide-outline-variant text-body-sm font-body-sm">
<!-- Row 1: Almagro -->
<tr class="hover:bg-surface-container-low transition-colors">
<td class="py-3 px-4 font-tabular-sm text-tabular-sm font-bold text-primary">FAC-2026-089</td>
<td class="py-3 px-3 text-secondary font-tabular-sm text-tabular-sm">31/10/2026</td>
<td class="py-3 px-3">
<div class="font-medium text-on-surface">Venta Ático Almagro</div>
<div class="text-[11px] text-secondary font-mono">REF-ALM-204</div>
</td>
<td class="py-3 px-3">
<div class="text-on-surface">D. Fernando Gómez-Pardo</div>
<div class="text-[11px] text-secondary font-mono">02891456-J</div>
</td>
<td class="py-3 px-3 text-right font-tabular-sm text-tabular-sm">€43,500.00</td>
<td class="py-3 px-3 text-right font-tabular-sm text-tabular-sm text-secondary">€9,135.00</td>
<td class="py-3 px-3 text-right font-tabular-sm text-tabular-sm font-bold text-primary">€52,635.00</td>
<td class="py-3 px-4 text-center">
<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-50 text-amber-900 border border-amber-300">
                      PENDIENTE NOTARÍA 5 NOV
                    </span>
</td>
<td class="py-3 px-3 text-center">
<button class="p-1 text-secondary hover:text-primary rounded">
<span class="material-symbols-outlined text-base">print</span>
</button>
</td>
</tr>
<!-- Row 2: Claudio Coello -->
<tr class="hover:bg-surface-container-low transition-colors">
<td class="py-3 px-4 font-tabular-sm text-tabular-sm font-bold text-primary">FAC-2026-088</td>
<td class="py-3 px-3 text-secondary font-tabular-sm text-tabular-sm">24/10/2026</td>
<td class="py-3 px-3">
<div class="font-medium text-on-surface">Venta Piso Claudio Coello</div>
<div class="text-[11px] text-secondary font-mono">REF-SAL-102</div>
</td>
<td class="py-3 px-3">
<div class="text-on-surface">Dña. Carmen Soto</div>
<div class="text-[11px] text-secondary font-mono">50921844-L</div>
</td>
<td class="py-3 px-3 text-right font-tabular-sm text-tabular-sm">€35,400.00</td>
<td class="py-3 px-3 text-right font-tabular-sm text-tabular-sm text-secondary">€7,434.00</td>
<td class="py-3 px-3 text-right font-tabular-sm text-tabular-sm font-bold text-primary">€42,834.00</td>
<td class="py-3 px-4 text-center">
<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-50 text-emerald-900 border border-emerald-300">
                      COBRADA - CHEQUE
                    </span>
</td>
<td class="py-3 px-3 text-center">
<button class="p-1 text-secondary hover:text-primary rounded">
<span class="material-symbols-outlined text-base">print</span>
</button>
</td>
</tr>
<!-- Row 3: Recoletos Alquiler -->
<tr class="hover:bg-surface-container-low transition-colors">
<td class="py-3 px-4 font-tabular-sm text-tabular-sm font-bold text-primary">FAC-2026-087</td>
<td class="py-3 px-3 text-secondary font-tabular-sm text-tabular-sm">18/10/2026</td>
<td class="py-3 px-3">
<div class="font-medium text-on-surface">Alquiler Piso Recoletos</div>
<div class="text-[11px] text-secondary font-mono">1 mes arrendatario</div>
</td>
<td class="py-3 px-3">
<div class="text-on-surface">Tech Solutions SL</div>
<div class="text-[11px] text-secondary font-mono">B-89234190</div>
</td>
<td class="py-3 px-3 text-right font-tabular-sm text-tabular-sm">€4,200.00</td>
<td class="py-3 px-3 text-right font-tabular-sm text-tabular-sm text-secondary">€882.00</td>
<td class="py-3 px-3 text-right font-tabular-sm text-tabular-sm font-bold text-primary">€5,082.00</td>
<td class="py-3 px-4 text-center">
<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-50 text-emerald-900 border border-emerald-300">
                      COBRADA
                    </span>
</td>
<td class="py-3 px-3 text-center">
<button class="p-1 text-secondary hover:text-primary rounded">
<span class="material-symbols-outlined text-base">print</span>
</button>
</td>
</tr>
<!-- Row 4: MLS Reparto -->
<tr class="hover:bg-surface-container-low transition-colors">
<td class="py-3 px-4 font-tabular-sm text-tabular-sm font-bold text-primary">FAC-2026-086</td>
<td class="py-3 px-3 text-secondary font-tabular-sm text-tabular-sm">10/10/2026</td>
<td class="py-3 px-3">
<div class="font-medium text-on-surface">Reparto MLS Exclusiva</div>
<div class="text-[11px] text-secondary font-mono">Comisión compartida 50%</div>
</td>
<td class="py-3 px-3">
<div class="text-on-surface">Engel &amp; Völkers Madrid</div>
<div class="text-[11px] text-secondary font-mono">B-84729103</div>
</td>
<td class="py-3 px-3 text-right font-tabular-sm text-tabular-sm">€18,500.00</td>
<td class="py-3 px-3 text-right font-tabular-sm text-tabular-sm text-secondary">€3,885.00</td>
<td class="py-3 px-3 text-right font-tabular-sm text-tabular-sm font-bold text-primary">€22,385.00</td>
<td class="py-3 px-4 text-center">
<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-300">
                      LIQUIDADA
                    </span>
</td>
<td class="py-3 px-3 text-center">
<button class="p-1 text-secondary hover:text-primary rounded">
<span class="material-symbols-outlined text-base">print</span>
</button>
</td>
</tr>
</tbody>
</table>
</div>
</section>
</div>
<!-- ================= RIGHT COLUMN (approx 38% -> 5 cols) ================= -->
<div class="lg:col-span-5 space-y-6">
<!-- 1. CONTROL DE DEPÓSITOS EN CUENTA ESCROW -->
<section class="bg-surface-container-lowest rounded border border-outline-variant shadow-sm overflow-hidden">
<div class="p-5 border-b border-outline-variant bg-surface-container-low">
<div class="flex items-center justify-between mb-2">
<span class="text-[10px] font-bold tracking-wider text-secondary uppercase flex items-center gap-1">
<span class="material-symbols-outlined text-xs">lock</span>
                Garantía Fiduciaria CC 1454
              </span>
<span class="text-label-sm font-label-sm px-2 py-0.5 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded font-semibold">
                Banco Santander
              </span>
</div>
<div class="font-headline-sm text-headline-sm font-bold text-primary">
              Control de Depósitos en Cuenta Escrow
            </div>
<div class="mt-2 p-3 bg-surface rounded border border-outline-variant">
<div class="text-label-sm font-label-sm text-secondary">Saldo Total en Custodia Notarial / Escrow:</div>
<div class="font-headline-md text-headline-md font-bold text-primary mt-0.5">
                €287,000.00
              </div>
<div class="text-body-sm font-body-sm text-secondary mt-1">
                Cuenta fiduciaria separada protegida conforme al Art. 1454 del Código Civil español.
              </div>
</div>
</div>
<div class="p-5 space-y-3.5">
<!-- Escrow Item 1 -->
<div class="p-3.5 rounded border border-outline-variant bg-surface">
<div class="flex items-start justify-between">
<div>
<div class="font-headline-sm text-headline-sm font-semibold text-primary">Ático Almagro</div>
<div class="text-body-sm font-body-sm text-secondary">Comprador: D. Miguel Herranz</div>
</div>
<div class="font-tabular-sm text-tabular-sm font-bold text-primary text-right">
                  €142,000.00
                </div>
</div>
<div class="mt-2.5 pt-2 border-t border-outline-variant flex items-center justify-between text-label-sm font-label-sm">
<span class="text-amber-800 font-medium flex items-center gap-1">
<span class="material-symbols-outlined text-xs">calendar_today</span> 
                  Liberación en Notaría: 5 Nov 2026
                </span>
<span class="text-secondary font-mono">Arras Penitenciales</span>
</div>
</div>
<!-- Escrow Item 2 -->
<div class="p-3.5 rounded border border-outline-variant bg-surface">
<div class="flex items-start justify-between">
<div>
<div class="font-headline-sm text-headline-sm font-semibold text-primary">Piso Mirasierra</div>
<div class="text-body-sm font-body-sm text-secondary">Comprador: Familia Montero</div>
</div>
<div class="font-tabular-sm text-tabular-sm font-bold text-primary text-right">
                  €118,000.00
                </div>
</div>
<div class="mt-2.5 pt-2 border-t border-outline-variant flex items-center justify-between text-label-sm font-label-sm">
<span class="text-secondary flex items-center gap-1">
<span class="material-symbols-outlined text-xs">schedule</span>
                  Previsto: 12 Nov 2026
                </span>
<span class="text-secondary font-mono">Escritura Pública</span>
</div>
</div>
<!-- Escrow Item 3 -->
<div class="p-3.5 rounded border border-outline-variant bg-surface">
<div class="flex items-start justify-between">
<div>
<div class="font-headline-sm text-headline-sm font-semibold text-primary">Reserva Alquiler Recoletos</div>
<div class="text-body-sm font-body-sm text-secondary">Arrendatario: Tech Solutions SL</div>
</div>
<div class="font-tabular-sm text-tabular-sm font-bold text-primary text-right">
                  €27,000.00
                </div>
</div>
<div class="mt-2.5 pt-2 border-t border-outline-variant flex items-center justify-between text-label-sm font-label-sm">
<span class="text-secondary flex items-center gap-1">
<span class="material-symbols-outlined text-xs">account_balance</span>
                  Gestión fianza IVIMA + 2 meses garantía
                </span>
<span class="text-emerald-700 font-medium">Custodiado</span>
</div>
</div>
</div>
</section>
<!-- 2. DESGLOSE DE COSTES Y RENTABILIDAD POR OPERACIÓN -->
<section class="bg-surface-container-lowest rounded border border-outline-variant shadow-sm overflow-hidden">
<div class="px-5 py-4 border-b border-outline-variant bg-surface-container-low flex items-center justify-between">
<div>
<h2 class="font-headline-sm text-headline-sm font-semibold text-primary">
                Desglose de Costes y Margen
              </h2>
<span class="text-body-sm font-body-sm text-secondary">Auditoría de rentabilidad unitaria</span>
</div>
<span class="text-label-sm font-label-sm px-2 py-0.5 bg-surface-container border border-outline-variant rounded font-mono">
              REF-ALM-204
            </span>
</div>
<div class="p-5">
<div class="pb-3 border-b border-outline-variant mb-3">
<div class="font-headline-sm text-headline-sm font-bold text-primary">Ático Dúplex en Almagro</div>
<div class="text-body-sm font-body-sm text-secondary">Precio de Venta: €870,000.00 · Honorarios Pactados: 5%</div>
</div>
<!-- Cost Items List -->
<div class="space-y-2.5 font-tabular-sm text-tabular-sm">
<div class="flex items-center justify-between text-on-surface">
<span class="font-body-md text-body-md text-secondary">Honorarios Brutos Facturados:</span>
<span class="font-bold text-primary">+€43,500.00</span>
</div>
<div class="flex items-center justify-between text-secondary">
<span class="font-body-sm text-body-sm flex items-center gap-1.5">
<span class="material-symbols-outlined text-xs">person</span>
                  Menos Split Asesor (50% Carlos Mendoza):
                </span>
<span class="text-error font-medium">-€21,750.00</span>
</div>
<div class="flex items-center justify-between text-secondary">
<span class="font-body-sm text-body-sm flex items-center gap-1.5">
<span class="material-symbols-outlined text-xs">campaign</span>
                  Menos Portales (Idealista Oro + Fotocasa Pro):
                </span>
<span class="text-error font-medium">-€740.00</span>
</div>
<div class="flex items-center justify-between text-secondary">
<span class="font-body-sm text-body-sm flex items-center gap-1.5">
<span class="material-symbols-outlined text-xs">photo_camera</span>
                  Menos Fotógrafo &amp; Tour Virtual 360°:
                </span>
<span class="text-error font-medium">-€220.00</span>
</div>
<div class="flex items-center justify-between text-secondary">
<span class="font-body-sm text-body-sm flex items-center gap-1.5">
<span class="material-symbols-outlined text-xs">description</span>
                  Menos Emisión CEE &amp; Nota Simple:
                </span>
<span class="text-error font-medium">-€160.00</span>
</div>
<!-- Solid Divider -->
<div class="pt-3 border-t-2 border-outline-variant mt-2"></div>
<!-- Net Result -->
<div class="flex items-baseline justify-between pt-1">
<div>
<div class="font-headline-sm text-headline-sm font-bold text-primary">
                    Beneficio Neto Limpio de Agencia:
                  </div>
<div class="text-body-sm font-body-sm text-secondary">
                    Margen neto directo de la operación
                  </div>
</div>
<div class="text-right">
<div class="font-headline-md text-headline-md font-bold text-emerald-800">
                    €20,630.00
                  </div>
<div class="text-label-sm font-label-sm text-emerald-700 font-semibold">
                    Margen Neto: 47.4%
                  </div>
</div>
</div>
</div>
</div>
</section>
</div>
</div>
<!-- ================= INSTITUTIONAL FOOTER / LEGAL COMPLIANCE ================= -->
<footer class="mt-12 pt-6 border-t border-outline-variant flex flex-col md:flex-row items-center justify-between gap-4 text-label-sm font-label-sm text-secondary">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-base text-primary">gavel</span>
<span>Cumplimiento normativo Ley 11/2021 de Medidas de Prevención y Lucha contra el Fraude Fiscal</span>
<span class="text-outline-variant">·</span>
<span>Libros de Registro de IVA conforme a la AEAT</span>
</div>
<div class="flex items-center gap-3">
<span class="font-semibold text-on-surface">Agente Colegiado COAPI Madrid #2841</span>
<span class="text-outline-variant">·</span>
<span>CRM Inmobiliario España © 2026</span>
</div>
</footer>
</div>

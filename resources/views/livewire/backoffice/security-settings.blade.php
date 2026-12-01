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
<!-- ===================================================================== -->
<!-- PAGE HEADER & WORKSPACE ACTION CONTROLS                                -->
<!-- ===================================================================== -->
<section class="flex flex-col xl:flex-row xl:items-end justify-between gap-4 pb-2 border-b border-outline-variant/60">
<div>
<!-- Tag Badge -->
<div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 mb-2 bg-[#FEF3C7] border border-[#FDE68A] text-[#92400E] rounded font-label-sm text-label-sm uppercase tracking-wider font-semibold">
<span class="material-symbols-outlined text-[14px]">shield</span>
<span>Administración, Roles y Seguridad Normativa</span>
</div>
<!-- Title & Subtitle -->
<h1 class="font-headline-xl text-headline-xl font-bold text-primary tracking-tight">
            Seguridad, Usuarios y Trazabilidad RGPD
          </h1>
<p class="text-secondary font-body-md text-body-md mt-1 max-w-3xl">
            Control de accesos por roles, matriz de permisos confidenciales, copias de seguridad cifradas y registro de auditoría (LOPDGDD / RGPD).
          </p>
</div>
<!-- Action Controls -->
<div class="flex flex-wrap items-center gap-2.5">
<!-- Sede Selector Dropdown -->
<div class="relative">
<select class="appearance-none bg-surface-container-lowest border border-outline-variant rounded pl-3 pr-8 py-2 font-label-md text-label-md text-on-surface hover:bg-surface-container-low focus:outline-none focus:border-primary shadow-sm cursor-pointer">
<option>Sede: Todas las Oficinas (Salamanca &amp; Chamberí) ▾</option>
<option>Sede Central: Distrito Salamanca</option>
<option>Sede Sucursal: Chamberí - Madrid</option>
</select>
<span class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 text-secondary pointer-events-none text-[16px]">expand_more</span>
</div>
<!-- Secondary Button: Forzar Cierre de Sesiones -->
<button class="flex items-center gap-1.5 px-3 py-2 bg-surface-container-lowest border border-[#FECACA] hover:bg-[#FEF2F2] text-[#991B1B] rounded font-label-md text-label-md shadow-sm transition-colors">
<span class="material-symbols-outlined text-[16px]">lock_reset</span>
<span>Forzar Cierre de Sesiones</span>
</button>
<!-- Primary Button: Nuevo Usuario -->
<button class="flex items-center gap-1.5 px-4 py-2 bg-primary hover:bg-[#1E293B] text-on-primary rounded font-label-md text-label-md shadow-sm transition-colors">
<span class="material-symbols-outlined text-[16px]">add</span>
<span>+ Nuevo Usuario</span>
</button>
</div>
</section>
<!-- ===================================================================== -->
<!-- TOP SECURITY METRICS (4 clean cards in a 4-column grid)               -->
<!-- ===================================================================== -->
<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
<!-- Card 1 -->
<div class="bg-surface-container-lowest border border-outline-variant rounded p-4 shadow-[0_1px_3px_0_rgba(15,23,42,0.04)] hover:border-outline transition-colors relative overflow-hidden">
<div class="flex items-center justify-between text-secondary mb-1">
<span class="font-label-sm text-label-sm uppercase tracking-wider font-semibold">Usuarios del Equipo Activos</span>
<span class="material-symbols-outlined text-[18px]">group</span>
</div>
<div class="text-headline-lg font-headline-lg font-bold text-primary font-tabular-md mt-1">12 Usuarios</div>
<div class="text-body-sm font-body-sm text-secondary mt-1">
            1 Administrador · 2 Coordinadores · 7 Agentes · 2 Administrativos
          </div>
</div>
<!-- Card 2 -->
<div class="bg-surface-container-lowest border border-outline-variant rounded p-4 shadow-[0_1px_3px_0_rgba(15,23,42,0.04)] hover:border-outline transition-colors relative overflow-hidden">
<div class="flex items-center justify-between text-secondary mb-1">
<span class="font-label-sm text-label-sm uppercase tracking-wider font-semibold">Estado de Seguridad del Sistema</span>
<span class="material-symbols-outlined text-[18px] text-[#065F46]">verified</span>
</div>
<div class="flex items-center gap-2 mt-1">
<span class="text-headline-lg font-headline-lg font-bold text-primary">Óptimo</span>
<span class="px-2 py-0.5 bg-[#ECFDF5] border border-[#A7F3D0] text-[#065F46] font-label-sm text-label-sm rounded uppercase font-semibold">ISO 27001</span>
</div>
<div class="text-body-sm font-body-sm text-secondary mt-1">
            Cifrado AES-256 en reposo · 2FA obligatorio al 100% · Última copia: Hoy 04:00h
          </div>
</div>
<!-- Card 3 -->
<div class="bg-surface-container-lowest border border-outline-variant rounded p-4 shadow-[0_1px_3px_0_rgba(15,23,42,0.04)] hover:border-outline transition-colors relative overflow-hidden">
<div class="flex items-center justify-between text-secondary mb-1">
<span class="font-label-sm text-label-sm uppercase tracking-wider font-semibold">Eventos Auditados RGPD (30 días)</span>
<span class="material-symbols-outlined text-[18px]">receipt_long</span>
</div>
<div class="text-headline-lg font-headline-lg font-bold text-primary font-tabular-md mt-1">1,840 Registros</div>
<div class="text-body-sm font-body-sm text-secondary mt-1">
            Accesos a DNI/NIE, descargas de notas simples y modificaciones contractuales
          </div>
</div>
<!-- Card 4 -->
<div class="bg-surface-container-lowest border border-outline-variant rounded p-4 shadow-[0_1px_3px_0_rgba(15,23,42,0.04)] hover:border-outline transition-colors relative overflow-hidden">
<div class="flex items-center justify-between text-secondary mb-1">
<span class="font-label-sm text-label-sm uppercase tracking-wider font-semibold">Sedes y Oficinas Vinculadas</span>
<span class="material-symbols-outlined text-[18px]">apartment</span>
</div>
<div class="text-headline-lg font-headline-lg font-bold text-primary font-tabular-md mt-1">2 Oficinas Físicas</div>
<div class="text-body-sm font-body-sm text-secondary mt-1">
            Sede Central Salamanca y Sede Chamberí - Madrid
          </div>
</div>
</section>
<!-- ===================================================================== -->
<!-- MAIN WORKSPACE: 2-COLUMN SPLIT (60% Left / 40% Right)                 -->
<!-- ===================================================================== -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
<!-- =================================================================== -->
<!-- LEFT COLUMN (60% -> col-span-7 or col-span-12 on small)             -->
<!-- =================================================================== -->
<div class="lg:col-span-7 space-y-6">
<!-- SECTION CARD 1: Usuarios de la Agencia y Asignación de Roles -->
<div class="bg-surface-container-lowest border border-outline-variant rounded shadow-[0_1px_3px_0_rgba(15,23,42,0.04)] overflow-hidden">
<!-- Card Header -->
<div class="p-4 border-b border-outline-variant bg-surface-container-low flex items-center justify-between">
<div>
<h2 class="font-headline-sm text-headline-sm font-semibold text-primary">Usuarios de la Agencia y Asignación de Roles</h2>
<p class="font-body-sm text-body-sm text-secondary">Miembros activos con credenciales colegiadas y control de acceso individual</p>
</div>
<span class="px-2 py-0.5 bg-surface-container-highest font-label-sm text-label-sm rounded text-on-surface font-tabular-sm">
                4 de 12 mostrados
              </span>
</div>
<!-- Users Table -->
<div class="divide-y divide-outline-variant">
<!-- User 1: Carlos Mendoza -->
<div class="p-4 hover:bg-surface-container-low/60 transition-colors">
<div class="flex items-start justify-between gap-4">
<div class="flex items-start gap-3">
<div class="w-10 h-10 rounded bg-[#131b2e] text-on-primary flex items-center justify-center font-bold text-sm tracking-tight shrink-0">
                      CM
                    </div>
<div>
<div class="flex items-center gap-2 flex-wrap">
<span class="font-headline-sm text-body-lg font-semibold text-primary">Carlos Mendoza</span>
<span class="px-2 py-0.5 bg-primary text-on-primary rounded font-label-sm text-[11px] font-semibold">Administrador General</span>
<span class="text-secondary font-label-sm text-label-sm">· Sede Salamanca</span>
</div>
<p class="font-body-sm text-body-sm text-secondary mt-0.5">carlos@crminmobiliario.es</p>
<!-- Badges and Details -->
<div class="flex items-center gap-3 mt-2 flex-wrap text-body-sm">
<span class="inline-flex items-center gap-1 px-2 py-0.5 bg-[#ECFDF5] border border-[#A7F3D0] text-[#065F46] rounded text-[11px] font-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px]">shield_person</span>
                          2FA: Activo
                        </span>
<span class="text-secondary font-label-sm text-label-sm">
<strong>Acceso:</strong> Total (Honorarios, Notaría, Sistema y Cuentas)
                        </span>
</div>
</div>
</div>
<!-- Actions -->
<div class="flex items-center gap-1.5 shrink-0">
<button class="px-2.5 py-1 bg-surface-container-lowest border border-outline-variant hover:bg-surface-container text-on-surface rounded font-label-sm text-label-sm transition-colors" title="Editar Rol">
                      Editar Rol
                    </button>
<button class="px-2.5 py-1 bg-surface-container-lowest border border-outline-variant hover:bg-surface-container text-secondary hover:text-primary rounded font-label-sm text-label-sm transition-colors" title="Ver Auditoría">
                      Auditoría
                    </button>
<button class="p-1 text-secondary hover:text-error rounded" title="Bloquear Acceso">
<span class="material-symbols-outlined text-[18px]">lock</span>
</button>
</div>
</div>
</div>
<!-- User 2: Laura Santamaría -->
<div class="p-4 hover:bg-surface-container-low/60 transition-colors">
<div class="flex items-start justify-between gap-4">
<div class="flex items-start gap-3">
<div class="w-10 h-10 rounded bg-[#545f73] text-on-primary flex items-center justify-center font-bold text-sm tracking-tight shrink-0">
                      LS
                    </div>
<div>
<div class="flex items-center gap-2 flex-wrap">
<span class="font-headline-sm text-body-lg font-semibold text-primary">Laura Santamaría</span>
<span class="px-2 py-0.5 bg-secondary-container text-on-secondary-fixed rounded font-label-sm text-[11px] font-semibold">Coordinadora Comercial</span>
<span class="text-secondary font-label-sm text-label-sm">· Sede Chamberí</span>
</div>
<p class="font-body-sm text-body-sm text-secondary mt-0.5">laura@crminmobiliario.es</p>
<!-- Badges and Details -->
<div class="flex items-center gap-3 mt-2 flex-wrap text-body-sm">
<span class="inline-flex items-center gap-1 px-2 py-0.5 bg-[#ECFDF5] border border-[#A7F3D0] text-[#065F46] rounded text-[11px] font-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px]">shield_person</span>
                          2FA: Activo
                        </span>
<span class="text-secondary font-label-sm text-label-sm">
<strong>Acceso:</strong> Operaciones, Cartera, Asignación de Leads y Visitas
                        </span>
</div>
</div>
</div>
<!-- Actions -->
<div class="flex items-center gap-1.5 shrink-0">
<button class="px-2.5 py-1 bg-surface-container-lowest border border-outline-variant hover:bg-surface-container text-on-surface rounded font-label-sm text-label-sm transition-colors">
                      Editar Rol
                    </button>
<button class="px-2.5 py-1 bg-surface-container-lowest border border-outline-variant hover:bg-surface-container text-secondary hover:text-primary rounded font-label-sm text-label-sm transition-colors">
                      Auditoría
                    </button>
<button class="p-1 text-secondary hover:text-error rounded" title="Bloquear Acceso">
<span class="material-symbols-outlined text-[18px]">lock</span>
</button>
</div>
</div>
</div>
<!-- User 3: Elena Prieto -->
<div class="p-4 hover:bg-surface-container-low/60 transition-colors">
<div class="flex items-start justify-between gap-4">
<div class="flex items-start gap-3">
<div class="w-10 h-10 rounded bg-surface-container-high text-primary border border-outline-variant flex items-center justify-center font-bold text-sm tracking-tight shrink-0">
                      EP
                    </div>
<div>
<div class="flex items-center gap-2 flex-wrap">
<span class="font-headline-sm text-body-lg font-semibold text-primary">Elena Prieto</span>
<span class="px-2 py-0.5 bg-surface-container text-secondary rounded font-label-sm text-[11px] font-semibold">Agente Inmobiliario Senior</span>
<span class="text-secondary font-label-sm text-label-sm">· Sede Salamanca</span>
</div>
<p class="font-body-sm text-body-sm text-secondary mt-0.5">elena@crminmobiliario.es</p>
<!-- Badges and Details -->
<div class="flex items-center gap-3 mt-2 flex-wrap text-body-sm">
<span class="inline-flex items-center gap-1 px-2 py-0.5 bg-[#ECFDF5] border border-[#A7F3D0] text-[#065F46] rounded text-[11px] font-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px]">shield_person</span>
                          2FA: Activo
                        </span>
<span class="text-secondary font-label-sm text-label-sm">
<strong>Acceso:</strong> Cartera asignada, clientes propios (Sin acceso a balances globales ni honorarios ajenos)
                        </span>
</div>
</div>
</div>
<!-- Actions -->
<div class="flex items-center gap-1.5 shrink-0">
<button class="px-2.5 py-1 bg-surface-container-lowest border border-outline-variant hover:bg-surface-container text-on-surface rounded font-label-sm text-label-sm transition-colors">
                      Editar Rol
                    </button>
<button class="px-2.5 py-1 bg-surface-container-lowest border border-outline-variant hover:bg-surface-container text-secondary hover:text-primary rounded font-label-sm text-label-sm transition-colors">
                      Auditoría
                    </button>
<button class="p-1 text-secondary hover:text-error rounded" title="Bloquear Acceso">
<span class="material-symbols-outlined text-[18px]">lock</span>
</button>
</div>
</div>
</div>
<!-- User 4: Carmen Serrano -->
<div class="p-4 hover:bg-surface-container-low/60 transition-colors">
<div class="flex items-start justify-between gap-4">
<div class="flex items-start gap-3">
<div class="w-10 h-10 rounded bg-[#d8e3fb] text-[#111c2d] flex items-center justify-center font-bold text-sm tracking-tight shrink-0">
                      CS
                    </div>
<div>
<div class="flex items-center gap-2 flex-wrap">
<span class="font-headline-sm text-body-lg font-semibold text-primary">Carmen Serrano</span>
<span class="px-2 py-0.5 bg-surface-container text-secondary rounded font-label-sm text-[11px] font-semibold">Personal Administrativo / Jurídico</span>
<span class="text-secondary font-label-sm text-label-sm">· Servicios Centrales</span>
</div>
<p class="font-body-sm text-body-sm text-secondary mt-0.5">carmen@crminmobiliario.es</p>
<!-- Badges and Details -->
<div class="flex items-center gap-3 mt-2 flex-wrap text-body-sm">
<span class="inline-flex items-center gap-1 px-2 py-0.5 bg-[#ECFDF5] border border-[#A7F3D0] text-[#065F46] rounded text-[11px] font-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px]">shield_person</span>
                          2FA: Activo
                        </span>
<span class="text-secondary font-label-sm text-label-sm">
<strong>Acceso:</strong> Mesa notarial, preparación documental CEE/Catastro y registro de facturas
                        </span>
</div>
</div>
</div>
<!-- Actions -->
<div class="flex items-center gap-1.5 shrink-0">
<button class="px-2.5 py-1 bg-surface-container-lowest border border-outline-variant hover:bg-surface-container text-on-surface rounded font-label-sm text-label-sm transition-colors">
                      Editar Rol
                    </button>
<button class="px-2.5 py-1 bg-surface-container-lowest border border-outline-variant hover:bg-surface-container text-secondary hover:text-primary rounded font-label-sm text-label-sm transition-colors">
                      Auditoría
                    </button>
<button class="p-1 text-secondary hover:text-error rounded" title="Bloquear Acceso">
<span class="material-symbols-outlined text-[18px]">lock</span>
</button>
</div>
</div>
</div>
</div>
<!-- Card Bottom Bar -->
<div class="p-3 bg-surface-container-low border-t border-outline-variant flex items-center justify-between text-body-sm">
<span class="text-secondary font-label-sm text-label-sm">Control estricto de sesiones activas en oficinas físicas autorizadas.</span>
<button class="text-primary hover:underline font-label-md text-label-md font-semibold">Ver los 12 usuarios completos →</button>
</div>
</div>
<!-- SECTION CARD 2: Matriz de Permisos por Rol -->
<div class="bg-surface-container-lowest border border-outline-variant rounded shadow-[0_1px_3px_0_rgba(15,23,42,0.04)] overflow-hidden">
<div class="p-4 border-b border-outline-variant bg-surface-container-low flex items-center justify-between">
<div>
<h2 class="font-headline-sm text-headline-sm font-semibold text-primary">Matriz de Permisos por Rol</h2>
<p class="font-body-sm text-body-sm text-secondary">Control de Acceso a Información Confidencial, Contratos de Arras y Datos KYC</p>
</div>
<button class="px-2.5 py-1 bg-surface-container-lowest border border-outline-variant text-on-surface hover:bg-surface-container rounded font-label-sm text-label-sm">
                Modificar Políticas
              </button>
</div>
<!-- Table Responsive -->
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="border-b border-outline-variant bg-surface-container text-[11px] font-label-sm uppercase tracking-wider text-secondary">
<th class="py-2.5 px-4 font-semibold">Operación o Dato Sensible</th>
<th class="py-2.5 px-3 font-semibold text-center w-28">Administrador</th>
<th class="py-2.5 px-3 font-semibold text-center w-28">Coordinador</th>
<th class="py-2.5 px-3 font-semibold text-center w-36">Agente</th>
<th class="py-2.5 px-3 font-semibold text-center w-32">Administrativo</th>
</tr>
</thead>
<tbody class="divide-y divide-outline-variant font-body-sm text-body-sm">
<!-- Row 1 -->
<tr class="hover:bg-surface-container-low/50">
<td class="py-3 px-4 text-on-surface font-medium">
                      Ver y Editar Honorarios de Agencia
                      <span class="block text-[11px] text-secondary font-normal">Comisiones devengadas, liquidaciones y reparto COAPI</span>
</td>
<td class="py-3 px-3 text-center">
<span class="inline-flex items-center gap-1 text-[#065F46] font-semibold text-xs">
<span class="material-symbols-outlined text-[16px]">check_circle</span> Permitido
                      </span>
</td>
<td class="py-3 px-3 text-center">
<span class="inline-flex items-center gap-1 text-[#065F46] font-semibold text-xs">
<span class="material-symbols-outlined text-[16px]">check_circle</span> Permitido
                      </span>
</td>
<td class="py-3 px-3 text-center">
<span class="inline-flex items-center gap-1 px-2 py-0.5 bg-surface-container text-secondary rounded text-[11px] font-label-sm">
                        Solo propios
                      </span>
</td>
<td class="py-3 px-3 text-center">
<span class="inline-flex items-center gap-1 px-2 py-0.5 bg-surface-container text-secondary rounded text-[11px] font-label-sm">
                        Solo lectura
                      </span>
</td>
</tr>
<!-- Row 2 -->
<tr class="hover:bg-surface-container-low/50">
<td class="py-3 px-4 text-on-surface font-medium">
                      Descargar DNI / Documentación KYC Blanqueo
                      <span class="block text-[11px] text-secondary font-normal">Diligencia debida Ley 10/2010 y justificantes de fondos</span>
</td>
<td class="py-3 px-3 text-center">
<span class="inline-flex items-center gap-1 text-[#065F46] font-semibold text-xs">
<span class="material-symbols-outlined text-[16px]">check_circle</span> Permitido
                      </span>
</td>
<td class="py-3 px-3 text-center">
<span class="inline-flex items-center gap-1 text-[#065F46] font-semibold text-xs">
<span class="material-symbols-outlined text-[16px]">check_circle</span> Permitido
                      </span>
</td>
<td class="py-3 px-3 text-center">
<span class="inline-flex items-center gap-1 px-2 py-0.5 bg-surface-container text-secondary rounded text-[11px] font-label-sm">
                        Solo propios
                      </span>
</td>
<td class="py-3 px-3 text-center">
<span class="inline-flex items-center gap-1 text-[#065F46] font-semibold text-xs">
<span class="material-symbols-outlined text-[16px]">check_circle</span> Permitido
                      </span>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-surface-container-low/50">
<td class="py-3 px-4 text-on-surface font-medium">
                      Exportar Base de Datos de Clientes
                      <span class="block text-[11px] text-secondary font-normal">Descarga masiva en CSV/XLS de carteras de demandantes</span>
</td>
<td class="py-3 px-3 text-center">
<span class="inline-flex items-center gap-1 text-[#065F46] font-semibold text-xs">
<span class="material-symbols-outlined text-[16px]">check_circle</span> Permitido
                      </span>
</td>
<td class="py-3 px-3 text-center">
<span class="inline-flex items-center gap-1 text-[#991B1B] font-semibold text-xs">
<span class="material-symbols-outlined text-[16px]">cancel</span> Restringido
                      </span>
</td>
<td class="py-3 px-3 text-center">
<span class="inline-flex items-center gap-1 text-[#991B1B] font-semibold text-xs">
<span class="material-symbols-outlined text-[16px]">cancel</span> Restringido
                      </span>
</td>
<td class="py-3 px-3 text-center">
<span class="inline-flex items-center gap-1 text-[#991B1B] font-semibold text-xs">
<span class="material-symbols-outlined text-[16px]">cancel</span> Restringido
                      </span>
</td>
</tr>
<!-- Row 4 -->
<tr class="hover:bg-surface-container-low/50">
<td class="py-3 px-4 text-on-surface font-medium">
                      Publicar Directamente en Idealista/Fotocasa
                      <span class="block text-[11px] text-secondary font-normal">Pasarela API con portales inmobiliarios de pago</span>
</td>
<td class="py-3 px-3 text-center">
<span class="inline-flex items-center gap-1 text-[#065F46] font-semibold text-xs">
<span class="material-symbols-outlined text-[16px]">check_circle</span> Permitido
                      </span>
</td>
<td class="py-3 px-3 text-center">
<span class="inline-flex items-center gap-1 text-[#065F46] font-semibold text-xs">
<span class="material-symbols-outlined text-[16px]">check_circle</span> Permitido
                      </span>
</td>
<td class="py-3 px-3 text-center">
<span class="inline-flex items-center gap-1 px-2 py-0.5 bg-[#FEF3C7] text-[#92400E] border border-[#FDE68A] rounded text-[11px] font-label-sm font-semibold">
                        Aprobación
                      </span>
</td>
<td class="py-3 px-3 text-center">
<span class="inline-flex items-center gap-1 text-[#991B1B] font-semibold text-xs">
<span class="material-symbols-outlined text-[16px]">cancel</span> Restringido
                      </span>
</td>
</tr>
<!-- Row 5 -->
<tr class="hover:bg-surface-container-low/50">
<td class="py-3 px-4 text-on-surface font-medium">
                      Acceso a Cuenta Escrow y Arras
                      <span class="block text-[11px] text-secondary font-normal">Depósitos de garantía según CC 1454 e IBAN bancario protegido</span>
</td>
<td class="py-3 px-3 text-center">
<span class="inline-flex items-center gap-1 text-[#065F46] font-semibold text-xs">
<span class="material-symbols-outlined text-[16px]">check_circle</span> Permitido
                      </span>
</td>
<td class="py-3 px-3 text-center">
<span class="inline-flex items-center gap-1 text-[#991B1B] font-semibold text-xs">
<span class="material-symbols-outlined text-[16px]">cancel</span> Restringido
                      </span>
</td>
<td class="py-3 px-3 text-center">
<span class="inline-flex items-center gap-1 text-[#991B1B] font-semibold text-xs">
<span class="material-symbols-outlined text-[16px]">cancel</span> Restringido
                      </span>
</td>
<td class="py-3 px-3 text-center">
<span class="inline-flex items-center gap-1 px-2 py-0.5 bg-surface-container text-secondary rounded text-[11px] font-label-sm">
                        Solo cotejo
                      </span>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Footer note -->
<div class="p-3 bg-surface-container-low border-t border-outline-variant flex items-center gap-2 text-secondary font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px] text-primary">info</span>
<span>Cualquier modificación a esta matriz genera un evento firmado en el registro de trazabilidad normativa.</span>
</div>
</div>
</div>
<!-- =================================================================== -->
<!-- RIGHT COLUMN (40% -> col-span-5 or col-span-12 on small)            -->
<!-- =================================================================== -->
<div class="lg:col-span-5 space-y-6">
<!-- SECTION CARD 1: Registro de Auditoría y Trazabilidad RGPD (Audit Log) -->
<div class="bg-surface-container-lowest border border-outline-variant rounded shadow-[0_1px_3px_0_rgba(15,23,42,0.04)] overflow-hidden">
<!-- Card Header -->
<div class="p-4 border-b border-outline-variant bg-surface-container-low flex items-center justify-between">
<div>
<div class="flex items-center gap-2">
<h2 class="font-headline-sm text-headline-sm font-semibold text-primary">Registro de Auditoría y Trazabilidad RGPD</h2>
<span class="w-2 h-2 rounded-full bg-[#065F46] animate-pulse" title="Feed en tiempo real"></span>
</div>
<p class="font-body-sm text-body-sm text-secondary">Registro inmutable de accesos y tratamiento de datos</p>
</div>
</div>
<!-- Search / Filter bar for Audit Log -->
<div class="p-3 bg-surface-container-lowest border-b border-outline-variant flex items-center gap-2">
<div class="relative flex-1">
<span class="material-symbols-outlined absolute left-2.5 top-1/2 -translate-y-1/2 text-outline text-[16px]">filter_list</span>
<input class="w-full pl-8 pr-3 py-1 text-body-sm font-body-sm bg-surface-container-low border border-outline-variant rounded focus:outline-none focus:border-primary text-on-surface" placeholder="Filtrar por DNI/NIE de cliente..." type="text"/>
</div>
<button class="px-2.5 py-1 bg-surface-container border border-outline-variant text-secondary hover:text-primary rounded font-label-sm text-label-sm flex items-center gap-1 shrink-0">
<span class="material-symbols-outlined text-[14px]">refresh</span>
<span>Actualizar</span>
</button>
</div>
<!-- Timeline Log Feed -->
<div class="p-4 space-y-4 font-body-sm">
<!-- Evento 1 -->
<div class="flex items-start gap-3 relative pb-4 border-b border-outline-variant/60">
<div class="w-7 h-7 rounded bg-[#FEF3C7] text-[#92400E] flex items-center justify-center shrink-0 border border-[#FDE68A] mt-0.5">
<span class="material-symbols-outlined text-[15px]">badge</span>
</div>
<div class="flex-1">
<div class="flex items-center justify-between text-secondary font-tabular-sm text-[12px]">
<span class="font-semibold text-primary">Consulta de Documento Identidad</span>
<span>Hoy 10:48h</span>
</div>
<p class="text-on-surface mt-1 text-[13px] leading-snug">
<strong class="font-semibold">Carlos Mendoza</strong> consultó DNI de <span class="bg-surface-container px-1 py-0.2 rounded font-mono text-[12px]">D. Miguel Herranz (CLI-2026-089)</span> para emisión de Hoja de Visita.
                  </p>
<div class="flex items-center gap-3 mt-1.5 text-secondary text-[11px] font-label-sm">
<span class="font-mono">IP: 88.12.44.102</span>
<span>· Sede Salamanca</span>
<span class="text-[#065F46]">✓ Token Verificado</span>
</div>
</div>
</div>
<!-- Evento 2 -->
<div class="flex items-start gap-3 relative pb-4 border-b border-outline-variant/60">
<div class="w-7 h-7 rounded bg-secondary-container text-on-secondary-fixed flex items-center justify-center shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[15px]">gavel</span>
</div>
<div class="flex-1">
<div class="flex items-center justify-between text-secondary font-tabular-sm text-[12px]">
<span class="font-semibold text-primary">Generación Contractual</span>
<span>Hoy 09:15h</span>
</div>
<p class="text-on-surface mt-1 text-[13px] leading-snug">
<strong class="font-semibold">Laura Santamaría</strong> generó borrador de <span class="font-medium text-primary">Contrato de Arras</span> para la referencia <span class="bg-surface-container px-1 py-0.2 rounded font-mono text-[12px]">REF-ALM-204</span>.
                  </p>
<div class="flex items-center gap-3 mt-1.5 text-secondary text-[11px] font-label-sm">
<span class="font-mono">IP: 88.12.45.210</span>
<span>· Sede Chamberí</span>
<span class="text-[#065F46]">✓ Firma SHA-256</span>
</div>
</div>
</div>
<!-- Evento 3 -->
<div class="flex items-start gap-3 relative pb-4 border-b border-outline-variant/60">
<div class="w-7 h-7 rounded bg-surface-container-high text-primary flex items-center justify-center shrink-0 border border-outline-variant mt-0.5">
<span class="material-symbols-outlined text-[15px]">download</span>
</div>
<div class="flex-1">
<div class="flex items-center justify-between text-secondary font-tabular-sm text-[12px]">
<span class="font-semibold text-primary">Descarga Nota Simple Registral</span>
<span>Ayer 18:30h</span>
</div>
<p class="text-on-surface mt-1 text-[13px] leading-snug">
<strong class="font-semibold">Carmen Serrano</strong> descargó Nota Simple Registral de la finca <span class="bg-surface-container px-1 py-0.2 rounded font-mono text-[12px]">41.829 (Registro Propiedad Nº 4 Madrid)</span>.
                  </p>
<div class="flex items-center gap-3 mt-1.5 text-secondary text-[11px] font-label-sm">
<span class="font-mono">IP: 88.12.44.102</span>
<span>· Central Salamanca</span>
<span class="text-[#065F46]">✓ Cotejo Catastral OK</span>
</div>
</div>
</div>
<!-- Evento 4 -->
<div class="flex items-start gap-3 relative">
<div class="w-7 h-7 rounded bg-surface-container-high text-primary flex items-center justify-center shrink-0 border border-outline-variant mt-0.5">
<span class="material-symbols-outlined text-[15px]">edit_note</span>
</div>
<div class="flex-1">
<div class="flex items-center justify-between text-secondary font-tabular-sm text-[12px]">
<span class="font-semibold text-primary">Modificación Precio de Oferta</span>
<span>Ayer 16:20h</span>
</div>
<p class="text-on-surface mt-1 text-[13px] leading-snug">
<strong class="font-semibold">Elena Prieto</strong> actualizó precio de venta de <span class="bg-surface-container px-1 py-0.2 rounded font-mono text-[12px]">REF-SAL-108</span> de <span class="line-through text-secondary">€920k</span> a <strong class="text-primary font-semibold">€890k</strong>.
                  </p>
<div class="flex items-center gap-3 mt-1.5 text-secondary text-[11px] font-label-sm">
<span class="font-mono">IP: 88.12.44.115</span>
<span>· Sede Salamanca</span>
<span>· Aprobado por Propietario</span>
</div>
</div>
</div>
</div>
<!-- Compliance Footer Badge -->
<div class="p-3 bg-[#ECFDF5] border-t border-[#A7F3D0] flex items-center justify-between">
<div class="flex items-center gap-2 text-[#065F46] font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[16px]">verified</span>
<span>✓ Conforme al art. 30 del RGPD y Ley Orgánica 3/2018 (LOPDGDD)</span>
</div>
<button class="text-[#065F46] hover:underline font-label-sm text-label-sm font-semibold">
                Exportar Folio
              </button>
</div>
</div>
<!-- SECTION CARD 2: Políticas de Seguridad y Copias de Respaldo -->
<div class="bg-surface-container-lowest border border-outline-variant rounded shadow-[0_1px_3px_0_rgba(15,23,42,0.04)] overflow-hidden">
<div class="p-4 border-b border-outline-variant bg-surface-container-low flex items-center justify-between">
<h2 class="font-headline-sm text-headline-sm font-semibold text-primary">Políticas de Seguridad y Copias de Respaldo</h2>
<span class="px-2 py-0.5 bg-[#ECFDF5] text-[#065F46] border border-[#A7F3D0] rounded font-label-sm text-label-sm font-semibold">
                Activas
              </span>
</div>
<div class="p-4 space-y-4">
<!-- Policy 1: 2FA -->
<div class="flex items-start gap-3">
<div class="w-8 h-8 rounded bg-surface-container flex items-center justify-center shrink-0 border border-outline-variant text-primary">
<span class="material-symbols-outlined text-[18px]">phonelink_lock</span>
</div>
<div class="flex-1">
<div class="flex items-center justify-between">
<h3 class="font-label-md text-label-md font-semibold text-primary">Autenticación en Dos Factores (2FA)</h3>
<span class="text-[#065F46] font-label-sm text-label-sm font-semibold">100% Obligatorio</span>
</div>
<p class="font-body-sm text-body-sm text-secondary mt-0.5">
                    Obligatoria por Google Authenticator / SMS para el 100% de los asesores, colaboradores y personal administrativo colegiado.
                  </p>
</div>
</div>
<!-- Policy 2: Session timeout -->
<div class="flex items-start gap-3">
<div class="w-8 h-8 rounded bg-surface-container flex items-center justify-center shrink-0 border border-outline-variant text-primary">
<span class="material-symbols-outlined text-[18px]">timer</span>
</div>
<div class="flex-1">
<div class="flex items-center justify-between">
<h3 class="font-label-md text-label-md font-semibold text-primary">Caducidad de Sesiones por Inactividad</h3>
<span class="font-tabular-sm text-label-sm font-semibold text-primary">30 minutos</span>
</div>
<p class="font-body-sm text-body-sm text-secondary mt-0.5">
                    Cierre forzoso de pestaña ante inactividad física prolongada en terminales de agencia inmobiliaria. Configurable por Administrador.
                  </p>
</div>
</div>
<!-- Policy 3: Cloud encrypted backup -->
<div class="flex items-start gap-3">
<div class="w-8 h-8 rounded bg-surface-container flex items-center justify-center shrink-0 border border-outline-variant text-primary">
<span class="material-symbols-outlined text-[18px]">cloud_sync</span>
</div>
<div class="flex-1">
<div class="flex items-center justify-between">
<h3 class="font-label-md text-label-md font-semibold text-primary">Backup en la Nube Cifrado (UE)</h3>
<span class="text-[#065F46] font-label-sm text-label-sm font-semibold">Diario 04:00 AM</span>
</div>
<p class="font-body-sm text-body-sm text-secondary mt-0.5">
                    Copia diaria automática en centro de datos de la Unión Europea (Madrid/Frankfurt) con retención de 30 días y cifrado TLS 1.3 + AES-256.
                  </p>
</div>
</div>
<!-- Compliance Certificate Action Button -->
<div class="pt-3">
<button class="w-full py-2.5 px-4 bg-surface-container-lowest border border-outline-variant hover:bg-surface-container text-on-surface font-label-md text-label-md rounded flex items-center justify-center gap-2 shadow-sm transition-colors">
<span class="material-symbols-outlined text-[18px] text-secondary">verified_user</span>
<span>📥 Descargar Certificado de Cumplimiento RGPD</span>
</button>
</div>
</div>
</div>
</div>
</div>
</div>
</div>

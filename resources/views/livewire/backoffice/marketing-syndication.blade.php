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

<!-- PAGE HEADER & WORKSPACE ACTION CONTROLS -->
    <div class="mb-6 flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4 pb-4 border-b border-slate-200">
      <div>
        <div class="flex items-center gap-2 mb-1">
          <span class="px-2 py-0.5 text-[10px] font-bold tracking-wide uppercase bg-slate-200/80 text-slate-800 rounded">
            MARKETING MULTICANAL &amp; DIFUSIÓN DIGITAL
          </span>
          <span class="text-xs text-slate-400">·</span>
          <span class="text-xs font-medium text-slate-500 flex items-center gap-1">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Sincronización en curso
          </span>
        </div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
          Pasarela de Portales y Marketing Inmobiliario
        </h1>
        <p class="text-xs text-slate-600 mt-1 max-w-3xl">
          Sincronización bidireccional automática de inmuebles con Idealista, Fotocasa, Pisos.com y automatizaciones de WhatsApp Business.
        </p>
      </div>

      <!-- Action buttons -->
      <div class="flex items-center gap-2.5 flex-wrap">
        <button wire:click="forceSync" type="button" class="flex items-center gap-1.5 px-3 py-2 bg-white hover:bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 rounded-lg shadow-sm transition">
          <span class="material-symbols-outlined text-base text-blue-600">sync</span>
          <span>Forzar Sincronización Global</span>
        </button>

        <div class="relative">
          <select class="appearance-none bg-white border border-slate-200 text-xs font-semibold text-slate-700 py-2 pl-3 pr-8 rounded-lg shadow-sm focus:outline-none focus:ring-1 focus:ring-slate-400 cursor-pointer">
            <option>Estado: Todos los portales</option>
            <option>Solo Idealista</option>
            <option>Solo Fotocasa</option>
            <option>Solo Pisos.com</option>
            <option>Con Destacados Activos</option>
          </select>
          <span class="material-symbols-outlined text-base text-slate-400 absolute right-2 top-1/2 -translate-y-1/2 pointer-events-none">expand_more</span>
        </div>

        <button class="flex items-center gap-1.5 px-3.5 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-lg shadow-sm transition">
          <span class="material-symbols-outlined text-base">add</span>
          <span>+ Nueva Campaña</span>
        </button>
      </div>
    </div>

    <!-- TOP MARKETING METRICS (4 clean cards) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
      
      <!-- Card 1 -->
      <div class="bg-white p-4 rounded-xl border border-slate-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
        <div class="flex items-center justify-between text-slate-500 mb-2">
          <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Anuncios Activos en Portales</span>
          <span class="p-1.5 rounded-lg bg-blue-50 text-blue-700">
            <span class="material-symbols-outlined text-lg">public</span>
          </span>
        </div>
        <div class="text-2xl font-bold text-slate-900 tracking-tight">42 Inmuebles</div>
        <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-1 font-medium">
          <span class="text-emerald-700 font-semibold bg-emerald-50 px-1.5 py-0.5 rounded">94% catálogo</span>
          <span>· Sincronización en tiempo real</span>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="bg-white p-4 rounded-xl border border-slate-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
        <div class="flex items-center justify-between text-slate-500 mb-2">
          <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Leads y Contactos (Este Mes)</span>
          <span class="p-1.5 rounded-lg bg-emerald-50 text-emerald-700">
            <span class="material-symbols-outlined text-lg">trending_up</span>
          </span>
        </div>
        <div class="text-2xl font-bold text-slate-900 tracking-tight">284 Contactos</div>
        <div class="text-[11px] text-slate-500 mt-1 truncate font-medium">
          <span class="text-emerald-700 font-semibold">+18.5%</span> · 142 Idealista / 86 Fotocasa / 34 Pisos / 22 Web
        </div>
      </div>

      <!-- Card 3 -->
      <div class="bg-white p-4 rounded-xl border border-slate-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
        <div class="flex items-center justify-between text-slate-500 mb-2">
          <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Coste Medio por Contacto (CPL)</span>
          <span class="p-1.5 rounded-lg bg-amber-50 text-amber-700">
            <span class="material-symbols-outlined text-lg">euro</span>
          </span>
        </div>
        <div class="text-2xl font-bold text-slate-900 tracking-tight">€14.20 <span class="text-xs font-normal text-slate-500">/ lead</span></div>
        <div class="text-[11px] text-slate-500 mt-1 font-medium">
          Optimización de destacados y paquetes premium
        </div>
      </div>

      <!-- Card 4 -->
      <div class="bg-white p-4 rounded-xl border border-slate-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
        <div class="flex items-center justify-between text-slate-500 mb-2">
          <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Campañas WhatsApp Business</span>
          <span class="p-1.5 rounded-lg bg-emerald-50 text-emerald-700">
            <span class="material-symbols-outlined text-lg">forum</span>
          </span>
        </div>
        <div class="text-2xl font-bold text-slate-900 tracking-tight">1,420 Mensajes</div>
        <div class="text-[11px] text-slate-500 mt-1 font-medium flex items-center gap-1">
          <span class="text-emerald-700 font-semibold">Tasa 98%</span>
          <span>· 24 visitas presenciales generadas</span>
        </div>
      </div>

    </div>

    <!-- PORTAL INTEGRATION STATUS CARDS (4 horizontal cards) -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
      
      <!-- 1. Idealista -->
      <div class="bg-white rounded-xl p-4 border border-slate-200 shadow-sm hover:border-slate-300 transition">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
          <div class="flex items-center gap-2">
            <div class="w-7 h-7 rounded-lg bg-[#de1c5d]/10 text-[#de1c5d] font-bold flex items-center justify-center text-xs">
              id
            </div>
            <div>
              <div class="text-xs font-bold text-slate-900">Idealista API Oficial</div>
              <div class="text-[10px] text-slate-400">Sincronización XML/REST v4</div>
            </div>
          </div>
          <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> CONECTADO
          </span>
        </div>
        <div class="pt-3 space-y-1.5 text-xs">
          <div class="flex justify-between items-center text-slate-600">
            <span class="text-[11px]">Anuncios publicados:</span>
            <span class="font-bold text-slate-900">38 inmuebles</span>
          </div>
          <div class="flex justify-between items-center text-slate-600">
            <span class="text-[11px]">Destacados Oro:</span>
            <span class="font-semibold text-amber-700 bg-amber-50 px-1.5 py-0.5 rounded text-[10px]">12 de 15 usados</span>
          </div>
          <div class="flex justify-between items-center text-slate-600">
            <span class="text-[11px]">Leads del mes:</span>
            <span class="font-bold text-emerald-700">142 contactos</span>
          </div>
        </div>
      </div>

      <!-- 2. Fotocasa -->
      <div class="bg-white rounded-xl p-4 border border-slate-200 shadow-sm hover:border-slate-300 transition">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
          <div class="flex items-center gap-2">
            <div class="w-7 h-7 rounded-lg bg-blue-600/10 text-blue-700 font-bold flex items-center justify-center text-xs">
              fc
            </div>
            <div>
              <div class="text-xs font-bold text-slate-900">Fotocasa API Pro</div>
              <div class="text-[10px] text-slate-400">Conexión Adevinta Cloud</div>
            </div>
          </div>
          <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> SINCRONIZADO
          </span>
        </div>
        <div class="pt-3 space-y-1.5 text-xs">
          <div class="flex justify-between items-center text-slate-600">
            <span class="text-[11px]">Anuncios publicados:</span>
            <span class="font-bold text-slate-900">35 inmuebles</span>
          </div>
          <div class="flex justify-between items-center text-slate-600">
            <span class="text-[11px]">Destacados:</span>
            <span class="font-semibold text-slate-700 bg-slate-100 px-1.5 py-0.5 rounded text-[10px]">8 de 10 usados</span>
          </div>
          <div class="flex justify-between items-center text-slate-600">
            <span class="text-[11px]">Leads del mes:</span>
            <span class="font-bold text-emerald-700">86 contactos</span>
          </div>
        </div>
      </div>

      <!-- 3. Pisos.com -->
      <div class="bg-white rounded-xl p-4 border border-slate-200 shadow-sm hover:border-slate-300 transition">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
          <div class="flex items-center gap-2">
            <div class="w-7 h-7 rounded-lg bg-orange-500/10 text-orange-600 font-bold flex items-center justify-center text-xs">
              pi
            </div>
            <div>
              <div class="text-xs font-bold text-slate-900">Pisos.com</div>
              <div class="text-[10px] text-slate-400">Feed automático activo</div>
            </div>
          </div>
          <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> CONECTADO
          </span>
        </div>
        <div class="pt-3 space-y-1.5 text-xs">
          <div class="flex justify-between items-center text-slate-600">
            <span class="text-[11px]">Anuncios publicados:</span>
            <span class="font-bold text-slate-900">24 inmuebles</span>
          </div>
          <div class="flex justify-between items-center text-slate-600">
            <span class="text-[11px]">Posicionamiento:</span>
            <span class="font-semibold text-slate-700 text-[10px]">Estándar Plus</span>
          </div>
          <div class="flex justify-between items-center text-slate-600">
            <span class="text-[11px]">Leads del mes:</span>
            <span class="font-bold text-emerald-700">34 contactos</span>
          </div>
        </div>
      </div>

      <!-- 4. Habitaclia & Yaencontre -->
      <div class="bg-white rounded-xl p-4 border border-slate-200 shadow-sm hover:border-slate-300 transition">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
          <div class="flex items-center gap-2">
            <div class="w-7 h-7 rounded-lg bg-teal-600/10 text-teal-700 font-bold flex items-center justify-center text-xs">
              hb
            </div>
            <div>
              <div class="text-xs font-bold text-slate-900">Habitaclia &amp; Red</div>
              <div class="text-[10px] text-slate-400">Difusión regional multicanal</div>
            </div>
          </div>
          <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> CONECTADO
          </span>
        </div>
        <div class="pt-3 space-y-1.5 text-xs">
          <div class="flex justify-between items-center text-slate-600">
            <span class="text-[11px]">Anuncios publicados:</span>
            <span class="font-bold text-slate-900">20 inmuebles</span>
          </div>
          <div class="flex justify-between items-center text-slate-600">
            <span class="text-[11px]">Pasarela complementaria:</span>
            <span class="font-semibold text-slate-700 text-[10px]">Yaencontre OK</span>
          </div>
          <div class="flex justify-between items-center text-slate-600">
            <span class="text-[11px]">Leads del mes:</span>
            <span class="font-bold text-emerald-700">22 contactos</span>
          </div>
        </div>
      </div>

    </div>

    <!-- MAIN WORKSPACE: 2-COLUMN SPLIT (68% Left Portal Management Table / 32% Right WhatsApp Marketing Desk) -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
      
      <!-- LEFT COLUMN (68% -> xl:col-span-8): TABLA DE CONTROL DE PUBLICACIONES -->
      <div class="xl:col-span-8 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-slate-50/50">
          <div>
            <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
              <span class="material-symbols-outlined text-base text-slate-700">fact_check</span>
              Tabla de Control de Publicaciones en Portales (Inmueble a Inmueble)
            </h2>
            <p class="text-[11px] text-slate-500 mt-0.5">Control de sincronización, etiquetas de calidad y desactivación inmediata por formalización legal.</p>
          </div>
          <div class="flex items-center gap-2 text-xs">
            <span class="text-slate-500 text-[11px]">Filtrar:</span>
            <span class="px-2 py-1 bg-white border border-slate-200 rounded text-slate-700 font-medium">Activos (42)</span>
            <span class="px-2 py-1 bg-slate-100 text-slate-500 rounded">Reservados (1)</span>
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse text-xs">
            <thead>
              <tr class="bg-slate-50/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-200">
                <th class="py-3 px-4">Inmueble &amp; Ref</th>
                <th class="py-3 px-3">Precio &amp; CEE</th>
                <th class="py-3 px-2 text-center">Idealista</th>
                <th class="py-3 px-2 text-center">Fotocasa</th>
                <th class="py-3 px-2 text-center">Pisos.com</th>
                <th class="py-3 px-2 text-center">Web Propia</th>
                <th class="py-3 px-3 text-right">Leads</th>
                <th class="py-3 px-4 text-center">Acciones</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
              
              <!-- Row 1: Ático Almagro -->
              <tr class="hover:bg-slate-50/60 transition">
                <td class="py-3.5 px-4">
                  <div class="font-bold text-slate-900 text-xs">Ático Dúplex en Almagro, Chamberí</div>
                  <div class="text-[11px] text-slate-400 font-mono">REF-ALM-204 · 185 m² · 3D/3B</div>
                </td>
                <td class="py-3.5 px-3">
                  <div class="font-bold text-slate-900">€1,450,000</div>
                  <span class="inline-block mt-0.5 px-1.5 py-0.2 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">
                    CEE: B (48 kWh)
                  </span>
                </td>
                <td class="py-3.5 px-2 text-center">
                  <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Destacado Oro
                  </span>
                </td>
                <td class="py-3.5 px-2 text-center">
                  <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Activo
                  </span>
                </td>
                <td class="py-3.5 px-2 text-center">
                  <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-700">
                    ON
                  </span>
                </td>
                <td class="py-3.5 px-2 text-center">
                  <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700">
                    Portada VIP
                  </span>
                </td>
                <td class="py-3.5 px-3 text-right">
                  <div class="font-bold text-slate-900">42</div>
                  <div class="text-[10px] text-emerald-700 font-medium">3 visitas</div>
                </td>
                <td class="py-3.5 px-4 text-center">
                  <button class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold text-[11px] rounded transition">
                    Gestionar Anuncio
                  </button>
                </td>
              </tr>

              <!-- Row 2: Piso Lista -->
              <tr class="hover:bg-slate-50/60 transition">
                <td class="py-3.5 px-4">
                  <div class="font-bold text-slate-900 text-xs">Piso Señorial en Lista, Barrio Salamanca</div>
                  <div class="text-[11px] text-slate-400 font-mono">REF-SAL-108 · 120 m² · 2D/2B</div>
                </td>
                <td class="py-3.5 px-3">
                  <div class="font-bold text-slate-900">€890,000</div>
                  <span class="inline-block mt-0.5 px-1.5 py-0.2 rounded text-[10px] font-bold bg-amber-100 text-amber-800">
                    CEE: C (62 kWh)
                  </span>
                </td>
                <td class="py-3.5 px-2 text-center">
                  <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Activo
                  </span>
                </td>
                <td class="py-3.5 px-2 text-center">
                  <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Destacado
                  </span>
                </td>
                <td class="py-3.5 px-2 text-center">
                  <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-700">
                    ON
                  </span>
                </td>
                <td class="py-3.5 px-2 text-center">
                  <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-700">
                    ON
                  </span>
                </td>
                <td class="py-3.5 px-3 text-right">
                  <div class="font-bold text-slate-900">29</div>
                  <div class="text-[10px] text-slate-400">1 visita</div>
                </td>
                <td class="py-3.5 px-4 text-center">
                  <button class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold text-[11px] rounded transition">
                    Gestionar Anuncio
                  </button>
                </td>
              </tr>

              <!-- Row 3: Villa Conde Orgaz -->
              <tr class="hover:bg-slate-50/60 transition">
                <td class="py-3.5 px-4">
                  <div class="font-bold text-slate-900 text-xs">Villa Independiente en Conde Orgaz</div>
                  <div class="text-[11px] text-slate-400 font-mono">REF-CON-315 · 420 m² · Parcela 850 m²</div>
                </td>
                <td class="py-3.5 px-3">
                  <div class="font-bold text-slate-900">€2,650,000</div>
                  <span class="inline-block mt-0.5 px-1.5 py-0.2 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">
                    CEE: A (22 kWh)
                  </span>
                </td>
                <td class="py-3.5 px-2 text-center">
                  <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-purple-50 text-purple-800 border border-purple-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-purple-600"></span> Lujo Top
                  </span>
                </td>
                <td class="py-3.5 px-2 text-center">
                  <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Activo
                  </span>
                </td>
                <td class="py-3.5 px-2 text-center">
                  <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-medium bg-slate-100 text-slate-400">
                    OFF
                  </span>
                </td>
                <td class="py-3.5 px-2 text-center">
                  <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700">
                    Exclusiva
                  </span>
                </td>
                <td class="py-3.5 px-3 text-right">
                  <div class="font-bold text-slate-900">19</div>
                  <div class="text-[10px] text-purple-700 font-medium">VIP Leads</div>
                </td>
                <td class="py-3.5 px-4 text-center">
                  <button class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold text-[11px] rounded transition">
                    Gestionar Anuncio
                  </button>
                </td>
              </tr>

              <!-- Row 4: Piso Recoletos -->
              <tr class="hover:bg-slate-50/60 transition">
                <td class="py-3.5 px-4">
                  <div class="font-bold text-slate-900 text-xs">Piso Reformado en Recoletos</div>
                  <div class="text-[11px] text-slate-400 font-mono">REF-REC-042 · 140 m² · Alquiler Lujo</div>
                </td>
                <td class="py-3.5 px-3">
                  <div class="font-bold text-slate-900">€4,200 <span class="text-[10px] text-slate-500 font-normal">/mes</span></div>
                  <span class="inline-block mt-0.5 px-1.5 py-0.2 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">
                    CEE: B (45 kWh)
                  </span>
                </td>
                <td class="py-3.5 px-2 text-center">
                  <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Alquiler Top
                  </span>
                </td>
                <td class="py-3.5 px-2 text-center">
                  <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Activo
                  </span>
                </td>
                <td class="py-3.5 px-2 text-center">
                  <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-700">
                    ON
                  </span>
                </td>
                <td class="py-3.5 px-2 text-center">
                  <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-700">
                    ON
                  </span>
                </td>
                <td class="py-3.5 px-3 text-right">
                  <div class="font-bold text-slate-900">31</div>
                  <div class="text-[10px] text-slate-400">4 cualif.</div>
                </td>
                <td class="py-3.5 px-4 text-center">
                  <button class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold text-[11px] rounded transition">
                    Gestionar Anuncio
                  </button>
                </td>
              </tr>

              <!-- Row 5: Chalet Mirasierra (PROTEGIDO / RETIRADO TRAS ARRAS) -->
              <tr class="bg-amber-50/40 hover:bg-amber-50/70 transition">
                <td class="py-3.5 px-4">
                  <div class="flex items-center gap-1.5">
                    <span class="font-bold text-slate-900 text-xs">Chalet Mirasierra (Reservado con Arras)</span>
                    <span class="material-symbols-outlined text-sm text-amber-600">lock</span>
                  </div>
                  <div class="text-[11px] text-slate-500 font-mono">REF-MIR-192 · Escrow Señalizado</div>
                </td>
                <td class="py-3.5 px-3">
                  <div class="font-bold text-slate-900">€1,180,000</div>
                  <span class="inline-block mt-0.5 px-1.5 py-0.2 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">
                    CEE: A
                  </span>
                </td>
                <td colspan="4" class="py-3.5 px-2 text-center">
                  <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-100/80 border border-amber-300 rounded-md text-[10px] font-bold text-amber-900">
                    <span class="material-symbols-outlined text-sm text-amber-700">shield</span>
                    AUTO-RETIRADO TRAS FIRMA DE ARRAS CC 1454 (Protección de llamadas residuales)
                  </div>
                </td>
                <td class="py-3.5 px-3 text-right">
                  <div class="font-bold text-slate-500">48</div>
                  <div class="text-[10px] text-slate-400">Histórico</div>
                </td>
                <td class="py-3.5 px-4 text-center">
                  <button class="px-2.5 py-1.5 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold text-[11px] rounded transition">
                    Ver Historial
                  </button>
                </td>
              </tr>

            </tbody>
          </table>
        </div>

        <!-- Table Footer / Tip -->
        <div class="p-3 bg-slate-50 border-t border-slate-200 text-[11px] text-slate-500 flex items-center justify-between">
          <div class="flex items-center gap-1.5">
            <span class="material-symbols-outlined text-sm text-slate-400">info</span>
            <span>Los cambios de precio y fotos se sincronizan automáticamente con la API de Idealista y Fotocasa en &lt; 5 minutos.</span>
          </div>
          <div class="font-semibold text-slate-600">Mostrando 5 de 42 inmuebles</div>
        </div>
      </div>

      <!-- RIGHT COLUMN (32% -> xl:col-span-4): WHATSAPP MARKETING DESK -->
      <div class="xl:col-span-4 space-y-4">
        
        <!-- Elevated white card with WhatsApp brand accents -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4">
          
          <!-- Header -->
          <div class="flex items-center justify-between pb-3.5 border-b border-slate-100">
            <div class="flex items-center gap-2">
              <div class="w-8 h-8 rounded-lg bg-emerald-500 text-white flex items-center justify-center shadow-sm">
                <span class="material-symbols-outlined text-xl">chat</span>
              </div>
              <div>
                <h3 class="text-xs font-bold text-slate-900 leading-tight">Centro de Mensajería WhatsApp Business API</h3>
                <p class="text-[10px] text-slate-500">Meta Cloud API · Verificación Empresa</p>
              </div>
            </div>
            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
              Activo: +34 644 12 34 56
            </span>
          </div>

          <!-- Section 2: Plantillas Oficiales Homologadas por Meta -->
          <div class="mt-4">
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2 flex items-center justify-between">
              <span>Plantillas Homologadas por Meta</span>
              <span class="text-[10px] text-emerald-700 bg-emerald-50 px-1 rounded">3 activas</span>
            </div>

            <div class="space-y-2.5">
              
              <!-- Plantilla 1 -->
              <div class="p-3 rounded-lg border border-slate-200 bg-slate-50/70 hover:bg-slate-50 transition">
                <div class="flex items-center justify-between mb-1">
                  <span class="text-xs font-bold text-slate-800">Envío de Ficha con Dossier PDF</span>
                  <span class="text-[10px] font-semibold text-emerald-700 bg-emerald-100/70 px-1.5 py-0.2 rounded">Aprobada</span>
                </div>
                <p class="text-[11px] text-slate-600 italic bg-white p-2 rounded border border-slate-200/80 mb-2">
                  "Hola {{1}}, le comparto la ficha del inmueble en {{2}} con afinidad del {{3}}% calculada por nuestro matching..."
                </p>
                <div class="flex justify-between items-center text-[10px] text-slate-400">
                  <span>Variables: Nombre, Calle, % Afin.</span>
                  <button class="text-emerald-700 hover:text-emerald-800 font-bold flex items-center gap-0.5">
                    Usar plantilla <span class="material-symbols-outlined text-xs">arrow_forward</span>
                  </button>
                </div>
              </div>

              <!-- Plantilla 2 -->
              <div class="p-3 rounded-lg border border-slate-200 bg-slate-50/70 hover:bg-slate-50 transition">
                <div class="flex items-center justify-between mb-1">
                  <span class="text-xs font-bold text-slate-800">Confirmación de Visita y Enlace a Hoja Digital</span>
                  <span class="text-[10px] font-semibold text-emerald-700 bg-emerald-100/70 px-1.5 py-0.2 rounded">Aprobada</span>
                </div>
                <p class="text-[11px] text-slate-600 italic bg-white p-2 rounded border border-slate-200/80 mb-2">
                  "Le recordamos su cita hoy a las {{1}}h con Carlos Mendoza para visitar el inmueble en {{2}}. Puede firmar la hoja..."
                </p>
                <div class="flex justify-between items-center text-[10px] text-slate-400">
                  <span>Variables: Hora, Dirección</span>
                  <button class="text-emerald-700 hover:text-emerald-800 font-bold flex items-center gap-0.5">
                    Usar plantilla <span class="material-symbols-outlined text-xs">arrow_forward</span>
                  </button>
                </div>
              </div>

              <!-- Plantilla 3 -->
              <div class="p-3 rounded-lg border border-slate-200 bg-slate-50/70 hover:bg-slate-50 transition">
                <div class="flex items-center justify-between mb-1">
                  <span class="text-xs font-bold text-slate-800">Alerta de Bajada de Precio para Compradores Cualificados</span>
                  <span class="text-[10px] font-semibold text-emerald-700 bg-emerald-100/70 px-1.5 py-0.2 rounded">Aprobada</span>
                </div>
                <p class="text-[11px] text-slate-600 italic bg-white p-2 rounded border border-slate-200/80 mb-2">
                  "Oportunidad de mercado: el activo en {{1}} que cumple con su presupuesto acaba de ajustar su precio a {{2}}..."
                </p>
                <div class="flex justify-between items-center text-[10px] text-slate-400">
                  <span>Variables: Ubicación, Nuevo Precio</span>
                  <button class="text-emerald-700 hover:text-emerald-800 font-bold flex items-center gap-0.5">
                    Usar plantilla <span class="material-symbols-outlined text-xs">arrow_forward</span>
                  </button>
                </div>
              </div>

            </div>
          </div>

          <!-- Section 3: Disparador de Campaña Rápida -->
          <div class="mt-4 pt-3.5 border-t border-slate-100">
            <div class="flex items-center justify-between mb-2">
              <span class="text-xs font-bold text-slate-900">Enviar a 5 Compradores Afines de la Cartera</span>
              <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded">Matching IA OK</span>
            </div>
            <p class="text-[11px] text-slate-500 mb-3">
              Cruce automático con compradores solventes acreditados con presupuesto entre €1.2M y €1.6M para el Ático Almagro.
            </p>
            <button wire:click="sendWhatsAppCampaign" type="button" class="w-full py-2.5 px-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-lg shadow-sm flex items-center justify-center gap-2 transition active:scale-[0.99]">
              <span class="material-symbols-outlined text-base">send</span>
              <span>Disparar Campaña WhatsApp (5 destinatarios)</span>
            </button>
          </div>

        </div>

        <!-- Section 4: Últimas Notificaciones de Portales -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4">
          <div class="flex items-center justify-between pb-2.5 border-b border-slate-100">
            <h4 class="text-xs font-bold text-slate-900 flex items-center gap-1.5">
              <span class="material-symbols-outlined text-base text-slate-500">notifications_active</span>
              Últimas Notificaciones de Portales
            </h4>
            <span class="text-[10px] text-slate-400">En tiempo real</span>
          </div>

          <div class="mt-3 space-y-3">
            <div class="p-3 bg-slate-50 rounded-lg border border-slate-200/90 text-xs">
              <div class="flex items-center justify-between mb-1">
                <span class="px-1.5 py-0.5 bg-[#de1c5d]/10 text-[#de1c5d] font-bold text-[10px] rounded">Idealista Lead</span>
                <span class="text-[10px] text-slate-400">Hace 12 min</span>
              </div>
              <div class="font-bold text-slate-900">D. Alberto Saavedra</div>
              <div class="text-[11px] text-slate-600 mt-0.5">Interesado en Ático Dúplex Almagro (REF-ALM-204)</div>
              <div class="mt-2 pt-2 border-t border-slate-200 text-[10px] text-slate-500 flex items-center justify-between">
                <span class="flex items-center gap-1 text-emerald-700 font-semibold">
                  <span class="material-symbols-outlined text-xs">check_circle</span>
                  Teléfono y email capturados en CRM
                </span>
                <button class="font-bold text-slate-900 hover:underline">Ver Contacto</button>
              </div>
            </div>

            <div class="p-3 bg-slate-50 rounded-lg border border-slate-200/90 text-xs">
              <div class="flex items-center justify-between mb-1">
                <span class="px-1.5 py-0.5 bg-blue-600/10 text-blue-700 font-bold text-[10px] rounded">Fotocasa Lead</span>
                <span class="text-[10px] text-slate-400">Hace 48 min</span>
              </div>
              <div class="font-bold text-slate-900">Dña. Marta Villegas</div>
              <div class="text-[11px] text-slate-600 mt-0.5">Solicitud de visita para Piso Señorial en Lista</div>
              <div class="mt-2 pt-2 border-t border-slate-200 text-[10px] text-slate-500 flex items-center justify-between">
                <span class="flex items-center gap-1 text-emerald-700 font-semibold">
                  <span class="material-symbols-outlined text-xs">check_circle</span>
                  Ficha sincronizada
                </span>
                <button class="font-bold text-slate-900 hover:underline">Ver Contacto</button>
              </div>
            </div>
          </div>
        </div>

      </div>

    </div>
</div>

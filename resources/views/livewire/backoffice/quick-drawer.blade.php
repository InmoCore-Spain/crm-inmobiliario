<div x-data="{ 
         get isOpen() { return (window.Alpine && Alpine.store('drawer')) ? Alpine.store('drawer').open : this.localOpen; },
         set isOpen(val) { if (window.Alpine && Alpine.store('drawer')) { Alpine.store('drawer').open = val; } this.localOpen = val; },
         localOpen: false, 
         tab: 'contacto' 
     }" 
     x-on:open-quick-drawer.window="isOpen = true" 
     x-on:close-quick-drawer.window="isOpen = false" 
     x-on:keydown.escape.window="isOpen = false" 
     x-cloak>
    <!-- BACKDROP BLUR OVERLAY -->
    <div x-show="isOpen" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="isOpen = false" 
         class="fixed inset-0 bg-neutral-900/40 backdrop-blur-xs z-[60] transition-opacity cursor-pointer">
    </div>

    <!-- RIGHT DRAWER PANEL: Quick Action Drawer (460px) -->
    <aside x-show="isOpen"
           x-transition:enter="transition ease-out duration-300 transform"
           x-transition:enter-start="translate-x-full"
           x-transition:enter-end="translate-x-0"
           x-transition:leave="transition ease-in duration-200 transform"
           x-transition:leave-start="translate-x-0"
           x-transition:leave-end="translate-x-full"
           aria-labelledby="drawer-title" 
           aria-modal="true" 
           class="fixed right-0 top-0 h-full w-[460px] max-w-full bg-surface-container-lowest border-l border-outline-variant shadow-2xl z-[70] flex flex-col justify-between overflow-hidden" 
           role="dialog">
<!-- DRAWER HEADER & ACTION SELECTOR TABS -->
<header class="p-5 border-b border-outline-variant bg-surface-container-lowest shrink-0">
<!-- Top Title Bar with Close -->
<div class="flex items-start justify-between gap-3 mb-2">
<div>
<div class="flex items-center gap-1.5 mb-0.5">
<span class="px-1.5 py-0.5 text-label-sm font-label-sm uppercase tracking-wide bg-surface-container text-secondary rounded">
              Panel Express
            </span>
<span class="text-label-sm font-label-sm text-secondary">· Agente #2841</span>
</div>
<h2 class="text-headline-md font-headline-md text-primary tracking-tight" id="drawer-title">
            Acción Rápida de Entrada de Datos
          </h2>
</div>
<button @click="isOpen = false" aria-label="Cerrar panel rápido" class="cursor-pointer text-secondary hover:text-primary p-1 rounded hover:bg-surface-container transition-colors duration-150 flex items-center justify-center text-label-md font-label-md" type="button">
<span class="font-semibold">✕ (Esc)</span>
</button>
</div>
<p class="text-body-sm font-body-sm text-secondary mb-4 leading-relaxed">
        Captura ágil de contactos, operaciones o citas sin abandonar la pantalla actual.
      </p>
<!-- 3 Segmented Quick Action Tabs -->
<div class="grid grid-cols-3 gap-1.5 p-1 bg-surface-container-low rounded border border-outline-variant">
<button @click="tab = 'contacto'" :class="tab === 'contacto' ? 'bg-primary-container text-on-primary shadow-sm' : 'text-secondary hover:text-primary hover:bg-surface-container'" class="flex items-center justify-center gap-1 py-1.5 px-2 rounded font-label-md text-label-md transition-all cursor-pointer" type="button">
<span class="material-symbols-outlined text-sm" data-icon="person">person</span>
<span class="truncate">Contacto</span>
</button>
<button @click="tab = 'oferta'" :class="tab === 'oferta' ? 'bg-primary-container text-on-primary shadow-sm' : 'text-secondary hover:text-primary hover:bg-surface-container'" class="flex items-center justify-center gap-1 py-1.5 px-2 rounded font-label-md text-label-md transition-all cursor-pointer" type="button">
<span class="material-symbols-outlined text-sm" data-icon="work">work</span>
<span class="truncate">Oferta</span>
</button>
<button @click="tab = 'visita'" :class="tab === 'visita' ? 'bg-primary-container text-on-primary shadow-sm' : 'text-secondary hover:text-primary hover:bg-surface-container'" class="flex items-center justify-center gap-1 py-1.5 px-2 rounded font-label-md text-label-md transition-all cursor-pointer" type="button">
<span class="material-symbols-outlined text-sm" data-icon="calendar_month">calendar_month</span>
<span class="truncate">Visita</span>
</button>
</div>
</header>
<!-- DRAWER SCROLLABLE BODY FORM -->
<div class="flex-1 overflow-y-auto px-5 py-4 space-y-4">
<!-- 1. Sub-Type Radio Toggle -->
<div class="space-y-2">
<label class="block text-label-md font-label-md text-primary font-semibold">
          Rol Principal del Contacto
        </label>
<div class="grid grid-cols-2 gap-2">
<!-- Selected: Comprador / Demandante -->
<label class="flex items-center gap-2.5 p-2.5 bg-secondary-fixed/30 border-2 border-primary-container rounded cursor-pointer transition-colors">
<input checked="" class="text-primary-container focus:ring-primary h-4 w-4 border-outline" name="contact_type" type="radio" value="buyer"/>
<div>
<div class="text-label-md font-label-md text-primary font-semibold leading-tight">Comprador / Demandante</div>
<div class="text-label-sm font-label-sm text-secondary leading-none mt-0.5">En búsqueda activa</div>
</div>
</label>
<!-- Unselected: Propietario / Vendedor -->
<label class="flex items-center gap-2.5 p-2.5 bg-surface-container-lowest border border-outline-variant rounded hover:bg-surface-container-low cursor-pointer transition-colors">
<input class="text-primary focus:ring-primary h-4 w-4 border-outline" name="contact_type" type="radio" value="seller"/>
<div>
<div class="text-label-md font-label-md text-primary font-medium leading-tight">Propietario / Vendedor</div>
<div class="text-label-sm font-label-sm text-secondary leading-none mt-0.5">Captación y encargo</div>
</div>
</label>
</div>
<!-- Quick Matching Badge -->
<div class="flex items-center gap-2 p-2 bg-surface-container-low border border-outline-variant rounded text-label-sm font-label-sm text-secondary">
<span class="material-symbols-outlined text-sm text-primary" data-icon="auto_awesome">auto_awesome</span>
<span>Se activará el motor de cruce automático (Matching IA) tras guardar.</span>
</div>
</div>
<!-- 2. Form Input Fields Grid -->
<div class="space-y-3.5 pt-1">
<!-- Nombre y Apellidos -->
<div>
<label class="block text-label-md font-label-md text-primary font-medium mb-1">
            Nombre y Apellidos <span class="text-error">*</span>
</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-2.5 top-2 text-secondary text-lg" data-icon="badge">badge</span>
<input class="w-full pl-8 pr-3 py-1.5 text-body-md font-body-md bg-surface-container-lowest border border-outline rounded text-primary focus:border-primary focus:ring-1 focus:ring-primary" type="text" value="D. Alberto Saavedra Gómez"/>
</div>
</div>
<!-- Documento de Identidad (Spanish Validation Layout) -->
<div>
<label class="block text-label-md font-label-md text-primary font-medium mb-1">
            Documento de Identidad (DNI / NIE / CIF)
          </label>
<div class="grid grid-cols-12 gap-2">
<select class="col-span-4 py-1.5 px-2 text-body-md font-body-md bg-surface-container-lowest border border-outline rounded text-primary focus:border-primary focus:ring-1 focus:ring-primary">
<option selected="">DNI</option>
<option>NIE</option>
<option>Pasaporte</option>
<option>CIF</option>
</select>
<div class="col-span-8 relative">
<input class="w-full pl-3 pr-28 py-1.5 text-body-md font-body-md bg-surface-container-lowest border border-outline rounded text-primary font-mono focus:border-primary focus:ring-1 focus:ring-primary" type="text" value="51892014-X"/>
<div class="absolute right-2 top-1.5 flex items-center gap-1 text-label-sm font-label-sm bg-surface-container text-primary px-1.5 py-0.5 rounded border border-outline-variant">
<span class="material-symbols-outlined text-xs text-primary" data-icon="check_circle">check_circle</span>
<span>Cotejo OK</span>
</div>
</div>
</div>
</div>
<!-- Teléfono Directo + WhatsApp verification -->
<div>
<label class="block text-label-md font-label-md text-primary font-medium mb-1">
            Teléfono Directo <span class="text-error">*</span>
</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-2.5 top-2 text-secondary text-lg" data-icon="call">call</span>
<input class="w-full pl-8 pr-24 py-1.5 text-body-md font-body-md bg-surface-container-lowest border border-outline rounded text-primary focus:border-primary focus:ring-1 focus:ring-primary" type="tel" value="+34 620 44 88 12"/>
<div class="absolute right-2 top-1.5 flex items-center gap-1 text-label-sm font-label-sm text-secondary bg-surface-container-high px-1.5 py-0.5 rounded">
<span class="material-symbols-outlined text-xs" data-icon="chat">chat</span>
<span>WhatsApp</span>
</div>
</div>
</div>
<!-- Correo Electrónico -->
<div>
<label class="block text-label-md font-label-md text-primary font-medium mb-1">
            Correo Electrónico
          </label>
<div class="relative">
<span class="material-symbols-outlined absolute left-2.5 top-2 text-secondary text-lg" data-icon="mail">mail</span>
<input class="w-full pl-8 pr-3 py-1.5 text-body-md font-body-md bg-surface-container-lowest border border-outline rounded text-primary focus:border-primary focus:ring-1 focus:ring-primary" type="email" value="alberto.saavedra@inversiones.es"/>
</div>
</div>
<!-- Canal de Procedencia -->
<div>
<label class="block text-label-md font-label-md text-primary font-medium mb-1">
            Canal de Procedencia
          </label>
<div class="relative">
<span class="material-symbols-outlined absolute left-2.5 top-2 text-secondary text-lg" data-icon="hub">hub</span>
<select class="w-full pl-8 pr-8 py-1.5 text-body-md font-body-md bg-surface-container-lowest border border-outline rounded text-primary focus:border-primary focus:ring-1 focus:ring-primary appearance-none">
<option selected="">Portal Idealista (Lead directo) ▾</option>
<option>Portal Fotocasa</option>
<option>Recomendación Notaría / Gestoría</option>
<option>Paseante / Escaparate Salamanca</option>
<option>Campaña Private Banking</option>
</select>
<span class="material-symbols-outlined absolute right-2.5 top-2 text-secondary pointer-events-none text-base" data-icon="expand_more">expand_more</span>
</div>
</div>
<!-- Presupuesto Máximo de Compra + Checkbox Fondos -->
<div class="p-3 bg-surface-container-low rounded border border-outline-variant space-y-2">
<div class="flex items-center justify-between">
<label class="text-label-md font-label-md text-primary font-semibold">
              Presupuesto Máximo de Compra
            </label>
<span class="text-label-sm font-label-sm text-secondary">Rango Prime</span>
</div>
<div class="relative">
<span class="material-symbols-outlined absolute left-2.5 top-2 text-secondary text-lg" data-icon="euro">euro</span>
<input class="w-full pl-8 pr-3 py-1.5 text-headline-sm font-headline-sm bg-surface-container-lowest border border-outline rounded text-primary font-semibold focus:border-primary focus:ring-1 focus:ring-primary" type="text" value="€ 1.400.000"/>
</div>
<label class="flex items-center gap-2 cursor-pointer pt-1">
<input checked="" class="h-4 w-4 rounded border-outline text-primary focus:ring-primary" type="checkbox"/>
<span class="text-label-sm font-label-sm text-on-surface-variant font-medium">
              Dispone de fondos propios sin hipoteca (Equity confirmada)
            </span>
</label>
</div>
<!-- Zonas de Interés en Madrid (Multi-select tags) -->
<div>
<label class="block text-label-md font-label-md text-primary font-medium mb-1">
            Zonas de Interés en Madrid
          </label>
<div class="flex flex-wrap gap-1.5 p-2 bg-surface-container-lowest border border-outline rounded min-h-[42px] items-center">
<span class="inline-flex items-center gap-1 px-2 py-0.5 bg-surface-container text-primary rounded text-label-sm font-label-sm font-semibold border border-outline-variant">
<span>Chamberí - Almagro</span>
<button class="text-secondary hover:text-primary" type="button">✕</button>
</span>
<span class="inline-flex items-center gap-1 px-2 py-0.5 bg-surface-container text-primary rounded text-label-sm font-label-sm font-semibold border border-outline-variant">
<span>Barrio Salamanca</span>
<button class="text-secondary hover:text-primary" type="button">✕</button>
</span>
<input class="border-0 p-0 text-body-sm font-body-sm focus:ring-0 text-secondary placeholder:text-outline w-28 bg-transparent" placeholder="+ Añadir barrio..." type="text"/>
</div>
</div>
<!-- Tipología Deseada -->
<div class="grid grid-cols-1 gap-2">
<label class="block text-label-md font-label-md text-primary font-medium">
            Tipología y Requisitos Mínimos
          </label>
<div class="grid grid-cols-2 gap-2">
<div class="relative">
<select class="w-full px-2.5 py-1.5 text-body-sm font-body-sm bg-surface-container-lowest border border-outline rounded text-primary focus:border-primary focus:ring-1 focus:ring-primary appearance-none">
<option selected="">Ático o Piso Señorial con Terraza ▾</option>
<option>Planta noble exterior</option>
<option>Edificio Clásico Representativo</option>
<option>Chalet Independiente</option>
</select>
<span class="material-symbols-outlined absolute right-2 top-2 text-secondary pointer-events-none text-base" data-icon="expand_more">expand_more</span>
</div>
<div class="relative">
<input class="w-full px-2.5 py-1.5 text-body-sm font-body-sm bg-surface-container-lowest border border-outline rounded text-primary focus:border-primary focus:ring-1 focus:ring-primary" type="text" value="Mínimo 3 habs / 2 baños"/>
</div>
</div>
</div>
<!-- Asesor Asignado -->
<div>
<label class="block text-label-md font-label-md text-primary font-medium mb-1">
            Asesor Asignado
          </label>
<div class="relative">
<span class="material-symbols-outlined absolute left-2.5 top-2 text-secondary text-lg" data-icon="person_pin">person_pin</span>
<select class="w-full pl-8 pr-8 py-1.5 text-body-md font-body-md bg-surface-container-lowest border border-outline rounded text-primary focus:border-primary focus:ring-1 focus:ring-primary appearance-none">
<option selected="">Carlos Mendoza (Col. #2841) ▾</option>
<option>Beatriz Aranda (Col. #1904)</option>
<option>Gonzalo De La Serna (Director Transacciones)</option>
</select>
<span class="material-symbols-outlined absolute right-2.5 top-2 text-secondary pointer-events-none text-base" data-icon="expand_more">expand_more</span>
</div>
</div>
</div>
<!-- 3. Legal & Regulatory Compliance (Spanish Real Estate Law) -->
<div class="border-t border-outline-variant pt-3 space-y-2.5 bg-surface-container-low p-3 rounded">
<div class="flex items-center gap-1.5 text-label-sm font-label-sm font-bold text-primary">
<span class="material-symbols-outlined text-sm text-primary" data-icon="gavel">gavel</span>
<span>SEGURIDAD JURÍDICA Y CUMPLIMIENTO NORMATIVO</span>
</div>
<!-- RGPD Checkbox -->
<label class="flex items-start gap-2 cursor-pointer">
<input checked="" class="h-4 w-4 mt-0.5 rounded border-outline text-primary focus:ring-primary shrink-0" type="checkbox"/>
<span class="text-body-sm font-body-sm text-secondary leading-snug">
            Consentimiento RGPD firmado para prospección comercial y comunicaciones por WhatsApp (Ley Orgánica 3/2018 LOPDGDD).
          </span>
</label>
<!-- PBC Warning Alert -->
<div class="flex items-start gap-2 p-2 bg-surface-container-lowest border border-outline-variant rounded">
<span class="material-symbols-outlined text-sm text-secondary shrink-0 mt-0.5" data-icon="verified_user">verified_user</span>
<p class="text-label-sm font-label-sm text-on-surface-variant leading-tight">
<strong class="font-semibold text-primary">Alerta PBC:</strong> Se requerirá comprobación formal de blanqueo (Ley 10/2010 PBC) antes de elevar contrato de arras.
          </p>
</div>
</div>
</div>
<!-- DRAWER FOOTER & SUBMIT BUTTONS (Sticky at bottom) -->
<footer class="p-4 border-t border-outline-variant bg-surface-container-lowest space-y-2 shrink-0">
<!-- Primary Action: Guardar y Cruzar -->
<button class="w-full py-2.5 px-4 bg-primary text-on-primary hover:bg-neutral-800 rounded font-label-md text-label-md font-bold flex items-center justify-center gap-2 shadow transition-colors" type="button">
<span class="material-symbols-outlined text-base" data-icon="bolt">bolt</span>
<span>Guardar Cliente y Cruzar con Cartera</span>
</button>
<!-- Secondary Action: Guardar y Programar Visita -->
<button class="w-full py-2 px-4 bg-surface-container-lowest text-primary hover:bg-surface-container border border-outline rounded font-label-md text-label-md font-semibold flex items-center justify-center gap-1.5 transition-colors" type="button">
<span class="material-symbols-outlined text-base text-secondary" data-icon="calendar_add_on">calendar_add_on</span>
<span>Guardar y Programar Visita Inmediata</span>
</button>
<!-- Tertiary Action: Cancelar -->
<div class="text-center pt-1">
<button @click="isOpen = false" class="cursor-pointer text-label-md font-label-md text-secondary hover:text-primary transition-colors underline decoration-outline-variant" type="button">
          Cancelar
        </button>
</div>
</footer>
</aside>

</div>

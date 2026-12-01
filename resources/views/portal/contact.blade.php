@extends('layouts.portal')

@section('title', 'Contacto & Reserva de Cita VIP | ' . ($currentAgency->commercial_name ?? 'Salamanca Luxury Real Estate'))

@section('content')

@php
    $sections = $themeSetting?->getSectionsForPage('contact') ?? \App\Models\ThemeSetting::defaultSectionsForPage('contact');
@endphp

@foreach($sections as $sec)
    @php
        $secId = $sec['id'];
        $baseType = preg_replace('/(_copy_\d+|_copy|_copy_[a-zA-Z0-9]+|_[a-zA-Z0-9]{13})$/', '', $secId);
        $s = $sec['settings'] ?? [];
        $isEnabled = $sec['enabled'] ?? true;
    @endphp

    @if($baseType === 'contact_hero')
        @php
            $contactBadge = $s['badge'] ?? 'Atención Personalizada';
            $contactShowBadge = filter_var($s['show_badge'] ?? true, FILTER_VALIDATE_BOOLEAN);
            $contactTitle = $s['title'] ?? 'Contacto & Cita VIP';
            $contactSubtitle = $s['subtitle'] ?? 'Póngase en contacto con nuestro equipo de asesores patrimoniales para una consulta confidencial o visite nuestra sede.';
            $contactAlign = $s['alignment'] ?? 'center';
            $contactPadding = $s['padding'] ?? 'standard';
            $contactBg = $s['bg_style'] ?? 'soft_surface';
            $contactPadClass = match($contactPadding) { 'compact' => 'py-10', 'generous' => 'py-24', default => 'py-16' };
            $contactBgClass = match($contactBg) {
                'dark' => 'bg-slate-950 text-white border-b border-slate-800',
                'white' => 'bg-white text-slate-900 border-b border-slate-200',
                'transparent' => 'bg-transparent text-slate-900 border-b border-slate-200/70',
                default => 'bg-brand-soft text-slate-900 border-b border-slate-200'
            };
            $contactIsDark = $contactBg === 'dark';
            $heroPhone = $currentAgency->phone ?? ($themeSetting->header_phone ?? '');
            $heroEmail = $currentAgency->email ?? '';
            $heroWa = preg_replace('/[^0-9]/', '', (string)($themeSetting->whatsapp_number ?? $currentAgency->whatsapp_number ?? ''));
            if (in_array($heroWa, ['34600112233', '600112233', ''])) $heroWa = '';
            elseif (strlen($heroWa) === 9) $heroWa = '34' . $heroWa;
        @endphp
        <div id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}" style="{{ $isEnabled ? '' : 'display: none;' }}" class="{{ $contactBgClass }} {{ $contactPadClass }} px-4 sm:px-6 lg:px-8 {{ $contactAlign === 'left' ? 'text-left' : 'text-center' }}">
            <div class="max-w-3xl {{ $contactAlign === 'left' ? '' : 'mx-auto' }} space-y-4">
                <div data-editable="badge_wrapper" style="{{ $contactShowBadge ? '' : 'display: none !important;' }}" class="{{ $contactShowBadge ? '' : '!hidden hidden' }}">
                    <span data-editable="badge" class="text-xs uppercase tracking-widest text-brand-accent font-bold">{{ $contactBadge }}</span>
                </div>
                <h1 data-editable="title" class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading {{ $contactIsDark ? 'text-white' : 'text-slate-900' }}">
                    {{ $contactTitle }}
                </h1>
                <p data-editable="subtitle" class="text-sm sm:text-base {{ $contactIsDark ? 'text-slate-300' : 'text-slate-600' }}">
                    {{ $contactSubtitle }}
                </p>
                @if(!empty($heroPhone) || !empty($heroEmail) || !empty($heroWa))
                    <div class="flex flex-wrap items-center {{ $contactAlign === 'left' ? 'justify-start' : 'justify-center' }} gap-2.5 pt-2">
                        @if(!empty($heroPhone))
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $heroPhone) }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold {{ $contactIsDark ? 'bg-slate-900 text-slate-200 border-slate-700' : 'bg-white text-slate-700 border-slate-200' }} border shadow-xs hover:border-amber-500 transition">
                                <span class="material-symbols-outlined text-[15px] text-brand-accent">call</span>
                                <span>{{ $heroPhone }}</span>
                            </a>
                        @endif
                        @if(!empty($heroEmail))
                            <a href="mailto:{{ $heroEmail }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold {{ $contactIsDark ? 'bg-slate-900 text-slate-200 border-slate-700' : 'bg-white text-slate-700 border-slate-200' }} border shadow-xs hover:border-amber-500 transition">
                                <span class="material-symbols-outlined text-[15px] text-brand-accent">mail</span>
                                <span>{{ $heroEmail }}</span>
                            </a>
                        @endif
                        @if(!empty($heroWa))
                            <a href="https://wa.me/{{ $heroWa }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-emerald-600 text-white hover:bg-emerald-700 shadow-xs transition">
                                <span class="material-symbols-outlined text-[15px]">chat</span>
                                <span>WhatsApp Directo</span>
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>

    @elseif($baseType === 'contact_form')
        @php
            $cfBadge = $s['badge'] ?? 'Atención Privada';
            $cfShowBadge = filter_var($s['show_badge'] ?? false, FILTER_VALIDATE_BOOLEAN);
            $cfTitle = $s['title'] ?? 'Envíenos su Consulta';
            $cfSubtitle = $s['subtitle'] ?? 'Le responderemos en menos de 2 horas hábiles.';
            $cfButton = $s['button_text'] ?? 'Solicitar Cita Confidencial';
            $cfBgStyle = $s['bg_style'] ?? 'transparent';
            $cfCardStyle = $s['card_style'] ?? 'white_clean';
            $cfAlign = $s['alignment'] ?? 'left';
            $cfPadding = $s['padding'] ?? 'standard';
            $cfMaxWidth = ($s['max_width'] ?? 'standard') === 'narrow' ? 'max-w-2xl' : 'max-w-3xl';
            $cfPadClass = match($cfPadding) { 'compact' => 'py-6', 'generous' => 'py-20', default => 'py-12' };
            $cfBgClass = match($cfBgStyle) {
                'dark' => 'bg-slate-950',
                'soft_surface' => 'bg-slate-50',
                'white' => 'bg-white',
                default => ''
            };
            $cfCardClass = match($cfCardStyle) {
                'dark_luxury' => 'bg-slate-900 border border-slate-800 text-white shadow-2xl',
                'glass' => 'bg-white/40 backdrop-blur-md border border-white/60 text-slate-900 shadow-md',
                default => 'bg-white border border-slate-200 text-slate-900 shadow-lg'
            };
            $cfIsDark = $cfCardStyle === 'dark_luxury';
        @endphp
        <section id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}" style="{{ $isEnabled ? '' : 'display: none;' }}" class="{{ $cfBgClass }} {{ $cfPadClass }}">
            <div class="{{ $cfMaxWidth }} mx-auto px-4 sm:px-6 lg:px-8">
                <div class="{{ $cfCardClass }} rounded-xl p-8 {{ $cfAlign === 'center' ? 'text-center' : 'text-left' }}">
                    <div data-editable="badge_wrapper" style="{{ $cfShowBadge ? '' : 'display: none !important;' }}" class="{{ $cfShowBadge ? '' : '!hidden hidden' }} mb-2">
                        <span data-editable="badge" class="inline-block px-3 py-1 rounded-full bg-amber-500/15 text-amber-600 border border-amber-500/25 text-[10px] font-bold uppercase tracking-wider">{{ $cfBadge }}</span>
                    </div>
                    <h2 data-editable="title" class="text-xl font-bold font-heading mb-2 {{ $cfIsDark ? 'text-white' : 'text-slate-900' }}">{{ $cfTitle }}</h2>
                    <p data-editable="subtitle" class="text-xs {{ $cfIsDark ? 'text-slate-300' : 'text-slate-500' }} mb-6">{{ $cfSubtitle }}</p>

                    @if(session('success'))
                        <div class="p-3 mb-6 rounded bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('portal.submit_lead') }}" method="POST" class="space-y-4 text-left">
                        @csrf
                        <input type="hidden" name="origin" value="pagina_contacto">

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider {{ $cfIsDark ? 'text-slate-300' : 'text-slate-600' }} mb-1">Nombre completo *</label>
                            <input type="text" name="name" required class="w-full {{ $cfIsDark ? 'bg-slate-950 border-slate-700 text-white' : 'bg-slate-50 border-slate-200 text-slate-900' }} border rounded px-3 py-2 text-xs focus:outline-hidden focus:border-brand-accent">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider {{ $cfIsDark ? 'text-slate-300' : 'text-slate-600' }} mb-1">Correo electrónico *</label>
                                <input type="email" name="email" required class="w-full {{ $cfIsDark ? 'bg-slate-950 border-slate-700 text-white' : 'bg-slate-50 border-slate-200 text-slate-900' }} border rounded px-3 py-2 text-xs focus:outline-hidden focus:border-brand-accent">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider {{ $cfIsDark ? 'text-slate-300' : 'text-slate-600' }} mb-1">Teléfono móvil *</label>
                                <input type="tel" name="phone" required class="w-full {{ $cfIsDark ? 'bg-slate-950 border-slate-700 text-white' : 'bg-slate-50 border-slate-200 text-slate-900' }} border rounded px-3 py-2 text-xs focus:outline-hidden focus:border-brand-accent">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider {{ $cfIsDark ? 'text-slate-300' : 'text-slate-600' }} mb-1">Motivo de la consulta</label>
                            <select name="subject" class="w-full {{ $cfIsDark ? 'bg-slate-950 border-slate-700 text-white' : 'bg-slate-50 border-slate-200 text-slate-700' }} border rounded px-3 py-2 text-xs">
                                <option value="Deseo comprar un inmueble prime">Deseo comprar un inmueble prime</option>
                                <option value="Deseo vender mi propiedad">Deseo vender mi propiedad</option>
                                <option value="Inversión patrimonial o activos en rentabilidad">Inversión patrimonial o activos en rentabilidad</option>
                                <option value="Asesoría fiscal o Golden Visa">Asesoría fiscal o Golden Visa</option>
                                <option value="Otro motivo">Otro motivo</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider {{ $cfIsDark ? 'text-slate-300' : 'text-slate-600' }} mb-1">Mensaje o comentarios</label>
                            <textarea name="message" rows="4" class="w-full {{ $cfIsDark ? 'bg-slate-950 border-slate-700 text-white' : 'bg-slate-50 border-slate-200 text-slate-900' }} border rounded px-3 py-2 text-xs focus:outline-hidden focus:border-brand-accent" placeholder="Describa brevemente sus requisitos..."></textarea>
                        </div>

                        <button type="submit" class="w-full py-3 rounded bg-brand-primary hover:bg-brand-accent text-white font-semibold text-xs uppercase tracking-wider transition duration-300 shadow-md cursor-pointer">
                            <span data-editable="button_text">{{ $cfButton }}</span>
                        </button>
                    </form>
                </div>
            </div>
        </section>

    @elseif($baseType === 'contact_location')
        @php
            $agencyCity = $currentAgency->city ?? 'Madrid';
            $hqTitle = !empty($s['headquarters_title']) ? $s['headquarters_title'] : ('Sede Central ' . $agencyCity);
            $schedWeekdays = $s['schedule_weekdays'] ?? 'Lunes a Viernes: 09:30 - 20:00 h';
            $schedWeekends = $s['schedule_weekends'] ?? 'Sábados: 10:00 - 14:00 h (Previa Cita)';
            $guarTitle = $s['guarantee_title'] ?? 'Garantía Colegial y Seguros';
            $guarDesc = $s['guarantee_desc'] ?? 'Póliza de Responsabilidad Civil Profesional vigente suscrita con aseguradora de primer nivel por importe de 1.500.000 € y seguro de caución para depósitos y cantidades entregadas a cuenta en concepto de arras o señal.';
            $locBgStyle = $s['bg_style'] ?? 'transparent';
            $locPadding = $s['padding'] ?? 'standard';
            $locMaxWidth = ($s['max_width'] ?? 'standard') === 'narrow' ? 'max-w-4xl' : 'max-w-5xl';
            $locPadClass = match($locPadding) { 'compact' => 'py-6', 'generous' => 'py-20', default => 'py-12' };
            $locBgClass = match($locBgStyle) {
                'dark' => 'bg-slate-950',
                'soft_surface' => 'bg-slate-50',
                'white' => 'bg-white',
                default => ''
            };
            $locCif = $currentAgency->cif_nif ?? 'B-87654321';
            $locCoapi = $themeSetting->coapi_number ?? ($currentAgency->coapi_number ?? '');
            $locRain = $themeSetting->rain_number ?? ($currentAgency->rain_number ?? '');
            $locShowPbc = filter_var($themeSetting->show_pbc_badge ?? true, FILTER_VALIDATE_BOOLEAN);
        @endphp
        <section id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}" style="{{ $isEnabled ? '' : 'display: none;' }}" class="{{ $locBgClass }} {{ $locPadClass }}">
            <div class="{{ $locMaxWidth }} mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Sede Central -->
                    <div class="bg-slate-900 text-white rounded-xl p-8 space-y-6">
                        <h3 data-editable="headquarters_title" class="text-xl font-bold font-heading">{{ $hqTitle }}</h3>
                        <div class="space-y-4 text-xs text-slate-300">
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-brand-accent shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                <div>
                                    <strong class="text-white block text-sm">{{ $currentAgency->commercial_name ?? $currentAgency->name ?? 'Salamanca Luxury Real Estate' }}</strong>
                                    <span>{{ $currentAgency->address ?? 'Calle Velázquez 45, 1º Izquierda' }}</span>
                                    <span class="block">{{ $currentAgency->postal_code ?? '28001' }} {{ $agencyCity }}, España</span>
                                </div>
                            </div>

                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-brand-accent shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <span>{{ $currentAgency->phone ?? '+34 915 780 120' }}</span>
                            </div>

                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-brand-accent shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                <span>{{ $currentAgency->email ?? 'info@salamancaluxury.es' }}</span>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-800 text-xs text-slate-400">
                            <strong class="text-white block mb-1">Horario de Atención:</strong>
                            <p data-editable="schedule_weekdays">{{ $schedWeekdays }}</p>
                            <p data-editable="schedule_weekends">{{ $schedWeekends }}</p>
                        </div>
                    </div>

                    <!-- Garantías y Colegiación (Fuente Única de Verdad) -->
                    <div class="p-8 rounded-xl border border-slate-200 bg-white space-y-4 flex flex-col justify-center shadow-xs">
                        <span class="inline-block px-3 py-1 rounded-full bg-amber-500/10 text-amber-600 border border-amber-500/20 text-[10px] font-bold uppercase tracking-wider self-start">Garantía Jurídica</span>
                        <h4 data-editable="guarantee_title" class="text-base font-bold font-heading text-slate-900">{{ $guarTitle }}</h4>
                        <p data-editable="guarantee_desc" class="text-xs text-slate-600 leading-relaxed">
                            {{ $guarDesc }}
                        </p>
                        <div class="pt-3 border-t border-slate-100 text-[11px] text-slate-500 space-y-1">
                            @if(!empty($locCif))
                                <p>{{ str_starts_with(strtoupper(trim($locCif)), 'CIF') ? $locCif : 'CIF: ' . $locCif }}</p>
                            @endif
                            @if(!empty($locCoapi))
                                <p>{{ $locCoapi }}</p>
                            @endif
                            @if(!empty($locRain))
                                <p>{{ $locRain }}</p>
                            @endif
                            @if($locShowPbc)
                                <p class="flex items-center gap-1.5 text-slate-600 text-[10px] pt-0.5 font-medium">
                                    <span class="material-symbols-outlined text-[13px] text-amber-500 shrink-0">shield</span>
                                    <span>Protocolo Notarial PBC · Ley 10/2010 (SEPBLAC)</span>
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>

    @else
        @include('portal.partials.general-sections')
    @endif
@endforeach

@endsection

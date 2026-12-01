{{-- Bloques Generales Compartidos para Todas las Páginas del Portal --}}
@if($baseType === 'off_market_banner')
    @php
        $offBadge = $s['badge'] ?? 'Comercialización Privada';
        $offShowBadge = filter_var($s['show_badge'] ?? true, FILTER_VALIDATE_BOOLEAN);
        $offTitle = $s['title'] ?? '¿Desea Vender con Máxima Confidencialidad?';
        $offSubtitle = $s['subtitle'] ?? 'Gestionamos su patrimonio a través de nuestra red privada de inversores internacionales sin publicación en portales masivos.';
        $offButton = $s['button_text'] ?? 'Solicitar Propuesta Confidencial';
        $offButtonUrl = !empty($s['button_url']) ? $s['button_url'] : route('portal.contact');
        $offBg = $s['bg_image'] ?? 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=80';
        $offOverlay = $s['overlay_opacity'] ?? 65;
        $offTint = $s['overlay_tint'] ?? 'slate';
        $offHeight = $s['height'] ?? 'standard';
        $offAlign = $s['alignment'] ?? 'center';
        $offMaxWidth = ($s['max_width'] ?? 'standard') === 'narrow' ? 'max-w-3xl' : 'max-w-4xl';

        $offTintColor = match($offTint) {
            'navy' => '#051937',
            'sepia' => '#3b1d0c',
            'emerald' => '#022c22',
            default => '#020617'
        };
        $offPadClass = match($offHeight) {
            'fullscreen' => 'min-h-[85vh] flex items-center py-24',
            'monumental' => 'py-32',
            'compact' => 'py-14',
            'tall' => 'py-28',
            default => 'py-24'
        };
    @endphp
    <section id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}" style="{{ $isEnabled ? '' : 'display: none;' }}" class="relative {{ $offPadClass }} px-4 sm:px-6 lg:px-8 overflow-hidden {{ $offAlign === 'left' ? 'text-left' : 'text-center' }} text-white">
        <div class="absolute inset-0 z-0">
            <img data-editable="bg_image" src="{{ $offBg }}" alt="Propiedad Off-Market" class="w-full h-full object-cover">
            <div data-editable="overlay" class="absolute inset-0 transition-opacity duration-300" style="background-color: {{ $offTintColor }}; opacity: {{ $offOverlay / 100 }};"></div>
        </div>
        <div class="relative z-10 {{ $offMaxWidth }} mx-auto w-full space-y-6">
            <div data-editable="badge_wrapper" style="{{ $offShowBadge ? '' : 'display: none !important;' }}" class="{{ $offShowBadge ? '' : '!hidden hidden' }}">
                <span data-editable="badge" class="inline-block px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 border border-amber-500/30 text-xs font-bold uppercase tracking-wider">
                    {{ $offBadge }}
                </span>
            </div>
            <h2 data-editable="title" class="text-3xl sm:text-5xl font-bold font-heading leading-tight text-white">
                {{ $offTitle }}
            </h2>
            <p data-editable="subtitle" class="text-slate-300 {{ $offAlign === 'left' ? 'max-w-2xl' : 'max-w-2xl mx-auto' }} text-base sm:text-lg leading-relaxed font-light">
                {{ $offSubtitle }}
            </p>
            <div class="pt-4">
                <a href="{{ $offButtonUrl }}" class="inline-flex items-center space-x-2 px-8 py-3.5 rounded bg-brand-accent hover:bg-amber-400 text-slate-950 font-bold uppercase text-xs tracking-wider shadow-xl transition-all">
                    <span data-editable="button_text">{{ $offButton }}</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>
    </section>

@elseif($baseType === 'agency_team')
    @php
        $agencyBadge = $s['badge'] ?? 'Autoridad Inmobiliaria Colegiada';
        $agencyTitle = $s['title'] ?? 'Líderes en Asesoramiento Patrimonial';
        $agencySubtitle = $s['subtitle'] ?? 'Más de dos décadas conectando a propietarios exigentes con inversores privados e institucionales.';
        $agencyYears = $s['years_exp'] ?? '25+';
        $agencyVol = $s['volume_managed'] ?? '450M€+';
        $agencyClients = $s['satisfied_clients'] ?? '1.200+';
        $agencyImg = $s['team_image'] ?? 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=800&q=80';
        
        $teamPadding = $s['padding'] ?? 'standard';
        $teamOrientation = $s['layout_orientation'] ?? 'image_right';
        $teamFrame = $s['image_frame'] ?? 'rounded_luxury';
        $teamMaxWidth = ($s['max_width'] ?? 'standard') === 'narrow' ? 'max-w-5xl' : 'max-w-7xl';
        $teamPadClass = match($teamPadding) { 'compact' => 'py-12 my-6', 'generous' => 'py-28 my-16', default => 'py-20 my-10' };
        $frameClass = match($teamFrame) {
            'bordered_frame' => 'rounded-xl border-4 border-brand-accent p-1.5 shadow-2xl',
            'clean' => 'rounded-lg shadow-md',
            default => 'rounded-2xl shadow-2xl'
        };
    @endphp
    <section id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}" style="{{ $isEnabled ? '' : 'display: none;' }}" class="{{ $teamPadClass }} px-4 sm:px-6 lg:px-8 {{ $teamMaxWidth }} mx-auto border-t border-slate-100">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-6 {{ $teamOrientation === 'image_left' ? 'lg:order-2' : 'lg:order-1' }}">
                <span data-editable="badge" class="text-xs uppercase tracking-widest text-brand-accent font-bold">{{ $agencyBadge }}</span>
                <h2 data-editable="title" class="text-3xl sm:text-4xl font-bold font-heading text-slate-900 leading-tight">{{ $agencyTitle }}</h2>
                <p data-editable="subtitle" class="text-slate-600 text-base leading-relaxed">{{ $agencySubtitle }}</p>
                @php
                    $yLabel = $s['years_label'] ?? 'Años de Trayectoria';
                    $vLabel = $s['volume_label'] ?? 'Volumen Gestionado';
                    $cLabel = $s['clients_label'] ?? 'Clientes Satisfechos';
                @endphp
                <div class="grid grid-cols-3 gap-6 pt-6 border-t border-slate-200 text-center">
                    <div>
                        <p data-editable="years_exp" class="text-3xl font-bold font-heading text-brand-primary">{{ $agencyYears }}</p>
                        <p data-editable="years_label" class="text-xs text-slate-500 font-medium uppercase tracking-wider mt-1">{{ $yLabel }}</p>
                    </div>
                    <div>
                        <p data-editable="volume_managed" class="text-3xl font-bold font-heading text-brand-primary">{{ $agencyVol }}</p>
                        <p data-editable="volume_label" class="text-xs text-slate-500 font-medium uppercase tracking-wider mt-1">{{ $vLabel }}</p>
                    </div>
                    <div>
                        <p data-editable="satisfied_clients" class="text-3xl font-bold font-heading text-brand-primary">{{ $agencyClients }}</p>
                        <p data-editable="clients_label" class="text-xs text-slate-500 font-medium uppercase tracking-wider mt-1">{{ $cLabel }}</p>
                    </div>
                </div>
            </div>
            <div class="relative {{ $teamOrientation === 'image_left' ? 'lg:order-1' : 'lg:order-2' }}">
                <div class="aspect-4/3 overflow-hidden {{ $frameClass }}">
                    <img data-editable="team_image" src="{{ $agencyImg }}" alt="Sede Salamanca Luxury" class="w-full h-full object-cover">
                </div>
                <div class="absolute -bottom-6 -left-6 bg-slate-900 text-white p-6 rounded-xl shadow-xl max-w-xs hidden sm:block">
                    <p class="text-xs font-bold text-brand-accent uppercase tracking-wider">Compromiso Notarial</p>
                    <p class="text-xs text-slate-300 mt-1">Todas nuestras operaciones cuentan con garantía de asesoría fiscal colegiada y protocolo contra el blanqueo de capitales.</p>
                </div>
            </div>
        </div>
    </section>

@elseif($baseType === 'added_value_services')
    @php
        $srvBadge = $s['badge'] ?? 'Servicios Exclusivos';
        $srvShowBadge = filter_var($s['show_badge'] ?? true, FILTER_VALIDATE_BOOLEAN);
        $srvTitle = $s['title'] ?? 'Servicios de Asesoría Integral';
        $srvSubtitle = $s['subtitle'] ?? 'Garantizamos una transacción impecable con acompañamiento legal, fiscal y notarial.';
        
        $srvAlign = $s['alignment'] ?? 'center';
        $srvBg = $s['bg_style'] ?? 'dark';
        $srvCardStyle = $s['card_style'] ?? 'dark_navy';
        $srvIconStyle = $s['icon_style'] ?? 'accent_box';
        $srvRadius = $s['card_radius'] ?? 'rounded';
        $srvPadding = $s['padding'] ?? 'standard';
        $srvCols = (int)($s['columns'] ?? 3);
        $srvMaxWidth = ($s['max_width'] ?? 'standard') === 'narrow' ? 'max-w-5xl' : 'max-w-7xl';
        
        $padClass = match($srvPadding) { 'compact' => 'py-12 my-6', 'generous' => 'py-28 my-16', default => 'py-20 my-10' };
        $radiusClass = match($srvRadius) { 'none' => 'rounded-none', 'subtle' => 'rounded-md', 'pill' => 'rounded-3xl', default => 'rounded-xl' };
        $bgSecClass = match($srvBg) {
            'soft_surface' => 'bg-slate-50 dark:bg-slate-900/60 text-slate-900 dark:text-white border border-slate-200 dark:border-slate-800',
            'white' => 'bg-white text-slate-900 border border-slate-100 shadow-xs',
            'gradient_warm' => 'bg-gradient-to-br from-amber-50/70 via-white to-slate-50 text-slate-900 border border-amber-200/50',
            'transparent' => 'bg-transparent text-slate-900 dark:text-white',
            default => 'bg-slate-900 text-white'
        };
        
        $isDarkText = in_array($srvBg, ['soft_surface', 'white', 'gradient_warm', 'transparent']);
        $cardClass = match($srvCardStyle) {
            'clean_white' => 'bg-white text-slate-900 border border-slate-200/80 shadow-md',
            'glass' => 'bg-white/10 backdrop-blur-md border border-white/20 text-white shadow-lg',
            'minimal_border' => $isDarkText ? 'bg-transparent border border-slate-300 text-slate-900 hover:border-amber-500/60' : 'bg-transparent border border-slate-700/80 text-white hover:border-amber-500/60',
            default => 'bg-slate-800/80 border border-slate-700/80 text-white shadow-md'
        };
        $cardDescClass = ($srvCardStyle === 'clean_white' || ($srvCardStyle === 'minimal_border' && $isDarkText)) ? 'text-slate-600' : 'text-slate-300';
        
        $iconBoxClass = match($srvIconStyle) {
            'circle' => 'w-14 h-14 rounded-full bg-brand-accent/20 text-brand-accent ring-2 ring-brand-accent/40',
            'clean' => 'w-auto h-auto text-brand-accent',
            default => 'w-12 h-12 rounded-lg bg-brand-accent/20 text-brand-accent'
        };
        
        $srvItems = $s['items'] ?? [
            ['title' => $s['srv_1_title'] ?? 'Expediente Notarial & CEE', 'desc' => $s['srv_1_desc'] ?? 'Auditoría completa de títulos, nota simple actualizada, verificación de cargas, certificado energético CEE y preparación de minuta para firma notarial.', 'icon' => 'description'],
            ['title' => $s['srv_2_title'] ?? 'Asesoría Fiscal & Golden Visa', 'desc' => $s['srv_2_desc'] ?? 'Optimización fiscal del ITP / IVA, tributación de no residentes (IRNR) y gestión legal de permisos de residencia por inversión en España.', 'icon' => 'payments'],
            ['title' => $s['srv_3_title'] ?? 'Gestión Patrimonial Off-Market', 'desc' => $s['srv_3_desc'] ?? 'Comercialización estrictamente confidencial de activos singulares, edificios residenciales y locales comerciales para Family Offices.', 'icon' => 'account_balance'],
        ];
        
        $gridCols = match($srvCols) {
            1 => 'grid-cols-1 max-w-xl mx-auto',
            2 => 'grid-cols-1 md:grid-cols-2 max-w-4xl mx-auto',
            4 => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-4',
            default => 'grid-cols-1 md:grid-cols-3'
        };
    @endphp
    <section id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}" style="{{ $isEnabled ? '' : 'display: none;' }}" class="{{ $padClass }} px-4 sm:px-6 lg:px-8 {{ $srvMaxWidth }} mx-auto {{ $bgSecClass }} {{ $radiusClass }}">
        <div class="{{ $srvAlign === 'left' ? 'text-left max-w-3xl' : 'text-center max-w-3xl mx-auto' }} mb-16 space-y-3">
            <div data-editable="badge_wrapper" style="{{ $srvShowBadge ? '' : 'display: none !important;' }}" class="{{ $srvShowBadge ? '' : '!hidden hidden' }}">
                <span data-editable="badge" class="text-xs uppercase tracking-widest text-brand-accent font-bold">{{ $srvBadge }}</span>
            </div>
            <h2 data-editable="title" class="text-3xl sm:text-4xl font-bold font-heading {{ $isDarkText ? 'text-slate-900' : 'text-white' }}">{{ $srvTitle }}</h2>
            <p data-editable="subtitle" class="text-sm sm:text-base {{ $isDarkText ? 'text-slate-500' : 'text-slate-400' }}">{{ $srvSubtitle }}</p>
        </div>

        <div class="grid {{ $gridCols }} gap-8">
            @foreach($srvItems as $idx => $item)
                <div class="p-8 {{ $radiusClass }} {{ $cardClass }} {{ $srvAlign === 'left' ? 'text-left' : 'text-center' }} space-y-4 hover:border-amber-500/50 transition duration-300">
                    <div class="{{ $iconBoxClass }} flex items-center justify-center {{ $srvAlign === 'left' ? '' : 'mx-auto' }}">
                        <span class="material-symbols-outlined text-[28px]">{{ $item['icon'] ?? 'verified' }}</span>
                    </div>
                    <h3 data-editable="srv_{{ $idx + 1 }}_title" class="text-xl font-bold font-heading">{{ $item['title'] ?? '' }}</h3>
                    <p data-editable="srv_{{ $idx + 1 }}_desc" class="text-xs leading-relaxed {{ $cardDescClass }}">{{ $item['desc'] ?? '' }}</p>
                </div>
            @endforeach
        </div>
    </section>

@elseif($baseType === 'testimonials_reviews')
    @php
        $testiBadge = $s['badge'] ?? 'Testimonios Auditados';
        $testiTitle = $s['title'] ?? 'La Confianza de Nuestros Clientes';
        $testiSubtitle = $s['subtitle'] ?? 'Casos de éxito y experiencias de compradores y vendedores en el mercado de lujo.';
        
        $tAlign = $s['alignment'] ?? 'center';
        $tBg = $s['bg_style'] ?? 'soft_surface';
        $tCardStyle = $s['card_style'] ?? 'white_shadow';
        $tStarsColor = $s['stars_color'] ?? 'amber';
        $tRadius = $s['card_radius'] ?? 'rounded';
        $tPadding = $s['padding'] ?? 'standard';
        $tCols = (int)($s['columns'] ?? 3);
        $tMaxWidth = ($s['max_width'] ?? 'standard') === 'narrow' ? 'max-w-5xl' : 'max-w-7xl';
        
        $tPadClass = match($tPadding) { 'compact' => 'py-12 my-6', 'generous' => 'py-28 my-16', default => 'py-20 my-10' };
        $tRadiusClass = match($tRadius) { 'none' => 'rounded-none', 'subtle' => 'rounded-md', 'pill' => 'rounded-3xl', default => 'rounded-xl' };
        $tBgClass = match($tBg) {
            'dark' => 'bg-slate-900 text-white rounded-3xl',
            'white' => 'bg-white text-slate-900',
            'transparent' => 'bg-transparent text-slate-900',
            default => 'bg-slate-50/80 rounded-3xl border border-slate-200/60'
        };
        
        $tCardClass = match($tCardStyle) {
            'dark_luxury' => 'bg-slate-900 border border-slate-800 text-white shadow-xl',
            'soft_surface' => 'bg-slate-100/80 border border-slate-200 text-slate-900',
            'glass' => 'bg-white/40 backdrop-blur-md border border-white/60 text-slate-900 shadow-xs',
            default => 'bg-white p-6 rounded-xl border border-slate-200/80 shadow-md text-slate-900'
        };
        
        $starColorClass = $tStarsColor === 'accent' ? 'text-brand-accent' : 'text-amber-400';
        
        $testiItems = $s['items'] ?? [
            ['quote' => $s['testi_1_quote'] ?? 'Vendieron nuestro ático en Recoletos en menos de 45 días sin publicar fotos comprometedoras en portales. Máxima discreción.', 'author' => $s['testi_1_author'] ?? 'Familia Ruiz-Mateos', 'role' => $s['testi_1_role'] ?? 'Vendedores en Barrio Salamanca', 'stars' => 5],
            ['quote' => $s['testi_2_quote'] ?? 'Su asesoría jurídica nos ahorró semanas de trámites con la Golden Visa y el registro. El equipo es de un nivel excelente.', 'author' => $s['testi_2_author'] ?? 'Dr. Alejandro Lozano', 'role' => $s['testi_2_role'] ?? 'Comprador Internacional en El Viso', 'stars' => 5],
            ['quote' => $s['testi_3_quote'] ?? 'La valoración IA fue sorprendentemente precisa comparada con la tasación de la entidad bancaria. Muy recomendables.', 'author' => $s['testi_3_author'] ?? 'Carmen Gómez de la Serna', 'role' => $s['testi_3_role'] ?? 'Propietaria en Chamberí', 'stars' => 5],
        ];
        
        $gridTesti = match($tCols) {
            1 => 'grid-cols-1 max-w-xl mx-auto',
            2 => 'grid-cols-1 md:grid-cols-2 max-w-4xl mx-auto',
            4 => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-4',
            default => 'grid-cols-1 md:grid-cols-3'
        };
    @endphp
    <section id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}" style="{{ $isEnabled ? '' : 'display: none;' }}" class="{{ $tPadClass }} px-4 sm:px-6 lg:px-8 {{ $tMaxWidth }} mx-auto {{ $tBgClass }}">
        <div class="{{ $tAlign === 'left' ? 'text-left max-w-3xl' : 'text-center max-w-3xl mx-auto' }} mb-16 space-y-3">
            <span data-editable="badge" class="text-xs uppercase tracking-widest text-brand-accent font-bold">{{ $testiBadge }}</span>
            <h2 data-editable="title" class="text-3xl sm:text-4xl font-bold font-heading {{ $tBg === 'dark' ? 'text-white' : 'text-slate-900' }}">{{ $testiTitle }}</h2>
            <p data-editable="subtitle" class="text-sm sm:text-base {{ $tBg === 'dark' ? 'text-slate-400' : 'text-slate-500' }}">{{ $testiSubtitle }}</p>
        </div>

        <div class="grid {{ $gridTesti }} gap-8">
            @foreach($testiItems as $idx => $t)
                <div class="p-6 {{ $tRadiusClass }} {{ $tCardClass }} {{ $tAlign === 'left' ? 'text-left' : 'text-center' }} space-y-4">
                    <div class="flex {{ $tAlign === 'left' ? '' : 'justify-center' }} {{ $starColorClass }} space-x-1">
                        {{ str_repeat('★', $t['stars'] ?? 5) }}
                    </div>
                    <p class="text-xs leading-relaxed italic {{ $tCardStyle === 'dark_luxury' ? 'text-slate-300' : 'text-slate-600' }}">"<span data-editable="testi_{{ $idx + 1 }}_quote">{{ $t['quote'] ?? '' }}</span>"</p>
                    <div class="pt-4 border-t {{ $tCardStyle === 'dark_luxury' ? 'border-slate-800' : 'border-slate-100' }} flex items-center {{ $tAlign === 'left' ? 'justify-start' : 'justify-center' }} space-x-3">
                        <div class="w-9 h-9 rounded-full bg-brand-accent/20 text-brand-accent flex items-center justify-center font-bold text-xs">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="text-left">
                            <p data-editable="testi_{{ $idx + 1 }}_author" class="text-xs font-bold {{ $tCardStyle === 'dark_luxury' ? 'text-white' : 'text-slate-900' }}">{{ $t['author'] ?? 'Cliente' }}</p>
                            <p data-editable="testi_{{ $idx + 1 }}_role" class="text-[10px] text-slate-400">{{ $t['role'] ?? 'Cliente Satisfecho' }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

@elseif($baseType === 'neighborhood_guide')
    @php
        $guideBadge = $s['badge'] ?? 'Ubicaciones Estratégicas';
        $guideShowBadge = filter_var($s['show_badge'] ?? true, FILTER_VALIDATE_BOOLEAN);
        $guideTitle = $s['title'] ?? 'Guía de Zonas Prime y Distritos Exclusivos';
        $guideSubtitle = $s['subtitle'] ?? 'Descubra los enclaves de mayor rentabilidad y prestigio arquitectónico.';
        
        $gAlign = $s['alignment'] ?? 'center';
        $gBg = $s['bg_style'] ?? 'transparent';
        $gPadding = $s['padding'] ?? 'standard';
        $gCols = (int)($s['columns'] ?? 3);
        $gMaxWidth = ($s['max_width'] ?? 'standard') === 'narrow' ? 'max-w-5xl' : 'max-w-7xl';
        $gCardStyle = $s['card_style'] ?? 'card_overlay';
        $gHeight = match($s['card_height'] ?? 'standard') { 'compact' => 'h-64', 'tall' => 'h-96', default => 'h-80' };
        $gPadClass = match($gPadding) { 'compact' => 'py-12 my-6', 'generous' => 'py-28 my-16', default => 'py-20 my-10' };
        $gBgClass = match($gBg) {
            'dark' => 'bg-slate-950 text-white rounded-3xl',
            'soft_surface' => 'bg-slate-50 text-slate-900 rounded-3xl border border-slate-200/70',
            'white' => 'bg-white text-slate-900 rounded-3xl',
            'gradient_warm' => 'bg-gradient-to-br from-amber-50/70 via-white to-slate-50 text-slate-900 rounded-3xl',
            default => ''
        };
        $gIsDark = $gBg === 'dark';
        
        $zoneItems = $s['items'] ?? [
            ['name' => $s['zone_1_name'] ?? 'Barrio de Salamanca', 'badge' => $s['zone_1_badge'] ?? 'Distrito Exclusivo', 'desc' => $s['zone_1_desc'] ?? 'Milla de Oro, Ortega y Gasset, Serrano. 9.800 €/m²', 'image' => $s['zone_1_image'] ?? 'https://images.unsplash.com/photo-1539037116277-4db20889f2d4?auto=format&fit=crop&w=800&q=80'],
            ['name' => $s['zone_2_name'] ?? 'Chamberí · Almagro', 'badge' => $s['zone_2_badge'] ?? 'Palacetes & Fincas Regias', 'desc' => $s['zone_2_desc'] ?? 'Arquitectura clásica señorial, embajadas y galerías. 8.400 €/m²', 'image' => $s['zone_2_image'] ?? 'https://images.unsplash.com/photo-1543783207-ec64e4d95325?auto=format&fit=crop&w=800&q=80'],
            ['name' => $s['zone_3_name'] ?? 'El Viso & La Moraleja', 'badge' => $s['zone_3_badge'] ?? 'Villas Privadas', 'desc' => $s['zone_3_desc'] ?? 'Privacidad absoluta, jardines y seguridad perimetral. 10.500 €/m²', 'image' => $s['zone_3_image'] ?? 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=800&q=80'],
        ];
        
        $gridZone = match($gCols) {
            1 => 'grid-cols-1 max-w-xl mx-auto',
            2 => 'grid-cols-1 md:grid-cols-2 max-w-4xl mx-auto',
            4 => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-4',
            default => 'grid-cols-1 md:grid-cols-3'
        };
    @endphp
    <section id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}" style="{{ $isEnabled ? '' : 'display: none;' }}" class="{{ $gPadClass }} px-4 sm:px-6 lg:px-8 {{ $gMaxWidth }} mx-auto {{ $gBgClass }}">
        <div class="{{ $gAlign === 'left' ? 'text-left max-w-3xl' : 'text-center max-w-3xl mx-auto' }} mb-16 space-y-3">
            <div data-editable="badge_wrapper" style="{{ $guideShowBadge ? '' : 'display: none !important;' }}" class="{{ $guideShowBadge ? '' : '!hidden hidden' }}">
                <span data-editable="badge" class="text-xs uppercase tracking-widest text-brand-accent font-bold">{{ $guideBadge }}</span>
            </div>
            <h2 data-editable="title" class="text-3xl sm:text-4xl font-bold font-heading {{ $gIsDark ? 'text-white' : 'text-slate-900' }}">{{ $guideTitle }}</h2>
            <p data-editable="subtitle" class="{{ $gIsDark ? 'text-slate-400' : 'text-slate-500' }} text-sm sm:text-base">{{ $guideSubtitle }}</p>
        </div>

        <div class="grid {{ $gridZone }} gap-6">
            @foreach($zoneItems as $idx => $z)
                @php
                    $zUrl = !empty($z['url']) ? $z['url'] : route('portal.catalog', ['location' => $z['name'] ?? '']);
                @endphp
                @if($gCardStyle === 'card_split')
                    <a href="{{ $zUrl }}" class="block rounded-xl overflow-hidden bg-white border border-slate-200 shadow-md group cursor-pointer transition hover:shadow-xl">
                        <div class="h-48 overflow-hidden relative">
                            <img data-editable="zone_{{ $idx + 1 }}_image" src="{{ $z['image'] ?? 'https://images.unsplash.com/photo-1539037116277-4db20889f2d4?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $z['name'] ?? 'Zona' }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span data-editable="zone_{{ $idx + 1 }}_badge" class="absolute top-3 left-3 bg-slate-950/80 text-amber-400 text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded backdrop-blur-xs">{{ $z['badge'] ?? 'Zona Prime' }}</span>
                        </div>
                        <div class="p-5 {{ $gAlign === 'left' ? 'text-left' : 'text-center' }}">
                            <h3 data-editable="zone_{{ $idx + 1 }}_name" class="text-lg font-bold font-heading text-slate-900 group-hover:text-brand-accent transition">{{ $z['name'] ?? 'Distrito' }}</h3>
                            <p data-editable="zone_{{ $idx + 1 }}_desc" class="text-xs text-slate-500 mt-1">{{ $z['desc'] ?? '' }}</p>
                        </div>
                    </a>
                @else
                    <a href="{{ $zUrl }}" class="block relative rounded-xl overflow-hidden {{ $gHeight }} group shadow-lg cursor-pointer">
                        <img data-editable="zone_{{ $idx + 1 }}_image" src="{{ $z['image'] ?? 'https://images.unsplash.com/photo-1539037116277-4db20889f2d4?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $z['name'] ?? 'Zona' }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/40 to-transparent"></div>
                        <div class="absolute bottom-5 left-5 right-5 text-white {{ $gAlign === 'left' ? 'text-left' : 'text-center' }}">
                            <span data-editable="zone_{{ $idx + 1 }}_badge" class="text-amber-400 text-xs font-bold uppercase tracking-wider">{{ $z['badge'] ?? 'Zona Prime' }}</span>
                            <h3 data-editable="zone_{{ $idx + 1 }}_name" class="text-xl font-bold font-heading mt-1 group-hover:text-amber-300 transition">{{ $z['name'] ?? 'Distrito' }}</h3>
                            <p data-editable="zone_{{ $idx + 1 }}_desc" class="text-xs text-slate-300 mt-1">{{ $z['desc'] ?? '' }}</p>
                        </div>
                    </a>
                @endif
            @endforeach
        </div>
    </section>

@elseif($baseType === 'catalog_filters')
    @php
        $filterBadge = $s['badge'] ?? 'Búsqueda Rápida';
        $filterShowBadge = filter_var($s['show_badge'] ?? true, FILTER_VALIDATE_BOOLEAN);
        $filterTitle = $s['title'] ?? 'Encuentre su Residencia Ideal';
        $filterSubtitle = $s['subtitle'] ?? 'Filtre nuestra cartera exclusiva por operación, tipología y presupuesto.';
        $filterButton = $s['button_text'] ?? 'Buscar Inmuebles';
        $fAlign = $s['alignment'] ?? 'center';
        $fPadding = $s['padding'] ?? 'standard';
        $fMaxWidth = ($s['max_width'] ?? 'standard') === 'narrow' ? 'max-w-5xl' : 'max-w-7xl';
        $fPadClass = match($fPadding) { 'compact' => 'py-8 my-4', 'generous' => 'py-20 my-10', default => 'py-12 my-6' };
        $cardStyle = $s['card_style'] ?? 'card_white';
        $hasHeader = !empty($filterTitle) || !empty($filterSubtitle) || ($filterShowBadge && !empty($filterBadge));
    @endphp
    <section id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}" style="{{ $isEnabled ? '' : 'display: none;' }}" class="{{ $fPadClass }} px-4 sm:px-6 lg:px-8 {{ $fMaxWidth }} mx-auto">
        @if($hasHeader)
            <div class="{{ $fAlign === 'left' ? 'text-left max-w-3xl' : 'text-center max-w-3xl mx-auto' }} mb-8 space-y-2">
                <div data-editable="badge_wrapper" style="{{ $filterShowBadge ? '' : 'display: none !important;' }}" class="{{ $filterShowBadge ? '' : '!hidden hidden' }}">
                    <span data-editable="badge" class="inline-block px-3 py-1 rounded-full bg-amber-500/15 text-amber-600 dark:text-amber-400 border border-amber-500/25 text-[11px] font-bold uppercase tracking-wider">
                        {{ $filterBadge }}
                    </span>
                </div>
                <h2 data-editable="title" class="text-2xl sm:text-3xl font-bold font-heading text-slate-900 dark:text-white">
                    {{ $filterTitle }}
                </h2>
                <p data-editable="subtitle" class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed">
                    {{ $filterSubtitle }}
                </p>
            </div>
        @endif

        @php
            $filterCardClass = match($cardStyle) {
                'dark_luxury' => 'bg-slate-900 border border-slate-800 text-white shadow-2xl',
                'glass' => 'bg-white/70 dark:bg-slate-900/70 backdrop-blur-md border border-white/60 dark:border-slate-700/60 shadow-lg',
                default => 'bg-white dark:bg-slate-900 border border-slate-200/90 dark:border-slate-800 shadow-lg shadow-slate-900/5'
            };
        @endphp
        <div class="{{ $filterCardClass }} rounded-2xl p-5 sm:p-7 transition-all">
            <form action="{{ route('portal.catalog') }}" method="GET" class="space-y-4">
                <!-- Selector Superior de Operación (Pills) -->
                <div class="flex items-center gap-2 pb-3 border-b border-slate-100 dark:border-slate-800/80">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mr-2 flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px] text-amber-500">tune</span>
                        Operación:
                    </span>
                    <label class="cursor-pointer">
                        <input type="radio" name="operation" value="" {{ !request('operation') ? 'checked' : '' }} class="sr-only peer">
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-semibold text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-800 peer-checked:bg-brand-primary peer-checked:text-white transition">Todas</span>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="operation" value="venta" {{ request('operation') === 'venta' ? 'checked' : '' }} class="sr-only peer">
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-semibold text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-800 peer-checked:bg-brand-primary peer-checked:text-white transition">Comprar</span>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="operation" value="alquiler" {{ request('operation') === 'alquiler' ? 'checked' : '' }} class="sr-only peer">
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-semibold text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-800 peer-checked:bg-brand-primary peer-checked:text-white transition">Alquilar</span>
                    </label>
                </div>

                <!-- Grid de Filtros Principales -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                    <!-- Tipología -->
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">Tipología</label>
                        <select name="type" class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-xl px-3 py-2.5 text-xs text-slate-800 dark:text-slate-200 focus:outline-none focus:border-amber-500 shadow-xs">
                            <option value="">Cualquier tipología</option>
                            <option value="atico" {{ request('type') == 'atico' ? 'selected' : '' }}>Áticos & Terrazas</option>
                            <option value="piso" {{ request('type') == 'piso' ? 'selected' : '' }}>Pisos Señoriales</option>
                            <option value="chalet" {{ request('type') == 'chalet' ? 'selected' : '' }}>Chalet / Villas</option>
                            <option value="duplex" {{ request('type') == 'duplex' ? 'selected' : '' }}>Dúplex de Lujo</option>
                        </select>
                    </div>

                    <!-- Dormitorios -->
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">Dormitorios Mínimos</label>
                        <select name="bedrooms" class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-xl px-3 py-2.5 text-xs text-slate-800 dark:text-slate-200 focus:outline-none focus:border-amber-500 shadow-xs">
                            <option value="">Cualquier número</option>
                            <option value="1" {{ request('bedrooms') == '1' ? 'selected' : '' }}>1+ dormitorio</option>
                            <option value="2" {{ request('bedrooms') == '2' ? 'selected' : '' }}>2+ dormitorios</option>
                            <option value="3" {{ request('bedrooms') == '3' ? 'selected' : '' }}>3+ dormitorios</option>
                            <option value="4" {{ request('bedrooms') == '4' ? 'selected' : '' }}>4+ dormitorios</option>
                            <option value="5" {{ request('bedrooms') == '5' ? 'selected' : '' }}>5+ dormitorios</option>
                        </select>
                    </div>

                    <!-- Precio Máximo -->
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">Presupuesto Máx. (€)</label>
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Hasta 3.500.000 €" class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-xl px-3 py-2.5 text-xs text-slate-800 dark:text-slate-200 focus:outline-none focus:border-amber-500 shadow-xs">
                    </div>

                    <!-- Botón de Filtrar y Limpiar -->
                    <div class="flex items-center gap-2">
                        <button type="submit" class="flex-1 bg-brand-primary hover:bg-brand-accent text-white font-bold py-2.5 px-4 rounded-xl text-xs tracking-wider transition-all shadow-md flex items-center justify-center gap-1.5 cursor-pointer">
                            <span class="material-symbols-outlined text-[16px]">search</span>
                            <span data-editable="button_text">{{ $filterButton }}</span>
                        </button>
                        <a href="{{ route('portal.catalog') }}" class="px-3 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-400 text-xs font-semibold transition" title="Limpiar todos los filtros">
                            <span class="material-symbols-outlined text-[16px] block">refresh</span>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </section>

@elseif($baseType === 'featured_properties')
    @php
        $featBadge = $s['badge'] ?? 'Catálogo Seleccionado';
        $featShowBadge = filter_var($s['show_badge'] ?? true, FILTER_VALIDATE_BOOLEAN);
        $featTitle = $s['title'] ?? 'Inmuebles Destacados';
        $featSubtitle = $s['subtitle'] ?? 'Propiedades verificadas con expediente jurídico y referencia catastral auditada.';
        $featButton = $s['button_text'] ?? 'Ver catálogo completo';
        $featCount = max(1, min(12, (int)($s['count'] ?? 6)));
        $featCols = (int)($s['columns'] ?? 3);
        $featCardStyle = $s['card_style'] ?? 'white_clean';
        $featPadding = $s['padding'] ?? 'standard';
        $featAlign = $s['alignment'] ?? 'left';
        $featMaxWidth = ($s['max_width'] ?? 'standard') === 'narrow' ? 'max-w-5xl' : 'max-w-7xl';

        $featPadClass = match($featPadding) { 'compact' => 'py-12', 'generous' => 'py-28', default => 'py-20' };
        $featGridClass = match($featCols) {
            2 => 'grid-cols-1 md:grid-cols-2',
            4 => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-4',
            default => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3'
        };
        $featCardClass = match($featCardStyle) {
            'dark_luxury' => 'bg-slate-900 border-slate-800 text-white shadow-xl',
            'glass' => 'bg-white/75 backdrop-blur-md border-slate-200/70 text-slate-900 shadow-md',
            default => 'bg-white border-slate-200 text-slate-900 shadow-xs'
        };
        $featIsDarkCard = $featCardStyle === 'dark_luxury';

        $totalVisibleProps = \App\Models\Property::query()->publicVisible()->count();
        if (isset($featuredProperties) && $featuredProperties->count() >= $featCount) {
            $propsList = $featuredProperties->take($featCount);
        } else {
            $propsList = \App\Models\Property::query()->publicVisible()->featured()->with(['mainImage', 'features'])->take($featCount)->get();
            if ($propsList->isEmpty()) {
                $propsList = \App\Models\Property::query()->publicVisible()->with(['mainImage', 'features'])->take($featCount)->get();
            }
        }
    @endphp
    <section id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}" style="{{ $isEnabled ? '' : 'display: none;' }}" class="{{ $featPadClass }} px-4 sm:px-6 lg:px-8 {{ $featMaxWidth }} mx-auto">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 border-b border-slate-200 pb-6 gap-4 {{ $featAlign === 'center' ? 'md:flex-col md:items-center text-center' : '' }}">
            <div>
                <div data-editable="badge_wrapper" style="{{ $featShowBadge ? '' : 'display: none !important;' }}" class="{{ $featShowBadge ? '' : '!hidden hidden' }} mb-1">
                    <span data-editable="badge" class="text-xs uppercase tracking-widest text-brand-accent font-bold">{{ $featBadge }}</span>
                </div>
                <h2 data-editable="title" class="text-3xl font-bold font-heading text-slate-900 mt-1">{{ $featTitle }}</h2>
                <p data-editable="subtitle" class="text-slate-500 text-sm mt-1">{{ $featSubtitle }}</p>
            </div>
            <a href="{{ route('portal.catalog') }}" class="inline-flex items-center space-x-2 text-sm font-semibold text-brand-primary hover:text-brand-accent transition shrink-0">
                <span data-editable="button_text">{{ $featButton }} ({{ $totalVisibleProps }})</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
        <div class="grid {{ $featGridClass }} gap-8">
            @forelse($propsList as $prop)
                <article class="group rounded-md border overflow-hidden hover:shadow-xl transition-all duration-300 flex flex-col {{ $featCardClass }}">
                    <div class="relative aspect-4/3 overflow-hidden bg-slate-100">
                        <img src="{{ $prop->mainImage?->url ?? 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $prop->title }}" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                            @if($prop->is_exclusive)
                                <span class="bg-amber-500 text-slate-950 font-bold text-[10px] uppercase tracking-wider px-2 py-0.5 rounded shadow-sm">
                                    Exclusiva
                                </span>
                            @endif
                            <span class="bg-slate-900/80 backdrop-blur-xs text-white text-[10px] uppercase tracking-wider px-2 py-0.5 rounded">
                                {{ ucfirst($prop->property_type) }}
                            </span>
                        </div>
                        <div class="absolute top-3 right-3">
                            <span class="px-2 py-0.5 rounded bg-white/90 backdrop-blur-xs text-slate-900 font-bold text-[10px] shadow-sm">
                                CEE {{ $prop->energy_certificate_rating ?? 'B' }}
                            </span>
                        </div>
                        <div class="absolute bottom-3 left-3">
                            <span class="px-2.5 py-1 rounded bg-slate-950/85 backdrop-blur-sm text-white font-bold text-sm">
                                {{ $prop->formatted_price }}
                                @if($prop->operation_type === 'alquiler')
                                    <span class="text-xs font-normal">/mes</span>
                                @endif
                            </span>
                        </div>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                        <div>
                            <span class="text-[11px] font-semibold uppercase tracking-wider {{ $featIsDarkCard ? 'text-amber-400' : 'text-slate-400' }}">{{ $prop->neighborhood ?? $prop->district }}, {{ $prop->city }}</span>
                            <h3 class="text-base font-bold font-heading mt-1 group-hover:text-brand-accent transition line-clamp-1 {{ $featIsDarkCard ? 'text-white' : 'text-slate-900' }}">{{ $prop->title }}</h3>
                        </div>
                        <div class="flex items-center justify-between text-xs pt-3 border-t {{ $featIsDarkCard ? 'border-slate-800 text-slate-300' : 'border-slate-100 text-slate-500' }}">
                            <span>{{ $prop->bedrooms }} dorms</span>
                            <span>{{ $prop->bathrooms }} baños</span>
                            <span>{{ $prop->built_meters }} m²</span>
                        </div>
                        <a href="{{ route('portal.property', $prop->slug) }}" class="w-full py-2 rounded text-center text-xs font-semibold transition border block {{ $featIsDarkCard ? 'bg-slate-800 hover:bg-amber-500 text-white hover:text-slate-950 border-slate-700' : 'bg-slate-50 hover:bg-slate-100 text-slate-700 hover:text-slate-900 border-slate-200' }}">
                            Consultar Dossier y Visita
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full text-center py-12 text-slate-500">No hay inmuebles disponibles actualmente.</div>
            @endforelse
        </div>
    </section>

@elseif($baseType === 'ai_valuation')
    @php
        $aiBadge = $s['badge'] ?? 'Algoritmo Hipotecario & Catastral';
        $aiShowBadge = filter_var($s['show_badge'] ?? true, FILTER_VALIDATE_BOOLEAN);
        $aiTitle = $s['title'] ?? 'Valoración Inmediata con Inteligencia Artificial';
        $aiSubtitle = $s['subtitle'] ?? 'Tasación instantánea cruzando datos de la Dirección General del Catastro y transacciones notariales reales.';
        $aiButton = $s['button_text'] ?? 'Calcular Valor de Mercado';
        $aiBg = $s['bg_image'] ?? 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1200&q=80';
    @endphp
    <section id="section-{{ $secId }}" data-section-id="{{ $secId }}" data-section-name="{{ $sec['name'] }}" style="{{ $isEnabled ? '' : 'display: none;' }}" class="bg-brand-soft border-y border-slate-200/80 py-20 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-slate-950 text-white border border-amber-500/25 shadow-2xl rounded-2xl p-8 sm:p-12 relative overflow-hidden">
                <div class="absolute inset-0 z-0 opacity-20 pointer-events-none">
                    <img data-editable="bg_image" src="{{ $aiBg }}" alt="Valoración IA" class="w-full h-full object-cover">
                </div>
                <div class="relative z-10 flex flex-col lg:flex-row gap-10 lg:gap-14 items-center">
                    <div class="space-y-5 flex-1">
                        <div data-editable="badge_wrapper" style="{{ $aiShowBadge ? '' : 'display: none !important;' }}" class="inline-block">
                            <span data-editable="badge" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 border border-amber-400/30 text-xs font-bold uppercase tracking-wider">{{ $aiBadge }}</span>
                        </div>
                        <h2 data-editable="title" class="text-3xl sm:text-4xl font-bold font-heading text-white leading-tight">{!! $aiTitle !!}</h2>
                        <p data-editable="subtitle" class="text-slate-300 text-sm sm:text-base leading-relaxed">{{ $aiSubtitle }}</p>
                    </div>
                    <div class="w-full lg:w-1/2 max-w-lg bg-white/10 backdrop-blur-md border border-white/15 p-6 sm:p-8 rounded-2xl shadow-lg">
                        <form action="{{ route('portal.submit_lead') }}" method="POST" class="space-y-4">
                            @csrf
                            <input type="hidden" name="origin" value="valoracion_ia_page">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1">Dirección o Referencia Catastral</label>
                                <input type="text" name="message" required placeholder="Ej. Calle Velázquez 45..." class="w-full rounded-md bg-slate-900/80 border-slate-700 text-white placeholder-slate-400 border px-3 py-2.5 text-sm">
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1">Nombre Completo</label>
                                    <input type="text" name="name" required placeholder="Su nombre" class="w-full rounded-md bg-slate-900/80 border-slate-700 text-white placeholder-slate-400 border px-3 py-2 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1">Teléfono Móvil</label>
                                    <input type="tel" name="phone" required placeholder="+34 600..." class="w-full rounded-md bg-slate-900/80 border-slate-700 text-white placeholder-slate-400 border px-3 py-2 text-sm">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1">Correo Electrónico</label>
                                <input type="email" name="email" required placeholder="para recibir el informe PDF..." class="w-full rounded-md bg-slate-900/80 border-slate-700 text-white placeholder-slate-400 border px-3 py-2 text-sm">
                            </div>
                            <button type="submit" class="w-full rounded-md bg-brand-accent hover:bg-amber-400 text-slate-950 font-bold py-3.5 px-5 text-sm uppercase tracking-wider transition-all shadow-lg cursor-pointer">
                                <span data-editable="button_text">{{ $aiButton }}</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endif

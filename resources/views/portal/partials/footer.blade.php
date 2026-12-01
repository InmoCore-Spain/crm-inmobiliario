@php
    $layoutPreset = $themeSetting->footer_layout_preset ?? 'grid_divided';
    $bgStyle = $themeSetting->footer_bg_style ?? 'obsidian_dark';
    $footerBlocks = $themeSetting->getFooterBlocks();
    $prefooterEnabled = filter_var($themeSetting->footer_prefooter_enabled ?? false, FILTER_VALIDATE_BOOLEAN);
    $prefooterType = $themeSetting->footer_prefooter_type ?? 'cta_banner';
    $showWatermark = filter_var($themeSetting->footer_show_watermark ?? true, FILTER_VALIDATE_BOOLEAN);
    $legalLinks = $themeSetting ? $themeSetting->getLegalLinks() : \App\Models\ThemeSetting::defaultLegalLinks();
    $dividerEnabled = filter_var($themeSetting->footer_divider_enabled ?? false, FILTER_VALIDATE_BOOLEAN);
    $dividerColor = $themeSetting->footer_divider_color ?? '#334155';

    // Paleta exacta de colores según estilo de fondo (Garantiza soporte Tailwind + Inline Style Nativo)
    $footerThemeConfig = match($bgStyle) {
        'navy_corporate' => [
            'bg' => '#0c1e38',
            'border' => '#16335c',
            'divider' => '#1e3a61',
            'heading' => 'text-white',
            'subtext' => 'text-slate-300',
            'legal' => 'text-slate-400',
            'class' => 'bg-[#0c1e38] text-slate-200 border-[#16335c]',
        ],
        'soft_white' => [
            'bg' => '#f8fafc',
            'border' => '#e2e8f0',
            'divider' => '#cbd5e1',
            'heading' => 'text-slate-900',
            'subtext' => 'text-slate-600',
            'legal' => 'text-slate-500',
            'class' => 'bg-slate-50 text-slate-700 border-slate-200',
        ],
        'brand_primary' => [
            'bg' => 'var(--color-primary, #0f172a)',
            'border' => 'rgba(255,255,255,0.1)',
            'divider' => 'rgba(255,255,255,0.15)',
            'heading' => 'text-white',
            'subtext' => 'text-white/80',
            'legal' => 'text-white/60',
            'class' => 'bg-brand-primary text-white/90 border-white/10',
        ],
        default => [ // obsidian_dark
            'bg' => '#020617',
            'border' => '#0f172a',
            'divider' => '#1e293b',
            'heading' => 'text-white',
            'subtext' => 'text-slate-400',
            'legal' => 'text-slate-500',
            'class' => 'bg-slate-950 text-slate-300 border-slate-900',
        ],
    };

    $bgClass = $footerThemeConfig['class'];
    $headingColor = $footerThemeConfig['heading'];
    $subtextColor = $footerThemeConfig['subtext'];
    $legalColor = $footerThemeConfig['legal'];
    $footerBgHex = $footerThemeConfig['bg'];
    $footerBorderHex = $footerThemeConfig['border'];
    $borderDivideColor = $footerThemeConfig['divider'];

    $blockCount = count($footerBlocks);
    $gridColsClass = match(min(4, max(1, $blockCount))) {
        1 => 'grid-cols-1 max-w-2xl mx-auto',
        2 => 'grid-cols-1 md:grid-cols-2 max-w-5xl mx-auto',
        3 => 'grid-cols-1 sm:grid-cols-2 md:grid-cols-3',
        default => 'grid-cols-1 sm:grid-cols-2 md:grid-cols-4',
    };
@endphp

<!-- ========================================================================= -->
<!-- 1. PRE-FOOTER OPCIONAL (Banda Panorámica de Captación o Distritos)        -->
<!-- ========================================================================= -->
@if($prefooterEnabled)
    @if($prefooterType === 'zones_pills')
        <div class="py-8 bg-slate-900/90 border-t border-b border-slate-800 text-center px-4">
            <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="text-left">
                    <span class="text-[10px] font-bold uppercase tracking-widest text-brand-accent">Colección de Distritos</span>
                    <h4 class="text-sm font-bold text-white font-heading">Enclaves Inmobiliarios Más Cotizados</h4>
                </div>
                <div class="flex flex-wrap items-center justify-center gap-2">
                    @foreach(['Salamanca', 'Chamberí · Almagro', 'El Viso', 'La Moraleja', 'Justicia', 'Recoletos'] as $zonePill)
                        <a href="{{ route('portal.catalog', ['zone' => strtolower($zonePill)]) }}" class="px-3 py-1.5 rounded-full text-xs font-semibold bg-slate-800/80 hover:bg-brand-accent hover:text-slate-950 text-slate-300 border border-slate-700/60 transition shadow-xs">
                            {{ $zonePill }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    @else
        <!-- CTA Banner Captación Privada -->
        <div class="py-12 bg-gradient-to-r from-slate-950 via-slate-900 to-slate-950 border-t border-b border-amber-500/20 text-center px-4 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#C5A059_1px,transparent_1px)] [background-size:16px_16px]"></div>
            <div class="max-w-4xl mx-auto relative z-10 space-y-3">
                @if(!empty($themeSetting->footer_prefooter_badge))
                    <span class="inline-block px-3 py-0.5 rounded-full bg-amber-500/20 text-amber-300 border border-amber-500/30 text-[10px] font-bold uppercase tracking-wider">
                        {{ $themeSetting->footer_prefooter_badge }}
                    </span>
                @endif
                <h3 class="text-2xl sm:text-3xl font-bold font-heading text-white">
                    {{ $themeSetting->footer_prefooter_title ?? '¿Desea Vender o Valorar su Inmueble con Máxima Confidencialidad?' }}
                </h3>
                <p class="text-xs sm:text-sm text-slate-400 max-w-2xl mx-auto leading-relaxed">
                    {{ $themeSetting->footer_prefooter_subtitle ?? 'Acceda a nuestra red privada de inversores patrimoniales sin publicación masiva en portales.' }}
                </p>
                <div class="pt-2">
                    <a href="{{ $themeSetting->footer_prefooter_btn_link ?? route('portal.valuation') }}" class="inline-flex items-center space-x-2 px-6 py-2.5 rounded bg-brand-accent hover:bg-amber-400 text-slate-950 font-bold uppercase text-xs tracking-wider shadow-lg transition-all">
                        <span>{{ $themeSetting->footer_prefooter_btn_text ?? 'Solicitar Valoración VIP' }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>
        </div>
    @endif
@endif

<!-- ========================================================================= -->
<!-- 2. PIE DE PÁGINA PRINCIPAL (FOOTER MODULAR SEGÚN ARQUETIPO)               -->
<!-- ========================================================================= -->
<footer data-footer="container" data-footer-bg-style="{{ $bgStyle }}" style="background-color: {{ $footerBgHex }} !important; border-top-color: {{ $footerBorderHex }};" class="{{ $bgClass }} pt-16 pb-12 border-t mt-20 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- ARQUETIPO 1: MONUMENTAL EDITORIAL --}}
        @if($layoutPreset === 'monumental')
            <div class="mb-12 pb-6 flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <span data-footer-editorial-badge class="text-xs font-bold uppercase tracking-widest text-brand-accent">
                        {{ !empty($themeSetting->footer_editorial_badge) ? $themeSetting->footer_editorial_badge : 'Firma Inmobiliaria Prime' }}
                    </span>
                    <h2 class="text-3xl sm:text-5xl font-bold font-heading {{ $headingColor }} tracking-tight mt-1">
                        {{ $currentAgency->commercial_name ?? 'Inmobiliaria Prime' }}
                    </h2>
                </div>
                <p data-footer-editorial-text class="text-xs sm:text-sm {{ $subtextColor }} max-w-md md:text-right leading-relaxed font-light">
                    {{ !empty($themeSetting->footer_editorial_text) ? $themeSetting->footer_editorial_text : 'El arte de vivir en las direcciones más codiciadas de España.' }}
                </p>
            </div>
        @endif

        {{-- ARQUETIPO 3: MINIMALISTA CENTRADO --}}
        @if($layoutPreset === 'minimal_centered')
            <div class="max-w-3xl mx-auto text-center space-y-8 pb-8">
                <!-- Monograma & Nombre -->
                <div class="flex flex-col items-center space-y-3">
                    <div class="w-12 h-12 rounded-full bg-brand-accent text-slate-950 font-bold font-heading flex items-center justify-center text-xl shadow-md">
                        {{ substr($currentAgency->commercial_name ?? $currentAgency->name ?? 'I', 0, 1) }}
                    </div>
                    <h3 class="text-2xl font-bold font-heading {{ $headingColor }}">
                        {{ $currentAgency->commercial_name ?? 'Inmobiliaria Prime' }}
                    </h3>
                </div>

                @foreach($footerBlocks as $b)
                    @if(($b['type'] ?? '') === 'brand_bio' && !empty($b['bio_text']))
                        <p class="text-sm {{ $subtextColor }} leading-relaxed max-w-xl mx-auto font-light">
                            {{ $b['bio_text'] }}
                        </p>
                    @endif

                    @if(($b['type'] ?? '') === 'nav_menu' && !empty($b['links']))
                        <div class="flex flex-wrap items-center justify-center gap-6 text-xs font-semibold">
                            @foreach($b['links'] as $link)
                                <a href="{{ $link['url'] ?? '#' }}" class="hover:text-brand-accent transition">{{ $link['label'] ?? '' }}</a>
                            @endforeach
                        </div>
                    @endif

                    @if(($b['type'] ?? '') === 'contact_hq')
                        <div class="flex flex-wrap items-center justify-center gap-6 text-xs {{ $subtextColor }} pt-2">
                            @if(!empty($b['address']) || !empty($currentAgency->address))
                                <span>{{ $b['address'] ?: ($currentAgency->address ?? '') }}</span>
                            @endif
                            @if(!empty($b['phone']) || !empty($currentAgency->phone))
                                <a href="tel:{{ $b['phone'] ?: ($currentAgency->phone ?? '') }}" class="hover:text-brand-accent">{{ $b['phone'] ?: ($currentAgency->phone ?? '') }}</a>
                            @endif
                            @if(!empty($b['email']) || !empty($currentAgency->email))
                                <a href="mailto:{{ $b['email'] ?: ($currentAgency->email ?? '') }}" class="hover:text-brand-accent">{{ $b['email'] ?: ($currentAgency->email ?? '') }}</a>
                            @endif
                        </div>
                    @endif
                @endforeach
            </div>

        {{-- ARQUETIPO 4: ASIMÉTRICO 60 / 40 --}}
        @elseif($layoutPreset === 'asymmetric_split')
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 pb-8">
                <!-- Lado Izquierdo Protagonista (7 cols) -->
                <div class="lg:col-span-6 space-y-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-sm bg-brand-accent text-slate-950 font-bold font-heading flex items-center justify-center text-xl">
                            {{ substr($currentAgency->commercial_name ?? $currentAgency->name ?? 'I', 0, 1) }}
                        </div>
                        <span class="text-2xl font-bold font-heading {{ $headingColor }}">
                            {{ $currentAgency->commercial_name ?? 'Inmobiliaria Prime' }}
                        </span>
                    </div>

                    @php $firstBio = collect($footerBlocks)->firstWhere('type', 'brand_bio'); @endphp
                    @if($firstBio)
                        <p class="text-sm {{ $subtextColor }} leading-relaxed max-w-lg">
                            {{ $firstBio['bio_text'] ?? 'Firma especializada en intermediación inmobiliaria de alto standing y gestión patrimonial en España.' }}
                        </p>

                        @if(filter_var($firstBio['show_accreditations'] ?? true, FILTER_VALIDATE_BOOLEAN))
                            <div class="text-[11px] text-slate-500 space-y-1 pt-1">
                                @php
                                    $cifVal = !empty($currentAgency->cif_nif) ? $currentAgency->cif_nif : (!empty($firstBio['cif_text']) ? $firstBio['cif_text'] : 'B-87654321');
                                    $coapiVal = !empty($themeSetting->coapi_number) ? $themeSetting->coapi_number : (!empty($currentAgency->coapi_number) ? $currentAgency->coapi_number : (!empty($firstBio['coapi_text']) ? $firstBio['coapi_text'] : ''));
                                    $rainVal = !empty($themeSetting->rain_number) ? $themeSetting->rain_number : (!empty($currentAgency->rain_number) ? $currentAgency->rain_number : (!empty($firstBio['rain_text']) ? $firstBio['rain_text'] : ''));
                                    $showCoapiBadge = filter_var($themeSetting->show_coapi_badge ?? true, FILTER_VALIDATE_BOOLEAN);
                                    $showPbcBadge = filter_var($themeSetting->show_pbc_badge ?? true, FILTER_VALIDATE_BOOLEAN);
                                @endphp
                                @if(!empty($cifVal))
                                    <p>{{ str_starts_with(strtoupper(trim($cifVal)), 'CIF') ? $cifVal : 'CIF: ' . $cifVal }}</p>
                                @endif
                                @if(!empty($coapiVal))
                                    <p>{{ $coapiVal }}</p>
                                @endif
                                @if(!empty($rainVal))
                                    <p>{{ $rainVal }}</p>
                                @endif
                                @if($showPbcBadge)
                                    <p class="flex items-center gap-1.5 text-slate-400 dark:text-slate-500 text-[10px] pt-0.5">
                                        <span class="material-symbols-outlined text-[13px] text-amber-500/80 shrink-0">shield</span>
                                        <span>Protocolo Notarial PBC · Ley 10/2010 (SEPBLAC)</span>
                                    </p>
                                @endif
                            </div>
                        @endif

                        @if(filter_var($firstBio['show_social'] ?? true, FILTER_VALIDATE_BOOLEAN))
                            @php
                                $igUrl = !empty($firstBio['instagram_url']) ? trim($firstBio['instagram_url']) : trim($themeSetting->instagram_url ?? $currentAgency->instagram_url ?? '');
                                $liUrl = !empty($firstBio['linkedin_url']) ? trim($firstBio['linkedin_url']) : trim($themeSetting->linkedin_url ?? $currentAgency->linkedin_url ?? '');
                                $waNum = !empty($firstBio['whatsapp_number']) ? trim($firstBio['whatsapp_number']) : trim($themeSetting->whatsapp_number ?? $currentAgency->whatsapp_number ?? '');

                                if (in_array(preg_replace('/[^0-9]/', '', $waNum), ['34600112233', '600112233', ''])) {
                                    $waNum = '';
                                }

                                $hasAnySocial = !empty($igUrl) || !empty($liUrl) || !empty($waNum);

                                $igHref = !empty($igUrl) ? (str_starts_with($igUrl, 'http') ? $igUrl : (str_starts_with($igUrl, '@') ? 'https://instagram.com/' . ltrim($igUrl, '@') : 'https://instagram.com/' . $igUrl)) : null;
                                $liHref = !empty($liUrl) ? (str_starts_with($liUrl, 'http') ? $liUrl : 'https://linkedin.com/' . $liUrl) : null;
                                $waClean = !empty($waNum) ? preg_replace('/[^0-9]/', '', $waNum) : null;
                            @endphp
                            @if($hasAnySocial)
                                <div class="flex items-center space-x-3 pt-2">
                                    @if($igHref)
                                        <a href="{{ $igHref }}" target="_blank" rel="noopener noreferrer" class="w-7 h-7 rounded bg-slate-900 hover:bg-brand-accent hover:text-slate-950 text-slate-400 flex items-center justify-center transition" title="Instagram">
                                            <span class="text-[12px] font-bold">IG</span>
                                        </a>
                                    @endif
                                    @if($liHref)
                                        <a href="{{ $liHref }}" target="_blank" rel="noopener noreferrer" class="w-7 h-7 rounded bg-slate-900 hover:bg-brand-accent hover:text-slate-950 text-slate-400 flex items-center justify-center transition" title="LinkedIn">
                                            <span class="text-[12px] font-bold">IN</span>
                                        </a>
                                    @endif
                                    @if($waClean)
                                        <a href="https://wa.me/{{ $waClean }}" target="_blank" rel="noopener noreferrer" class="w-7 h-7 rounded bg-slate-900 hover:bg-emerald-500 hover:text-white text-slate-400 flex items-center justify-center transition" title="WhatsApp VIP">
                                            <span class="text-[12px] font-bold">WA</span>
                                        </a>
                                    @endif
                                </div>
                            @endif
                        @endif
                    @endif

                    <!-- Newsletter integrado si existe -->
                    @php $firstNews = collect($footerBlocks)->firstWhere('type', 'newsletter_vip'); @endphp
                    @if($firstNews)
                        <div class="p-5 rounded-xl bg-slate-900/60 border border-slate-800 space-y-2 max-w-lg">
                            <h4 class="text-xs font-bold uppercase tracking-wider {{ $headingColor }}">{{ $firstNews['title'] ?? 'Club Privado de Inversores' }}</h4>
                            <p class="text-[11px] {{ $subtextColor }}">{{ $firstNews['subtitle'] ?? 'Reciba avisos de propiedades singulares antes de su publicación.' }}</p>
                            <form onsubmit="event.preventDefault(); showPortalToast({ type: 'success', title: '¡Suscripción confirmada!', message: 'Ha sido registrado en nuestro club privado.' });" class="flex gap-2 pt-1">
                                <input type="email" required placeholder="Su correo electrónico..." class="flex-1 bg-slate-950 border border-slate-800 rounded px-3 py-1.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
                                <button type="submit" class="px-3.5 py-1.5 rounded bg-brand-accent hover:bg-amber-400 text-slate-950 font-bold text-xs transition">{{ $firstNews['button_text'] ?? 'Suscribirme' }}</button>
                            </form>
                        </div>
                    @endif
                </div>

                <!-- Lado Derecho: Menús y Contacto (5 cols) -->
                <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-8">
                    @foreach($footerBlocks as $idx => $block)
                        @if(!in_array($block['type'] ?? '', ['brand_bio', 'newsletter_vip']))
                            @include('portal.partials.footer-block-item', ['block' => $block, 'idx' => $idx, 'themeSetting' => $themeSetting, 'currentAgency' => $currentAgency])
                        @endif
                    @endforeach
                </div>
            </div>

        {{-- ARQUETIPO 2 (Y DEFAULT): CUADRÍCULA MODULAR DIVIDIDA O MONUMENTAL BODY --}}
        @else
            <div class="grid {{ $gridColsClass }} gap-10 pb-8">
                @foreach($footerBlocks as $idx => $block)
                    @include('portal.partials.footer-block-item', ['block' => $block, 'idx' => $idx, 'themeSetting' => $themeSetting, 'currentAgency' => $currentAgency])
                @endforeach
            </div>
        @endif

        <!-- Línea Divisoria Opcional Configurable -->
        <div data-footer-divider style="{{ $dividerEnabled ? 'border-color: ' . e($dividerColor) . '; border-bottom-color: ' . e($dividerColor) . ';' : 'display: none;' }}" class="border-b w-full mt-2 mb-6 transition-colors duration-200"></div>

        <!-- ========================================================================= -->
        <!-- 3. SUB-FOOTER INFERIOR (LEGALES, COPYRIGHT Y FIRMA DE MARCA BLANCA)       -->
        <!-- ========================================================================= -->
        <div class="pt-6 flex flex-col md:flex-row items-center justify-between text-[11px] {{ $legalColor }} gap-4">
            <div>
                <p data-footer-copyright>
                    @if(!empty($themeSetting->footer_custom_copyright))
                        {{ str_replace(['{year}', '{agency}'], [date('Y'), ($currentAgency->commercial_name ?? 'Inmobiliaria Prime')], $themeSetting->footer_custom_copyright) }}
                    @else
                        &copy; {{ date('Y') }} {{ $currentAgency->commercial_name ?? 'Inmobiliaria Prime' }}. Todos los derechos reservados.
                    @endif
                    @php
                        $watermarkText = !empty($themeSetting->footer_watermark_text) ? $themeSetting->footer_watermark_text : 'Plataforma CRM Inmobiliario SaaS España.';
                    @endphp
                    <span data-footer-watermark style="{{ $showWatermark ? '' : 'display: none;' }}" class="text-slate-600 block sm:inline mt-0.5 sm:mt-0 sm:ml-1">· {{ $watermarkText }}</span>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-4 sm:gap-6">
                @foreach($legalLinks as $legKey => $legItem)
                    @php
                        $isLinkVisible = ($legItem['enabled'] ?? true);
                        if ($legKey === 'pbc' && !filter_var($themeSetting->show_pbc_badge ?? true, FILTER_VALIDATE_BOOLEAN)) {
                            $isLinkVisible = false;
                        }
                    @endphp
                    <a href="{{ $legItem['url'] ?? '#' }}" 
                       data-legal-link="{{ $legKey }}" 
                       style="{{ $isLinkVisible ? '' : 'display:none;' }}" 
                       class="hover:text-slate-300 transition">
                        {{ $legItem['label'] ?? '' }}
                    </a>
                @endforeach
            </div>
        </div>

    </div>
</footer>

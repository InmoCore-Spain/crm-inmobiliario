@php
    $type = $block['type'] ?? 'custom_text';
    $headingCol = $headingColor ?? 'text-white';
    $subtextCol = $subtextColor ?? 'text-slate-400';
@endphp

@if($type === 'brand_bio')
    <div class="space-y-4">
        <div class="flex items-center space-x-3">
            @if(($themeSetting->logo_mode ?? 'typography') === 'image' && (!empty($themeSetting->logo_light) || !empty($themeSetting->logo_dark)))
                <img src="{{ !empty($themeSetting->logo_light) ? $themeSetting->logo_light : $themeSetting->logo_dark }}" 
                     alt="{{ $currentAgency->commercial_name ?? 'Inmobiliaria' }}" 
                     style="height: {{ $themeSetting->logo_height ?? 40 }}px;" 
                     class="w-auto object-contain">
            @else
                <div class="w-9 h-9 rounded-sm bg-brand-accent text-slate-950 font-bold font-heading flex items-center justify-center text-lg shadow-xs">
                    {{ substr($currentAgency->commercial_name ?? $currentAgency->name ?? 'I', 0, 1) }}
                </div>
                <span class="text-xl font-bold font-heading {{ $headingCol }}">
                    {{ $currentAgency->commercial_name ?? 'Inmobiliaria Prime' }}
                </span>
            @endif
        </div>

        <p class="text-xs {{ $subtextCol }} leading-relaxed">
            {{ $block['bio_text'] ?? 'Firma especializada en intermediación inmobiliaria de alto standing, gestión patrimonial y consultoría jurídica notarial en España.' }}
        </p>

        @if(filter_var($block['show_accreditations'] ?? true, FILTER_VALIDATE_BOOLEAN))
            <div class="text-[11px] text-slate-500 space-y-1 pt-1">
                @php
                    $cifVal = !empty($currentAgency->cif_nif) ? $currentAgency->cif_nif : (!empty($block['cif_text']) ? $block['cif_text'] : 'B-87654321');
                    $coapiVal = !empty($themeSetting->coapi_number) ? $themeSetting->coapi_number : (!empty($currentAgency->coapi_number) ? $currentAgency->coapi_number : (!empty($block['coapi_text']) ? $block['coapi_text'] : ''));
                    $rainVal = !empty($themeSetting->rain_number) ? $themeSetting->rain_number : (!empty($currentAgency->rain_number) ? $currentAgency->rain_number : (!empty($block['rain_text']) ? $block['rain_text'] : ''));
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

        @if(filter_var($block['show_social'] ?? true, FILTER_VALIDATE_BOOLEAN))
            @php
                $igUrl = !empty($block['instagram_url']) ? trim($block['instagram_url']) : trim($themeSetting->instagram_url ?? $currentAgency->instagram_url ?? '');
                $liUrl = !empty($block['linkedin_url']) ? trim($block['linkedin_url']) : trim($themeSetting->linkedin_url ?? $currentAgency->linkedin_url ?? '');
                $waNum = !empty($block['whatsapp_number']) ? trim($block['whatsapp_number']) : trim($themeSetting->whatsapp_number ?? $currentAgency->whatsapp_number ?? '');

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
    </div>

@elseif($type === 'nav_menu')
    <div>
        <h4 class="text-xs font-bold uppercase tracking-wider {{ $headingCol }} mb-4">
            {{ $block['title'] ?? 'Navegación' }}
        </h4>
        <ul class="space-y-2 text-xs {{ $subtextCol }}">
            @foreach($block['links'] ?? [] as $link)
                <li>
                    <a href="{{ $link['url'] ?? '#' }}" class="hover:text-brand-accent transition flex items-center gap-1.5 group">
                        <span class="text-brand-accent opacity-0 group-hover:opacity-100 transition-opacity text-[10px]">&rsaquo;</span>
                        <span>{{ $link['label'] ?? '' }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

@elseif($type === 'contact_hq')
    <div>
        <h4 class="text-xs font-bold uppercase tracking-wider {{ $headingCol }} mb-4">
            {{ $block['title'] ?? 'Sede Principal' }}
        </h4>
        <address class="not-italic text-xs {{ $subtextCol }} space-y-2.5">
            <p class="flex items-start space-x-2">
                <svg class="w-4 h-4 text-brand-accent shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                <span>{{ $block['address'] ?: ($currentAgency->address ?? 'Calle Velázquez 45, 1º Izq, 28001 Madrid') }}</span>
            </p>
            <p class="flex items-center space-x-2">
                <svg class="w-4 h-4 text-brand-accent shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                <span>{{ $block['phone'] ?: ($currentAgency->phone ?? '+34 915 780 120') }}</span>
            </p>
            <p class="flex items-center space-x-2">
                <svg class="w-4 h-4 text-brand-accent shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <span>{{ $block['email'] ?: ($currentAgency->email ?? 'info@salamancaluxury.es') }}</span>
            </p>
            @if(!empty($block['hours']))
                <p class="flex items-center space-x-2 text-[11px] text-slate-500 pt-1">
                    <svg class="w-3.5 h-3.5 text-brand-accent shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ $block['hours'] }}</span>
                </p>
            @endif
        </address>
    </div>

@elseif($type === 'newsletter_vip')
    <div>
        <h4 class="text-xs font-bold uppercase tracking-wider {{ $headingCol }} mb-2">
            {{ $block['title'] ?? 'Club Privado de Inversores' }}
        </h4>
        <p class="text-xs {{ $subtextCol }} leading-relaxed mb-3">
            {{ $block['subtitle'] ?? 'Reciba avisos de propiedades singulares y oportunidades off-market antes de su publicación general.' }}
        </p>
        <form onsubmit="event.preventDefault(); showPortalToast({ type: 'success', title: '¡Suscripción confirmada!', message: 'Ha sido registrado en nuestro club privado.' });" class="space-y-2">
            <input type="email" required placeholder="Su correo electrónico..." class="w-full bg-slate-900 border border-slate-800 rounded px-3 py-2 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-amber-500">
            <button type="submit" class="w-full py-2 px-3 rounded bg-brand-accent hover:bg-amber-400 text-slate-950 font-bold text-xs uppercase tracking-wider transition">
                {{ $block['button_text'] ?? 'Suscribirme' }}
            </button>
        </form>
    </div>

@elseif($type === 'custom_text')
    <div>
        <h4 class="text-xs font-bold uppercase tracking-wider {{ $headingCol }} mb-3">
            {{ $block['title'] ?? 'Información' }}
        </h4>
        <div class="text-xs {{ $subtextCol }} leading-relaxed space-y-2">
            <p>{{ $block['content'] ?? '' }}</p>
        </div>
    </div>
@endif

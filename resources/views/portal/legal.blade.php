@extends('layouts.portal')

@section('title', ($doc['title'] ?? 'Información Legal') . ' | ' . ($currentAgency->commercial_name ?? 'Inmobiliaria Prime'))
@section('meta_description', $doc['subtitle'] ?? 'Documentación legal y cumplimiento normativo.')

@section('content')
@php
    $brandName = $currentAgency->commercial_name ?? ($currentAgency->name ?? 'Inmobiliaria Prime');
    $agencyEmail = $currentAgency->email ?? 'info@inmobiliaria.es';
    $agencyPhone = $currentAgency->phone ?? ($themeSetting->header_phone ?? '');
    $paragraphs = preg_split('/\R{2,}/', trim((string) ($doc['body'] ?? '')));
    $sectionCounter = 0;
@endphp

<style>
    @media print {
        @page {
            size: A4 portrait;
            margin: 16mm 18mm;
        }
        html,
        body {
            background: #ffffff !important;
            color: #0f172a !important;
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        body::before,
        main::before,
        .legal-print-header::before {
            display: none !important;
            content: none !important;
        }
        header[data-header="container"],
        #portal-footer-wrapper,
        [data-footer="wrapper"],
        footer,
        .fixed.bottom-0,
        #cookie-banner,
        .print\:hidden {
            display: none !important;
        }
        main {
            padding: 0 !important;
            margin: 0 !important;
            border: none !important;
            box-shadow: none !important;
        }
        .legal-print-header {
            background: #ffffff !important;
            border: none !important;
            box-shadow: none !important;
            padding: 0 0 12px 0 !important;
            margin-bottom: 12px !important;
        }
        .legal-print-body-section {
            background: #ffffff !important;
            padding: 0 !important;
        }
        .legal-print-grid {
            display: block !important;
            max-width: 100% !important;
        }
        .legal-print-article {
            width: 100% !important;
            max-width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
            border: none !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            background: #ffffff !important;
        }
        .legal-print-section {
            break-inside: avoid-page;
            page-break-inside: avoid;
        }
        .legal-print-article h2 {
            break-after: avoid;
            page-break-after: avoid;
        }
    }
</style>

<!-- Cabecera Editorial Legal -->
<section class="legal-print-header bg-brand-soft border-b border-slate-200 py-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <nav class="text-xs text-slate-500 mb-4 flex items-center gap-2 print:hidden">
            <a href="{{ route('portal.home') }}" class="hover:underline">Inicio</a>
            <span>&gt;</span>
            <span class="text-slate-800 font-medium">{{ $doc['title'] }}</span>
        </nav>

        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
            <div class="space-y-3 max-w-3xl">
                <span class="inline-block px-3 py-1 rounded-full bg-amber-500/15 text-amber-700 border border-amber-500/30 text-[11px] font-bold uppercase tracking-wider">
                    {{ $doc['badge'] ?? 'Marco Legal' }}
                </span>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading text-slate-900 leading-tight print:text-2xl">
                    {{ $doc['title'] }}
                </h1>
                @if(!empty($doc['subtitle']))
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed print:text-xs">
                        {{ $doc['subtitle'] }}
                    </p>
                @endif
                <p class="hidden print:block text-[11px] text-slate-500 pt-1">
                    <strong>{{ $brandName }}</strong>
                    @if(!empty($currentAgency->cif_nif)) · CIF/NIF: {{ $currentAgency->cif_nif }} @endif
                    · Fecha de revisión: {{ now()->format('d/m/Y') }}
                </p>
            </div>

            <div class="flex items-center gap-3 shrink-0 print:hidden">
                <span class="text-xs text-slate-500">Última revisión: <strong class="text-slate-700">{{ now()->format('d/m/Y') }}</strong></span>
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-800 text-xs font-semibold shadow-xs transition cursor-pointer">
                    <span class="material-symbols-outlined text-[16px] text-brand-accent">print</span>
                    <span>Imprimir / PDF</span>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Cuerpo del Documento y Navegación Lateral -->
<section class="legal-print-body-section py-16 px-4 sm:px-6 lg:px-8 bg-slate-50/60">
    <div class="legal-print-grid max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-10 items-start">
        <!-- Documento Principal (2 Columnas) -->
        <article class="legal-print-article lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-8 sm:p-12 shadow-sm space-y-8">
            @foreach($paragraphs as $block)
                @php
                    $lines = preg_split('/\R/', trim($block));
                    $firstLine = trim($lines[0] ?? '');
                    $isHeading = preg_match('/^(\d+)\.\s+(.*)$/', $firstLine, $headingMatch) === 1;
                @endphp

                @if($isHeading)
                    @php $sectionCounter++; @endphp
                    <div class="legal-print-section space-y-3 {{ $sectionCounter > 1 ? 'pt-6 border-t border-slate-100' : '' }}">
                        <h2 class="flex items-center gap-3 text-lg sm:text-xl font-bold font-heading text-slate-900">
                            <span class="w-7 h-7 rounded-lg bg-amber-500/15 text-amber-700 border border-amber-500/25 flex items-center justify-center text-xs font-bold shrink-0">
                                {{ $headingMatch[1] }}
                            </span>
                            <span>{{ $headingMatch[2] }}</span>
                        </h2>
                        @if(count($lines) > 1)
                            <div class="space-y-2.5 text-sm text-slate-600 leading-relaxed pl-0 sm:pl-10">
                                @foreach(array_slice($lines, 1) as $line)
                                    @php $trimmed = trim($line); @endphp
                                    @if(str_starts_with($trimmed, '- '))
                                        <div class="flex items-start gap-2.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mt-2 shrink-0"></span>
                                            <p>{{ substr($trimmed, 2) }}</p>
                                        </div>
                                    @elseif($trimmed !== '')
                                        <p>{{ $trimmed }}</p>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>
                @else
                    <div class="space-y-2.5 text-sm text-slate-600 leading-relaxed">
                        @foreach($lines as $line)
                            @php $trimmed = trim($line); @endphp
                            @if(str_starts_with($trimmed, '- '))
                                <div class="flex items-start gap-2.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mt-2 shrink-0"></span>
                                    <p>{{ substr($trimmed, 2) }}</p>
                                </div>
                            @elseif($trimmed !== '')
                                <p>{{ $trimmed }}</p>
                            @endif
                        @endforeach
                    </div>
                @endif
            @endforeach

            <!-- Pie Formal del Documento -->
            <div class="pt-6 border-t border-slate-200 flex flex-wrap items-center justify-between gap-4 text-xs text-slate-400">
                <span>Titular: <strong class="text-slate-600">{{ $brandName }}</strong></span>
                @if(!empty($currentAgency->cif_nif))
                    <span>CIF / NIF: <strong class="text-slate-600">{{ $currentAgency->cif_nif }}</strong></span>
                @endif
            </div>
        </article>

        <!-- Barra Lateral Sticky: Índice Legal y Contacto DPO -->
        <aside class="space-y-6 lg:sticky lg:top-24 print:hidden">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                <h3 class="text-[11px] font-bold uppercase tracking-widest text-slate-400">Documentación Legal</h3>
                <nav class="space-y-2">
                    @foreach($legalLinks as $key => $item)
                        @php
                            $isActive = $key === $type;
                            $url = $item['url'] ?? '#';
                        @endphp
                        <a href="{{ $url }}" class="flex items-center justify-between px-4 py-3 rounded-xl text-xs font-semibold transition {{ $isActive ? 'bg-brand-primary text-white shadow-sm' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-100' }}">
                            <span>{{ $item['label'] ?? ucfirst($key) }}</span>
                            <span class="material-symbols-outlined text-[16px] {{ $isActive ? 'text-amber-400' : 'text-slate-400' }}">chevron_right</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="bg-slate-900 text-white rounded-2xl p-6 sm:p-7 space-y-4 shadow-xl border border-slate-800">
                <span class="inline-block px-2.5 py-0.5 rounded bg-amber-500/20 text-amber-300 border border-amber-500/30 text-[10px] font-bold uppercase tracking-wider">Atención Jurídica</span>
                <h3 class="text-lg font-bold font-heading">{{ $brandName }}</h3>
                <p class="text-xs text-slate-300 leading-relaxed">
                    Para ejercer sus derechos de privacidad RGPD o solicitar aclaraciones sobre nuestro protocolo legal y notarial, contacte directamente con nuestro equipo:
                </p>
                <div class="space-y-2.5 text-xs text-slate-200 pt-3 border-t border-slate-800">
                    @if(!empty($agencyEmail))
                        <a href="mailto:{{ $agencyEmail }}" class="flex items-center gap-2.5 hover:text-amber-300 transition">
                            <span class="material-symbols-outlined text-[16px] text-amber-400">mail</span>
                            <span>{{ $agencyEmail }}</span>
                        </a>
                    @endif
                    @if(!empty($agencyPhone))
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $agencyPhone) }}" class="flex items-center gap-2.5 hover:text-amber-300 transition">
                            <span class="material-symbols-outlined text-[16px] text-amber-400">call</span>
                            <span>{{ $agencyPhone }}</span>
                        </a>
                    @endif
                </div>
            </div>
        </aside>
    </div>
</section>
@endsection

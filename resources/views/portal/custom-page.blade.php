@extends('layouts.portal')

@section('title', ($pageMeta['seo_title'] ?? null) ?: (($pageMeta['title'] ?? 'Página Exclusiva') . ' | ' . ($currentAgency->commercial_name ?? 'Salamanca Luxury Real Estate')))
@if(!empty($pageMeta['seo_description']))
    @section('meta_description', $pageMeta['seo_description'])
@endif

@section('content')

@php
    $sections = $themeSetting?->getSectionsForPage($pageKey) ?? \App\Models\ThemeSetting::defaultSectionsForPage($pageKey);
    $showPageHero = filter_var($pageMeta['show_hero'] ?? true, FILTER_VALIDATE_BOOLEAN);
@endphp

@if($showPageHero)
    <div class="bg-brand-soft border-b border-slate-200 py-16 px-4 sm:px-6 lg:px-8 text-center relative overflow-hidden">
        <div class="max-w-3xl mx-auto space-y-4 relative z-10">
            @if(!empty($pageMeta['badge']))
                <span class="inline-block px-3 py-1 rounded-full bg-brand-accent/15 border border-brand-accent/30 text-xs uppercase tracking-widest text-brand-accent font-bold">
                    {{ $pageMeta['badge'] }}
                </span>
            @endif
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading text-slate-900">
                {{ $pageMeta['title'] ?? 'Página Personalizada' }}
            </h1>
            @if(!empty($pageMeta['subtitle']))
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-2xl mx-auto">
                    {{ $pageMeta['subtitle'] }}
                </p>
            @endif
        </div>
    </div>
@endif

@if(empty($sections) && request()->has('customizer'))
    <div class="py-24 px-4 text-center">
        <div class="max-w-md mx-auto p-8 border-2 border-dashed border-slate-300 dark:border-slate-700 rounded-2xl bg-white/60 dark:bg-slate-900/60 backdrop-blur-sm">
            <span class="material-symbols-outlined text-4xl text-amber-500 mb-2">dashboard_customize</span>
            <h3 class="text-base font-bold text-slate-800 dark:text-slate-200">Página Personalizada sin Bloques</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Pulsa el botón "+ Añadir" en la pestaña Capas del personalizador para insertar módulos en esta página.</p>
        </div>
    </div>
@endif

@foreach($sections as $sec)
    @php
        $secId = $sec['id'];
        $baseType = preg_replace('/(_copy_\d+|_copy|_copy_[a-zA-Z0-9]+|_[a-zA-Z0-9]{13})$/', '', $secId);
        $s = $sec['settings'] ?? [];
        $isEnabled = $sec['enabled'] ?? true;
    @endphp

    @include('portal.partials.general-sections')
@endforeach

@endsection


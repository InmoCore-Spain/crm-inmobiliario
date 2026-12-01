@extends('layouts.portal')

@section('title', 'Servicios Exclusivos & Asesoría Notarial | ' . ($currentAgency->commercial_name ?? 'Salamanca Luxury Real Estate'))

@section('content')

    <div class="bg-brand-soft border-b border-slate-200 py-16 px-4 sm:px-6 lg:px-8 text-center">
        <div class="max-w-3xl mx-auto space-y-4">
            <span class="text-xs uppercase tracking-widest text-brand-accent font-bold">Cartera de Servicios Premium</span>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading text-slate-900">
                Servicios & Seguridad Jurídica
            </h1>
            <p class="text-sm sm:text-base text-slate-600">
                Acompañamiento 360° en cada fase de la compraventa: auditoría legal, protocolo notarial y optimización fiscal.
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-white rounded-lg border border-slate-200 p-8 space-y-4 shadow-xs">
                <span class="text-3xl font-heading font-bold text-brand-accent">01</span>
                <h3 class="text-xl font-bold font-heading text-slate-900">Mesa Notarial & Auditoría</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Preparación íntegra de la minuta notarial, solicitud de notas simples registrales continuadas, certificado de deuda cero de comunidad e IBI, y cancelación registral de hipotecas previas.
                </p>
            </div>

            <div class="bg-white rounded-lg border border-slate-200 p-8 space-y-4 shadow-xs">
                <span class="text-3xl font-heading font-bold text-brand-accent">02</span>
                <h3 class="text-xl font-bold font-heading text-slate-900">Personal Shopper Inmobiliario</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Representación exclusiva del comprador. Búsqueda y filtrado exhaustivo de toda la oferta de mercado, incluyendo fincas off-market no publicadas en portales masivos.
                </p>
            </div>

            <div class="bg-white rounded-lg border border-slate-200 p-8 space-y-4 shadow-xs">
                <span class="text-3xl font-heading font-bold text-brand-accent">03</span>
                <h3 class="text-xl font-bold font-heading text-slate-900">Golden Visa & No Residentes</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Asesoramiento especializado para inversores extranjeros y comunitarios en la tramitación de permisos de residencia legal por inversión patrimonial superior a 500.000 €.
                </p>
            </div>

            <div class="bg-white rounded-lg border border-slate-200 p-8 space-y-4 shadow-xs">
                <span class="text-3xl font-heading font-bold text-brand-accent">04</span>
                <h3 class="text-xl font-bold font-heading text-slate-900">Certificación Energética CEE</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Emisión y registro oficial del Certificado de Eficiencia Energética obligatorio por ley para venta o alquiler, con arquitectos e ingenieros colegiados.
                </p>
            </div>

            <div class="bg-white rounded-lg border border-slate-200 p-8 space-y-4 shadow-xs">
                <span class="text-3xl font-heading font-bold text-brand-accent">05</span>
                <h3 class="text-xl font-bold font-heading text-slate-900">Home Staging & Producción 4K</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Reportajes fotográficos profesionales de arquitectura, vídeos cinemáticos con dron y diseño interior para maximizar el valor de venta en el menor tiempo.
                </p>
            </div>

            <div class="bg-white rounded-lg border border-slate-200 p-8 space-y-4 shadow-xs">
                <span class="text-3xl font-heading font-bold text-brand-accent">06</span>
                <h3 class="text-xl font-bold font-heading text-slate-900">Gestión de Arras Penitenciales</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Redacción de contratos de reserva y arras conforme al Artículo 1454 del Código Civil español, custodiando las garantías de ambas partes en cuenta bancaria intervenida.
                </p>
            </div>
        </div>
    </div>

    @php
        $sections = $themeSetting?->getSectionsForPage('services') ?? \App\Models\ThemeSetting::defaultSectionsForPage('services');
    @endphp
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


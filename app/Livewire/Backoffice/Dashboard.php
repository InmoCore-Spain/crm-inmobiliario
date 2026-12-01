<?php

namespace App\Livewire\Backoffice;

use App\Models\Contact;
use App\Models\Deal;
use App\Models\Demand;
use App\Models\Property;
use App\Models\PropertyVisit;
use Illuminate\Support\Collection;
use Livewire\Component;

class Dashboard extends Component
{
    public ?string $flashMessage = null;

    public function toggleVisitSheet(int $visitId): void
    {
        $visit = PropertyVisit::findOrFail($visitId);
        $newState = ! $visit->visit_sheet_signed;
        $visit->update(['visit_sheet_signed' => $newState]);

        $this->flashMessage = $newState
            ? 'Hoja de visita marcada como firmada.'
            : 'Hoja de visita marcada como pendiente de firma.';
    }

    public function markVisitCompleted(int $visitId): void
    {
        $visit = PropertyVisit::findOrFail($visitId);
        $visit->update(['status' => 'realizada']);

        $this->flashMessage = 'Visita marcada como realizada.';
    }

    public function render()
    {
        $agency = auth()->user()?->agency;

        // 1. Métricas de Cartera
        $activeProperties = Property::publicVisible()->count();
        $portfolioValue = (float) Property::publicVisible()->sum('price');

        // 2. Compradores Cualificados y Demandas
        $buyerTypes = ['comprador', 'inversor', 'family_office'];
        $qualifiedBuyersCount = Contact::whereIn('type', $buyerTypes)->count();
        $buyersWithDniCount = Contact::whereIn('type', $buyerTypes)
            ->whereNotNull('dni_nie_cif')
            ->where('dni_nie_cif', '!=', '')
            ->count();
        $kycCompletePercentage = $qualifiedBuyersCount > 0
            ? (int) round(($buyersWithDniCount / $qualifiedBuyersCount) * 100)
            : 0;
        $vipInvestorsCount = Contact::whereIn('type', ['inversor', 'family_office'])->count();
        $activeDemands = Demand::where('status', 'activa')->with('contact')->get();
        $activeDemandsCount = $activeDemands->count();

        // 3. Operaciones en Curso y Conversión
        $openDeals = Deal::with(['contact', 'property', 'agent'])
            ->whereNotIn('stage', ['cerrado_ganado', 'cerrado_perdido'])
            ->get();

        $activeDeals = $openDeals->count();
        $pipelineVolume = (float) $openDeals->sum('estimated_value');
        $expectedCommissions = (float) $openDeals->sum('estimated_commission');

        $notaryDealsCount = $openDeals->where('stage', 'firma_notarial')->count();
        $dealsWithDepositCount = $openDeals->filter(
            fn (Deal $deal) => (float) $deal->deposit_amount > 0 || (float) $deal->arras_amount > 0
        )->count();

        $totalDealsCount = Deal::count();
        $wonDeals = Deal::where('stage', 'cerrado_ganado')->get(['created_at', 'updated_at']);
        $wonDealsCount = $wonDeals->count();
        $conversionRate = $totalDealsCount > 0
            ? round(($wonDealsCount / $totalDealsCount) * 100, 1)
            : 0.0;
        $wonThisMonthCount = $wonDeals->filter(
            fn (Deal $deal) => $deal->updated_at
                && $deal->updated_at->month === now()->month
                && $deal->updated_at->year === now()->year
        )->count();
        $avgCloseDays = $wonDealsCount > 0
            ? (int) round($wonDeals->avg(fn (Deal $deal) => $deal->created_at->diffInDays($deal->updated_at)))
            : null;

        // 4. Embudo Comercial de 5 Etapas reales
        $funnelBuckets = [
            [
                'key' => 'lead',
                'title' => '1. Lead Calificado',
                'stages' => ['nueva_solicitud', 'contactado', 'calificado'],
                'theme' => 'default',
            ],
            [
                'key' => 'visit',
                'title' => '2. Visita Realizada',
                'stages' => ['visita_concertada'],
                'theme' => 'default',
            ],
            [
                'key' => 'offer',
                'title' => '3. Oferta Aceptada',
                'stages' => ['propuesta_reserva'],
                'theme' => 'default',
            ],
            [
                'key' => 'arras',
                'title' => '4. Arras Penitenciales',
                'stages' => ['contrato_arras'],
                'theme' => 'amber',
                'badge' => 'VÍNCULO CC 1454',
            ],
            [
                'key' => 'notary',
                'title' => '5. Notaría / Cierre',
                'stages' => ['firma_notarial'],
                'theme' => 'emerald',
                'badge' => 'FIRMA PROTOCOLO',
            ],
        ];

        $funnelStages = collect($funnelBuckets)->map(function (array $bucket) use ($openDeals) {
            $deals = $openDeals->whereIn('stage', $bucket['stages'])->sortByDesc('estimated_value')->values();
            $topDeal = $deals->first();

            return [
                ...$bucket,
                'count' => $deals->count(),
                'volume' => (float) $deals->sum('estimated_value'),
                'topDeal' => $topDeal,
            ];
        })->values()->all();

        for ($i = 0; $i < count($funnelStages); $i++) {
            if ($i < count($funnelStages) - 1) {
                $currentCount = $funnelStages[$i]['count'];
                $nextCount = $funnelStages[$i + 1]['count'];
                $funnelStages[$i]['passRate'] = $currentCount > 0
                    ? min(100, (int) round(($nextCount / $currentCount) * 100))
                    : 0;
            } else {
                $funnelStages[$i]['passRate'] = null;
            }
        }

        // 5. Agenda de Visitas (hoy primero, o próximas programadas)
        $todayVisitsCount = PropertyVisit::whereDate('scheduled_at', today())->count();
        $agendaVisits = PropertyVisit::with(['property', 'contact', 'agent'])
            ->where('scheduled_at', '>=', now()->startOfDay())
            ->orderBy('scheduled_at', 'asc')
            ->take(4)
            ->get();

        // 6. Alertas Legales y Cumplimiento Normativo reales
        $legalAlerts = $this->buildLegalAlerts($openDeals);

        // 7. Últimas Captaciones con Matching real contra Demandas activas
        $latestProperties = Property::publicVisible()
            ->with('mainImage')
            ->latest()
            ->take(3)
            ->get()
            ->map(function (Property $property) use ($activeDemands) {
                $matchingDemands = $this->countMatchingDemands($property, $activeDemands);

                return [
                    'property' => $property,
                    'matching_count' => $matchingDemands['total'],
                    'vip_matching_count' => $matchingDemands['vip'],
                ];
            });

        return view('livewire.backoffice.dashboard', [
            'agency' => $agency,
            'activeProperties' => $activeProperties,
            'portfolioValue' => $portfolioValue,
            'qualifiedBuyersCount' => $qualifiedBuyersCount,
            'activeDemandsCount' => $activeDemandsCount,
            'kycCompletePercentage' => $kycCompletePercentage,
            'vipInvestorsCount' => $vipInvestorsCount,
            'activeDeals' => $activeDeals,
            'pipelineVolume' => $pipelineVolume,
            'expectedCommissions' => $expectedCommissions,
            'notaryDealsCount' => $notaryDealsCount,
            'dealsWithDepositCount' => $dealsWithDepositCount,
            'conversionRate' => $conversionRate,
            'wonThisMonthCount' => $wonThisMonthCount,
            'avgCloseDays' => $avgCloseDays,
            'funnelStages' => $funnelStages,
            'todayVisitsCount' => $todayVisitsCount,
            'agendaVisits' => $agendaVisits,
            'legalAlerts' => $legalAlerts,
            'latestProperties' => $latestProperties,
        ])->layout('layouts.backoffice');
    }

    /**
     * Construye alertas legales y documentales reales a partir de inmuebles y operaciones activas.
     */
    private function buildLegalAlerts(Collection $openDeals): array
    {
        $alerts = [];

        // Inmuebles visibles sin CEE o con CEE en trámite
        $missingCee = Property::publicVisible()
            ->where(function ($q) {
                $q->whereNull('energy_certificate_rating')
                    ->orWhere('energy_certificate_rating', '')
                    ->orWhere('energy_certificate_rating', 'en_tramite');
            })
            ->latest()
            ->take(2)
            ->get();

        foreach ($missingCee as $property) {
            $alerts[] = [
                'severity' => 'red',
                'title' => 'Certificado Energético (CEE) Pendiente',
                'badge' => 'RD 390/2021',
                'description' => "{$property->title} · Estado: " . ($property->energy_certificate_rating ?: 'Sin asignar'),
                'action_label' => 'Completar CEE',
                'action_icon' => 'engineering',
                'route' => route('admin.properties.show', $property),
            ];
        }

        // Operaciones activas cuyo contacto no tiene DNI/NIE/CIF informado (PBC)
        $missingKycDeals = $openDeals->filter(function (Deal $deal) {
            return $deal->contact && empty(trim((string) $deal->contact->dni_nie_cif));
        })->take(2);

        foreach ($missingKycDeals as $deal) {
            $alerts[] = [
                'severity' => 'amber',
                'title' => 'KYC / Prevención de Blanqueo (PBC)',
                'badge' => 'Ley 10/2010',
                'description' => "Falta DNI/NIE/CIF de {$deal->contact->full_name} en \"{$deal->title}\"",
                'action_label' => 'Revisar Expediente',
                'action_icon' => 'shield',
                'route' => route('admin.notary'),
            ];
        }

        // Inmuebles sin número registral (Nota Simple) o con exclusiva próxima a vencer
        $registryOrExclusive = Property::publicVisible()
            ->where(function ($q) {
                $q->whereNull('registry_number')
                    ->orWhere('registry_number', '')
                    ->orWhere(function ($sub) {
                        $sub->where('is_exclusive', true)
                            ->whereNotNull('exclusive_expires_at')
                            ->where('exclusive_expires_at', '<=', now()->addDays(30));
                    });
            })
            ->latest()
            ->take(2)
            ->get();

        foreach ($registryOrExclusive as $property) {
            $isExpiring = $property->is_exclusive
                && $property->exclusive_expires_at
                && $property->exclusive_expires_at->lte(now()->addDays(30));

            $alerts[] = [
                'severity' => 'red',
                'title' => $isExpiring ? 'Exclusiva Próxima a Vencer' : 'Falta Finca Registral / Nota Simple',
                'badge' => $isExpiring ? 'Exclusiva' : 'Registro Propiedad',
                'description' => $isExpiring
                    ? "{$property->title} · Vence el {$property->exclusive_expires_at->format('d/m/Y')}"
                    : "{$property->title} · Sin número registral informado",
                'action_label' => 'Ver Inmueble',
                'action_icon' => 'description',
                'route' => route('admin.properties.show', $property),
            ];
        }

        return array_slice($alerts, 0, 5);
    }

    /**
     * Calcula cuántas demandas activas encajan con un inmueble.
     */
    private function countMatchingDemands(Property $property, Collection $activeDemands): array
    {
        $total = 0;
        $vip = 0;

        foreach ($activeDemands as $demand) {
            if ($demand->operation_type && $demand->operation_type !== $property->operation_type) {
                continue;
            }
            if (! empty($demand->property_types) && ! in_array($property->property_type, $demand->property_types, true)) {
                continue;
            }
            if ($demand->min_price && (float) $property->price < (float) $demand->min_price) {
                continue;
            }
            if ($demand->max_price && (float) $property->price > (float) $demand->max_price) {
                continue;
            }
            if ($demand->min_bedrooms && (int) $property->bedrooms < (int) $demand->min_bedrooms) {
                continue;
            }
            if ($demand->min_bathrooms && (int) $property->bathrooms < (int) $demand->min_bathrooms) {
                continue;
            }
            if ($demand->min_meters && (int) $property->built_meters < (int) $demand->min_meters) {
                continue;
            }
            if ($demand->requires_elevator && ! $property->has_elevator) {
                continue;
            }
            if ($demand->requires_terrace && ! $property->has_terrace) {
                continue;
            }
            if ($demand->requires_parking && ! $property->has_parking) {
                continue;
            }
            if (! empty($demand->preferred_locations)) {
                $haystack = mb_strtolower(trim("{$property->neighborhood} {$property->district} {$property->city}"));
                $matchedLocation = false;
                foreach ($demand->preferred_locations as $loc) {
                    if ($loc && str_contains($haystack, mb_strtolower((string) $loc))) {
                        $matchedLocation = true;
                        break;
                    }
                }
                if (! $matchedLocation) {
                    continue;
                }
            }

            $total++;
            if ($demand->contact && in_array($demand->contact->type, ['inversor', 'family_office'], true)) {
                $vip++;
            }
        }

        return ['total' => $total, 'vip' => $vip];
    }
}

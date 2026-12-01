<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Lead;
use App\Models\Property;
use App\Services\TenantManager;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function home(Request $request)
    {
        $tenantManager = app(TenantManager::class);
        $agency = $tenantManager->getAgency();

        $featuredProperties = Property::query()
            ->publicVisible()
            ->featured()
            ->with(['mainImage', 'features'])
            ->take(6)
            ->get();

        if ($featuredProperties->isEmpty()) {
            $featuredProperties = Property::query()
                ->publicVisible()
                ->with(['mainImage', 'features'])
                ->take(6)
                ->get();
        }

        $theme = $agency?->themeSetting;
        $preset = $theme?->theme_preset ?? 'heritage';

        return view('portal.home', compact('agency', 'theme', 'preset', 'featuredProperties'));
    }

    public function catalog(Request $request)
    {
        $query = Property::query()->publicVisible()->with(['mainImage', 'features']);

        if ($request->filled('operation')) {
            $query->where('operation_type', $request->operation);
        }

        if ($request->filled('type')) {
            $query->where('property_type', $request->type);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('bedrooms')) {
            $query->where('bedrooms', '>=', $request->bedrooms);
        }

        if ($request->filled('location')) {
            $loc = $request->location;
            $query->where(function ($q) use ($loc) {
                $q->where('neighborhood', 'LIKE', "%{$loc}%")
                  ->orWhere('district', 'LIKE', "%{$loc}%")
                  ->orWhere('city', 'LIKE', "%{$loc}%");
            });
        }

        $sort = $request->get('sort', 'price_desc');
        if ($sort === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('price', 'desc');
        } elseif ($sort === 'meters_desc') {
            $query->orderBy('built_meters', 'desc');
        } else {
            $query->latest();
        }

        $properties = $query->paginate(9)->withQueryString();

        return view('portal.catalog', compact('properties'));
    }

    public function property(string $slug)
    {
        $property = Property::query()
            ->where('slug', $slug)
            ->publicVisible()
            ->with(['images', 'features', 'agent'])
            ->firstOrFail();

        $similarProperties = Property::query()
            ->where('id', '!=', $property->id)
            ->where('property_type', $property->property_type)
            ->publicVisible()
            ->with('mainImage')
            ->take(3)
            ->get();

        return view('portal.property', compact('property', 'similarProperties'));
    }

    public function valuation()
    {
        return view('portal.valuation');
    }

    public function agency()
    {
        $tenantManager = app(TenantManager::class);
        $agency = $tenantManager->getAgency();
        $team = $agency?->users()->where('is_active', true)->get() ?? collect();

        return view('portal.agency', compact('agency', 'team'));
    }

    public function services()
    {
        return view('portal.services');
    }

    public function neighborhoods()
    {
        return view('portal.neighborhoods');
    }

    public function contact()
    {
        return view('portal.contact');
    }

    public function customPage(Request $request, string $slug)
    {
        $tenantManager = app(TenantManager::class);
        $agency = $tenantManager->getAgency();
        $theme = $agency?->themeSetting;

        $customPages = $theme ? $theme->getCustomPages() : [];
        $pageMeta = $customPages[$slug] ?? [
            'slug' => $slug,
            'title' => ucwords(str_replace(['-', '_'], ' ', $slug)),
            'subtitle' => 'Información exclusiva y servicios inmobiliarios de alto standing.',
            'badge' => $agency?->commercial_name ?? 'Inmobiliaria Prime',
            'show_hero' => true,
        ];

        $featuredProperties = Property::query()
            ->publicVisible()
            ->featured()
            ->with(['mainImage', 'features'])
            ->take(6)
            ->get();

        if ($featuredProperties->isEmpty()) {
            $featuredProperties = Property::query()
                ->publicVisible()
                ->with(['mainImage', 'features'])
                ->take(6)
                ->get();
        }

        $pageKey = 'custom_' . $slug;

        return view('portal.custom-page', compact('agency', 'theme', 'slug', 'pageKey', 'pageMeta', 'featuredProperties'));
    }

    public function legalPage(string $type, Request $request)
    {
        $validTypes = ['legal', 'privacy', 'cookies', 'pbc'];
        if (!in_array($type, $validTypes, true)) {
            abort(404);
        }

        $tenantManager = app(TenantManager::class);
        $agency = $tenantManager->getAgency();
        $theme = $agency?->themeSetting;

        if ($theme) {
            $doc = $theme->getResolvedLegalPage($type, $agency, $request->getHost());
        } else {
            $doc = array_merge(
                \App\Models\ThemeSetting::defaultLegalPageContent($type, $agency, null, $request->getHost()),
                ['is_custom' => false]
            );
        }

        $legalLinks = $theme
            ? $theme->getLegalLinks()
            : \App\Models\ThemeSetting::defaultLegalLinks();

        return view('portal.legal', compact('type', 'doc', 'legalLinks', 'agency', 'theme'));
    }

    public function submitLead(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'message' => 'nullable|string',
            'property_id' => 'nullable|exists:properties,id',
            'origin' => 'nullable|string',
            'property_type' => 'nullable|string|max:120',
            'built_meters' => 'nullable|numeric|min:1|max:999999',
            'bedrooms' => 'nullable|string|max:60',
            'condition' => 'nullable|string|max:120',
            'subject' => 'nullable|string|max:180',
        ]);

        $extraLines = array_filter([
            !empty($validated['subject']) ? 'Motivo: ' . $validated['subject'] : null,
            !empty($validated['property_type']) ? 'Tipología: ' . $validated['property_type'] : null,
            !empty($validated['built_meters']) ? 'Superficie aprox.: ' . $validated['built_meters'] . ' m²' : null,
            !empty($validated['bedrooms']) ? 'Dormitorios: ' . $validated['bedrooms'] : null,
            !empty($validated['condition']) ? 'Estado: ' . $validated['condition'] : null,
        ]);

        $finalMessage = trim((string) ($validated['message'] ?? ''));
        if (!empty($extraLines)) {
            $detailsBlock = implode(' | ', $extraLines);
            $finalMessage = $finalMessage !== '' ? ($finalMessage . "\n\n[" . $detailsBlock . ']') : $detailsBlock;
        }
        if ($finalMessage === '') {
            $finalMessage = 'Contacto recibido desde el portal web.';
        }

        $tenantManager = app(TenantManager::class);
        $agency = $tenantManager->getAgency();

        // Create or update contact
        $contact = Contact::firstOrCreate(
            ['email' => $validated['email'], 'agency_id' => $agency?->id],
            [
                'first_name' => $validated['name'],
                'phone' => $validated['phone'] ?? null,
                'type' => 'particular',
                'source' => $validated['origin'] ?? 'web_portal',
            ]
        );

        // Create lead
        Lead::create([
            'agency_id' => $agency?->id,
            'contact_id' => $contact->id,
            'property_id' => $validated['property_id'] ?? null,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'origin' => $validated['origin'] ?? 'web_portal',
            'message' => $finalMessage,
            'status' => 'nuevo',
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => '¡Solicitud de valoración recibida con éxito! Un asesor patrimonial de nuestro equipo se pondrá en contacto con usted a la mayor brevedad.'
            ]);
        }

        return back()->with('success', '¡Gracias por su mensaje! Un asesor patrimonial de nuestro equipo se pondrá en contacto con usted a la mayor brevedad.');
    }
}


<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ThemeSetting extends Model
{
    use HasFactory, BelongsToTenant;

    protected $guarded = ['id'];

    protected $casts = [
        'active_sections' => 'array',
        'header_nav_links' => 'array',
        'footer_legal_links' => 'array',
        'legal_pages_content' => 'array',
        'footer_blocks' => 'array',
        'footer_prefooter_enabled' => 'boolean',
        'footer_show_watermark' => 'boolean',
        'footer_divider_enabled' => 'boolean',
        'header_sticky' => 'boolean',
        'header_show_phone' => 'boolean',
        'show_coapi_badge' => 'boolean',
        'show_pbc_badge' => 'boolean',
        'property_show_calculator' => 'boolean',
        'property_show_pdf_dossier' => 'boolean',
        'property_show_agent' => 'boolean',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public static function defaultLegalLinks(): array
    {
        return [
            'legal' => [
                'enabled' => true,
                'label' => 'Aviso Legal',
                'url' => '/aviso-legal',
            ],
            'privacy' => [
                'enabled' => true,
                'label' => 'Privacidad RGPD',
                'url' => '/privacidad',
            ],
            'cookies' => [
                'enabled' => true,
                'label' => 'Cookies',
                'url' => '/cookies',
            ],
            'pbc' => [
                'enabled' => true,
                'label' => 'Protocolo Notarial PBC',
                'url' => '/protocolo-pbc',
            ],
        ];
    }

    public static function normalizeLegalLinks(mixed $raw): array
    {
        $defaults = self::defaultLegalLinks();
        if (!is_array($raw)) {
            return $defaults;
        }

        $normalized = [];
        foreach ($defaults as $key => $defaultItem) {
            if (!isset($raw[$key])) {
                $normalized[$key] = $defaultItem;
            } elseif (is_bool($raw[$key])) {
                $normalized[$key] = array_merge($defaultItem, ['enabled' => (bool)$raw[$key]]);
            } elseif (is_array($raw[$key])) {
                $normalized[$key] = [
                    'enabled' => filter_var($raw[$key]['enabled'] ?? true, FILTER_VALIDATE_BOOLEAN),
                    'label' => trim((string)($raw[$key]['label'] ?? $defaultItem['label'])) ?: $defaultItem['label'],
                    'url' => trim((string)($raw[$key]['url'] ?? $defaultItem['url'])) ?: $defaultItem['url'],
                ];
            } else {
                $normalized[$key] = $defaultItem;
            }
        }

        return $normalized;
    }

    public function getLegalLinks(): array
    {
        if (request()->has('customizer') || request()->has('preview')) {
            $agencyId = $this->agency_id ?? (app()->has('currentAgency') ? app('currentAgency')->id : 1);
            $draft = cache()->get("customizer_draft_{$agencyId}");
            if ($draft && isset($draft['footer_legal_links']) && is_array($draft['footer_legal_links'])) {
                return self::normalizeLegalLinks($draft['footer_legal_links']);
            }
        }

        return self::normalizeLegalLinks($this->footer_legal_links);
    }

    public static function defaultFooterBlocks(): array
    {
        return [
            [
                'id' => 'footer_block_' . uniqid(),
                'type' => 'brand_bio',
                'title' => 'Identidad de la Firma',
                'bio_text' => 'Firma especializada en intermediación inmobiliaria de alto standing, gestión patrimonial y consultoría jurídica notarial en España.',
                'show_accreditations' => true,
                'cif_text' => '',
                'coapi_text' => '',
                'rain_text' => '',
                'show_social' => true,
                'whatsapp_number' => '',
                'instagram_url' => '',
                'linkedin_url' => '',
            ],
            [
                'id' => 'footer_block_' . uniqid(),
                'type' => 'nav_menu',
                'title' => 'Cartera Exclusiva',
                'links' => [
                    ['label' => 'Áticos con Terraza', 'url' => '/propiedades?type=atico'],
                    ['label' => 'Pisos Señoriales', 'url' => '/propiedades?type=piso'],
                    ['label' => 'Villas & Residencias', 'url' => '/propiedades?type=chalet'],
                    ['label' => 'Alquiler Prime', 'url' => '/propiedades?operation=alquiler'],
                    ['label' => 'Edificios en Rentabilidad', 'url' => '/propiedades?type=edificio'],
                ],
            ],
            [
                'id' => 'footer_block_' . uniqid(),
                'type' => 'nav_menu',
                'title' => 'Servicios & Jurídico',
                'links' => [
                    ['label' => 'Valoración con IA', 'url' => '/vender-valoracion-ia'],
                    ['label' => 'Dossier y Mesa Notarial', 'url' => '/servicios'],
                    ['label' => 'Asesoría Fiscal & Golden Visa', 'url' => '/servicios'],
                    ['label' => 'Personal Shopper Inmobiliario', 'url' => '/servicios'],
                    ['label' => 'Comercialización Off-Market', 'url' => '/servicios'],
                ],
            ],
            [
                'id' => 'footer_block_' . uniqid(),
                'type' => 'contact_hq',
                'title' => 'Sede Principal',
                'address' => '',
                'phone' => '',
                'email' => '',
                'hours' => 'Lunes a Viernes: 09:30 - 20:00 h.',
            ],
        ];
    }

    public static function isDraftContext(?int $agencyId = null): bool
    {
        if (request()->has('customizer') || request()->has('preview')) {
            return true;
        }

        if (auth()->check()) {
            $user = auth()->user();
            if ($agencyId && $user->agency_id == $agencyId) {
                return true;
            }
            if (app()->has('currentAgency') && $user->agency_id == app('currentAgency')->id) {
                return true;
            }
            if (method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin()) {
                return true;
            }
        }

        return false;
    }

    public function getFooterBlocks(): array
    {
        if ($this->footer_blocks !== null && is_array($this->footer_blocks)) {
            return $this->footer_blocks;
        }

        if (self::isDraftContext($this->agency_id)) {
            $agencyId = $this->agency_id ?? (app()->has('currentAgency') ? app('currentAgency')->id : 1);
            $draft = cache()->get("customizer_draft_{$agencyId}");
            if ($draft && array_key_exists('footer_blocks', $draft) && is_array($draft['footer_blocks'])) {
                return $draft['footer_blocks'];
            }
        }

        return self::defaultFooterBlocks();
    }

    public function getSectionsForPage(string $page = 'home'): array
    {
        if (self::isDraftContext($this->agency_id)) {
            $agencyId = $this->agency_id ?? (app()->has('currentAgency') ? app('currentAgency')->id : 1);
            $draft = cache()->get("customizer_draft_{$agencyId}");
            if ($draft && isset($draft['active_sections']) && is_array($draft['active_sections'])) {
                $draftAll = $draft['active_sections'];
                if (array_key_exists($page, $draftAll) && is_array($draftAll[$page])) {
                    return $draftAll[$page];
                }
                if ($page === 'home' && isset($draftAll[0])) {
                    return $draftAll;
                }
            }
        }

        $all = $this->active_sections;
        if ($all === null) {
            return self::defaultSectionsForPage($page);
        }

        // Si active_sections es asociativo con claves de página
        if (is_array($all) && array_key_exists($page, $all) && is_array($all[$page])) {
            return $all[$page];
        }

        // Si es el formato legado de array plano para home
        if ($page === 'home' && is_array($all) && isset($all[0])) {
            return $all;
        }

        return self::defaultSectionsForPage($page);
    }

    public function getCustomPages(): array
    {
        if (self::isDraftContext($this->agency_id)) {
            $agencyId = $this->agency_id ?? (app()->has('currentAgency') ? app('currentAgency')->id : 1);
            $draft = cache()->get("customizer_draft_{$agencyId}");
            if ($draft && isset($draft['active_sections']['_custom_pages_meta']) && is_array($draft['active_sections']['_custom_pages_meta'])) {
                return $draft['active_sections']['_custom_pages_meta'];
            }
        }

        $all = $this->active_sections;
        if (is_array($all) && isset($all['_custom_pages_meta']) && is_array($all['_custom_pages_meta'])) {
            return $all['_custom_pages_meta'];
        }

        return [];
    }

    public static function defaultMenuItems(): array
    {
        return [
            [
                'id' => 'nav_home',
                'label' => 'Inicio',
                'enabled' => true,
                'badge' => '',
                'type' => 'page',
                'page' => 'home',
                'custom_page_slug' => '',
                'filter_operation' => '',
                'filter_type' => '',
                'filter_location' => '',
                'anchor' => '',
                'url' => '',
                'target_blank' => false,
                'children' => [],
            ],
            [
                'id' => 'nav_catalog',
                'label' => 'Cartera de Inmuebles',
                'enabled' => true,
                'badge' => '',
                'type' => 'page', // page, filter, custom_page, anchor, url
                'page' => 'catalog',
                'custom_page_slug' => '',
                'filter_operation' => '',
                'filter_type' => '',
                'filter_location' => '',
                'anchor' => '',
                'url' => '',
                'target_blank' => false,
                'children' => [
                    [
                        'id' => 'sub_venta_pisos',
                        'label' => 'Pisos Señoriales en Venta',
                        'enabled' => true,
                        'badge' => '',
                        'type' => 'filter',
                        'page' => 'catalog',
                        'custom_page_slug' => '',
                        'filter_operation' => 'venta',
                        'filter_type' => 'piso',
                        'filter_location' => '',
                        'anchor' => '',
                        'url' => '',
                        'target_blank' => false,
                    ],
                    [
                        'id' => 'sub_venta_aticos',
                        'label' => 'Áticos con Terraza',
                        'enabled' => true,
                        'badge' => 'TOP',
                        'type' => 'filter',
                        'page' => 'catalog',
                        'custom_page_slug' => '',
                        'filter_operation' => 'venta',
                        'filter_type' => 'atico',
                        'filter_location' => '',
                        'anchor' => '',
                        'url' => '',
                        'target_blank' => false,
                    ],
                    [
                        'id' => 'sub_villas',
                        'label' => 'Villas & Chalets Independientes',
                        'enabled' => true,
                        'badge' => '',
                        'type' => 'filter',
                        'page' => 'catalog',
                        'custom_page_slug' => '',
                        'filter_operation' => 'venta',
                        'filter_type' => 'chalet',
                        'filter_location' => '',
                        'anchor' => '',
                        'url' => '',
                        'target_blank' => false,
                    ],
                    [
                        'id' => 'sub_alquiler',
                        'label' => 'Alquiler Residencial Prime',
                        'enabled' => true,
                        'badge' => '',
                        'type' => 'filter',
                        'page' => 'catalog',
                        'custom_page_slug' => '',
                        'filter_operation' => 'alquiler',
                        'filter_type' => '',
                        'filter_location' => '',
                        'anchor' => '',
                        'url' => '',
                        'target_blank' => false,
                    ],
                ],
            ],
            [
                'id' => 'nav_valuation',
                'label' => 'Valoración IA',
                'enabled' => true,
                'badge' => 'IA',
                'type' => 'page',
                'page' => 'valuation',
                'custom_page_slug' => '',
                'filter_operation' => '',
                'filter_type' => '',
                'filter_location' => '',
                'anchor' => '',
                'url' => '',
                'target_blank' => false,
                'children' => [],
            ],
            [
                'id' => 'nav_neighborhoods',
                'label' => 'Zonas Prime',
                'enabled' => true,
                'badge' => '',
                'type' => 'page',
                'page' => 'neighborhoods',
                'custom_page_slug' => '',
                'filter_operation' => '',
                'filter_type' => '',
                'filter_location' => '',
                'anchor' => '',
                'url' => '',
                'target_blank' => false,
                'children' => [],
            ],
            [
                'id' => 'nav_services',
                'label' => 'Servicios',
                'enabled' => true,
                'badge' => '',
                'type' => 'page',
                'page' => 'services',
                'custom_page_slug' => '',
                'filter_operation' => '',
                'filter_type' => '',
                'filter_location' => '',
                'anchor' => '',
                'url' => '',
                'target_blank' => false,
                'children' => [],
            ],
            [
                'id' => 'nav_agency',
                'label' => 'La Agencia',
                'enabled' => true,
                'badge' => '',
                'type' => 'page',
                'page' => 'agency',
                'custom_page_slug' => '',
                'filter_operation' => '',
                'filter_type' => '',
                'filter_location' => '',
                'anchor' => '',
                'url' => '',
                'target_blank' => false,
                'children' => [],
            ],
            [
                'id' => 'nav_contact',
                'label' => 'Contacto',
                'enabled' => true,
                'badge' => '',
                'type' => 'page',
                'page' => 'contact',
                'custom_page_slug' => '',
                'filter_operation' => '',
                'filter_type' => '',
                'filter_location' => '',
                'anchor' => '',
                'url' => '',
                'target_blank' => false,
                'children' => [],
            ],
        ];
    }

    public static function normalizeMenuItems(mixed $rawNavLinks): array
    {
        if ($rawNavLinks === null) {
            return self::defaultMenuItems();
        }

        if (!is_array($rawNavLinks)) {
            return self::defaultMenuItems();
        }

        if (empty($rawNavLinks)) {
            return [];
        }

        // Si ya es una lista indexada de objetos/arrays con 'label' y 'type'
        if (isset($rawNavLinks[0]) && is_array($rawNavLinks[0]) && isset($rawNavLinks[0]['label'])) {
            return array_values(array_map(function ($item) {
                $item['id'] = $item['id'] ?? ('nav_' . uniqid());
                $item['label'] = $item['label'] ?? 'Enlace';
                $item['enabled'] = filter_var($item['enabled'] ?? true, FILTER_VALIDATE_BOOLEAN);
                $item['badge'] = $item['badge'] ?? '';
                $item['type'] = $item['type'] ?? 'page';
                $item['page'] = $item['page'] ?? 'home';
                $item['custom_page_slug'] = ($item['custom_page_slug'] ?? '') !== ''
                    ? $item['custom_page_slug']
                    : ($item['custom_page'] ?? '');
                $item['filter_operation'] = $item['filter_operation'] ?? '';
                $item['filter_type'] = $item['filter_type'] ?? '';
                $item['filter_location'] = $item['filter_location'] ?? '';
                $item['anchor'] = $item['anchor'] ?? '';
                $item['url'] = $item['url'] ?? '';
                $item['target_blank'] = filter_var($item['target_blank'] ?? false, FILTER_VALIDATE_BOOLEAN);
                $children = is_array($item['children'] ?? null) ? array_values($item['children']) : [];
                $item['children'] = array_map(function ($child) {
                    $child['id'] = $child['id'] ?? ('sub_' . uniqid());
                    $child['label'] = $child['label'] ?? 'Sub-enlace';
                    $child['enabled'] = filter_var($child['enabled'] ?? true, FILTER_VALIDATE_BOOLEAN);
                    $child['badge'] = $child['badge'] ?? '';
                    $child['type'] = $child['type'] ?? 'page';
                    $child['page'] = $child['page'] ?? 'catalog';
                    $child['custom_page_slug'] = ($child['custom_page_slug'] ?? '') !== ''
                        ? $child['custom_page_slug']
                        : ($child['custom_page'] ?? '');
                    $child['filter_operation'] = $child['filter_operation'] ?? '';
                    $child['filter_type'] = $child['filter_type'] ?? '';
                    $child['filter_location'] = $child['filter_location'] ?? '';
                    $child['anchor'] = $child['anchor'] ?? '';
                    $child['url'] = $child['url'] ?? '';
                    $child['target_blank'] = filter_var($child['target_blank'] ?? false, FILTER_VALIDATE_BOOLEAN);
                    return $child;
                }, $children);
                return $item;
            }, $rawNavLinks));
        }

        // Formato legado asociativo ['catalog' => true, 'valuation' => false, ...]
        $defaults = self::defaultMenuItems();
        $mapKeyToPage = [
            'home' => 0,
            'catalog' => 1,
            'valuation' => 2,
            'neighborhoods' => 3,
            'services' => 4,
            'agency' => 5,
            'contact' => 6,
        ];
        foreach ($mapKeyToPage as $legacyKey => $idx) {
            if (array_key_exists($legacyKey, $rawNavLinks)) {
                $defaults[$idx]['enabled'] = filter_var($rawNavLinks[$legacyKey], FILTER_VALIDATE_BOOLEAN);
            }
        }

        return $defaults;
    }

    public function getMenuItems(): array
    {
        if (self::isDraftContext($this->agency_id)) {
            $agencyId = $this->agency_id ?? (app()->has('currentAgency') ? app('currentAgency')->id : 1);
            $draft = cache()->get("customizer_draft_{$agencyId}");
            if ($draft && isset($draft['header_nav_links']) && is_array($draft['header_nav_links'])) {
                return self::normalizeMenuItems($draft['header_nav_links']);
            }
        }

        return self::normalizeMenuItems($this->header_nav_links);
    }

    public static function resolveMenuItemUrl(array $item): string
    {
        $type = $item['type'] ?? 'page';
        $isCustomizer = self::isDraftContext();

        if ($type === 'url') {
            $url = trim($item['url'] ?? '');
            return $url !== '' ? $url : '#';
        }

        if ($type === 'anchor') {
            $anchor = trim($item['anchor'] ?? '');
            if ($anchor !== '' && !str_starts_with($anchor, '#')) {
                $anchor = '#' . $anchor;
            }
            $base = $isCustomizer ? (route('portal.home', ['customizer' => 1])) : route('portal.home');
            return $anchor !== '' ? ($base . $anchor) : $base;
        }

        if ($type === 'filter') {
            $query = array_filter([
                'operation' => $item['filter_operation'] ?? '',
                'type' => $item['filter_type'] ?? '',
                'location' => $item['filter_location'] ?? '',
            ], fn($v) => $v !== null && $v !== '');

            if ($isCustomizer) {
                $query['customizer'] = 1;
            }

            return route('portal.catalog', $query);
        }

        if ($type === 'custom_page') {
            $slug = trim(($item['custom_page_slug'] ?? '') ?: ($item['custom_page'] ?? ''));
            if ($slug !== '') {
                $params = ['slug' => $slug];
                if ($isCustomizer) $params['customizer'] = 1;
                return route('portal.custom_page', $params);
            }
            return $isCustomizer ? route('portal.home', ['customizer' => 1]) : route('portal.home');
        }

        // Default: 'page'
        $page = $item['page'] ?? 'home';
        if (str_starts_with($page, 'custom:')) {
            $slug = substr($page, 7);
            if ($slug !== '') {
                $params = ['slug' => $slug];
                if ($isCustomizer) $params['customizer'] = 1;
                return route('portal.custom_page', $params);
            }
            return $isCustomizer ? route('portal.home', ['customizer' => 1]) : route('portal.home');
        }

        $params = $isCustomizer ? ['customizer' => 1] : [];

        return match ($page) {
            'home' => route('portal.home', $params),
            'catalog' => route('portal.catalog', $params),
            'valuation' => route('portal.valuation', $params),
            'neighborhoods' => route('portal.neighborhoods', $params),
            'services' => route('portal.services', $params),
            'agency' => route('portal.agency', $params),
            'contact' => route('portal.contact', $params),
            default => route('portal.home', $params),
        };
    }

    public static function resolveCtaUrl(?string $ctaAction, ?string $whatsapp = null, ?string $phone = null): string
    {
        $action = $ctaAction ?? 'valuation';

        if (str_starts_with($action, 'custom:')) {
            $slug = substr($action, 7);
            return $slug !== '' ? route('portal.custom_page', ['slug' => $slug]) : route('portal.valuation');
        }

        if (str_starts_with($action, 'url:')) {
            $u = trim(substr($action, 4));
            return $u !== '' ? $u : route('portal.valuation');
        }

        if ($action === 'whatsapp') {
            $cleanWa = preg_replace('/[^0-9]/', '', $whatsapp ?: '34600112233');
            return "https://wa.me/{$cleanWa}?text=" . urlencode('Hola, deseo recibir información sobre sus servicios inmobiliarios.');
        }

        if ($action === 'phone') {
            $cleanPhone = preg_replace('/[^0-9+]/', '', $phone ?: '+34915780120');
            return "tel:{$cleanPhone}";
        }

        return match ($action) {
            'home' => route('portal.home'),
            'contact' => route('portal.contact'),
            'catalog' => route('portal.catalog'),
            'services' => route('portal.services'),
            'agency' => route('portal.agency'),
            'neighborhoods' => route('portal.neighborhoods'),
            default => route('portal.valuation'),
        };
    }

    public static function defaultSectionsForPage(string $page = 'home'): array
    {
        return match ($page) {
            'catalog' => [
                [
                    'id' => 'catalog_header',
                    'name' => 'Cabecera de Catálogo & Ordenación',
                    'category' => 'Cabecera',
                    'icon' => 'title',
                    'enabled' => true,
                    'order' => 1,
                    'settings' => [
                        'title' => 'Cartera Residencial & Inversión',
                        'subtitle' => 'Selección de inmuebles verificados con expediente y auditoría técnica.',
                    ],
                ],
                [
                    'id' => 'catalog_filters',
                    'name' => 'Barra de Filtros Rápidos',
                    'category' => 'Búsqueda',
                    'icon' => 'filter_alt',
                    'enabled' => true,
                    'order' => 2,
                    'settings' => [],
                ],
                [
                    'id' => 'catalog_grid',
                    'name' => 'Parrilla de Inmuebles & Mapa',
                    'category' => 'Listado',
                    'icon' => 'grid_view',
                    'enabled' => true,
                    'order' => 3,
                    'settings' => [],
                ],
                [
                    'id' => 'off_market_banner',
                    'name' => 'Banner de Captación Off-Market',
                    'category' => 'Captación',
                    'icon' => 'visibility_off',
                    'enabled' => true,
                    'order' => 4,
                    'settings' => [
                        'badge' => 'Comercialización Privada',
                        'show_badge' => true,
                        'title' => '¿Desea Vender con Máxima Confidencialidad?',
                        'subtitle' => 'Gestionamos su patrimonio a través de nuestra red privada de inversores internacionales sin publicación en portales masivos.',
                        'button_text' => 'Solicitar Propuesta Confidencial',
                        'bg_image' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=80',
                        'overlay_opacity' => 65,
                        'height' => 'standard',
                    ],
                ],
            ],
            'property' => [
                [
                    'id' => 'property_header',
                    'name' => 'Cabecera, Referencia & Precio',
                    'category' => 'Ficha',
                    'icon' => 'badge',
                    'enabled' => true,
                    'order' => 1,
                    'settings' => [],
                ],
                [
                    'id' => 'property_gallery',
                    'name' => 'Galería Fotográfica Milla de Oro',
                    'category' => 'Multimedia',
                    'icon' => 'photo_library',
                    'enabled' => true,
                    'order' => 2,
                    'settings' => [],
                ],
                [
                    'id' => 'property_specs',
                    'name' => 'Ficha Técnica & Memoria de Calidades',
                    'category' => 'Detalles',
                    'icon' => 'fact_check',
                    'enabled' => true,
                    'order' => 3,
                    'settings' => [],
                ],
                [
                    'id' => 'property_agent',
                    'name' => 'Tarjeta de Agente VIP & Solicitud de Cita',
                    'category' => 'Contacto',
                    'icon' => 'support_agent',
                    'enabled' => true,
                    'order' => 4,
                    'settings' => [],
                ],
            ],
            'valuation' => [
                [
                    'id' => 'valuation_hero',
                    'name' => 'Cabecera de Tasación con IA',
                    'category' => 'Captación',
                    'icon' => 'psychology',
                    'enabled' => true,
                    'order' => 1,
                    'settings' => [],
                ],
                [
                    'id' => 'valuation_form',
                    'name' => 'Formulario de Valoración Inmediata',
                    'category' => 'Herramientas',
                    'icon' => 'analytics',
                    'enabled' => true,
                    'order' => 2,
                    'settings' => [],
                ],
                [
                    'id' => 'valuation_guarantees',
                    'name' => 'Garantías Notariales y Confidencialidad',
                    'category' => 'Autoridad',
                    'icon' => 'verified',
                    'enabled' => true,
                    'order' => 3,
                    'settings' => [
                        'guar_1_title' => 'Cruce Notarial Oficial',
                        'guar_1_desc' => 'Algoritmo auditado contra precios reales de escrituración.',
                        'guar_2_title' => '100% Confidencial',
                        'guar_2_desc' => 'Sin llamadas comerciales intrusivas ni publicación de datos.',
                        'guar_3_title' => 'Asesor Colegiado COAPI',
                        'guar_3_desc' => 'Revisión presencial opcional por perito judicial inmobiliario.',
                    ],
                ],
                [
                    'id' => 'agency_team',
                    'name' => 'La Agencia y Garantías Colegiadas',
                    'category' => 'Autoridad',
                    'icon' => 'verified',
                    'enabled' => true,
                    'order' => 4,
                    'settings' => [
                        'badge' => 'Autoridad Inmobiliaria Colegiada',
                        'title' => 'Líderes en Asesoramiento Patrimonial',
                        'subtitle' => 'Más de dos décadas conectando a propietarios exigentes con inversores privados e institucionales.',
                        'years_exp' => '25+',
                        'show_badge' => true,
                        'team_image' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=800&q=80',
                        'volume_managed' => '450M€+',
                        'layout_direction' => 'normal',
                        'satisfied_clients' => '1.200+',
                    ],
                ],
            ],
            'neighborhoods' => [
                [
                    'id' => 'neighborhoods_hero',
                    'name' => 'Cabecera de Zonas Prime',
                    'category' => 'Ubicación',
                    'icon' => 'map',
                    'enabled' => true,
                    'order' => 1,
                    'settings' => [],
                ],
                [
                    'id' => 'neighborhoods_grid',
                    'name' => 'Directorio de Distritos Exclusivos',
                    'category' => 'Zonas',
                    'icon' => 'location_city',
                    'enabled' => true,
                    'order' => 2,
                    'settings' => [],
                ],
                [
                    'id' => 'off_market_banner',
                    'name' => 'Banner de Captación Off-Market',
                    'category' => 'Captación',
                    'icon' => 'visibility_off',
                    'enabled' => true,
                    'order' => 3,
                    'settings' => [
                        'badge' => 'Comercialización Privada',
                        'show_badge' => true,
                        'title' => '¿Desea Vender con Máxima Confidencialidad?',
                        'subtitle' => 'Gestionamos su patrimonio a través de nuestra red privada de inversores internacionales sin publicación en portales masivos.',
                        'button_text' => 'Solicitar Propuesta Confidencial',
                        'bg_image' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=80',
                        'overlay_opacity' => 65,
                        'height' => 'standard',
                    ],
                ],
            ],
            'contact' => [
                [
                    'id' => 'contact_hero',
                    'name' => 'Cabecera y Canales de Atención',
                    'category' => 'Contacto',
                    'icon' => 'contact_support',
                    'enabled' => true,
                    'order' => 1,
                    'settings' => [],
                ],
                [
                    'id' => 'contact_form',
                    'name' => 'Formulario de Cita VIP',
                    'category' => 'Formularios',
                    'icon' => 'mail',
                    'enabled' => true,
                    'order' => 2,
                    'settings' => [],
                ],
                [
                    'id' => 'contact_location',
                    'name' => 'Sede y Datos Colegiales',
                    'category' => 'Institucional',
                    'icon' => 'domain',
                    'enabled' => true,
                    'order' => 3,
                    'settings' => [],
                ],
            ],
            'services' => [
                [
                    'id' => 'added_value_services',
                    'name' => 'Servicios de Valor Añadido',
                    'category' => 'Autoridad',
                    'icon' => 'verified',
                    'enabled' => true,
                    'order' => 1,
                    'settings' => [
                        'badge' => 'Cartera de Servicios Premium',
                        'show_badge' => true,
                        'title' => 'Servicios & Seguridad Jurídica',
                        'subtitle' => 'Acompañamiento 360° en cada fase de la compraventa: auditoría legal, protocolo notarial y optimización fiscal.',
                    ],
                ],
                [
                    'id' => 'off_market_banner',
                    'name' => 'Banner de Captación Off-Market',
                    'category' => 'Captación',
                    'icon' => 'visibility_off',
                    'enabled' => true,
                    'order' => 2,
                    'settings' => [],
                ],
            ],
            'agency' => [
                [
                    'id' => 'agency_team',
                    'name' => 'La Agencia y Equipo',
                    'category' => 'Autoridad',
                    'icon' => 'groups',
                    'enabled' => true,
                    'order' => 1,
                    'settings' => [
                        'badge' => 'Trayectoria & Confidencialidad',
                        'show_badge' => true,
                        'title' => 'Compromiso con la Excelencia Inmobiliaria',
                        'subtitle' => 'Más de dos décadas intermediando las propiedades más singulares de España con el máximo rigor jurídico.',
                    ],
                ],
                [
                    'id' => 'testimonials_reviews',
                    'name' => 'Testimonios y Reseñas de Clientes',
                    'category' => 'Confianza',
                    'icon' => 'reviews',
                    'enabled' => true,
                    'order' => 2,
                    'settings' => [],
                ],
            ],
            default => str_starts_with($page, 'custom_') ? [
                [
                    'id' => 'added_value_services_' . uniqid(),
                    'name' => 'Servicios de Valor Añadido',
                    'category' => 'Autoridad',
                    'icon' => 'verified',
                    'enabled' => true,
                    'order' => 1,
                    'settings' => [
                        'badge' => 'Sección Exclusiva',
                        'show_badge' => true,
                        'title' => 'Propuesta de Valor Patrimonial',
                        'subtitle' => 'Personaliza este bloque desde el panel lateral o añade nuevos módulos desde el catálogo.',
                        'bg_style' => 'soft_surface',
                        'card_style' => 'clean_white',
                    ],
                ],
                [
                    'id' => 'off_market_banner_' . uniqid(),
                    'name' => 'Banner de Captación Off-Market',
                    'category' => 'Captación',
                    'icon' => 'visibility_off',
                    'enabled' => true,
                    'order' => 2,
                    'settings' => [],
                ],
            ] : self::defaultSections(),
        };
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function getCssVariablesAttribute(): string
    {
        $btnRadius = match ($this->button_radius ?? 'rounded') {
            'none' => '0px',
            'subtle' => '4px',
            'pill' => '9999px',
            default => '8px',
        };

        return "
            --color-primary: {$this->color_primary};
            --color-secondary: {$this->color_secondary};
            --color-accent: {$this->color_accent};
            --color-surface: {$this->color_surface};
            --color-surface-soft: {$this->color_surface_soft};
            --font-heading: '{$this->font_heading}', Georgia, serif;
            --font-body: '{$this->font_body}', ui-sans-serif, system-ui, sans-serif;
            --btn-radius: {$btnRadius};
        ";
    }

    public static function defaultSections(): array
    {
        return [
            [
                'id' => 'hero_search',
                'name' => 'Buscador Hero Principal',
                'enabled' => true,
                'order' => 1,
                'settings' => [
                    // Contenido
                    'badge' => 'Colección Residencial Exclusiva • Milla de Oro',
                    'show_badge' => true,
                    'title' => 'El Arte de Vivir en las Direcciones Más Codiciadas',
                    'subtitle' => 'Selección curada de áticos con terraza, fincas señoriales y residencias singulares en los barrios más emblemáticos de España.',
                    'button_text' => 'Explorar Cartera',
                    'bg_image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=2000&q=85',

                    // Estilo
                    'height' => 'monumental', // fullscreen, monumental, standard, compact
                    'box_style' => 'classic_white', // classic_white, glassmorphism, minimal_dark
                    'border_radius' => 'rounded', // none, subtle, rounded, pill
                    'box_shadow' => 'deep', // none, subtle, deep
                    'overlay_opacity' => 60,
                    'overlay_tint' => 'slate', // slate, navy, sepia, emerald
                    'title_size' => 'monumental', // monumental, large, standard

                    // Disposición
                    'alignment' => 'center', // center, left
                    'container_width' => 'boxed', // boxed, wide
                ],
            ],
            [
                'id' => 'featured_properties',
                'name' => 'Vitrina de Inmuebles Destacados',
                'enabled' => true,
                'order' => 2,
                'settings' => [
                    'badge' => 'Catálogo Seleccionado',
                    'show_badge' => true,
                    'title' => 'Inmuebles Destacados',
                    'subtitle' => 'Propiedades verificadas con expediente jurídico y referencia catastral auditada.',
                    'button_text' => 'Ver catálogo completo',
                    'count' => 6,
                    'columns' => '3', // 3, 4
                    'card_style' => 'shadow', // shadow, bordered, minimal
                    'bg_surface' => 'white', // white, soft, subtle
                ],
            ],
            [
                'id' => 'ai_valuation',
                'name' => 'Módulo de Valoración con IA',
                'enabled' => true,
                'order' => 3,
                'settings' => [
                    'badge' => 'Algoritmo Hipotecario & Catastral',
                    'show_badge' => true,
                    'title' => 'Valoración Inmediata con Inteligencia Artificial',
                    'subtitle' => 'Tasación instantánea cruzando datos de la Dirección General del Catastro y transacciones notariales reales.',
                    'button_text' => 'Calcular Valor de Mercado',
                    'bg_image' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1200&q=80',
                    'box_theme' => 'dark', // dark, light, glass
                    'accent_glow' => 'gold', // gold, emerald, blue
                    'overlay_opacity' => 50,
                ],
            ],
            [
                'id' => 'neighborhood_guide',
                'name' => 'Guía de Zonas Prime y Barrios',
                'enabled' => true,
                'order' => 4,
                'settings' => [
                    'badge' => 'Ubicaciones Estratégicas',
                    'show_badge' => true,
                    'title' => 'Guía de Zonas Prime y Distritos Exclusivos',
                    'subtitle' => 'Descubra los enclaves de mayor rentabilidad y prestigio arquitectónico.',
                    'card_aspect' => 'portrait',
                    'zone_1_name' => 'Barrio de Salamanca',
                    'zone_1_badge' => 'Distrito Exclusivo',
                    'zone_1_desc' => 'Milla de Oro, Ortega y Gasset, Serrano. 9.800 €/m²',
                    'zone_1_image' => 'https://images.unsplash.com/photo-1539037116277-4db20889f2d4?auto=format&fit=crop&w=800&q=80',
                    'zone_2_name' => 'Chamberí · Almagro',
                    'zone_2_badge' => 'Palacetes & Fincas Regias',
                    'zone_2_desc' => 'Arquitectura clásica señorial, embajadas y galerías. 8.400 €/m²',
                    'zone_2_image' => 'https://images.unsplash.com/photo-1543783207-ec64e4d95325?auto=format&fit=crop&w=800&q=80',
                    'zone_3_name' => 'El Viso & La Moraleja',
                    'zone_3_badge' => 'Villas Privadas',
                    'zone_3_desc' => 'Privacidad absoluta, jardines y seguridad perimetral. 10.500 €/m²',
                    'zone_3_image' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'id' => 'agency_team',
                'name' => 'La Agencia y Equipo',
                'enabled' => true,
                'order' => 5,
                'settings' => [
                    'badge' => 'Autoridad Inmobiliaria Colegiada',
                    'show_badge' => true,
                    'title' => 'Líderes en Asesoramiento Patrimonial',
                    'subtitle' => 'Más de dos décadas conectando a propietarios exigentes con inversores privados e institucionales.',
                    'years_exp' => '25+',
                    'years_label' => 'Años de Trayectoria',
                    'volume_managed' => '450M€+',
                    'volume_label' => 'Volumen Gestionado',
                    'satisfied_clients' => '1.200+',
                    'clients_label' => 'Clientes Satisfechos',
                    'team_image' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=800&q=80',
                    'layout_direction' => 'normal', // normal, reverse
                ],
            ],
            [
                'id' => 'added_value_services',
                'name' => 'Servicios de Valor Añadido',
                'enabled' => true,
                'order' => 6,
                'settings' => [
                    'badge' => 'Servicios Exclusivos',
                    'show_badge' => true,
                    'title' => 'Servicios de Asesoría Integral',
                    'subtitle' => 'Garantizamos una transacción impecable con acompañamiento legal, fiscal y notarial.',
                    'card_bg' => 'dark_surface',
                    'srv_1_title' => 'Expediente Notarial & CEE',
                    'srv_1_desc' => 'Auditoría completa de títulos, nota simple actualizada, verificación de cargas, certificado energético CEE y preparación de minuta para firma notarial.',
                    'srv_2_title' => 'Asesoría Fiscal & Golden Visa',
                    'srv_2_desc' => 'Optimización fiscal del ITP / IVA, tributación de no residentes (IRNR) y gestión legal de permisos de residencia por inversión en España.',
                    'srv_3_title' => 'Gestión Patrimonial Off-Market',
                    'srv_3_desc' => 'Comercialización estrictamente confidencial de activos singulares, edificios residenciales y locales comerciales para Family Offices.',
                ],
            ],
            [
                'id' => 'testimonials_reviews',
                'name' => 'Testimonios y Reseñas de Clientes',
                'enabled' => true,
                'order' => 7,
                'settings' => [
                    'badge' => 'Testimonios Auditados',
                    'show_badge' => true,
                    'title' => 'La Confianza de Nuestros Clientes',
                    'subtitle' => 'Opiniones y experiencias reales de compradores y vendedores en operaciones prime.',
                    'card_style' => 'card',
                    'testi_1_quote' => 'Vendieron nuestro ático en Recoletos en menos de 45 días sin publicar fotos comprometedoras en portales. Máxima discreción.',
                    'testi_1_author' => 'Familia Ruiz-Mateos',
                    'testi_1_role' => 'Vendedores en Barrio Salamanca',
                    'testi_2_quote' => 'Su asesoría jurídica nos ahorró semanas de trámites con la Golden Visa y el registro. El equipo es de un nivel excelente.',
                    'testi_2_author' => 'Dr. Alejandro Lozano',
                    'testi_2_role' => 'Comprador Internacional en El Viso',
                    'testi_3_quote' => 'La valoración IA fue sorprendentemente precisa comparada con la tasación de la entidad bancaria. Muy recomendables.',
                    'testi_3_author' => 'Carmen Gómez de la Serna',
                    'testi_3_role' => 'Propietaria en Chamberí',
                ],
            ],
            [
                'id' => 'off_market_banner',
                'name' => 'Banner de Captación Off-Market',
                'enabled' => true,
                'order' => 8,
                'settings' => [
                    'badge' => 'Comercialización Privada',
                    'show_badge' => true,
                    'title' => '¿Desea Vender con Máxima Confidencialidad?',
                    'subtitle' => 'Gestionamos su patrimonio a través de nuestra red privada de inversores internacionales sin publicación en portales masivos.',
                    'button_text' => 'Solicitar Propuesta Confidencial',
                    'bg_image' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=80',
                    'overlay_opacity' => 65,
                    'height' => 'standard', // standard, compact, tall
                ],
            ],
        ];
    }

    /**
     * Genera el contenido oficial portable para cada documento legal usando los datos vivos de la agencia.
     */
    public static function defaultLegalPageContent(string $type, ?Agency $agency = null, ?self $theme = null, ?string $host = null): array
    {
        $brandName = trim((string) ($agency?->commercial_name ?? $agency?->name ?? 'Inmobiliaria Prime'));
        $legalName = trim((string) ($agency?->name ?? $brandName));
        $cif = trim((string) ($agency?->cif_nif ?? 'B-00000000'));
        $address = trim((string) ($agency?->address ?? 'Domicilio Social de la Agencia'));
        $postal = trim((string) ($agency?->postal_code ?? ''));
        $city = trim((string) ($agency?->city ?? 'Madrid'));
        $province = trim((string) ($agency?->province ?? $city));
        $fullAddress = trim("{$address}, {$postal} {$city}" . ($province && $province !== $city ? " ({$province})" : ''), ', ');
        $email = trim((string) ($agency?->email ?? 'info@inmobiliaria.es'));
        $phone = trim((string) ($agency?->phone ?? $theme?->header_phone ?? ''));
        $coapi = trim((string) ($theme?->coapi_number ?? ''));
        $rain = trim((string) ($theme?->rain_number ?? ''));
        $domain = $host ?: (request()?->getHost() ?: 'portal-inmobiliario.es');

        $registryLine = collect([
            $coapi !== '' ? "Colegiación Profesional: {$coapi}" : null,
            $rain !== '' ? "Registro Oficial de Agentes Inmobiliarios: {$rain}" : null,
        ])->filter()->implode(' · ');

        return match ($type) {
            'legal' => [
                'badge' => 'LSSI-CE · Ley 34/2002',
                'title' => 'Aviso Legal e Información Corporativa',
                'subtitle' => "Información general y condiciones de uso del portal inmobiliario {$domain}.",
                'body' => <<<TEXT
1. Datos Identificativos del Titular
En cumplimiento del deber de información recogido en el artículo 10 de la Ley 34/2002, de 11 de julio, de Servicios de la Sociedad de la Información y del Comercio Electrónico (LSSI-CE), se ponen a disposición los datos identificativos de la entidad titular de este sitio web ({$domain}):

- Denominación / Razón Social: {$legalName} (Nombre comercial: {$brandName})
- CIF / NIF: {$cif}
- Domicilio Social: {$fullAddress}
- Correo electrónico de contacto: {$email}
- Teléfono de atención: {$phone}
TEXT
                    . ($registryLine !== '' ? "\n- Acreditaciones Oficiales: {$registryLine}\n" : "\n")
                    . <<<TEXT

2. Objeto y Condiciones de Acceso
El presente portal tiene por objeto facilitar al público el conocimiento de los activos inmobiliarios, servicios de intermediación patrimonial, tasación y asesoría ofrecidos por {$brandName}. El acceso y navegación atribuyen la condición de usuario e implican la aceptación plena de estas condiciones.

3. Información sobre Inmuebles y Precios
Las descripciones, superficies, planos, fotografías y precios publicados en el portal tienen carácter meramente informativo y orientativo, pudiendo estar sujetos a variaciones, disponibilidad o actualización sin previo aviso. No constituyen oferta contractual vinculante ni incluyen impuestos (ITP, IVA, AJD) ni gastos notariales y registrales, salvo indicación expresa.

4. Propiedad Intelectual e Industrial
Todos los contenidos del sitio web (textos, fotografías, logotipos, diseño gráfico y código fuente) son titularidad de {$brandName} o cuentan con licencia legítima, quedando prohibida su reproducción o distribución sin autorización expresa.

5. Legislación Aplicable y Jurisdicción
Las presentes condiciones se rigen por la legislación española vigente. Para cualquier controversia derivada del uso del portal, las partes se someten a los Juzgados y Tribunales competentes conforme a derecho en {$city}.
TEXT,
            ],
            'privacy' => [
                'badge' => 'RGPD · UE 2016/679 & LOPDGDD',
                'title' => 'Política de Privacidad y Protección de Datos',
                'subtitle' => "Compromiso de confidencialidad y tratamiento de datos personales por {$brandName}.",
                'body' => <<<TEXT
1. Responsable del Tratamiento
- Identidad: {$legalName} ({$brandName})
- CIF / NIF: {$cif}
- Dirección postal: {$fullAddress}
- Correo electrónico de privacidad: {$email}

2. Finalidad del Tratamiento de los Datos
Tratamos la información que nos facilitan los interesados a través de nuestros formularios de contacto, solicitud de visitas privadas, valoración de inmuebles o suscripción informativa con el fin de:
- Gestionar solicitudes de información, dosieres y visitas presenciales o virtuales.
- Elaborar estimaciones de valoración inmobiliaria y estudios comparativos de mercado.
- Cumplir con las obligaciones legales aplicables a la intermediación inmobiliaria y prevención del blanqueo de capitales.

3. Legitimación y Conservación
La base legal es el consentimiento expreso del interesado al enviar el formulario, la aplicación de medidas precontractuales o el cumplimiento de obligaciones legales. Los datos se conservarán durante el tiempo necesario para atender su solicitud y cumplir con los plazos legales de prescripción.

4. Destinatarios y Cesiones
No se cederán datos a terceros salvo obligación legal o cuando sea estrictamente necesario para formalizar una operación inmobiliaria (notarías, registros públicos o entidades financieras designadas por el cliente).

5. Derechos del Usuario
Puede ejercer sus derechos de acceso, rectificación, supresión, oposición, limitación del tratamiento y portabilidad enviando una solicitud por escrito a {$email}, adjuntando documento acreditativo de identidad. También tiene derecho a presentar una reclamación ante la Agencia Española de Protección de Datos (www.aepd.es).
TEXT,
            ],
            'cookies' => [
                'badge' => 'Transparencia Digital',
                'title' => 'Política de Cookies',
                'subtitle' => "Información sobre el uso de cookies y tecnologías de almacenamiento en {$domain}.",
                'body' => <<<TEXT
1. ¿Qué son las cookies?
Una cookie es un pequeño archivo de texto que se almacena en su navegador cuando visita una página web. Permiten garantizar la seguridad de la navegación, recordar sus preferencias y ofrecer una experiencia fluida.

2. Tipos de Cookies Utilizadas en este Portal
- Cookies técnicas y estrictamente necesarias: Imprescindibles para el funcionamiento del sitio web, la gestión de sesiones, la protección frente a envíos automatizados (CSRF) y el correcto renderizado de los filtros de búsqueda de inmuebles. No requieren consentimiento previo al ser necesarias para el servicio solicitado.
- Cookies de preferencias o personalización: Permiten recordar parámetros seleccionados durante su visita (como ordenación del catálogo o vista de mapa).

3. Gestión y Desactivación desde el Navegador
El usuario puede restringir, bloquear o eliminar las cookies instaladas en su equipo en cualquier momento mediante la configuración de su navegador (Google Chrome, Mozilla Firefox, Apple Safari o Microsoft Edge). Tenga en cuenta que bloquear las cookies técnicas esenciales puede afectar al envío de formularios del portal.

4. Contacto y Actualizaciones
{$brandName} ({$cif}) puede modificar esta Política de Cookies en función de exigencias legislativas o técnicas. Para cualquier duda puede escribir a {$email}.
TEXT,
            ],
            'pbc' => [
                'badge' => 'Ley 10/2010 · SEPBLAC',
                'title' => 'Protocolo Notarial de Prevención de Blanqueo (PBC)',
                'subtitle' => "Política de diligencia debida y transparencia financiera aplicada por {$brandName}.",
                'body' => <<<TEXT
1. Sujeto Obligado y Marco Normativo
En cumplimiento de la Ley 10/2010, de 28 de abril, de prevención del blanqueo de capitales y de la financiación del terrorismo, y de su Reglamento aprobado por el Real Decreto 304/2014, {$legalName} ({$brandName}, CIF {$cif}) aplica protocolos estrictos de control y diligencia debida en todas las operaciones de intermediación inmobiliaria.

2. Medidas de Diligencia Debida (KYC)
Con carácter previo a la formalización de reservas, contratos de arras o escrituras públicas ante Notario, se requerirá a compradores, vendedores y titulares reales:
- Identificación formal mediante documento oficial vigente (DNI, NIE o Pasaporte) y, en el caso de personas jurídicas, escritura de constitución, poderes vigentes y acta de titularidad real.
- Declaración e información acreditativa sobre el origen lícito de los fondos y la actividad profesional o empresarial.

3. Trazabilidad de Medios de Pago y Mesa Notarial
Todas las entregas a cuenta, señales, arras y pagos del precio de compraventa se realizan exclusivamente mediante instrumentos bancarios nominativos y trazables, cumpliendo con los límites legales de pago en efectivo y facilitando su verificación íntegra en la escritura notarial.

4. Confidencialidad y Protección de la Documentación
La documentación recopilada en el marco del cumplimiento PBC/FT se custodia bajo estrictas medidas de seguridad y reserva profesional, utilizándose únicamente para fines de cumplimiento normativo y colaboración legal ante el Servicio Ejecutivo de la Comisión de Prevención del Blanqueo de Capitales e Infracciones Monetarias (SEPBLAC) cuando proceda.
TEXT,
            ],
            default => [
                'badge' => 'Información Legal',
                'title' => 'Documento Legal',
                'subtitle' => $brandName,
                'body' => '',
            ],
        };
    }

    /**
     * Devuelve el documento legal resuelto: personalizado si existe, o el oficial autogenerado por defecto.
     */
    public function getResolvedLegalPage(string $type, ?Agency $agency = null, ?string $host = null): array
    {
        $defaults = self::defaultLegalPageContent($type, $agency, $this, $host);
        $custom = is_array($this->legal_pages_content) ? ($this->legal_pages_content[$type] ?? null) : null;

        if (!is_array($custom)) {
            return array_merge($defaults, ['is_custom' => false]);
        }

        $title = trim((string) ($custom['title'] ?? ''));
        $subtitle = trim((string) ($custom['subtitle'] ?? ''));
        $body = trim((string) ($custom['body'] ?? ''));

        return [
            'badge' => $defaults['badge'],
            'title' => $title !== '' ? $title : $defaults['title'],
            'subtitle' => $subtitle !== '' ? $subtitle : $defaults['subtitle'],
            'body' => $body !== '' ? $body : $defaults['body'],
            'is_custom' => ($title !== '' || $subtitle !== '' || $body !== ''),
        ];
    }
}

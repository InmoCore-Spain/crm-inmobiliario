<?php

namespace App\Livewire\Backoffice;

use App\Models\ThemeSetting;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;

class LiveCustomizer extends Component
{
    use WithFileUploads;

    // Navegación del Panel Lateral (layers, header_footer, design, brand, inspector)
    #[Url(as: 'tab')]
    public string $active_tab = 'header_footer';
    public string $viewport = 'desktop'; // desktop, tablet, mobile
    public string $preview_page = 'home'; // home, catalog, property, valuation, neighborhoods, contact
    public ?string $selected_section_id = null;
    public string $inspector_tab = 'content'; // content, style, layout

    // Historial para Undo / Redo
    public array $history = [];
    public int $historyIndex = -1;

    // Tokens de Diseño Visual
    public string $theme_preset = 'heritage';
    public string $color_primary = '#0F172A';
    public string $color_secondary = '#334155';
    public string $color_accent = '#C5A059';
    public string $color_surface = '#FFFFFF';
    public string $color_surface_soft = '#FBFBFA';
    public string $font_heading = 'Playfair Display';
    public string $font_body = 'Plus Jakarta Sans';
    public string $button_radius = 'rounded'; // none, subtle, rounded, pill
    public string $card_style = 'shadow'; // shadow, bordered, minimal

    // Logotipos y Marca Extendida
    public string $logo_mode = 'typography'; // typography, image
    public ?string $logo_light = null;
    public ?string $logo_dark = null;
    public ?string $logo_icon = null;
    public ?string $favicon = null;
    public string $commercial_name = 'Salamanca Luxury Real Estate';
    public string $brand_tagline = 'Madrid • Luxury Real Estate';
    public int $logo_height = 40;
    public ?string $coapi_number = 'COAPI #2841';
    public ?string $rain_number = 'RAIN-0492/2023';
    public ?string $cif_nif = 'B-87654321';
    public ?string $whatsapp_number = null;
    public ?string $instagram_url = null;
    public ?string $linkedin_url = null;
    public ?string $youtube_url = null;
    public bool $show_coapi_badge = true;
    public bool $show_pbc_badge = true;

    // Modo Presentación Zen
    public bool $zen_mode = false;

    // Cabecera & Pie de Página (Header & Footer)
    public bool $header_sticky = true;
    public bool $header_show_phone = true;
    public string $header_phone = '+34 915 780 120';
    public array $header_nav_links = [];
    public ?int $openMenuIndex = null;
    public int $menuRenderKey = 0;
    public string $header_cta_text = 'Vender Inmueble';
    public string $header_cta_action = 'valuation'; // valuation, contact, catalog, services, agency, neighborhoods, whatsapp, phone, custom:slug, url:...
    public string $header_cta_custom_url = '';
    public array $footer_legal_links = [];
    public array $legal_pages_content = [];
    public ?string $footer_custom_copyright = null;
    public string $footer_layout_preset = 'grid_divided'; // monumental, grid_divided, minimal_centered, asymmetric_split
    public string $footer_bg_style = 'obsidian_dark'; // obsidian_dark, navy_corporate, soft_white, brand_primary
    public array $footer_blocks = [];
    public bool $footer_prefooter_enabled = false;
    public string $footer_prefooter_type = 'cta_banner'; // cta_banner, zones_pills
    public string $footer_prefooter_badge = 'Comercialización Exclusiva';
    public string $footer_prefooter_title = '¿Desea Vender o Valorar su Inmueble con Máxima Confidencialidad?';
    public string $footer_prefooter_subtitle = 'Acceda a nuestra red privada de inversores patrimoniales sin publicación masiva.';
    public string $footer_prefooter_btn_text = 'Solicitar Valoración VIP';
    public string $footer_prefooter_btn_link = '/vender-valoracion-ia';
    public bool $footer_show_watermark = true;
    public string $footer_watermark_text = 'Plataforma CRM Inmobiliario SaaS España.';
    public bool $footer_divider_enabled = false;
    public string $footer_divider_color = '#334155';
    public string $footer_editorial_text = 'El arte de vivir en las direcciones más codiciadas de España.';
    public string $footer_editorial_badge = 'Firma Inmobiliaria Prime';

    // Gestor de Páginas Personalizadas (CMS Custom Pages)
    public array $customPagesMeta = [];
    public bool $showCreatePageModal = false;
    public bool $showDeletePageModal = false;
    public ?string $pageToDeleteSlug = null;
    public string $new_page_title = '';
    public string $new_page_slug = '';
    public string $new_page_subtitle = 'Información exclusiva y servicios inmobiliarios de alto standing.';
    public string $new_page_badge = 'Exclusivo';
    public string $new_page_template = 'landing'; // landing, services, blank
    public bool $new_page_add_to_menu = true;

    // Ajustes SEO & Redes Sociales (Open Graph)
    public ?string $seo_title = null;
    public ?string $seo_description = null;
    public ?string $og_image = null;

    // Editor de CSS Personalizado (Custom CSS)
    public ?string $custom_css = '';

    // Inspector Adaptativo Multi-Página
    public int $catalog_per_page = 12;
    public string $catalog_default_sort = 'latest'; // latest, price_asc, price_desc
    public bool $property_show_calculator = true;
    public bool $property_show_pdf_dossier = true;
    public bool $property_show_agent = true;

    // Subidas Directas de Archivos (Drag & Drop)
    public $uploaded_logo_dark = null;
    public $uploaded_logo_light = null;
    public $uploaded_favicon = null;
    public $uploaded_og_image = null;

    // Secciones / Capas Activas
    public array $sections = [];
    public array $allPagesSections = [];

    // Modales
    public bool $showPublishModal = false;
    public bool $showResetModal = false;
    public bool $showAddSectionModal = false;
    public bool $is_published = true;
    public ?string $published_at = null;

    // Plantillas Arquitectónicas Preconfiguradas
    public array $presets = [
        'heritage' => [
            'name' => 'Heritage & Luxury',
            'desc' => 'Clásica y señorial para fincas históricas en Salamanca y Chamberí.',
            'primary' => '#0F172A',
            'secondary' => '#334155',
            'accent' => '#C5A059',
            'surface' => '#FFFFFF',
            'surface_soft' => '#FBFBFA',
            'font_heading' => 'Playfair Display',
            'font_body' => 'Plus Jakarta Sans',
        ],
        'modern' => [
            'name' => 'Modern Minimalist',
            'desc' => 'Obra nueva, áticos de diseño y arquitectura contemporánea.',
            'primary' => '#111827',
            'secondary' => '#4B5563',
            'accent' => '#3B82F6',
            'surface' => '#FFFFFF',
            'surface_soft' => '#F3F4F6',
            'font_heading' => 'Plus Jakarta Sans',
            'font_body' => 'Inter',
        ],
        'mediterranean' => [
            'name' => 'Mediterranean Resort',
            'desc' => 'Villas exclusivas y fincas en Costa del Sol, Baleares y Costa Blanca.',
            'primary' => '#0F4C5C',
            'secondary' => '#2D6A4F',
            'accent' => '#E07A5F',
            'surface' => '#FFFCF7',
            'surface_soft' => '#F4EAD4',
            'font_heading' => 'Outfit',
            'font_body' => 'Outfit',
        ],
        'corporate' => [
            'name' => 'Corporate Capital',
            'desc' => 'Inversión patrimonial, Family Offices y edificios en rentabilidad.',
            'primary' => '#0B2545',
            'secondary' => '#134074',
            'accent' => '#007EA7',
            'surface' => '#FFFFFF',
            'surface_soft' => '#EEF4F8',
            'font_heading' => 'Space Grotesk',
            'font_body' => 'Inter',
        ],
        'urban' => [
            'name' => 'Urban Family & Residential',
            'desc' => 'Inmobiliaria de proximidad, residencial familiar y barrios dinámicos.',
            'primary' => '#1E293B',
            'secondary' => '#475569',
            'accent' => '#2563EB',
            'surface' => '#FFFFFF',
            'surface_soft' => '#F8FAFC',
            'font_heading' => 'Plus Jakarta Sans',
            'font_body' => 'Inter',
        ],
        'rustic' => [
            'name' => 'Rustic Estates & Fincas',
            'desc' => 'Casas de campo, masías catalanas, pazos y cortijos singulares.',
            'primary' => '#3D2B1F',
            'secondary' => '#5C4033',
            'accent' => '#936639',
            'surface' => '#FAF6EE',
            'surface_soft' => '#F0EAD6',
            'font_heading' => 'Cormorant Garamond',
            'font_body' => 'Lora',
        ],
    ];

    // Paletas Armónicas Inteligentes (Smart 1-Click Harmonies)
    public array $smartPalettes = [
        'golden_luxury' => [
            'name' => 'Golden Luxury',
            'desc' => 'Pizarra oscura y acento oro satinado de alta joyería.',
            'primary' => '#0F172A',
            'secondary' => '#334155',
            'accent' => '#C5A059',
            'surface' => '#FFFFFF',
            'surface_soft' => '#FBFBFA',
        ],
        'mediterranean_terracotta' => [
            'name' => 'Costa & Terracota',
            'desc' => 'Azul índigo marino, verde bosque y terracota cálida.',
            'primary' => '#0F4C5C',
            'secondary' => '#2D6A4F',
            'accent' => '#E07A5F',
            'surface' => '#FFFCF7',
            'surface_soft' => '#F4EAD4',
        ],
        'modern_sapphire' => [
            'name' => 'Zafiro Contemporáneo',
            'desc' => 'Gris grafito profundo con acento zafiro eléctrico.',
            'primary' => '#111827',
            'secondary' => '#4B5563',
            'accent' => '#3B82F6',
            'surface' => '#FFFFFF',
            'surface_soft' => '#F3F4F6',
        ],
        'emerald_estate' => [
            'name' => 'Residencial Esmeralda',
            'desc' => 'Verde inglés señorial y esmeralda de prestigio.',
            'primary' => '#062C24',
            'secondary' => '#0E473B',
            'accent' => '#10B981',
            'surface' => '#F7FAF8',
            'surface_soft' => '#EDF4F0',
        ],
        'classic_burgundy' => [
            'name' => 'Burdeos & Marfil',
            'desc' => 'Burdeos noble, marfil cálido y oro antiguo.',
            'primary' => '#2B1117',
            'secondary' => '#4A1E27',
            'accent' => '#D4AF37',
            'surface' => '#FFFDF9',
            'surface_soft' => '#F7EFE4',
        ],
        'rustic_wood' => [
            'name' => 'Maderas Nobles',
            'desc' => 'Castaño oscuro, nogal y cuero envejecido.',
            'primary' => '#3D2B1F',
            'secondary' => '#5C4033',
            'accent' => '#936639',
            'surface' => '#FAF6EE',
            'surface_soft' => '#F0EAD6',
        ],
    ];

    // Catálogo Maestro de Secciones Disponibles
    public array $pageBlockDefinitions = [
        'catalog' => [
            [
                'id' => 'catalog_header',
                'name' => 'Cabecera de Catálogo & Ordenación',
                'category' => 'Cabecera',
                'icon' => 'title',
                'enabled' => true,
                'desc' => 'Título de cartera, migas de pan y selector de ordenación por precio y metros.',
                'settings' => [
                    'title' => 'Cartera Residencial & Inversión',
                    'subtitle' => 'Inmuebles verificados con expediente y auditoría técnica.',
                ],
            ],
            [
                'id' => 'catalog_filters',
                'name' => 'Barra de Filtros Rápidos',
                'category' => 'Búsqueda',
                'icon' => 'filter_alt',
                'enabled' => true,
                'desc' => 'Filtros rápidos por operación, tipología, dormitorios y rango de precio.',
                'settings' => [],
            ],
            [
                'id' => 'catalog_grid',
                'name' => 'Parrilla de Inmuebles & Mapa',
                'category' => 'Listado',
                'icon' => 'grid_view',
                'enabled' => true,
                'desc' => 'Tarjetas de propiedades con datos catastrales, CEE y botón de ficha.',
                'settings' => [],
            ],
        ],
        'property' => [
            [
                'id' => 'property_header',
                'name' => 'Cabecera, Referencia & Precio',
                'category' => 'Ficha',
                'icon' => 'badge',
                'enabled' => true,
                'desc' => 'Referencia única, distrito, precio de venta y estado de exclusividad.',
                'settings' => [],
            ],
            [
                'id' => 'property_gallery',
                'name' => 'Galería Fotográfica Milla de Oro',
                'category' => 'Multimedia',
                'icon' => 'photo_library',
                'enabled' => true,
                'desc' => 'Mosaico en alta resolución con miniaturas y visualizador interactivo.',
                'settings' => [],
            ],
            [
                'id' => 'property_specs',
                'name' => 'Ficha Técnica & Memoria de Calidades',
                'category' => 'Detalles',
                'icon' => 'fact_check',
                'enabled' => true,
                'desc' => 'Superficie, habitaciones, baños, equipamiento y certificado energético.',
                'settings' => [],
            ],
            [
                'id' => 'property_agent',
                'name' => 'Tarjeta de Agente VIP & Solicitud de Cita',
                'category' => 'Contacto',
                'icon' => 'support_agent',
                'enabled' => true,
                'desc' => 'Formulario de contacto, teléfono directo y WhatsApp del asesor colegiado.',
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
                'desc' => 'Presentación del algoritmo de tasación catastral en tiempo real.',
                'settings' => [],
            ],
            [
                'id' => 'valuation_form',
                'name' => 'Formulario de Valoración Inmediata',
                'category' => 'Herramientas',
                'icon' => 'analytics',
                'enabled' => true,
                'desc' => 'Selector de ubicación, metros cuadrados y estado de conservación.',
                'settings' => [],
            ],
            [
                'id' => 'valuation_guarantees',
                'name' => 'Garantías Notariales y Confidencialidad',
                'category' => 'Autoridad',
                'icon' => 'verified',
                'enabled' => true,
                'desc' => 'Cruces con registros notariales y confidencialidad de datos.',
                'settings' => [],
            ],
        ],
        'neighborhoods' => [
            [
                'id' => 'neighborhoods_hero',
                'name' => 'Cabecera de Zonas Prime',
                'category' => 'Ubicación',
                'icon' => 'map',
                'enabled' => true,
                'desc' => 'Introducción a los barrios residenciales más cotizados.',
                'settings' => [],
            ],
            [
                'id' => 'neighborhoods_grid',
                'name' => 'Directorio de Distritos Exclusivos',
                'category' => 'Zonas',
                'icon' => 'location_city',
                'enabled' => true,
                'desc' => 'Tarjetas descriptivas de Salamanca, Chamberí, El Viso y La Moraleja.',
                'settings' => [],
            ],
        ],
        'contact' => [
            [
                'id' => 'contact_hero',
                'name' => 'Cabecera y Canales de Atención',
                'category' => 'Contacto',
                'icon' => 'contact_support',
                'enabled' => true,
                'desc' => 'Horarios, teléfono central y correo para clientes VIP.',
                'settings' => [],
            ],
            [
                'id' => 'contact_form',
                'name' => 'Formulario de Cita VIP',
                'category' => 'Formularios',
                'icon' => 'mail',
                'enabled' => true,
                'desc' => 'Recepción de consultas y solicitudes de valoración presencial.',
                'settings' => [],
            ],
            [
                'id' => 'contact_location',
                'name' => 'Sede y Datos Colegiales',
                'category' => 'Institucional',
                'icon' => 'domain',
                'enabled' => true,
                'desc' => 'Dirección de la oficina, número de colegiado y registro oficial.',
                'settings' => [],
            ],
        ],
    ];

    public array $availableBlockLibrary = [
        'hero_search' => [
            'id' => 'hero_search',
            'name' => 'Buscador Hero Principal',
            'category' => 'Cabecera',
            'icon' => 'search',
            'desc' => 'Portada monumental con buscador por operación, tipología y barrio en Madrid.',
            'settings' => [
                'badge' => 'Colección Residencial Exclusiva • Milla de Oro',
                'show_badge' => true,
                'title' => 'El Arte de Vivir en las Direcciones Más Codiciadas',
                'subtitle' => 'Selección curada de áticos con terraza, fincas señoriales y residencias singulares en los barrios más emblemáticos de España.',
                'button_text' => 'Explorar Cartera',
                'bg_image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=2000&q=85',
                'overlay_opacity' => 60,
                'overlay_tint' => 'slate',
                'height' => 'monumental',
                'padding' => 'standard',
                'max_width' => 'standard',
                'alignment' => 'center',
                'box_style' => 'classic_white',
                'border_radius' => 'rounded',
                'box_shadow' => 'deep',
            ],
        ],
        'featured_properties' => [
            'id' => 'featured_properties',
            'name' => 'Vitrina de Inmuebles Destacados',
            'category' => 'Cartera',
            'icon' => 'villa',
            'desc' => 'Parrilla de activos prime con etiquetas de exclusividad y certificación CEE.',
            'settings' => [
                'badge' => 'Catálogo Seleccionado',
                'show_badge' => true,
                'title' => 'Inmuebles Destacados',
                'subtitle' => 'Propiedades verificadas con expediente jurídico y referencia catastral auditada.',
                'button_text' => 'Ver catálogo completo',
                'count' => 6,
                'columns' => '3',
                'card_style' => 'white_clean',
                'padding' => 'standard',
                'max_width' => 'standard',
                'alignment' => 'left',
            ],
        ],
        'ai_valuation' => [
            'id' => 'ai_valuation',
            'name' => 'Módulo de Valoración con IA',
            'category' => 'Captación',
            'icon' => 'psychology',
            'desc' => 'Herramienta interactiva para que propietarios tasen su inmueble al instante.',
            'settings' => [
                'badge' => 'Algoritmo Hipotecario & Catastral',
                'show_badge' => true,
                'title' => 'Valoración Inmediata con Inteligencia Artificial',
                'subtitle' => 'Tasación instantánea cruzando datos de la Dirección General del Catastro y transacciones notariales reales.',
                'button_text' => 'Calcular Valor de Mercado',
                'bg_image' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1200&q=80',
                'field_1_label' => 'Dirección o Referencia Catastral',
                'field_1_placeholder' => 'Ej. Calle Velázquez 45 o 9872023VH5797S...',
                'field_2_label' => 'Nombre Completo',
                'field_2_placeholder' => 'Su nombre',
                'field_3_label' => 'Teléfono Móvil',
                'field_3_placeholder' => '+34 600...',
                'field_4_label' => 'Correo Electrónico',
                'field_4_placeholder' => 'para recibir el informe PDF...',
                'guarantees' => [
                    '100% Gratuito y Confidencial',
                    'Basado en Testigos Registrales'
                ],
                'bg_style' => 'soft_surface',
                'card_style' => 'card_dark',
                'show_glow' => true,
                'border_radius' => 'rounded',
                'padding' => 'standard',
                'max_width' => 'standard',
                'layout_order' => 'direct',
            ],
        ],
        'neighborhood_guide' => [
            'id' => 'neighborhood_guide',
            'name' => 'Guía de Zonas Prime y Barrios',
            'category' => 'Ubicación',
            'icon' => 'map',
            'desc' => 'Directorio visual de Salamanca, Chamberí, La Moraleja y El Viso.',
        ],
        'agency_team' => [
            'id' => 'agency_team',
            'name' => 'La Agencia y Equipo Colegiado',
            'category' => 'Autoridad',
            'icon' => 'badge',
            'desc' => 'Presentación institucional de agentes colegiados COAPI y garantías jurídicas.',
        ],
        'added_value_services' => [
            'id' => 'added_value_services',
            'name' => 'Servicios de Valor Añadido',
            'category' => 'Servicios',
            'icon' => 'gavel',
            'desc' => 'Mesa notarial, Golden Visa, tributación inmobiliaria y gestión off-market.',
        ],
        'testimonials_reviews' => [
            'id' => 'testimonials_reviews',
            'name' => 'Testimonios y Reseñas de Clientes',
            'category' => 'Confianza',
            'icon' => 'reviews',
            'desc' => 'Prueba social y opiniones reales de compradores y vendedores patrimoniales.',
        ],
        'catalog_header' => [
            'id' => 'catalog_header',
            'name' => 'Cabecera de Catálogo & Ordenación',
            'category' => 'Catálogo',
            'icon' => 'title',
            'desc' => 'Título de cartera, migas de pan y selector de ordenación por precio y metros.',
        ],
        'catalog_filters' => [
            'id' => 'catalog_filters',
            'name' => 'Barra de Filtros Rápidos',
            'category' => 'Búsqueda',
            'icon' => 'filter_alt',
            'desc' => 'Filtros rápidos por operación, tipología, dormitorios y rango de precio.',
            'settings' => [
                'badge' => 'Búsqueda Rápida',
                'show_badge' => true,
                'title' => 'Encuentre su Residencia Ideal',
                'subtitle' => 'Filtre nuestra cartera exclusiva por tipología, operación y presupuesto.',
                'button_text' => 'Buscar Inmuebles',
                'padding' => 'standard',
                'max_width' => 'standard',
                'alignment' => 'center',
                'card_style' => 'card_white',
            ],
        ],
        'catalog_grid' => [
            'id' => 'catalog_grid',
            'name' => 'Parrilla de Inmuebles & Mapa',
            'category' => 'Catálogo',
            'icon' => 'grid_view',
            'desc' => 'Tarjetas de propiedades con datos catastrales, CEE y botón de ficha.',
        ],
        'property_header' => [
            'id' => 'property_header',
            'name' => 'Cabecera, Referencia & Precio',
            'category' => 'Ficha',
            'icon' => 'badge',
            'desc' => 'Referencia única, distrito, precio de venta y estado de exclusividad.',
        ],
        'property_gallery' => [
            'id' => 'property_gallery',
            'name' => 'Galería Fotográfica Milla de Oro',
            'category' => 'Ficha',
            'icon' => 'photo_library',
            'desc' => 'Mosaico en alta resolución con miniaturas y visualizador interactivo.',
        ],
        'property_specs' => [
            'id' => 'property_specs',
            'name' => 'Ficha Técnica & Memoria de Calidades',
            'category' => 'Ficha',
            'icon' => 'fact_check',
            'desc' => 'Superficie, habitaciones, baños, equipamiento y certificado energético.',
        ],
        'property_agent' => [
            'id' => 'property_agent',
            'name' => 'Tarjeta de Agente VIP & Solicitud de Cita',
            'category' => 'Ficha',
            'icon' => 'support_agent',
            'desc' => 'Formulario de contacto, teléfono directo y WhatsApp del asesor colegiado.',
            'settings' => [
                'badge' => 'Atención Privada',
                'show_badge' => true,
                'title' => 'Solicitar Visita & Cuaderno',
                'subtitle' => 'Un asesor patrimonial le facilitará el cuaderno de venta completo.',
                'button_text' => 'Concertar Visita Privada',
            ],
        ],
        'valuation_hero' => [
            'id' => 'valuation_hero',
            'name' => 'Cabecera de Tasación con IA',
            'category' => 'Valoración',
            'icon' => 'psychology',
            'desc' => 'Presentación del algoritmo de tasación catastral en tiempo real.',
        ],
        'valuation_form' => [
            'id' => 'valuation_form',
            'name' => 'Formulario de Valoración Inmediata',
            'category' => 'Valoración',
            'icon' => 'analytics',
            'desc' => 'Selector de ubicación, metros cuadrados y estado de conservación.',
            'settings' => [
                'badge' => 'Tasación Oficial',
                'show_badge' => false,
                'title' => 'Solicite su Valoración Gratuita',
                'subtitle' => 'Complete las características del inmueble para recibir su informe ACM.',
                'button_text' => 'Calcular Valoración Inmobiliaria Gratuita',
                'card_style' => 'white_clean',
                'alignment' => 'left',
                'padding' => 'standard',
            ],
        ],
        'neighborhoods_hero' => [
            'id' => 'neighborhoods_hero',
            'name' => 'Cabecera de Zonas Prime',
            'category' => 'Zonas',
            'icon' => 'map',
            'desc' => 'Introducción a los barrios residenciales más cotizados.',
        ],
        'neighborhoods_grid' => [
            'id' => 'neighborhoods_grid',
            'name' => 'Directorio de Distritos Exclusivos',
            'category' => 'Zonas',
            'icon' => 'location_city',
            'desc' => 'Tarjetas descriptivas de Salamanca, Chamberí, El Viso y La Moraleja.',
        ],
        'contact_hero' => [
            'id' => 'contact_hero',
            'name' => 'Cabecera y Canales de Atención',
            'category' => 'Contacto',
            'icon' => 'contact_support',
            'desc' => 'Horarios, teléfono central y correo para clientes VIP.',
        ],
        'contact_form' => [
            'id' => 'contact_form',
            'name' => 'Formulario de Cita VIP',
            'category' => 'Contacto',
            'icon' => 'mail',
            'desc' => 'Recepción de consultas y solicitudes de valoración presencial.',
            'settings' => [
                'badge' => 'Atención Privada',
                'show_badge' => false,
                'title' => 'Envíenos su Consulta',
                'subtitle' => 'Le responderemos en menos de 2 horas hábiles.',
                'button_text' => 'Solicitar Cita Confidencial',
                'card_style' => 'white_clean',
                'alignment' => 'left',
                'padding' => 'standard',
            ],
        ],
        'contact_location' => [
            'id' => 'contact_location',
            'name' => 'Sede y Datos Colegiales',
            'category' => 'Institucional',
            'icon' => 'domain',
            'desc' => 'Dirección de la oficina, número de colegiado y registro oficial.',
        ],
        'valuation_guarantees' => [
            'id' => 'valuation_guarantees',
            'name' => 'Garantías Notariales y Confidencialidad',
            'category' => 'Autoridad',
            'icon' => 'verified',
            'desc' => 'Cruces con registros notariales y confidencialidad de datos.',
        ],
        'off_market_banner' => [
            'id' => 'off_market_banner',
            'name' => 'Banner de Captación Off-Market',
            'category' => 'Conversión',
            'icon' => 'visibility_off',
            'desc' => 'Llamada a la acción para propietarios que exigen máxima confidencialidad.',
        ],
    ];

    protected function resolveAgency(): ?\App\Models\Agency
    {
        return auth()->user()?->agency
            ?? (app()->has('currentAgency') ? app('currentAgency') : null)
            ?? \App\Models\Agency::first();
    }

    public function mount()
    {
        $agency = $this->resolveAgency();
        $theme = $agency?->themeSetting;

        if ($agency && cache()->has("customizer_draft_{$agency->id}")) {
            $draft = cache()->get("customizer_draft_{$agency->id}");
            if (is_array($draft)) {
                if ($theme) {
                    $theme->forceFill($draft);
                } else {
                    $theme = new ThemeSetting(array_merge(['agency_id' => $agency->id], $draft));
                }
            }
        }

        if ($theme) {
            $this->commercial_name = $agency?->commercial_name ?? 'Salamanca Luxury Real Estate';
            if (isset($draft['commercial_name']) && is_string($draft['commercial_name']) && trim($draft['commercial_name']) !== '') {
                $this->commercial_name = $draft['commercial_name'];
            }
            $this->cif_nif = (string) ($agency?->cif_nif ?? 'B-87654321');
            if (isset($draft['cif_nif']) && is_string($draft['cif_nif']) && trim($draft['cif_nif']) !== '') {
                $this->cif_nif = $draft['cif_nif'];
            }
            $this->theme_preset = $theme->theme_preset;
            $this->color_primary = $theme->color_primary;
            $this->color_secondary = $theme->color_secondary;
            $this->color_accent = $theme->color_accent;
            $this->color_surface = $theme->color_surface;
            $this->color_surface_soft = $theme->color_surface_soft;
            $this->font_heading = $theme->font_heading;
            $this->font_body = $theme->font_body;
            $this->button_radius = $theme->button_radius ?? 'rounded';
            $this->card_style = $theme->card_style ?? 'shadow';
            $this->logo_mode = $theme->logo_mode ?? 'typography';
            $this->logo_light = $theme->logo_light;
            $this->logo_dark = $theme->logo_dark;
            if ($this->logo_mode === 'image' && empty($this->logo_dark) && empty($this->logo_light)) {
                $this->logo_mode = 'typography';
            }
            $this->logo_icon = $theme->logo_icon;
            $this->favicon = $theme->favicon;
            $this->brand_tagline = $theme->brand_tagline ?? 'Madrid • Luxury Real Estate';
            $this->logo_height = $theme->logo_height ?? 40;
            $this->coapi_number = $theme->coapi_number ?? 'COAPI #2841';
            $this->rain_number = $theme->rain_number ?? 'RAIN-0492/2023';
            $this->whatsapp_number = $theme->whatsapp_number;
            $this->instagram_url = $theme->instagram_url;
            $this->linkedin_url = $theme->linkedin_url;
            $this->youtube_url = $theme->youtube_url;
            $this->show_coapi_badge = (bool) ($theme->show_coapi_badge ?? true);
            $this->show_pbc_badge = (bool) ($theme->show_pbc_badge ?? true);
            $this->header_sticky = (bool) ($theme->header_sticky ?? true);
            $this->header_show_phone = (bool) ($theme->header_show_phone ?? true);
            $this->header_phone = (string) ($theme->header_phone ?? $agency?->phone ?? '+34 915 780 120');
            $this->header_nav_links = ThemeSetting::normalizeMenuItems($theme->header_nav_links);
            $this->header_cta_text = $theme->header_cta_text ?? 'Vender Inmueble';
            $this->header_cta_action = $theme->header_cta_action ?? 'valuation';
            if (str_starts_with($this->header_cta_action, 'url:')) {
                $this->header_cta_custom_url = substr($this->header_cta_action, 4);
                $this->header_cta_action = 'custom_url';
            }
            $this->footer_legal_links = ThemeSetting::normalizeLegalLinks($theme->footer_legal_links);
            $savedLegal = is_array($theme->legal_pages_content) ? $theme->legal_pages_content : [];
            foreach (['legal', 'privacy', 'cookies', 'pbc'] as $lKey) {
                $resolved = $theme->getResolvedLegalPage($lKey, $agency);
                $this->legal_pages_content[$lKey] = [
                    'title' => $savedLegal[$lKey]['title'] ?? $resolved['title'],
                    'subtitle' => $savedLegal[$lKey]['subtitle'] ?? $resolved['subtitle'],
                    'body' => $savedLegal[$lKey]['body'] ?? $resolved['body'],
                ];
            }
            $this->footer_custom_copyright = $theme->footer_custom_copyright;
            $this->footer_layout_preset = $theme->footer_layout_preset ?? 'grid_divided';
            $this->footer_bg_style = $theme->footer_bg_style ?? 'obsidian_dark';
            $this->footer_blocks = $theme->getFooterBlocks();
            $this->footer_prefooter_enabled = (bool) ($theme->footer_prefooter_enabled ?? false);
            $this->footer_prefooter_type = $theme->footer_prefooter_type ?? 'cta_banner';
            $this->footer_prefooter_badge = $theme->footer_prefooter_badge ?? 'Comercialización Exclusiva';
            $this->footer_prefooter_title = $theme->footer_prefooter_title ?? '¿Desea Vender o Valorar su Inmueble con Máxima Confidencialidad?';
            $this->footer_prefooter_subtitle = $theme->footer_prefooter_subtitle ?? 'Acceda a nuestra red privada de inversores patrimoniales sin publicación masiva.';
            $this->footer_prefooter_btn_text = $theme->footer_prefooter_btn_text ?? 'Solicitar Valoración VIP';
            $this->footer_prefooter_btn_link = $theme->footer_prefooter_btn_link ?? '/vender-valoracion-ia';
            $this->footer_show_watermark = (bool) ($theme->footer_show_watermark ?? true);
            $this->footer_watermark_text = $theme->footer_watermark_text ?? 'Plataforma CRM Inmobiliario SaaS España.';
            $this->footer_divider_enabled = (bool) ($theme->footer_divider_enabled ?? false);
            $this->footer_divider_color = $theme->footer_divider_color ?? '#334155';
            $this->footer_editorial_text = (string) ($theme->footer_editorial_text ?? 'El arte de vivir en las direcciones más codiciadas de España.');
            $this->footer_editorial_badge = (string) ($theme->footer_editorial_badge ?? 'Firma Inmobiliaria Prime');
            $this->seo_title = $theme->seo_title;
            $this->seo_description = $theme->seo_description;
            $this->og_image = $theme->og_image;
            $this->custom_css = $theme->custom_css ?? '';
            $this->catalog_per_page = (int) ($theme->catalog_per_page ?? 12);
            $this->catalog_default_sort = $theme->catalog_default_sort ?? 'latest';
            $this->property_show_calculator = (bool) ($theme->property_show_calculator ?? true);
            $this->property_show_pdf_dossier = (bool) ($theme->property_show_pdf_dossier ?? true);
            $this->property_show_agent = (bool) ($theme->property_show_agent ?? true);
            $this->is_published = $theme->is_published;
            $this->published_at = $theme->published_at?->format('d/m/Y H:i');
            $this->customPagesMeta = $theme->getCustomPages();
        } else {
            $this->header_nav_links = ThemeSetting::defaultMenuItems();
            $this->header_show_phone = true;
            $this->header_phone = (string) ($agency?->phone ?? '+34 915 780 120');
            $this->footer_blocks = ThemeSetting::defaultFooterBlocks();
            $this->footer_legal_links = ThemeSetting::defaultLegalLinks();
            $this->footer_watermark_text = 'Plataforma CRM Inmobiliario SaaS España.';
            $this->footer_show_watermark = true;
            $this->footer_editorial_text = 'El arte de vivir en las direcciones más codiciadas de España.';
            $this->footer_editorial_badge = 'Firma Inmobiliaria Prime';
            $this->customPagesMeta = [];
        }

        $supportedPages = ['home', 'catalog', 'property', 'valuation', 'neighborhoods', 'services', 'agency', 'contact'];
        foreach ($supportedPages as $p) {
            $this->allPagesSections[$p] = $theme ? $theme->getSectionsForPage($p) : ThemeSetting::defaultSectionsForPage($p);
        }
        foreach ($this->customPagesMeta as $cSlug => $cMeta) {
            $cKey = 'custom_' . $cSlug;
            $this->allPagesSections[$cKey] = $theme ? $theme->getSectionsForPage($cKey) : ThemeSetting::defaultSectionsForPage($cKey);
        }
        $this->allPagesSections['_custom_pages_meta'] = $this->customPagesMeta;
        $this->sections = array_key_exists($this->preview_page, $this->allPagesSections)
            ? $this->allPagesSections[$this->preview_page]
            : ($this->allPagesSections['home'] ?? []);

        // Registrar estado inicial en el historial
        $this->recordHistoryState();
        $this->dispatchThemeUpdate();
    }

    // ==========================================
    // SISTEMA DE HISTORIAL (UNDO / REDO)
    // ==========================================
    public function getResolvedCtaAction(): string
    {
        if ($this->header_cta_action === 'custom_url') {
            return 'url:' . trim($this->header_cta_custom_url);
        }
        return $this->header_cta_action;
    }

    public function syncDraftState(): void
    {
        $agency = $this->resolveAgency();
        $agencyId = $agency?->id;
        if (!$agencyId)
            return;

        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->allPagesSections['_custom_pages_meta'] = $this->customPagesMeta;

        $draft = [
            'active_sections' => $this->allPagesSections,
            'theme_preset' => $this->theme_preset,
            'color_primary' => $this->color_primary,
            'color_secondary' => $this->color_secondary,
            'color_accent' => $this->color_accent,
            'color_surface' => $this->color_surface,
            'color_surface_soft' => $this->color_surface_soft,
            'font_heading' => $this->font_heading,
            'font_body' => $this->font_body,
            'button_radius' => $this->button_radius,
            'card_style' => $this->card_style,
            'header_sticky' => $this->header_sticky,
            'header_show_phone' => $this->header_show_phone,
            'header_phone' => $this->header_phone,
            'header_nav_links' => $this->header_nav_links,
            'header_cta_text' => $this->header_cta_text,
            'header_cta_action' => $this->getResolvedCtaAction(),
            'footer_legal_links' => $this->footer_legal_links,
            'footer_custom_copyright' => $this->footer_custom_copyright,
            'footer_layout_preset' => $this->footer_layout_preset,
            'footer_bg_style' => $this->footer_bg_style,
            'footer_blocks' => $this->footer_blocks,
            'footer_prefooter_enabled' => $this->footer_prefooter_enabled,
            'footer_prefooter_type' => $this->footer_prefooter_type,
            'footer_prefooter_badge' => $this->footer_prefooter_badge,
            'footer_prefooter_title' => $this->footer_prefooter_title,
            'footer_prefooter_subtitle' => $this->footer_prefooter_subtitle,
            'footer_prefooter_btn_text' => $this->footer_prefooter_btn_text,
            'footer_prefooter_btn_link' => $this->footer_prefooter_btn_link,
            'footer_show_watermark' => $this->footer_show_watermark,
            'footer_watermark_text' => $this->footer_watermark_text,
            'footer_divider_enabled' => $this->footer_divider_enabled,
            'footer_divider_color' => $this->footer_divider_color,
            'footer_editorial_text' => $this->footer_editorial_text,
            'footer_editorial_badge' => $this->footer_editorial_badge,
            'legal_pages_content' => $this->legal_pages_content,
            'show_coapi_badge' => $this->show_coapi_badge,
            'show_pbc_badge' => $this->show_pbc_badge,
            'logo_mode' => $this->logo_mode,
            'logo_light' => $this->logo_light,
            'logo_dark' => $this->logo_dark,
            'logo_height' => $this->logo_height,
            'commercial_name' => $this->commercial_name,
            'cif_nif' => $this->cif_nif,
            'brand_tagline' => $this->brand_tagline,
            'custom_css' => $this->custom_css,
            'seo_title' => $this->seo_title,
            'seo_description' => $this->seo_description,
            'og_image' => $this->og_image,
        ];

        cache()->put("customizer_draft_{$agencyId}", $draft, now()->addHours(6));
    }

    protected function recordHistoryState()
    {
        $this->allPagesSections[$this->preview_page] = $this->sections;

        $snapshot = [
            'preview_page' => $this->preview_page,
            'theme_preset' => $this->theme_preset,
            'color_primary' => $this->color_primary,
            'color_secondary' => $this->color_secondary,
            'color_accent' => $this->color_accent,
            'color_surface' => $this->color_surface,
            'color_surface_soft' => $this->color_surface_soft,
            'font_heading' => $this->font_heading,
            'font_body' => $this->font_body,
            'button_radius' => $this->button_radius,
            'card_style' => $this->card_style,
            'allPagesSections' => $this->allPagesSections,
            'sections' => $this->sections,
        ];

        // Truncar historial posterior si estábamos en un punto intermedio
        if ($this->historyIndex < count($this->history) - 1) {
            $this->history = array_slice($this->history, 0, $this->historyIndex + 1);
        }

        $this->history[] = $snapshot;
        if (count($this->history) > 30) {
            array_shift($this->history);
        }

        $this->historyIndex = count($this->history) - 1;
        $this->syncDraftState();
    }

    public function undo()
    {
        if ($this->historyIndex > 0) {
            $this->historyIndex--;
            $this->restoreSnapshot($this->history[$this->historyIndex]);
            $this->is_published = false;
            $this->allPagesSections[$this->preview_page] = $this->sections;
            $this->syncDraftState();
        }
    }

    public function redo()
    {
        if ($this->historyIndex < count($this->history) - 1) {
            $this->historyIndex++;
            $this->restoreSnapshot($this->history[$this->historyIndex]);
            $this->is_published = false;
            $this->allPagesSections[$this->preview_page] = $this->sections;
            $this->syncDraftState();
        }
    }

    protected function restoreSnapshot(array $s)
    {
        $this->theme_preset = $s['theme_preset'];
        $this->color_primary = $s['color_primary'];
        $this->color_secondary = $s['color_secondary'];
        $this->color_accent = $s['color_accent'];
        $this->color_surface = $s['color_surface'];
        $this->color_surface_soft = $s['color_surface_soft'];
        $this->font_heading = $s['font_heading'];
        $this->font_body = $s['font_body'];
        $this->button_radius = $s['button_radius'] ?? 'rounded';
        $this->card_style = $s['card_style'] ?? 'shadow';

        if (isset($s['allPagesSections'])) {
            $this->allPagesSections = $s['allPagesSections'];
            $this->sections = $this->allPagesSections[$this->preview_page] ?? $s['sections'];
        } else {
            $this->sections = $s['sections'];
        }

        $this->dispatchThemeUpdate();
        $this->syncDraftState();
        $this->dispatch('refresh-preview-iframe');
    }

    // ==========================================
    // SELECCIÓN Y EDICIÓN CONTEXTUAL (POINT & CLICK)
    // ==========================================
    public function selectSection(string $sectionId)
    {
        $this->selected_section_id = $sectionId;
        $this->active_tab = 'inspector';

        // Garantizar show_badge inicializado en todas las secciones
        foreach ($this->sections as &$sec) {
            if ($sec['id'] === $sectionId) {
                if (!isset($sec['settings']['show_badge'])) {
                    $sec['settings']['show_badge'] = true;
                }
                break;
            }
        }

        // Inicializar dinámicamente items para secciones tipo repetidor si aún no están creados
        $baseType = preg_replace('/(_copy_\d+|_copy|_copy_[a-zA-Z0-9]+|_[a-zA-Z0-9]{13})$/', '', $sectionId);
        $repeaterTypes = ['added_value_services', 'testimonials_reviews', 'neighborhood_guide', 'neighborhoods_grid', 'valuation_guarantees'];
        if (in_array($baseType, $repeaterTypes)) {
            foreach ($this->sections as &$sec) {
                if ($sec['id'] === $sectionId) {
                    if (!isset($sec['settings']['items']) || !is_array($sec['settings']['items'])) {
                        $sec['settings']['items'] = $this->getDefaultItemsForType($baseType, $sec['settings'] ?? []);
                    }
                    break;
                }
            }
        }

        // Inicializar defaults específicos de ai_valuation si están vacíos
        if ($baseType === 'ai_valuation') {
            foreach ($this->sections as &$sec) {
                if ($sec['id'] === $sectionId) {
                    $sec['settings']['show_badge'] = $sec['settings']['show_badge'] ?? true;
                    $sec['settings']['badge'] = $sec['settings']['badge'] ?? 'Algoritmo Hipotecario & Catastral';
                    $sec['settings']['title'] = $sec['settings']['title'] ?? 'Valoración Inmediata con Inteligencia Artificial';
                    $sec['settings']['subtitle'] = $sec['settings']['subtitle'] ?? 'Tasación instantánea cruzando datos de la Dirección General del Catastro y transacciones notariales reales.';
                    $sec['settings']['button_text'] = $sec['settings']['button_text'] ?? 'Calcular Valor de Mercado';
                    $sec['settings']['bg_image'] = $sec['settings']['bg_image'] ?? 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1200&q=80';
                    $sec['settings']['field_1_label'] = $sec['settings']['field_1_label'] ?? 'Dirección o Referencia Catastral';
                    $sec['settings']['field_1_placeholder'] = $sec['settings']['field_1_placeholder'] ?? 'Ej. Calle Velázquez 45 o 9872023VH5797S...';
                    $sec['settings']['field_2_label'] = $sec['settings']['field_2_label'] ?? 'Nombre Completo';
                    $sec['settings']['field_2_placeholder'] = $sec['settings']['field_2_placeholder'] ?? 'Su nombre';
                    $sec['settings']['field_3_label'] = $sec['settings']['field_3_label'] ?? 'Teléfono Móvil';
                    $sec['settings']['field_3_placeholder'] = $sec['settings']['field_3_placeholder'] ?? '+34 600...';
                    $sec['settings']['field_4_label'] = $sec['settings']['field_4_label'] ?? 'Correo Electrónico';
                    $sec['settings']['field_4_placeholder'] = $sec['settings']['field_4_placeholder'] ?? 'para recibir el informe PDF...';
                    $sec['settings']['guarantees'] = $sec['settings']['guarantees'] ?? ['100% Gratuito y Confidencial', 'Basado en Testigos Registrales'];
                    $sec['settings']['bg_style'] = $sec['settings']['bg_style'] ?? 'soft_surface';
                    $sec['settings']['card_style'] = $sec['settings']['card_style'] ?? 'card_dark';
                    $sec['settings']['show_glow'] = $sec['settings']['show_glow'] ?? true;
                    $sec['settings']['border_radius'] = $sec['settings']['border_radius'] ?? 'rounded';
                    $sec['settings']['padding'] = $sec['settings']['padding'] ?? 'standard';
                    $sec['settings']['max_width'] = $sec['settings']['max_width'] ?? 'standard';
                    $sec['settings']['layout_order'] = $sec['settings']['layout_order'] ?? 'direct';
                    break;
                }
            }
        }

        // Inicializar defaults específicos de agency_team si están vacíos
        if ($baseType === 'agency_team') {
            foreach ($this->sections as &$sec) {
                if ($sec['id'] === $sectionId) {
                    $sec['settings']['show_badge'] = $sec['settings']['show_badge'] ?? true;
                    $sec['settings']['badge'] = $sec['settings']['badge'] ?? 'Autoridad Inmobiliaria Colegiada';
                    $sec['settings']['title'] = $sec['settings']['title'] ?? 'Líderes en Asesoramiento Patrimonial';
                    $sec['settings']['subtitle'] = $sec['settings']['subtitle'] ?? 'Más de dos décadas conectando a propietarios exigentes con inversores privados e institucionales.';
                    $sec['settings']['years_exp'] = $sec['settings']['years_exp'] ?? '25+';
                    $sec['settings']['years_label'] = $sec['settings']['years_label'] ?? 'Años de Trayectoria';
                    $sec['settings']['volume_managed'] = $sec['settings']['volume_managed'] ?? '450M€+';
                    $sec['settings']['volume_label'] = $sec['settings']['volume_label'] ?? 'Volumen Gestionado';
                    $sec['settings']['satisfied_clients'] = $sec['settings']['satisfied_clients'] ?? '1.200+';
                    $sec['settings']['clients_label'] = $sec['settings']['clients_label'] ?? 'Clientes Satisfechos';
                    $sec['settings']['team_image'] = $sec['settings']['team_image'] ?? 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=800&q=80';
                    $sec['settings']['show_floating_card'] = $sec['settings']['show_floating_card'] ?? true;
                    $sec['settings']['floating_card_title'] = $sec['settings']['floating_card_title'] ?? 'Compromiso Notarial';
                    $sec['settings']['floating_card_desc'] = $sec['settings']['floating_card_desc'] ?? 'Todas nuestras operaciones cuentan con garantía de asesoría fiscal colegiada y protocolo contra el blanqueo de capitales.';
                    $sec['settings']['floating_card_style'] = $sec['settings']['floating_card_style'] ?? 'dark_luxury';
                    $sec['settings']['bg_style'] = $sec['settings']['bg_style'] ?? 'soft_surface';
                    $sec['settings']['image_frame'] = $sec['settings']['image_frame'] ?? 'rounded_luxury';
                    $sec['settings']['kpi_style'] = $sec['settings']['kpi_style'] ?? 'standard';
                    $sec['settings']['padding'] = $sec['settings']['padding'] ?? 'standard';
                    $sec['settings']['max_width'] = $sec['settings']['max_width'] ?? 'standard';
                    $sec['settings']['layout_order'] = $sec['settings']['layout_order'] ?? 'direct';
                    $sec['settings']['alignment'] = $sec['settings']['alignment'] ?? 'left';
                    break;
                }
            }
        }

        // Inicializar defaults específicos de hero_search si están vacíos
        if ($baseType === 'hero_search') {
            foreach ($this->sections as &$sec) {
                if ($sec['id'] === $sectionId) {
                    if (!isset($sec['settings']['show_badge'])) {
                        $sec['settings']['show_badge'] = true;
                    }
                    if (!isset($sec['settings']['bg_image'])) {
                        $sec['settings']['bg_image'] = 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=2000&q=85';
                    }
                    if (!isset($sec['settings']['padding'])) {
                        $sec['settings']['padding'] = 'standard';
                    }
                    if (!isset($sec['settings']['max_width'])) {
                        $sec['settings']['max_width'] = 'standard';
                    }
                    break;
                }
            }
        }

        // Disparar evento al navegador para que haga scroll suave en el iframe
        $this->dispatch('scroll-iframe-to-section', sectionId: $sectionId);
    }

    public function setPreviewPage(string $page)
    {
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->preview_page = $page;
        $this->selected_section_id = null;
        if ($this->active_tab !== 'header_footer') {
            $this->active_tab = 'layers';
        }
        $this->sections = array_key_exists($page, $this->allPagesSections)
            ? $this->allPagesSections[$page]
            : ThemeSetting::defaultSectionsForPage($page);
        $this->dispatchThemeUpdate();
        $this->dispatch('navigate-preview-iframe', url: $this->previewUrl);
    }

    public function closeSectionInspector()
    {
        $this->selected_section_id = null;
        $this->active_tab = 'layers';
    }

    public function getCurrentPageSectionsProperty(): array
    {
        return $this->sections;
    }

    public function getAvailableBlocksForCurrentPageProperty(): array
    {
        $universalBlockIds = [
            'catalog_filters',
            'featured_properties',
            'ai_valuation',
            'neighborhood_guide',
            'agency_team',
            'added_value_services',
            'testimonials_reviews',
            'off_market_banner',
        ];

        $pageSpecificBlockIds = match($this->preview_page) {
            'home' => ['hero_search'],
            'catalog' => ['catalog_header', 'catalog_grid'],
            'property' => ['property_header', 'property_gallery', 'property_specs', 'property_agent'],
            'valuation' => ['valuation_hero', 'valuation_form', 'valuation_guarantees'],
            'neighborhoods' => ['neighborhoods_hero', 'neighborhoods_grid'],
            'contact' => ['contact_hero', 'contact_form', 'contact_location'],
            default => [],
        };

        $specific = [];
        foreach ($pageSpecificBlockIds as $id) {
            if (isset($this->availableBlockLibrary[$id])) {
                $specific[$id] = $this->availableBlockLibrary[$id];
            }
        }

        $universal = [];
        foreach ($universalBlockIds as $id) {
            if (isset($this->availableBlockLibrary[$id])) {
                $universal[$id] = $this->availableBlockLibrary[$id];
            }
        }

        return [
            'specific' => $specific,
            'universal' => $universal,
        ];
    }

    public function getSelectedSectionProperty(): ?array
    {
        if (!$this->selected_section_id) {
            return null;
        }

        foreach ($this->currentPageSections as $sec) {
            if ($sec['id'] === $this->selected_section_id) {
                return $sec;
            }
        }

        foreach ($this->sections as $sec) {
            if ($sec['id'] === $this->selected_section_id) {
                return $sec;
            }
        }

        return $this->availableBlockLibrary[$this->selected_section_id] ?? null;
    }

    // ==========================================
    // GESTIÓN DE CAPAS / SECCIONES
    // ==========================================
    public function toggleSection(int $index)
    {
        if (isset($this->sections[$index])) {
            $this->sections[$index]['enabled'] = !$this->sections[$index]['enabled'];
            $this->allPagesSections[$this->preview_page] = $this->sections;
            $this->is_published = false;
            $this->allPagesSections[$this->preview_page] = $this->sections;
            $this->syncDraftState();
            $this->recordHistoryState();
            $this->dispatchThemeUpdate();

            // Disparar orden inmediata a la vista previa del iframe
            $this->dispatch(
                'toggle-section-visibility',
                sectionId: $this->sections[$index]['id'],
                enabled: $this->sections[$index]['enabled']
            );
        }
    }

    public function moveSectionUp(int $index)
    {
        if ($index > 0 && isset($this->sections[$index])) {
            $temp = $this->sections[$index];
            $this->sections[$index] = $this->sections[$index - 1];
            $this->sections[$index - 1] = $temp;
            $this->allPagesSections[$this->preview_page] = $this->sections;
            $this->is_published = false;
            $this->allPagesSections[$this->preview_page] = $this->sections;
            $this->syncDraftState();
            $this->recordHistoryState();
            $this->dispatchThemeUpdate();
            $this->dispatch('reorder-sections', order: array_column($this->sections, 'id'));
        }
    }

    public function moveSectionDown(int $index)
    {
        if ($index < count($this->sections) - 1 && isset($this->sections[$index])) {
            $temp = $this->sections[$index];
            $this->sections[$index] = $this->sections[$index + 1];
            $this->sections[$index + 1] = $temp;
            $this->allPagesSections[$this->preview_page] = $this->sections;
            $this->is_published = false;
            $this->allPagesSections[$this->preview_page] = $this->sections;
            $this->syncDraftState();
            $this->recordHistoryState();
            $this->dispatchThemeUpdate();
            $this->dispatch('reorder-sections', order: array_column($this->sections, 'id'));
        }
    }

    public function removeSection(int $index)
    {
        if (isset($this->sections[$index])) {
            $secId = $this->sections[$index]['id'];
            array_splice($this->sections, $index, 1);
            $this->allPagesSections[$this->preview_page] = $this->sections;
            $this->is_published = false;
            $this->allPagesSections[$this->preview_page] = $this->sections;
            $this->syncDraftState();
            $this->recordHistoryState();
            $this->dispatchThemeUpdate();
            $this->dispatch('toggle-section-visibility', sectionId: $secId, enabled: false);
            $this->dispatch('refresh-preview-iframe');
        }
    }

    public function duplicateSection(int $index)
    {
        if (isset($this->sections[$index])) {
            $copy = $this->sections[$index];
            $copy['name'] = $copy['name'] . ' (Copia)';
            $copy['id'] = $copy['id'] . '_copy_' . time();
            array_splice($this->sections, $index + 1, 0, [$copy]);
            $this->allPagesSections[$this->preview_page] = $this->sections;
            $this->is_published = false;
            $this->allPagesSections[$this->preview_page] = $this->sections;
            $this->syncDraftState();
            $this->recordHistoryState();
            $this->dispatchThemeUpdate();
            $this->dispatch('refresh-preview-iframe');
        }
    }

    public function addSection(string $blockId)
    {
        if (isset($this->availableBlockLibrary[$blockId])) {
            $block = $this->availableBlockLibrary[$blockId];
            $this->sections[] = [
                'id' => $block['id'] . '_' . uniqid(),
                'name' => $block['name'],
                'category' => $block['category'] ?? 'General',
                'icon' => $block['icon'] ?? 'widgets',
                'desc' => $block['desc'] ?? '',
                'enabled' => true,
                'order' => count($this->sections) + 1,
                'settings' => $block['settings'] ?? [],
            ];
            $this->allPagesSections[$this->preview_page] = $this->sections;
            $this->showAddSectionModal = false;
            $this->is_published = false;
            $this->allPagesSections[$this->preview_page] = $this->sections;
            $this->syncDraftState();
            $this->recordHistoryState();
            $this->dispatchThemeUpdate();
            $this->dispatch('refresh-preview-iframe');
        }
    }

    // ==========================================
    // TOKENS, PRESETS Y PALETAS INTELIGENTES
    // ==========================================
    public function updated($propertyName)
    {
        if (in_array($propertyName, ['color_primary', 'color_secondary', 'color_accent', 'color_surface', 'color_surface_soft'])) {
            $this->is_published = false;
            $this->allPagesSections[$this->preview_page] = $this->sections;
            $this->syncDraftState();
            $this->recordHistoryState();
            $this->dispatchThemeUpdate();
        }

        if (str_starts_with((string) $propertyName, 'footer_blocks')) {
            $this->is_published = false;
            $this->syncDraftState();
            $this->recordHistoryState();
            $this->dispatchFooterUpdate();
        }
    }

    public function dispatchThemeUpdate()
    {
        $this->dispatch('update-preview-theme', tokens: [
            'color_primary' => $this->color_primary,
            'color_secondary' => $this->color_secondary,
            'color_accent' => $this->color_accent,
            'color_surface' => $this->color_surface,
            'color_surface_soft' => $this->color_surface_soft,
            'font_heading' => $this->font_heading,
            'font_body' => $this->font_body,
            'button_radius' => $this->button_radius,
            'card_style' => $this->card_style,
            'preset_name' => $this->presets[$this->theme_preset]['name'] ?? $this->theme_preset,
        ]);
    }

    public function applyPreset(string $presetKey)
    {
        if (isset($this->presets[$presetKey])) {
            $p = $this->presets[$presetKey];
            $this->theme_preset = $presetKey;
            $this->color_primary = $p['primary'];
            $this->color_secondary = $p['secondary'];
            $this->color_accent = $p['accent'];
            $this->color_surface = $p['surface'];
            $this->color_surface_soft = $p['surface_soft'];
            $this->font_heading = $p['font_heading'];
            $this->font_body = $p['font_body'];

            $this->is_published = false;
            $this->allPagesSections[$this->preview_page] = $this->sections;
            $this->syncDraftState();
            $this->recordHistoryState();
            $this->dispatchThemeUpdate();
        }
    }

    public function applyPalette(string $paletteKey)
    {
        if (isset($this->smartPalettes[$paletteKey])) {
            $p = $this->smartPalettes[$paletteKey];
            $this->color_primary = $p['primary'];
            $this->color_secondary = $p['secondary'];
            $this->color_accent = $p['accent'];
            $this->color_surface = $p['surface'];
            $this->color_surface_soft = $p['surface_soft'];

            $this->is_published = false;
            $this->allPagesSections[$this->preview_page] = $this->sections;
            $this->syncDraftState();
            $this->recordHistoryState();
            $this->dispatchThemeUpdate();
            $this->dispatchThemeUpdate();
        }
    }



    public function setLogoMode(string $mode)
    {
        $this->logo_mode = $mode;
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchBrandUpdate();
        $this->dispatchFooterUpdate();
    }

    public function setLogoHeight(int $h)
    {
        $this->logo_height = $h;
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->dispatchBrandUpdate();
    }

    public function updatedLogoHeight(): void
    {
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchBrandUpdate();
    }

    public function updatedLogoDark(): void
    {
        if (!empty($this->logo_dark)) {
            $this->logo_mode = 'image';
        } elseif (empty($this->logo_light)) {
            $this->logo_mode = 'typography';
        }
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchBrandUpdate();
        $this->dispatchFooterUpdate();
    }

    public function updatedLogoLight(): void
    {
        if (!empty($this->logo_light)) {
            $this->logo_mode = 'image';
        } elseif (empty($this->logo_dark)) {
            $this->logo_mode = 'typography';
        }
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchBrandUpdate();
        $this->dispatchFooterUpdate();
    }

    public function setLogoPreset(string $dark, string $light)
    {
        $this->logo_mode = 'image';
        $this->logo_dark = $dark;
        $this->logo_light = $light;
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchBrandUpdate();
    }

    public function updatedCommercialName(): void
    {
        $this->is_published = false;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchBrandUpdate();
        $this->dispatchFooterUpdate();
    }

    public function updatedBrandTagline(): void
    {
        $this->is_published = false;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchBrandUpdate();
    }

    public function updatedCifNif(): void
    {
        $this->is_published = false;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchBrandUpdate();
        $this->dispatchFooterUpdate();
    }

    public function updatedCoapiNumber(): void
    {
        $this->is_published = false;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchBrandUpdate();
        $this->dispatchFooterUpdate();
    }

    public function updatedRainNumber(): void
    {
        $this->is_published = false;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchBrandUpdate();
        $this->dispatchFooterUpdate();
    }

    public function updatedShowCoapiBadge(): void
    {
        $this->is_published = false;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchBrandUpdate();
        $this->dispatchFooterUpdate();
    }

    public function updatedShowPbcBadge(): void
    {
        $this->is_published = false;
        if (isset($this->footer_legal_links['pbc'])) {
            $this->footer_legal_links['pbc']['enabled'] = (bool) $this->show_pbc_badge;
        }
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchBrandUpdate();
        $this->dispatchFooterUpdate();
    }

    public function updatedSeoTitle(): void
    {
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchBrandUpdate();
    }

    public function updatedLegalPagesContent(): void
    {
        $this->is_published = false;
        $this->syncDraftState();
    }

    public function resetLegalPageToDefault(string $type): void
    {
        $agency = $this->resolveAgency();
        $theme = $agency?->themeSetting;
        $defaults = ThemeSetting::defaultLegalPageContent($type, $agency, $theme);
        $this->legal_pages_content[$type] = [
            'title' => $defaults['title'],
            'subtitle' => $defaults['subtitle'],
            'body' => $defaults['body'],
        ];
        $this->is_published = false;
        $this->syncDraftState();
        session()->flash('brand_msg', 'Documento legal restaurado al texto oficial automático.');
    }

    public function dispatchBrandUpdate()
    {
        $agency = $this->resolveAgency();
        $this->dispatch('update-preview-brand', [
            'logo_mode' => $this->logo_mode,
            'logo_dark' => $this->logo_dark,
            'logo_light' => $this->logo_light,
            'brand_tagline' => $this->brand_tagline,
            'logo_height' => $this->logo_height,
            'coapi_number' => $this->coapi_number,
            'rain_number' => $this->rain_number,
            'cif_nif' => $this->cif_nif,
            'whatsapp_number' => $this->whatsapp_number,
            'commercial_name' => !empty($this->commercial_name) ? $this->commercial_name : ($agency?->commercial_name ?? 'Inmobiliaria Prime'),
            'seo_title' => $this->seo_title,
            'favicon' => $this->favicon,
        ]);
    }


    public function toggleZenMode()
    {
        $this->zen_mode = !$this->zen_mode;
    }

    public function toggleHeaderSticky()
    {
        $this->header_sticky = !$this->header_sticky;
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchHeaderFooterUpdate();
    }

    public function toggleHeaderShowPhone()
    {
        $this->header_show_phone = !$this->header_show_phone;
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchHeaderFooterUpdate();
    }

    public function updatedHeaderPhone()
    {
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatch('update-preview-header-footer', [
            'header_phone' => $this->header_phone,
            'header_show_phone' => $this->header_show_phone,
        ]);
    }

    // ==========================================
    // CONSTRUCTOR PRO DE MENÚ SUPERIOR (MENU BUILDER)
    // ==========================================
    public function toggleOpenMenu(int $index)
    {
        $this->openMenuIndex = ($this->openMenuIndex === $index) ? null : $index;
    }

    public function addMenuItem()
    {
        $this->header_nav_links = ThemeSetting::normalizeMenuItems($this->header_nav_links);
        $this->header_nav_links[] = [
            'id' => 'nav_' . uniqid(),
            'label' => 'Nuevo Enlace',
            'enabled' => true,
            'badge' => '',
            'type' => 'page',
            'page' => 'catalog',
            'custom_page_slug' => '',
            'filter_operation' => '',
            'filter_type' => '',
            'filter_location' => '',
            'anchor' => '',
            'url' => '',
            'target_blank' => false,
            'children' => [],
        ];

        $this->openMenuIndex = count($this->header_nav_links) - 1;
        $this->is_published = false;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatch('refresh-preview-iframe');
    }

    public function removeMenuItem(int $index)
    {
        $this->header_nav_links = ThemeSetting::normalizeMenuItems($this->header_nav_links);
        if (isset($this->header_nav_links[$index])) {
            array_splice($this->header_nav_links, $index, 1);
            $this->header_nav_links = array_values($this->header_nav_links);
            if ($this->openMenuIndex === $index) {
                $this->openMenuIndex = null;
            } elseif ($this->openMenuIndex !== null && $this->openMenuIndex > $index) {
                $this->openMenuIndex--;
            }
            $this->is_published = false;
            $this->syncDraftState();
            $this->recordHistoryState();
            $this->dispatchHeaderFooterUpdate();
            $this->dispatch('refresh-preview-iframe');
        }
    }

    public function toggleMenuItem(int $index)
    {
        $this->header_nav_links = ThemeSetting::normalizeMenuItems($this->header_nav_links);
        if (isset($this->header_nav_links[$index])) {
            $this->header_nav_links[$index]['enabled'] = !filter_var($this->header_nav_links[$index]['enabled'] ?? true, FILTER_VALIDATE_BOOLEAN);
            $this->is_published = false;
            $this->syncDraftState();
            $this->recordHistoryState();
            $this->dispatch('update-preview-header-footer', [
                'nav_item_update' => [
                    'index' => $index,
                    'enabled' => $this->header_nav_links[$index]['enabled'],
                ],
            ]);
        }
    }

    public function moveMenuItemUp(int $index)
    {
        $this->header_nav_links = ThemeSetting::normalizeMenuItems($this->header_nav_links);
        if ($index > 0 && isset($this->header_nav_links[$index])) {
            $tmp = $this->header_nav_links[$index];
            $this->header_nav_links[$index] = $this->header_nav_links[$index - 1];
            $this->header_nav_links[$index - 1] = $tmp;
            if ($this->openMenuIndex === $index) {
                $this->openMenuIndex = $index - 1;
            } elseif ($this->openMenuIndex === $index - 1) {
                $this->openMenuIndex = $index;
            }
            $this->is_published = false;
            $this->syncDraftState();
            $this->recordHistoryState();
            $this->dispatchHeaderFooterUpdate();
            $this->dispatch('refresh-preview-iframe');
        }
    }

    public function moveMenuItemDown(int $index)
    {
        $this->header_nav_links = ThemeSetting::normalizeMenuItems($this->header_nav_links);
        if ($index < count($this->header_nav_links) - 1 && isset($this->header_nav_links[$index])) {
            $tmp = $this->header_nav_links[$index];
            $this->header_nav_links[$index] = $this->header_nav_links[$index + 1];
            $this->header_nav_links[$index + 1] = $tmp;
            if ($this->openMenuIndex === $index) {
                $this->openMenuIndex = $index + 1;
            } elseif ($this->openMenuIndex === $index + 1) {
                $this->openMenuIndex = $index;
            }
            $this->is_published = false;
            $this->syncDraftState();
            $this->recordHistoryState();
            $this->dispatchHeaderFooterUpdate();
            $this->dispatch('refresh-preview-iframe');
        }
    }

    public function updateMenuItemField(int $index, string $field, $value)
    {
        $this->header_nav_links = ThemeSetting::normalizeMenuItems($this->header_nav_links);
        if (isset($this->header_nav_links[$index])) {
            if ($field === 'target_blank' || $field === 'enabled') {
                $value = filter_var($value, FILTER_VALIDATE_BOOLEAN);
            }
            $this->header_nav_links[$index][$field] = $value;

            // Si selecciona una página a medida en custom_page_slug, asegurar el tipo
            if ($field === 'custom_page_slug' && !empty($value)) {
                $this->header_nav_links[$index]['type'] = 'custom_page';
            }
            // Si en el selector de página elige custom:slug, sincronizar custom_page_slug
            if ($field === 'page' && str_starts_with((string) $value, 'custom:')) {
                $this->header_nav_links[$index]['custom_page_slug'] = substr((string) $value, 7);
            }

            $this->is_published = false;
            $this->syncDraftState();
            $this->recordHistoryState();

            $resolvedHref = ThemeSetting::resolveMenuItemUrl($this->header_nav_links[$index]);
            $this->dispatch('update-preview-header-footer', [
                'nav_item_update' => [
                    'index' => $index,
                    'label' => $this->header_nav_links[$index]['label'] ?? 'Enlace',
                    'badge' => $this->header_nav_links[$index]['badge'] ?? '',
                    'enabled' => $this->header_nav_links[$index]['enabled'] ?? true,
                    'href' => $resolvedHref,
                ],
            ]);

            if ($field !== 'label' && $field !== 'badge') {
                $this->dispatch('refresh-preview-iframe');
            }
        }
    }

    public function updateSubMenuItemField(int $parentIndex, int $childIndex, string $field, $value)
    {
        $this->header_nav_links = ThemeSetting::normalizeMenuItems($this->header_nav_links);
        if (isset($this->header_nav_links[$parentIndex]['children'][$childIndex])) {
            if ($field === 'target_blank' || $field === 'enabled') {
                $value = filter_var($value, FILTER_VALIDATE_BOOLEAN);
            }
            $this->header_nav_links[$parentIndex]['children'][$childIndex][$field] = $value;

            if ($field === 'page' && str_starts_with((string) $value, 'custom:')) {
                $this->header_nav_links[$parentIndex]['children'][$childIndex]['custom_page_slug'] = substr((string) $value, 7);
            }

            $this->is_published = false;
            $this->syncDraftState();
            $this->recordHistoryState();

            $resolvedHref = ThemeSetting::resolveMenuItemUrl($this->header_nav_links[$parentIndex]['children'][$childIndex]);
            $this->dispatch('update-preview-header-footer', [
                'nav_subitem_update' => [
                    'parentIndex' => $parentIndex,
                    'childIndex' => $childIndex,
                    'label' => $this->header_nav_links[$parentIndex]['children'][$childIndex]['label'] ?? 'Sub-enlace',
                    'href' => $resolvedHref,
                ],
            ]);

            if ($field !== 'label' && $field !== 'badge') {
                $this->dispatch('refresh-preview-iframe');
            }
        }
    }

    public function addSubMenuItem(int $parentIndex)
    {
        $this->header_nav_links = ThemeSetting::normalizeMenuItems($this->header_nav_links);
        if (isset($this->header_nav_links[$parentIndex])) {
            if (!isset($this->header_nav_links[$parentIndex]['children']) || !is_array($this->header_nav_links[$parentIndex]['children'])) {
                $this->header_nav_links[$parentIndex]['children'] = [];
            }
            $this->header_nav_links[$parentIndex]['children'][] = [
                'id' => 'sub_' . uniqid(),
                'label' => 'Nuevo Sub-enlace',
                'enabled' => true,
                'badge' => '',
                'type' => 'filter',
                'page' => 'catalog',
                'custom_page_slug' => '',
                'filter_operation' => 'venta',
                'filter_type' => '',
                'filter_location' => '',
                'anchor' => '',
                'url' => '',
                'target_blank' => false,
            ];

            $this->is_published = false;
            $this->syncDraftState();
            $this->recordHistoryState();
            $this->dispatchHeaderFooterUpdate();
            $this->dispatch('refresh-preview-iframe');
        }
    }

    public function removeSubMenuItem(int $parentIndex, int $childIndex)
    {
        $this->header_nav_links = ThemeSetting::normalizeMenuItems($this->header_nav_links);
        if (isset($this->header_nav_links[$parentIndex]['children'][$childIndex])) {
            array_splice($this->header_nav_links[$parentIndex]['children'], $childIndex, 1);
            $this->header_nav_links[$parentIndex]['children'] = array_values($this->header_nav_links[$parentIndex]['children']);
            $this->is_published = false;
            $this->syncDraftState();
            $this->recordHistoryState();
            $this->dispatchHeaderFooterUpdate();
            $this->dispatch('refresh-preview-iframe');
        }
    }

    public function moveSubMenuItemUp(int $parentIndex, int $childIndex)
    {
        $this->header_nav_links = ThemeSetting::normalizeMenuItems($this->header_nav_links);
        if ($childIndex > 0 && isset($this->header_nav_links[$parentIndex]['children'][$childIndex])) {
            $tmp = $this->header_nav_links[$parentIndex]['children'][$childIndex];
            $this->header_nav_links[$parentIndex]['children'][$childIndex] = $this->header_nav_links[$parentIndex]['children'][$childIndex - 1];
            $this->header_nav_links[$parentIndex]['children'][$childIndex - 1] = $tmp;
            $this->is_published = false;
            $this->syncDraftState();
            $this->recordHistoryState();
            $this->dispatchHeaderFooterUpdate();
            $this->dispatch('refresh-preview-iframe');
        }
    }

    public function moveSubMenuItemDown(int $parentIndex, int $childIndex)
    {
        $this->header_nav_links = ThemeSetting::normalizeMenuItems($this->header_nav_links);
        $children = $this->header_nav_links[$parentIndex]['children'] ?? [];
        if ($childIndex < count($children) - 1 && isset($children[$childIndex])) {
            $tmp = $this->header_nav_links[$parentIndex]['children'][$childIndex];
            $this->header_nav_links[$parentIndex]['children'][$childIndex] = $this->header_nav_links[$parentIndex]['children'][$childIndex + 1];
            $this->header_nav_links[$parentIndex]['children'][$childIndex + 1] = $tmp;
            $this->is_published = false;
            $this->syncDraftState();
            $this->recordHistoryState();
            $this->dispatchHeaderFooterUpdate();
            $this->dispatch('refresh-preview-iframe');
        }
    }

    public function resetMenuToDefault()
    {
        $this->openMenuIndex = null;
        $this->menuRenderKey++;
        $this->header_nav_links = ThemeSetting::defaultMenuItems();

        // Asegurar que la página de Inicio y las secciones del sistema tengan sus bloques por defecto
        if (empty($this->allPagesSections['home'])) {
            $this->allPagesSections['home'] = ThemeSetting::defaultSectionsForPage('home');
        }
        if ($this->preview_page === 'home' && empty($this->sections)) {
            $this->sections = $this->allPagesSections['home'];
        }

        $this->is_published = false;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchHeaderFooterUpdate();
        $this->dispatchThemeUpdate();
        $this->dispatch('refresh-preview-iframe');
        session()->flash('menu_restored', 'Menú restaurado con el enlace de Inicio.');
    }

    public function updatedHeaderNavLinks($value, $key)
    {
        $this->header_nav_links = ThemeSetting::normalizeMenuItems($this->header_nav_links);
        $this->is_published = false;
        $this->syncDraftState();
        $this->recordHistoryState();

        $parts = explode('.', (string) $key);
        $idx = isset($parts[0]) && is_numeric($parts[0]) ? (int) $parts[0] : null;
        if ($idx !== null && isset($this->header_nav_links[$idx])) {
            $resolvedHref = ThemeSetting::resolveMenuItemUrl($this->header_nav_links[$idx]);
            $this->dispatch('update-preview-header-footer', [
                'nav_item_update' => [
                    'index' => $idx,
                    'label' => $this->header_nav_links[$idx]['label'] ?? 'Enlace',
                    'badge' => $this->header_nav_links[$idx]['badge'] ?? '',
                    'enabled' => $this->header_nav_links[$idx]['enabled'] ?? true,
                    'href' => $resolvedHref,
                ],
            ]);
        }

        // Si se cambió el tipo, destino, filtro o URL, recargar iframe para reflejar el href real
        if (
            str_ends_with((string) $key, '.type') ||
            str_ends_with((string) $key, '.page') ||
            str_ends_with((string) $key, '.custom_page_slug') ||
            str_ends_with((string) $key, '.custom_page') ||
            str_ends_with((string) $key, '.filter_operation') ||
            str_ends_with((string) $key, '.filter_type') ||
            str_ends_with((string) $key, '.filter_location') ||
            str_ends_with((string) $key, '.anchor') ||
            str_ends_with((string) $key, '.url') ||
            str_ends_with((string) $key, '.target_blank')
        ) {
            $this->dispatch('refresh-preview-iframe');
        }
    }

    // ==========================================
    // GESTOR DE PÁGINAS PERSONALIZADAS (CMS CUSTOM PAGES)
    // ==========================================
    public function openCreatePageModal()
    {
        $this->new_page_title = '';
        $this->new_page_slug = '';
        $this->new_page_subtitle = 'Información exclusiva y servicios inmobiliarios de alto standing.';
        $this->new_page_badge = 'Exclusivo';
        $this->new_page_template = 'landing';
        $this->new_page_add_to_menu = true;
        $this->showCreatePageModal = true;
    }

    public function updatedNewPageTitle($val)
    {
        $this->new_page_slug = \Illuminate\Support\Str::slug($val);
    }

    public function createCustomPage()
    {
        $title = trim($this->new_page_title) ?: 'Nueva Página Exclusiva';
        $slug = \Illuminate\Support\Str::slug($this->new_page_slug ?: $title);
        if ($slug === '') {
            $slug = 'pagina-' . substr(uniqid(), -4);
        }

        // Evitar colisión si ya existe
        if (isset($this->customPagesMeta[$slug])) {
            $slug .= '-' . substr(uniqid(), -3);
        }

        $this->customPagesMeta[$slug] = [
            'slug' => $slug,
            'title' => $title,
            'subtitle' => trim($this->new_page_subtitle),
            'badge' => trim($this->new_page_badge),
            'show_hero' => true,
            'seo_title' => $title . ' | ' . (auth()->user()?->agency?->commercial_name ?? 'Inmobiliaria Prime'),
            'seo_description' => trim($this->new_page_subtitle),
        ];

        $pageKey = 'custom_' . $slug;
        $this->allPagesSections[$pageKey] = match ($this->new_page_template) {
            'blank' => [],
            'services' => [
                [
                    'id' => 'added_value_services_' . uniqid(),
                    'name' => 'Servicios de Valor Añadido',
                    'category' => 'Autoridad',
                    'icon' => 'verified',
                    'enabled' => true,
                    'order' => 1,
                    'settings' => [
                        'badge' => $this->new_page_badge ?: 'Servicios Exclusivos',
                        'show_badge' => true,
                        'title' => $title,
                        'subtitle' => $this->new_page_subtitle,
                    ],
                ],
                [
                    'id' => 'testimonials_reviews_' . uniqid(),
                    'name' => 'Testimonios y Reseñas de Clientes',
                    'category' => 'Confianza',
                    'icon' => 'reviews',
                    'enabled' => true,
                    'order' => 2,
                    'settings' => [],
                ],
                [
                    'id' => 'off_market_banner_' . uniqid(),
                    'name' => 'Banner de Captación Off-Market',
                    'category' => 'Captación',
                    'icon' => 'visibility_off',
                    'enabled' => true,
                    'order' => 3,
                    'settings' => [],
                ],
            ],
            default => [ // landing
                [
                    'id' => 'agency_team_' . uniqid(),
                    'name' => 'La Agencia y Equipo',
                    'category' => 'Autoridad',
                    'icon' => 'groups',
                    'enabled' => true,
                    'order' => 1,
                    'settings' => [
                        'badge' => $this->new_page_badge ?: 'Propuesta Exclusiva',
                        'show_badge' => true,
                        'title' => $title,
                        'subtitle' => $this->new_page_subtitle,
                    ],
                ],
                [
                    'id' => 'featured_properties_' . uniqid(),
                    'name' => 'Vitrina de Inmuebles Destacados',
                    'category' => 'Catálogo',
                    'icon' => 'apartment',
                    'enabled' => true,
                    'order' => 2,
                    'settings' => [],
                ],
                [
                    'id' => 'ai_valuation_' . uniqid(),
                    'name' => 'Módulo de Valoración con IA',
                    'category' => 'Captación',
                    'icon' => 'psychology',
                    'enabled' => true,
                    'order' => 3,
                    'settings' => [],
                ],
            ],
        };

        if ($this->new_page_add_to_menu) {
            $this->header_nav_links = ThemeSetting::normalizeMenuItems($this->header_nav_links);
            $this->header_nav_links[] = [
                'id' => 'nav_' . uniqid(),
                'label' => $title,
                'enabled' => true,
                'badge' => '',
                'type' => 'custom_page',
                'page' => 'custom:' . $slug,
                'custom_page_slug' => $slug,
                'filter_operation' => '',
                'filter_type' => '',
                'filter_location' => '',
                'anchor' => '',
                'url' => '',
                'target_blank' => false,
                'children' => [],
            ];
        }

        $this->showCreatePageModal = false;
        $this->is_published = false;
        $this->setPreviewPage($pageKey);
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatch('refresh-preview-iframe');
    }

    public function confirmDeleteCustomPage(string $slug)
    {
        $this->pageToDeleteSlug = $slug;
        $this->showDeletePageModal = true;
    }

    public function cancelDeleteCustomPage()
    {
        $this->pageToDeleteSlug = null;
        $this->showDeletePageModal = false;
    }

    public function deleteCustomPageConfirmed()
    {
        if ($this->pageToDeleteSlug) {
            $this->deleteCustomPage($this->pageToDeleteSlug);
        }
        $this->pageToDeleteSlug = null;
        $this->showDeletePageModal = false;
    }

    public function deleteCustomPage(string $slug)
    {
        if (isset($this->customPagesMeta[$slug])) {
            unset($this->customPagesMeta[$slug]);
            unset($this->allPagesSections['custom_' . $slug]);

            // Eliminar referencias en el menú si existieran
            $this->header_nav_links = array_values(array_filter(
                ThemeSetting::normalizeMenuItems($this->header_nav_links),
                fn($item) => !(($item['type'] ?? '') === 'custom_page' && ($item['custom_page_slug'] ?? '') === $slug)
            ));

            if ($this->preview_page === 'custom_' . $slug) {
                $this->preview_page = 'home';
                $this->sections = $this->allPagesSections['home'] ?? ThemeSetting::defaultSections();
            }

            $this->is_published = false;
            $this->syncDraftState();
            $this->recordHistoryState();
            $this->dispatchHeaderFooterUpdate();
            $this->dispatch('refresh-preview-iframe');
        }
    }

    public function updatedCustomPagesMeta()
    {
        $this->is_published = false;
        $this->syncDraftState();
        $this->dispatch('refresh-preview-iframe');
    }

    public function toggleLegalLink(string $key)
    {
        $this->footer_legal_links = ThemeSetting::normalizeLegalLinks($this->footer_legal_links);
        if (isset($this->footer_legal_links[$key])) {
            $current = filter_var($this->footer_legal_links[$key]['enabled'] ?? true, FILTER_VALIDATE_BOOLEAN);
            $this->footer_legal_links[$key]['enabled'] = !$current;
            $this->is_published = false;
            $this->allPagesSections[$this->preview_page] = $this->sections;
            $this->syncDraftState();
            $this->recordHistoryState();
            $this->dispatchHeaderFooterUpdate();
            $this->dispatchFooterUpdate();
        }
    }

    public function setLegalLinkUrl(string $key, string $url)
    {
        $this->footer_legal_links = ThemeSetting::normalizeLegalLinks($this->footer_legal_links);
        if (isset($this->footer_legal_links[$key])) {
            $this->footer_legal_links[$key]['url'] = $url;
            $this->is_published = false;
            $this->allPagesSections[$this->preview_page] = $this->sections;
            $this->syncDraftState();
            $this->recordHistoryState();
            $this->dispatchHeaderFooterUpdate();
            $this->dispatchFooterUpdate();
        }
    }

    public function updatedFooterLegalLinks()
    {
        $this->footer_legal_links = ThemeSetting::normalizeLegalLinks($this->footer_legal_links);
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchHeaderFooterUpdate();
        $this->dispatchFooterUpdate();
    }

    public function updatedFooterWatermarkText()
    {
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchHeaderFooterUpdate();
        $this->dispatchFooterUpdate();
    }

    public function updatedFooterEditorialText()
    {
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchHeaderFooterUpdate();
        $this->dispatchFooterUpdate();
    }

    public function updatedFooterEditorialBadge()
    {
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchHeaderFooterUpdate();
        $this->dispatchFooterUpdate();
    }

    public function updatedHeaderCtaText()
    {
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->dispatchHeaderFooterUpdate();
    }

    public function updatedHeaderCtaAction()
    {
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->dispatch('refresh-preview-iframe');
    }

    public function updatedHeaderCtaCustomUrl()
    {
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->dispatch('refresh-preview-iframe');
    }

    public function updatedFooterCustomCopyright()
    {
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->dispatchHeaderFooterUpdate();
    }

    public function dispatchHeaderFooterUpdate()
    {
        $this->dispatch('update-preview-header-footer', [
            'header_sticky' => $this->header_sticky,
            'header_show_phone' => $this->header_show_phone,
            'header_phone' => $this->header_phone,
            'header_nav_links' => $this->header_nav_links,
            'header_cta_text' => $this->header_cta_text,
            'header_cta_action' => $this->getResolvedCtaAction(),
            'footer_legal_links' => $this->footer_legal_links,
            'footer_custom_copyright' => $this->footer_custom_copyright,
            'footer_layout_preset' => $this->footer_layout_preset,
            'footer_bg_style' => $this->footer_bg_style,
            'footer_blocks' => $this->footer_blocks,
            'footer_prefooter_enabled' => $this->footer_prefooter_enabled,
            'footer_prefooter_type' => $this->footer_prefooter_type,
            'footer_prefooter_badge' => $this->footer_prefooter_badge,
            'footer_prefooter_title' => $this->footer_prefooter_title,
            'footer_prefooter_subtitle' => $this->footer_prefooter_subtitle,
            'footer_prefooter_btn_text' => $this->footer_prefooter_btn_text,
            'footer_prefooter_btn_link' => $this->footer_prefooter_btn_link,
            'footer_show_watermark' => $this->footer_show_watermark,
            'footer_watermark_text' => $this->footer_watermark_text,
            'footer_divider_enabled' => $this->footer_divider_enabled,
            'footer_divider_color' => $this->footer_divider_color,
            'footer_editorial_text' => $this->footer_editorial_text,
            'footer_editorial_badge' => $this->footer_editorial_badge,
            'legal_pages_content' => $this->legal_pages_content,
        ]);
    }

    public function dispatchFooterUpdate(): void
    {
        $agency = $this->resolveAgency();
        if ($agency && !empty($this->commercial_name)) {
            $agency->commercial_name = $this->commercial_name;
        }
        $theme = new \App\Models\ThemeSetting();
        $theme->agency_id = $agency?->id ?? 1;
        $theme->footer_layout_preset = $this->footer_layout_preset;
        $theme->footer_bg_style = $this->footer_bg_style;
        $theme->footer_blocks = $this->footer_blocks;
        $theme->footer_prefooter_enabled = $this->footer_prefooter_enabled;
        $theme->footer_prefooter_type = $this->footer_prefooter_type;
        $theme->footer_prefooter_badge = $this->footer_prefooter_badge;
        $theme->footer_prefooter_title = $this->footer_prefooter_title;
        $theme->footer_prefooter_subtitle = $this->footer_prefooter_subtitle;
        $theme->footer_prefooter_btn_text = $this->footer_prefooter_btn_text;
        $theme->footer_prefooter_btn_link = $this->footer_prefooter_btn_link;
        $theme->footer_show_watermark = $this->footer_show_watermark;
        $theme->footer_watermark_text = $this->footer_watermark_text;
        $theme->footer_divider_enabled = $this->footer_divider_enabled;
        $theme->footer_divider_color = $this->footer_divider_color;
        $theme->footer_custom_copyright = $this->footer_custom_copyright;
        $theme->footer_legal_links = $this->footer_legal_links;
        $theme->footer_editorial_text = $this->footer_editorial_text;
        $theme->footer_editorial_badge = $this->footer_editorial_badge;
        $theme->coapi_number = $this->coapi_number;
        $theme->rain_number = $this->rain_number;
        $theme->whatsapp_number = $this->whatsapp_number;
        $theme->instagram_url = $this->instagram_url;
        $theme->linkedin_url = $this->linkedin_url;
        $theme->youtube_url = $this->youtube_url;
        $theme->show_coapi_badge = $this->show_coapi_badge;
        $theme->show_pbc_badge = $this->show_pbc_badge;
        $theme->brand_tagline = $this->brand_tagline;
        $theme->logo_mode = $this->logo_mode;
        $theme->logo_dark = $this->logo_dark;
        $theme->logo_light = $this->logo_light;
        $theme->logo_height = $this->logo_height;

        $html = view('portal.partials.footer', [
            'themeSetting' => $theme,
            'currentAgency' => $agency,
        ])->render();

        $this->dispatch('update-preview-footer-html', html: $html);
    }

    public function updatedFooterBlocks($value = null, $key = null): void
    {
        $this->is_published = false;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchFooterUpdate();
    }

    public function updatedFooterPrefooterType(): void
    {
        $this->is_published = false;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchFooterUpdate();
    }

    public function updatedFooterPrefooterTitle(): void
    {
        $this->is_published = false;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchFooterUpdate();
    }

    public function updatedFooterPrefooterBtnText(): void
    {
        $this->is_published = false;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchFooterUpdate();
    }

    public function updateFooterPreset(string $preset)
    {
        $this->footer_layout_preset = $preset;
        $this->is_published = false;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchHeaderFooterUpdate();
        $this->dispatchFooterUpdate();
    }

    public function updateFooterBgStyle(string $style)
    {
        $this->footer_bg_style = $style;
        $this->is_published = false;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchHeaderFooterUpdate();
        $this->dispatchFooterUpdate();
    }

    public function togglePrefooter()
    {
        $this->footer_prefooter_enabled = !$this->footer_prefooter_enabled;
        $this->is_published = false;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchHeaderFooterUpdate();
        $this->dispatchFooterUpdate();
    }

    public function toggleFooterWatermark()
    {
        $this->footer_show_watermark = !$this->footer_show_watermark;
        $this->is_published = false;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchHeaderFooterUpdate();
        $this->dispatchFooterUpdate();
    }

    public function toggleFooterDivider()
    {
        $this->footer_divider_enabled = !$this->footer_divider_enabled;
        $this->is_published = false;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchHeaderFooterUpdate();
        $this->dispatchFooterUpdate();
    }

    public function updateFooterDividerColor(string $color)
    {
        $this->footer_divider_color = $color;
        $this->is_published = false;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchHeaderFooterUpdate();
        $this->dispatchFooterUpdate();
    }

    public function updatedFooterDividerColor($value): void
    {
        $this->is_published = false;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchHeaderFooterUpdate();
        $this->dispatchFooterUpdate();
    }

    public function addFooterBlock(string $type)
    {
        $newBlock = match($type) {
            'brand_bio' => [
                'id' => 'footer_block_' . uniqid(),
                'type' => 'brand_bio',
                'title' => 'Identidad de la Firma',
                'bio_text' => 'Firma especializada en intermediación inmobiliaria de alto standing y gestión patrimonial en España.',
                'show_accreditations' => true,
                'cif_text' => '',
                'coapi_text' => '',
                'rain_text' => '',
                'show_social' => true,
                'whatsapp_number' => '',
                'instagram_url' => '',
                'linkedin_url' => '',
            ],
            'nav_menu' => [
                'id' => 'footer_block_' . uniqid(),
                'type' => 'nav_menu',
                'title' => 'Enlaces de Interés',
                'links' => [
                    ['label' => 'Propiedades en Venta', 'url' => '/propiedades?operation=venta'],
                    ['label' => 'Alquiler Residencial', 'url' => '/propiedades?operation=alquiler'],
                    ['label' => 'Servicios Notariales', 'url' => '/servicios'],
                ],
            ],
            'contact_hq' => [
                'id' => 'footer_block_' . uniqid(),
                'type' => 'contact_hq',
                'title' => 'Sede Central',
                'address' => '',
                'phone' => '',
                'email' => '',
                'hours' => 'Lunes a Viernes: 09:30 - 20:00 h.',
            ],
            'newsletter_vip' => [
                'id' => 'footer_block_' . uniqid(),
                'type' => 'newsletter_vip',
                'title' => 'Club Privado de Inversores',
                'subtitle' => 'Reciba avisos de propiedades singulares y oportunidades off-market antes de su publicación general.',
                'button_text' => 'Suscribirme',
            ],
            'custom_text' => [
                'id' => 'footer_block_' . uniqid(),
                'type' => 'custom_text',
                'title' => 'Nota Institucional',
                'content' => 'Nuestras operaciones se rigen bajo estricta confidencialidad notarial y cumplimiento del protocolo de prevención de blanqueo de capitales.',
            ],
            default => [
                'id' => 'footer_block_' . uniqid(),
                'type' => 'custom_text',
                'title' => 'Bloque Informativo',
                'content' => '',
            ],
        };

        $this->footer_blocks[] = $newBlock;
        $this->is_published = false;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchHeaderFooterUpdate();
        $this->dispatchFooterUpdate();
    }

    public function restoreDefaultFooterBlocks()
    {
        $this->footer_blocks = \App\Models\ThemeSetting::defaultFooterBlocks();
        $this->is_published = false;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchHeaderFooterUpdate();
        $this->dispatchFooterUpdate();
    }

    public function removeFooterBlock(int $index)
    {
        if (isset($this->footer_blocks[$index])) {
            array_splice($this->footer_blocks, $index, 1);
            $this->is_published = false;
            $this->syncDraftState();
            $this->recordHistoryState();
            $this->dispatchHeaderFooterUpdate();
            $this->dispatchFooterUpdate();
        }
    }

    public function moveFooterBlock(int $index, string $direction)
    {
        $targetIndex = $direction === 'up' ? $index - 1 : $index + 1;
        if ($targetIndex >= 0 && $targetIndex < count($this->footer_blocks)) {
            $temp = $this->footer_blocks[$index];
            $this->footer_blocks[$index] = $this->footer_blocks[$targetIndex];
            $this->footer_blocks[$targetIndex] = $temp;
            $this->is_published = false;
            $this->syncDraftState();
            $this->recordHistoryState();
            $this->dispatchHeaderFooterUpdate();
            $this->dispatchFooterUpdate();
        }
    }

    public function addFooterMenuLink(int $blockIndex)
    {
        if (isset($this->footer_blocks[$blockIndex])) {
            if (!isset($this->footer_blocks[$blockIndex]['links']) || !is_array($this->footer_blocks[$blockIndex]['links'])) {
                $this->footer_blocks[$blockIndex]['links'] = [];
            }
            $this->footer_blocks[$blockIndex]['links'][] = [
                'label' => 'Nuevo Enlace',
                'url' => '#',
            ];
            $this->is_published = false;
            $this->syncDraftState();
            $this->dispatchFooterUpdate();
        }
    }

    public function removeFooterMenuLink(int $blockIndex, int $linkIndex)
    {
        if (isset($this->footer_blocks[$blockIndex]['links'][$linkIndex])) {
            array_splice($this->footer_blocks[$blockIndex]['links'], $linkIndex, 1);
            $this->is_published = false;
            $this->syncDraftState();
            $this->dispatchFooterUpdate();
        }
    }

    public function setButtonRadius(string $radius)
    {
        $this->button_radius = $radius;
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchThemeUpdate();
    }

    public function setCardStyle(string $style)
    {
        $this->card_style = $style;
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchThemeUpdate();
    }

    public function setFontHeading(string $font)
    {
        $this->font_heading = $font;
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchThemeUpdate();
    }

    public function setFontBody(string $font)
    {
        $this->font_body = $font;
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchThemeUpdate();
    }

    public function applyTypographyPair(string $heading, string $body)
    {
        $this->font_heading = $heading;
        $this->font_body = $body;
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchThemeUpdate();
    }

    // ==========================================
    // RESTABLECIMIENTO DE FÁBRICA
    // ==========================================
    public function openResetModal()
    {
        $this->showResetModal = true;
    }

    public function resetToFactoryDefaults()
    {
        $p = $this->presets[$this->theme_preset] ?? $this->presets['heritage'];
        $this->color_primary = $p['primary'];
        $this->color_secondary = $p['secondary'];
        $this->color_accent = $p['accent'];
        $this->color_surface = $p['surface'];
        $this->color_surface_soft = $p['surface_soft'];
        $this->font_heading = $p['font_heading'];
        $this->font_body = $p['font_body'];
        $this->openMenuIndex = null;
        $this->menuRenderKey++;
        $this->header_nav_links = ThemeSetting::defaultMenuItems();
        $this->footer_legal_links = ThemeSetting::defaultLegalLinks();
        $this->footer_watermark_text = 'Plataforma CRM Inmobiliario SaaS España.';
        $this->footer_show_watermark = true;
        $this->footer_editorial_text = 'El arte de vivir en las direcciones más codiciadas de España.';
        $this->footer_editorial_badge = 'Firma Inmobiliaria Prime';
        foreach (['home', 'catalog', 'property', 'valuation', 'neighborhoods', 'services', 'agency', 'contact'] as $pg) {
            $this->allPagesSections[$pg] = ThemeSetting::defaultSectionsForPage($pg);
        }
        $this->sections = $this->allPagesSections[$this->preview_page] ?? $this->allPagesSections['home'];

        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->showResetModal = false;
        $this->selected_section_id = null;
        $this->active_tab = 'layers';

        $this->recordHistoryState();
        $this->dispatchThemeUpdate();
        $this->dispatch('refresh-preview-iframe');
    }

    // ==========================================
    // URL DINÁMICA DE PREVISUALIZACIÓN MULTI-PÁGINA
    // ==========================================
    public function getPreviewUrlProperty(): string
    {
        $params = ['customizer' => 1];

        if (str_starts_with($this->preview_page, 'custom_')) {
            $cSlug = substr($this->preview_page, 7);
            return route('portal.custom_page', array_merge($params, ['slug' => $cSlug]));
        }

        $sampleSlug = 'atico-senorial-terraza-calle-serrano-madrid';
        $agency = auth()->user()?->agency;
        if ($agency) {
            $prop = \App\Models\Property::where('agency_id', $agency->id)->where('status', 'published')->first()
                ?? \App\Models\Property::where('agency_id', $agency->id)->first()
                ?? \App\Models\Property::first();
            if ($prop && !empty($prop->slug)) {
                $sampleSlug = $prop->slug;
            }
        }

        return match ($this->preview_page) {
            'catalog' => route('portal.catalog', $params),
            'property' => route('portal.property', array_merge($params, ['slug' => $sampleSlug])),
            'valuation' => route('portal.valuation', $params),
            'neighborhoods' => route('portal.neighborhoods', $params),
            'services' => route('portal.services', $params),
            'agency' => route('portal.agency', $params),
            'contact' => route('portal.contact', $params),
            default => route('portal.home', $params),
        };
    }

    // ==========================================
    // PUBLICACIÓN EN PRODUCCIÓN
    // ==========================================
    public function openPublishModal()
    {
        $this->showPublishModal = true;
    }

    public function publishChanges()
    {
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->allPagesSections['_custom_pages_meta'] = $this->customPagesMeta;
        $agency = $this->resolveAgency();

        if ($agency) {
            if (!empty($this->commercial_name)) {
                $agency->update([
                    'commercial_name' => $this->commercial_name,
                ]);
            }

            ThemeSetting::updateOrCreate(
                ['agency_id' => $agency->id],
                [
                    'theme_preset' => $this->theme_preset,
                    'color_primary' => $this->color_primary,
                    'color_secondary' => $this->color_secondary,
                    'color_accent' => $this->color_accent,
                    'color_surface' => $this->color_surface,
                    'color_surface_soft' => $this->color_surface_soft,
                    'font_heading' => $this->font_heading,
                    'font_body' => $this->font_body,
                    'button_radius' => $this->button_radius,
                    'card_style' => $this->card_style,
                    'logo_mode' => $this->logo_mode,
                    'logo_light' => $this->logo_light,
                    'logo_dark' => $this->logo_dark,
                    'logo_icon' => $this->logo_icon,
                    'favicon' => $this->favicon,
                    'brand_tagline' => $this->brand_tagline,
                    'logo_height' => $this->logo_height,
                    'coapi_number' => $this->coapi_number,
                    'rain_number' => $this->rain_number,
                    'whatsapp_number' => $this->whatsapp_number,
                    'instagram_url' => $this->instagram_url,
                    'linkedin_url' => $this->linkedin_url,
                    'youtube_url' => $this->youtube_url,
                    'show_coapi_badge' => $this->show_coapi_badge,
                    'show_pbc_badge' => $this->show_pbc_badge,
                    'header_sticky' => $this->header_sticky,
                    'header_show_phone' => $this->header_show_phone,
                    'header_phone' => $this->header_phone,
                    'header_nav_links' => $this->header_nav_links,
                    'header_cta_text' => $this->header_cta_text,
                    'header_cta_action' => $this->getResolvedCtaAction(),
                    'footer_legal_links' => $this->footer_legal_links,
                    'legal_pages_content' => $this->legal_pages_content,
                    'footer_custom_copyright' => $this->footer_custom_copyright,
                    'footer_layout_preset' => $this->footer_layout_preset,
                    'footer_bg_style' => $this->footer_bg_style,
                    'footer_blocks' => $this->footer_blocks,
                    'footer_prefooter_enabled' => $this->footer_prefooter_enabled,
                    'footer_prefooter_type' => $this->footer_prefooter_type,
                    'footer_prefooter_badge' => $this->footer_prefooter_badge,
                    'footer_prefooter_title' => $this->footer_prefooter_title,
                    'footer_prefooter_subtitle' => $this->footer_prefooter_subtitle,
                    'footer_prefooter_btn_text' => $this->footer_prefooter_btn_text,
                    'footer_prefooter_btn_link' => $this->footer_prefooter_btn_link,
                    'footer_show_watermark' => $this->footer_show_watermark,
            'footer_watermark_text' => $this->footer_watermark_text,
            'footer_divider_enabled' => $this->footer_divider_enabled,
            'footer_divider_color' => $this->footer_divider_color,
            'footer_editorial_text' => $this->footer_editorial_text,
            'footer_editorial_badge' => $this->footer_editorial_badge,
            'legal_pages_content' => $this->legal_pages_content,
                    'active_sections' => $this->allPagesSections,
                    'custom_css' => $this->custom_css,
                    'seo_title' => $this->seo_title,
                    'seo_description' => $this->seo_description,
                    'og_image' => $this->og_image,
                    'catalog_per_page' => $this->catalog_per_page,
                    'catalog_default_sort' => $this->catalog_default_sort,
                    'property_show_calculator' => $this->property_show_calculator,
                    'property_show_pdf_dossier' => $this->property_show_pdf_dossier,
                    'property_show_agent' => $this->property_show_agent,
                    'is_published' => true,
                    'published_at' => now(),
                ]
            );

            if ($agency) {
                $agencyUpdates = [
                    'phone' => $this->header_phone,
                ];
                if (!empty($this->commercial_name)) {
                    $agencyUpdates['commercial_name'] = $this->commercial_name;
                }
                if (!empty($this->cif_nif)) {
                    $agencyUpdates['cif_nif'] = $this->cif_nif;
                }
                $agency->update($agencyUpdates);
            }

            $this->is_published = true;
            $this->published_at = now()->format('d/m/Y H:i');
            $this->showPublishModal = false;

            // Limpiar caché de borrador para que la base de datos sea la única fuente de verdad
            cache()->forget("customizer_draft_{$agency->id}");

            session()->flash('success', '¡Personalización publicada con éxito en producción!');
        }
    }


    public function setPreviewDevice(string $device)
    {
        $this->viewport = in_array($device, ['desktop', 'tablet', 'mobile']) ? $device : 'desktop';
    }

    public function updatedSections()
    {
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchThemeUpdate();
    }

    public function updateSectionSetting(string $sectionId, string $key, $value)
    {
        if (in_array($key, ['show_badge', 'show_trust_badge', 'show_stars', 'show_floating_card', 'show_notarial_guarantee'])) {
            $value = filter_var($value, FILTER_VALIDATE_BOOLEAN);
        }

        foreach ($this->sections as &$sec) {
            if ($sec['id'] === $sectionId) {
                if (!isset($sec['settings'])) {
                    $sec['settings'] = [];
                }
                $sec['settings'][$key] = $value;
                break;
            }
        }
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchThemeUpdate();
        $this->dispatch('update-preview-content', sectionId: $sectionId, key: $key, value: $value);
        $this->dispatch('refresh-preview-iframe');
    }

    public function addAiGuarantee(string $sectionId)
    {
        foreach ($this->sections as &$sec) {
            if ($sec['id'] === $sectionId) {
                if (!isset($sec['settings']['guarantees']) || !is_array($sec['settings']['guarantees'])) {
                    $sec['settings']['guarantees'] = [
                        '100% Gratuito y Confidencial',
                        'Basado en Testigos Registrales'
                    ];
                }
                $sec['settings']['guarantees'][] = 'Nueva Garantía de Valoración';
                break;
            }
        }
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchThemeUpdate();
        $this->dispatch('refresh-preview-iframe');
    }

    public function removeAiGuarantee(string $sectionId, int $index)
    {
        foreach ($this->sections as &$sec) {
            if ($sec['id'] === $sectionId) {
                if (isset($sec['settings']['guarantees'][$index])) {
                    array_splice($sec['settings']['guarantees'], $index, 1);
                }
                break;
            }
        }
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchThemeUpdate();
        $this->dispatch('refresh-preview-iframe');
    }

    public function addRepeaterItem(string $sectionId, string $type)
    {
        foreach ($this->sections as &$sec) {
            if ($sec['id'] === $sectionId) {
                if (!isset($sec['settings']['items']) || !is_array($sec['settings']['items'])) {
                    $sec['settings']['items'] = $this->getDefaultItemsForType($type, $sec['settings'] ?? []);
                }

                $newItem = match ($type) {
                    'services' => [
                        'title' => 'Nuevo Servicio Exclusivo',
                        'desc' => 'Descripción detallada de la cobertura y valor añadido para el cliente patrimonial.',
                        'icon' => 'verified',
                    ],
                    'testimonials' => [
                        'quote' => 'Excelente experiencia de compraventa con el equipo de asesores.',
                        'author' => 'Nuevo Cliente',
                        'role' => 'Propietario / Inversor',
                        'stars' => 5,
                    ],
                    'neighborhood_guide' => [
                        'name' => 'Nuevo Distrito Prime',
                        'badge' => 'Zona Exclusiva',
                        'desc' => 'Descripción urbanística y precio medio estimado por m².',
                        'image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80',
                    ],
                    'neighborhoods_grid' => [
                        'name' => 'Nuevo Distrito Prime',
                        'badge' => 'Zona Exclusiva',
                        'desc' => 'Reseña histórica, fincas señoriales y enclave residencial de alto prestigio.',
                        'price' => '9.500 €/m²',
                        'yield' => '4.2%',
                        'image' => 'https://images.unsplash.com/photo-1543783207-ec64e4d95325?auto=format&fit=crop&w=800&q=80',
                    ],
                    'valuation_guarantees' => [
                        'title' => 'Nueva Garantía Institucional',
                        'desc' => 'Detalle de la certificación notarial o jurídica colegiada.',
                        'icon' => 'verified',
                    ],
                    default => [
                        'title' => 'Nuevo Elemento',
                        'desc' => 'Descripción...',
                    ]
                };

                $sec['settings']['items'][] = $newItem;
                break;
            }
        }
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchThemeUpdate();
        $this->dispatch('refresh-preview-iframe');
    }

    public function removeRepeaterItem(string $sectionId, int $index)
    {
        foreach ($this->sections as &$sec) {
            if ($sec['id'] === $sectionId) {
                if (!isset($sec['settings']['items']) || !is_array($sec['settings']['items'])) {
                    $baseType = preg_replace('/(_copy_\d+|_copy|_copy_[a-zA-Z0-9]+|_[a-zA-Z0-9]{13})$/', '', $sectionId);
                    $sec['settings']['items'] = $this->getDefaultItemsForType($baseType, $sec['settings'] ?? []);
                }
                if (isset($sec['settings']['items'][$index])) {
                    array_splice($sec['settings']['items'], $index, 1);
                    $sec['settings']['items'] = array_values($sec['settings']['items']);
                }
                break;
            }
        }
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchThemeUpdate();
        $this->dispatch('refresh-preview-iframe');
    }

    public function updateRepeaterItem(string $sectionId, int $index, string $key, $value)
    {
        foreach ($this->sections as &$sec) {
            if ($sec['id'] === $sectionId) {
                if (!isset($sec['settings']['items']) || !is_array($sec['settings']['items'])) {
                    $baseType = preg_replace('/(_copy_\d+|_copy|_copy_[a-zA-Z0-9]+|_[a-zA-Z0-9]{13})$/', '', $sectionId);
                    $sec['settings']['items'] = $this->getDefaultItemsForType($baseType, $sec['settings'] ?? []);
                }
                if (isset($sec['settings']['items'][$index])) {
                    $sec['settings']['items'][$index][$key] = $value;
                }
                break;
            }
        }
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchThemeUpdate();
        $this->dispatch('refresh-preview-iframe');
    }

    public function getDefaultItemsForType(string $type, array $settings): array
    {
        return match ($type) {
            'added_value_services', 'services' => [
                [
                    'title' => $settings['srv_1_title'] ?? 'Expediente Notarial & CEE',
                    'desc' => $settings['srv_1_desc'] ?? 'Auditoría completa de títulos, nota simple actualizada, verificación de cargas, certificado energético CEE y preparación de minuta para firma notarial.',
                    'icon' => 'description',
                ],
                [
                    'title' => $settings['srv_2_title'] ?? 'Asesoría Fiscal & Golden Visa',
                    'desc' => $settings['srv_2_desc'] ?? 'Optimización fiscal del ITP / IVA, tributación de no residentes (IRNR) y gestión legal de permisos de residencia por inversión en España.',
                    'icon' => 'payments',
                ],
                [
                    'title' => $settings['srv_3_title'] ?? 'Gestión Patrimonial Off-Market',
                    'desc' => $settings['srv_3_desc'] ?? 'Comercialización estrictamente confidencial de activos singulares, edificios residenciales y locales comerciales para Family Offices.',
                    'icon' => 'account_balance',
                ],
            ],
            'testimonials_reviews', 'testimonials' => [
                [
                    'quote' => $settings['testi_1_quote'] ?? 'Vendieron nuestro ático en Recoletos en menos de 45 días sin publicar fotos comprometedoras en portales. Máxima discreción.',
                    'author' => $settings['testi_1_author'] ?? 'Familia Ruiz-Mateos',
                    'role' => $settings['testi_1_role'] ?? 'Vendedores en Barrio Salamanca',
                    'stars' => 5,
                ],
                [
                    'quote' => $settings['testi_2_quote'] ?? 'Su asesoría jurídica nos ahorró semanas de trámites con la Golden Visa y el registro. El equipo es de un nivel excelente.',
                    'author' => $settings['testi_2_author'] ?? 'Dr. Alejandro Lozano',
                    'role' => $settings['testi_2_role'] ?? 'Comprador Internacional en El Viso',
                    'stars' => 5,
                ],
                [
                    'quote' => $settings['testi_3_quote'] ?? 'La valoración IA fue sorprendentemente precisa comparada con la tasación de la entidad bancaria. Muy recomendables.',
                    'author' => $settings['testi_3_author'] ?? 'Carmen Gómez de la Serna',
                    'role' => $settings['testi_3_role'] ?? 'Propietaria en Chamberí',
                    'stars' => 5,
                ],
            ],
            'neighborhood_guide' => [
                [
                    'name' => $settings['zone_1_name'] ?? 'Barrio de Salamanca',
                    'badge' => $settings['zone_1_badge'] ?? 'Distrito Exclusivo',
                    'desc' => $settings['zone_1_desc'] ?? 'Milla de Oro, Ortega y Gasset, Serrano. 9.800 €/m²',
                    'image' => $settings['zone_1_image'] ?? 'https://images.unsplash.com/photo-1539037116277-4db20889f2d4?auto=format&fit=crop&w=800&q=80',
                ],
                [
                    'name' => $settings['zone_2_name'] ?? 'Chamberí · Almagro',
                    'badge' => $settings['zone_2_badge'] ?? 'Palacetes & Fincas Regias',
                    'desc' => $settings['zone_2_desc'] ?? 'Arquitectura clásica señorial, embajadas y galerías. 8.400 €/m²',
                    'image' => $settings['zone_2_image'] ?? 'https://images.unsplash.com/photo-1543783207-ec64e4d95325?auto=format&fit=crop&w=800&q=80',
                ],
                [
                    'name' => $settings['zone_3_name'] ?? 'El Viso & La Moraleja',
                    'badge' => $settings['zone_3_badge'] ?? 'Villas Privadas',
                    'desc' => $settings['zone_3_desc'] ?? 'Privacidad absoluta, jardines y seguridad perimetral. 10.500 €/m²',
                    'image' => $settings['zone_3_image'] ?? 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            'neighborhoods_grid' => [
                [
                    'name' => $settings['dist_1_name'] ?? 'Barrio de Salamanca',
                    'badge' => $settings['dist_1_badge'] ?? 'Milla de Oro & Embajadas',
                    'desc' => $settings['dist_1_desc'] ?? 'Diseñado en la segunda mitad del siglo XIX por el Marqués de Salamanca, este distrito representa el cénit del mercado inmobiliario español.',
                    'price' => $settings['dist_1_price'] ?? '10.200 €/m²',
                    'yield' => $settings['dist_1_yield'] ?? '3.8% - 4.5%',
                    'image' => $settings['dist_1_image'] ?? 'https://images.unsplash.com/photo-1539037116277-4db20889f2d4?auto=format&fit=crop&w=800&q=80',
                ],
                [
                    'name' => $settings['dist_2_name'] ?? 'Almagro & Chamberí',
                    'badge' => $settings['dist_2_badge'] ?? 'Aristocracia & Cultura',
                    'desc' => $settings['dist_2_desc'] ?? 'Conocido por sus antiguos palacetes y bulevares tranquilos, Almagro es una de las áreas más demandadas por familias de élite.',
                    'price' => $settings['dist_2_price'] ?? '8.800 €/m²',
                    'yield' => $settings['dist_2_yield'] ?? '4.1% - 4.9%',
                    'image' => $settings['dist_2_image'] ?? 'https://images.unsplash.com/photo-1543783207-ec64e4d95325?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            'valuation_guarantees' => [
                [
                    'title' => $settings['guar_1_title'] ?? 'Cruce Notarial Oficial',
                    'desc' => $settings['guar_1_desc'] ?? 'Algoritmo auditado contra precios reales de escrituración.',
                    'icon' => 'verified',
                ],
                [
                    'title' => $settings['guar_2_title'] ?? '100% Confidencial',
                    'desc' => $settings['guar_2_desc'] ?? 'Sin llamadas comerciales intrusivas ni publicación de datos.',
                    'icon' => 'lock',
                ],
                [
                    'title' => $settings['guar_3_title'] ?? 'Asesor Colegiado COAPI',
                    'desc' => $settings['guar_3_desc'] ?? 'Revisión presencial opcional por perito judicial inmobiliario.',
                    'icon' => 'support_agent',
                ],
            ],
            default => [],
        };
    }

    public function updatedUploadedLogoDark()
    {
        $this->validate(
            ['uploaded_logo_dark' => 'required|file|mimes:png,jpg,jpeg,webp,svg|max:2048'],
            [
                'uploaded_logo_dark.required' => 'Debes seleccionar un archivo.',
                'uploaded_logo_dark.file' => 'El archivo no es válido.',
                'uploaded_logo_dark.mimes' => 'El archivo debe ser una imagen válida (PNG, JPG, SVG o WebP).',
                'uploaded_logo_dark.max' => 'La imagen supera los 2 MB. Se recomienda comprimirla (idealmente menos de 500 KB) para agilizar la carga del portal.',
            ]
        );
        $path = $this->uploaded_logo_dark->store('branding', 'public');
        $this->logo_dark = asset('storage/' . $path);
        $this->uploaded_logo_dark = null;
        $this->logo_mode = 'image';
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchBrandUpdate();
        $this->dispatchFooterUpdate();
        session()->flash('brand_msg', 'Logo principal cargado correctamente');
    }

    public function updatedUploadedLogoLight()
    {
        $this->validate(
            ['uploaded_logo_light' => 'required|file|mimes:png,jpg,jpeg,webp,svg|max:2048'],
            [
                'uploaded_logo_light.required' => 'Debes seleccionar un archivo.',
                'uploaded_logo_light.file' => 'El archivo no es válido.',
                'uploaded_logo_light.mimes' => 'El archivo debe ser una imagen válida (PNG, JPG, SVG o WebP).',
                'uploaded_logo_light.max' => 'La imagen supera los 2 MB. Se recomienda comprimirla (idealmente menos de 500 KB) para agilizar la carga del portal.',
            ]
        );
        $path = $this->uploaded_logo_light->store('branding', 'public');
        $this->logo_light = asset('storage/' . $path);
        $this->uploaded_logo_light = null;
        $this->logo_mode = 'image';
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchBrandUpdate();
        $this->dispatchFooterUpdate();
        session()->flash('brand_msg', 'Logo alternativo cargado correctamente');
    }

    public function removeLogoDark(): void
    {
        $this->logo_dark = '';
        $this->uploaded_logo_dark = null;
        if (empty($this->logo_light)) {
            $this->logo_mode = 'typography';
        }
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchBrandUpdate();
        $this->dispatchFooterUpdate();
        session()->flash('brand_msg', 'Logo principal eliminado');
    }

    public function removeLogoLight(): void
    {
        $this->logo_light = '';
        $this->uploaded_logo_light = null;
        if (empty($this->logo_dark)) {
            $this->logo_mode = 'typography';
        }
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchBrandUpdate();
        $this->dispatchFooterUpdate();
        session()->flash('brand_msg', 'Logo alternativo eliminado');
    }

    public function updatedUploadedFavicon()
    {
        $this->validate(
            ['uploaded_favicon' => 'required|file|mimes:ico,png,svg|max:1024'],
            [
                'uploaded_favicon.required' => 'Debes seleccionar un archivo de favicon.',
                'uploaded_favicon.file' => 'El archivo no es válido.',
                'uploaded_favicon.mimes' => 'El favicon debe estar en formato .ico, .png o .svg.',
                'uploaded_favicon.max' => 'El favicon supera 1 MB. Para un favicon se aconseja un tamaño inferior a 100 KB.',
            ]
        );
        $path = $this->uploaded_favicon->store('branding', 'public');
        $this->favicon = asset('storage/' . $path);
        $this->uploaded_favicon = null;
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchBrandUpdate();
        session()->flash('brand_msg', 'Favicon cargado correctamente');
    }

    public function removeFavicon(): void
    {
        $this->favicon = '';
        $this->uploaded_favicon = null;
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchBrandUpdate();
        session()->flash('brand_msg', 'Favicon restablecido');
    }

    public function updatedFavicon(): void
    {
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        $this->dispatchBrandUpdate();
    }

    public function updatedUploadedOgImage()
    {
        $this->validate(
            ['uploaded_og_image' => 'required|file|mimes:png,jpg,jpeg,webp|max:3072'],
            [
                'uploaded_og_image.required' => 'Debes seleccionar un archivo.',
                'uploaded_og_image.file' => 'El archivo no es válido.',
                'uploaded_og_image.mimes' => 'El formato debe ser PNG, JPG o WebP.',
                'uploaded_og_image.max' => 'La imagen social supera los 3 MB. Se sugiere un archivo de menos de 1 MB (dimensión recomendada: 1200x630px).',
            ]
        );
        $path = $this->uploaded_og_image->store('branding', 'public');
        $this->og_image = asset('storage/' . $path);
        $this->uploaded_og_image = null;
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->recordHistoryState();
        session()->flash('seo_msg', 'Imagen social OpenGraph cargada correctamente');
    }

    public function updatedCustomCss()
    {
        $this->is_published = false;
        $this->allPagesSections[$this->preview_page] = $this->sections;
        $this->syncDraftState();
        $this->dispatch('update-custom-css', css: $this->custom_css);
        $this->recordHistoryState();
    }

    public function render()
    {
        return view('livewire.backoffice.live-customizer')->layout('layouts.customizer');
    }
}

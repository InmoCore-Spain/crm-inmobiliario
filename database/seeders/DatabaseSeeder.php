<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\Contact;
use App\Models\Deal;
use App\Models\Demand;
use App\Models\Domain;
use App\Models\Lead;
use App\Models\Property;
use App\Models\PropertyFeature;
use App\Models\PropertyImage;
use App\Models\PropertyVisit;
use App\Models\ThemeSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Superadmin (Plataforma SaaS)
        $superAdmin = User::create([
            'name' => 'Administrador Plataforma SaaS',
            'email' => 'admin@crm-inmobiliario.test',
            'password' => Hash::make('password'),
            'role' => 'superadmin',
            'phone' => '+34 910 000 000',
            'is_active' => true,
        ]);

        // 2. Agencia 1: Salamanca Luxury Real Estate (Madrid)
        $agencyMadrid = Agency::create([
            'name' => 'Salamanca & Chamberí Luxury Properties S.L.',
            'commercial_name' => 'Salamanca Luxury Real Estate',
            'slug' => 'salamanca',
            'cif_nif' => 'B-87654321',
            'email' => 'info@salamancaluxury.es',
            'phone' => '+34 915 780 120',
            'address' => 'Calle Velázquez 45, 1º Izquierda',
            'city' => 'Madrid',
            'province' => 'Madrid',
            'postal_code' => '28001',
            'plan' => 'enterprise',
            'subscription_status' => 'active',
            'default_commission_percentage' => 4.00,
            'is_active' => true,
        ]);

        Domain::create([
            'agency_id' => $agencyMadrid->id,
            'domain' => 'salamanca.crm-inmobiliario.test',
            'type' => 'subdomain',
            'is_verified' => true,
            'ssl_active' => true,
            'verified_at' => now(),
        ]);

        Domain::create([
            'agency_id' => $agencyMadrid->id,
            'domain' => 'crm-inmobiliario.test',
            'type' => 'custom',
            'is_verified' => true,
            'ssl_active' => true,
            'verified_at' => now(),
        ]);

        // Theme Setting para Agencia 1 (Plantilla Heritage & Luxury)
        ThemeSetting::create([
            'agency_id' => $agencyMadrid->id,
            'theme_preset' => 'heritage',
            'color_primary' => '#0F172A',
            'color_secondary' => '#334155',
            'color_accent' => '#C5A059',
            'color_surface' => '#FFFFFF',
            'color_surface_soft' => '#FBFBFA',
            'font_heading' => 'Playfair Display',
            'font_body' => 'Plus Jakarta Sans',
            'active_sections' => ThemeSetting::defaultSections(),
            'is_published' => true,
            'published_at' => now(),
        ]);

        // Usuarios de Agencia 1
        $directorMadrid = User::create([
            'agency_id' => $agencyMadrid->id,
            'name' => 'Ignacio de la Riva',
            'email' => 'director@salamancaluxury.es',
            'password' => Hash::make('password'),
            'role' => 'agency_director',
            'phone' => '+34 600 112 233',
            'is_active' => true,
        ]);

        $agentCarmen = User::create([
            'agency_id' => $agencyMadrid->id,
            'name' => 'Carmen Sanz Bermúdez',
            'email' => 'carmen.sanz@salamancaluxury.es',
            'password' => Hash::make('password'),
            'role' => 'agent',
            'phone' => '+34 611 445 566',
            'is_active' => true,
        ]);

        $agentJavier = User::create([
            'agency_id' => $agencyMadrid->id,
            'name' => 'Javier Molina Castro',
            'email' => 'javier.molina@salamancaluxury.es',
            'password' => Hash::make('password'),
            'role' => 'agent',
            'phone' => '+34 622 778 899',
            'is_active' => true,
        ]);

        // 3. Propiedades de Agencia 1 (Mercado Prime Madrid)
        $propSerrano = Property::create([
            'agency_id' => $agencyMadrid->id,
            'agent_id' => $agentCarmen->id,
            'reference' => 'SLM-201',
            'cadastral_reference' => '9872023VH5797S0001WX',
            'title' => 'Ático Señorial con Terraza Panorámica en Calle Serrano',
            'slug' => 'atico-senorial-terraza-calle-serrano-madrid',
            'description' => 'Excepcional ático señorial situado en la milla de oro del Barrio de Salamanca. Techos altos de 3.20 metros con molduras originales restauradas, gran salón comedor con chimenea francesa de mármol y acceso directo a magnífica terraza de 45 m² con orientación sur. Finca clásica de 1928 con paso de carruajes, portal representativo, ascensor de época y servicio de portería física.',
            'property_type' => 'atico',
            'operation_type' => 'venta',
            'status' => 'disponible',
            'price' => 2450000.00,
            'original_price' => 2600000.00,
            'community_fee_monthly' => 380.00,
            'ibi_annual' => 1850.00,
            'agency_fee_percentage' => 4.00,
            'energy_certificate_rating' => 'C',
            'energy_emissions' => 28.50,
            'energy_consumption' => 112.30,
            'is_exclusive' => true,
            'exclusive_expires_at' => now()->addMonths(6),
            'registry_number' => 'Reg. Propiedad Nº 5 Madrid, Tomo 2104, Libro 342, Folio 89, Finca 14502',
            'built_meters' => 240,
            'usable_meters' => 210,
            'plot_meters' => null,
            'bedrooms' => 3,
            'bathrooms' => 3,
            'floor' => '6º Ático',
            'has_elevator' => true,
            'has_terrace' => true,
            'has_parking' => true,
            'has_storage_room' => true,
            'has_air_conditioning' => true,
            'year_built' => 1928,
            'conservation_status' => 'muy_bueno',
            'address' => 'Calle Serrano',
            'street_number' => '52',
            'neighborhood' => 'Salamanca - Castellana',
            'district' => 'Salamanca',
            'city' => 'Madrid',
            'province' => 'Madrid',
            'postal_code' => '28001',
            'latitude' => 40.428512,
            'longitude' => -3.687214,
            'is_featured' => true,
            'is_public' => true,
        ]);

        PropertyImage::create([
            'property_id' => $propSerrano->id,
            'url' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80',
            'title' => 'Salón principal con terraza panorámica',
            'order' => 1,
            'is_main' => true,
        ]);
        PropertyImage::create([
            'property_id' => $propSerrano->id,
            'url' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1200&q=80',
            'title' => 'Terraza privada con vistas despejadas',
            'order' => 2,
            'is_main' => false,
        ]);
        PropertyImage::create([
            'property_id' => $propSerrano->id,
            'url' => 'https://images.unsplash.com/photo-1600566753376-12c8ab7fb75b?auto=format&fit=crop&w=1200&q=80',
            'title' => 'Dormitorio principal en suite',
            'order' => 3,
            'is_main' => false,
        ]);

        PropertyFeature::create(['property_id' => $propSerrano->id, 'category' => 'calidades', 'feature_key' => 'techos_altos_3_2m', 'value' => 'Techos de 3.20m con molduras']);
        PropertyFeature::create(['property_id' => $propSerrano->id, 'category' => 'calidades', 'feature_key' => 'chimenea_francesa', 'value' => 'Chimenea de mármol']);
        PropertyFeature::create(['property_id' => $propSerrano->id, 'category' => 'equipamiento', 'feature_key' => 'portero_fisico', 'value' => 'Conserjería 24h']);
        PropertyFeature::create(['property_id' => $propSerrano->id, 'category' => 'exterior', 'feature_key' => 'terraza_45m', 'value' => 'Terraza 45 m² orientación sur']);

        $propAlmagro = Property::create([
            'agency_id' => $agencyMadrid->id,
            'agent_id' => $agentJavier->id,
            'reference' => 'CHB-108',
            'cadastral_reference' => '8213904VK4781C0012LK',
            'title' => 'Piso Clásico Reformado con Balcones Señoriales en Almagro',
            'slug' => 'piso-clasico-reformado-almagro-chamberi-madrid',
            'description' => 'Elegante vivienda señorial totalmente reformada con acabados de máximo lujo en la calle Almagro. 4 amplios dormitorios en suite, tres balcones a la calle con forja decimonónica, cocina de diseño con isla central y electrodomésticos Gaggenau. Calefacción central por suelo radiante y aire acondicionado por conductos zonificado.',
            'property_type' => 'piso',
            'operation_type' => 'venta',
            'status' => 'disponible',
            'price' => 1780000.00,
            'original_price' => 1850000.00,
            'community_fee_monthly' => 290.00,
            'ibi_annual' => 1340.00,
            'agency_fee_percentage' => 4.00,
            'energy_certificate_rating' => 'B',
            'energy_emissions' => 19.20,
            'energy_consumption' => 84.10,
            'is_exclusive' => true,
            'built_meters' => 195,
            'usable_meters' => 175,
            'bedrooms' => 4,
            'bathrooms' => 3,
            'floor' => '3º Exterior',
            'has_elevator' => true,
            'has_terrace' => false,
            'has_parking' => true,
            'has_air_conditioning' => true,
            'year_built' => 1935,
            'conservation_status' => 'a_estrenar',
            'address' => 'Calle de Almagro',
            'street_number' => '14',
            'neighborhood' => 'Almagro',
            'district' => 'Chamberí',
            'city' => 'Madrid',
            'province' => 'Madrid',
            'postal_code' => '28010',
            'latitude' => 40.431200,
            'longitude' => -3.693400,
            'is_featured' => true,
            'is_public' => true,
        ]);

        PropertyImage::create([
            'property_id' => $propAlmagro->id,
            'url' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1200&q=80',
            'title' => 'Salón con balcones a la calle Almagro',
            'order' => 1,
            'is_main' => true,
        ]);
        PropertyImage::create([
            'property_id' => $propAlmagro->id,
            'url' => 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1200&q=80',
            'title' => 'Cocina con isla y zona de comedor',
            'order' => 2,
            'is_main' => false,
        ]);

        $propHabana = Property::create([
            'agency_id' => $agencyMadrid->id,
            'agent_id' => $agentCarmen->id,
            'reference' => 'VIS-405',
            'cadastral_reference' => '7102948VK3770D0005TR',
            'title' => 'Villa Urbana con Jardín y Piscina Privada en El Viso',
            'slug' => 'villa-urbana-jardin-piscina-el-viso-madrid',
            'description' => 'Exclusivo chalet independiente en la colonia de El Viso, la zona residencial unifamiliar más cotizada de Madrid. Parcela ajardinada de 600 m² con piscina desbordante climatizada, porche de verano con barbacoa, 5 dormitorios en suite, zona de servicio independiente y garaje cerrado para 3 vehículos de gran tamaño.',
            'property_type' => 'chalet',
            'operation_type' => 'venta',
            'status' => 'disponible',
            'price' => 3900000.00,
            'community_fee_monthly' => 120.00,
            'ibi_annual' => 3200.00,
            'energy_certificate_rating' => 'A',
            'built_meters' => 420,
            'usable_meters' => 380,
            'plot_meters' => 600,
            'bedrooms' => 5,
            'bathrooms' => 5,
            'has_swimming_pool' => true,
            'has_parking' => true,
            'has_terrace' => true,
            'year_built' => 2018,
            'conservation_status' => 'muy_bueno',
            'address' => 'Paseo de la Habana',
            'street_number' => '88',
            'neighborhood' => 'El Viso',
            'district' => 'Chamartín',
            'city' => 'Madrid',
            'province' => 'Madrid',
            'postal_code' => '28036',
            'is_featured' => true,
            'is_public' => true,
        ]);

        PropertyImage::create([
            'property_id' => $propHabana->id,
            'url' => 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=1200&q=80',
            'title' => 'Fachada exterior con jardín y piscina',
            'order' => 1,
            'is_main' => true,
        ]);

        // 4. Contactos y Demandas
        $contactMendoza = Contact::create([
            'agency_id' => $agencyMadrid->id,
            'assigned_agent_id' => $agentCarmen->id,
            'type' => 'inversor',
            'first_name' => 'Gonzalo',
            'last_name' => 'de Mendoza y Carvajal',
            'email' => 'gonzalo.mendoza@mendozacapital.es',
            'phone' => '+34 688 221 144',
            'dni_nie_cif' => '05432198K',
            'source' => 'Recomendado por cliente',
            'budget_max' => 3500000.00,
            'notes' => 'Inversor privado busca ático señorial con terraza en Salamanca o Almagro. Pago al contado.',
        ]);

        Demand::create([
            'agency_id' => $agencyMadrid->id,
            'contact_id' => $contactMendoza->id,
            'assigned_agent_id' => $agentCarmen->id,
            'operation_type' => 'venta',
            'property_types' => ['atico', 'piso'],
            'preferred_locations' => ['Salamanca', 'Almagro', 'Chamberí'],
            'min_price' => 1800000.00,
            'max_price' => 3500000.00,
            'min_bedrooms' => 3,
            'min_bathrooms' => 3,
            'min_meters' => 200,
            'requires_elevator' => true,
            'requires_terrace' => true,
            'requires_parking' => true,
            'status' => 'activa',
            'matched_properties_count' => 2,
        ]);

        $contactValdes = Contact::create([
            'agency_id' => $agencyMadrid->id,
            'assigned_agent_id' => $agentJavier->id,
            'type' => 'comprador',
            'first_name' => 'Elena',
            'last_name' => 'Valdés Rivas',
            'email' => 'elena.valdes@hospitalmadrid.es',
            'phone' => '+34 677 334 455',
            'dni_nie_cif' => '50987612M',
            'source' => 'Web Propia',
            'budget_max' => 2000000.00,
            'notes' => 'Médico especialista busca piso de 3-4 dormitorios exterior en Chamberí.',
        ]);

        Demand::create([
            'agency_id' => $agencyMadrid->id,
            'contact_id' => $contactValdes->id,
            'assigned_agent_id' => $agentJavier->id,
            'operation_type' => 'venta',
            'property_types' => ['piso'],
            'preferred_locations' => ['Chamberí', 'Almagro', 'Trafalgar'],
            'min_price' => 1400000.00,
            'max_price' => 2000000.00,
            'min_bedrooms' => 3,
            'min_bathrooms' => 2,
            'min_meters' => 160,
            'requires_elevator' => true,
            'status' => 'activa',
            'matched_properties_count' => 1,
        ]);

        // 5. Leads
        $lead1 = Lead::create([
            'agency_id' => $agencyMadrid->id,
            'assigned_agent_id' => $agentCarmen->id,
            'contact_id' => $contactMendoza->id,
            'property_id' => $propSerrano->id,
            'name' => 'Gonzalo de Mendoza',
            'email' => 'gonzalo.mendoza@mendozacapital.es',
            'phone' => '+34 688 221 144',
            'origin' => 'web_portal',
            'message' => 'Solicito dossier notarial y visita privada para el ático de Serrano.',
            'status' => 'convertido',
        ]);

        $lead2 = Lead::create([
            'agency_id' => $agencyMadrid->id,
            'assigned_agent_id' => $agentJavier->id,
            'contact_id' => $contactValdes->id,
            'property_id' => $propAlmagro->id,
            'name' => 'Elena Valdés',
            'email' => 'elena.valdes@hospitalmadrid.es',
            'phone' => '+34 677 334 455',
            'origin' => 'web_portal',
            'message' => 'Me interesa concertar visita para el piso de Almagro.',
            'status' => 'convertido',
        ]);

        // 6. Embudo Comercial Inmobiliario (Deals / Kanban)
        Deal::create([
            'agency_id' => $agencyMadrid->id,
            'lead_id' => $lead1->id,
            'contact_id' => $contactMendoza->id,
            'property_id' => $propSerrano->id,
            'assigned_agent_id' => $agentCarmen->id,
            'title' => 'Venta Ático Serrano 52 - Familia Mendoza',
            'stage' => 'contrato_arras',
            'stage_order' => 1,
            'estimated_value' => 2450000.00,
            'estimated_commission' => 98000.00, // 4% de honorarios
            'expected_close_date' => now()->addDays(20),
            'deposit_amount' => 50000.00, // Señal de reserva
            'arras_amount' => 245000.00, // 10% de arras penitenciales
            'notary_office' => 'Notaría García-Trevijano (Calle Velázquez)',
        ]);

        Deal::create([
            'agency_id' => $agencyMadrid->id,
            'lead_id' => $lead2->id,
            'contact_id' => $contactValdes->id,
            'property_id' => $propAlmagro->id,
            'assigned_agent_id' => $agentJavier->id,
            'title' => 'Compra Piso Almagro 14 - Dra. Valdés',
            'stage' => 'visita_concertada',
            'stage_order' => 2,
            'estimated_value' => 1780000.00,
            'estimated_commission' => 71200.00,
            'expected_close_date' => now()->addDays(45),
        ]);

        Deal::create([
            'agency_id' => $agencyMadrid->id,
            'contact_id' => $contactMendoza->id,
            'property_id' => $propHabana->id,
            'assigned_agent_id' => $agentCarmen->id,
            'title' => 'Interés Villa El Viso - Inversiones Mendoza',
            'stage' => 'calificado',
            'stage_order' => 3,
            'estimated_value' => 3900000.00,
            'estimated_commission' => 156000.00,
            'expected_close_date' => now()->addDays(60),
        ]);

        // 7. Agenda de Visitas
        PropertyVisit::create([
            'agency_id' => $agencyMadrid->id,
            'property_id' => $propSerrano->id,
            'contact_id' => $contactMendoza->id,
            'agent_id' => $agentCarmen->id,
            'scheduled_at' => now()->subDays(3)->setTime(12, 0),
            'status' => 'realizada',
            'interest_level' => 'muy_alto',
            'feedback' => 'El cliente quedó fascinado con la luz y la terraza. Procedió a firmar propuesta.',
            'visit_sheet_signed' => true,
        ]);

        PropertyVisit::create([
            'agency_id' => $agencyMadrid->id,
            'property_id' => $propAlmagro->id,
            'contact_id' => $contactValdes->id,
            'agent_id' => $agentJavier->id,
            'scheduled_at' => now()->addDays(2)->setTime(17, 30),
            'status' => 'programada',
            'interest_level' => 'alto',
            'feedback' => 'Primera visita para conocer distribución y reforma.',
            'visit_sheet_signed' => false,
        ]);
    }
}

<?php

namespace App\Http\Middleware;

use App\Services\TenantManager;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        $tenantManager = app(TenantManager::class);

        if (Schema::hasTable('agencies')) {
            $host = $request->getHost();
            $agency = null;

            // 1. Check custom domain
            if (Schema::hasTable('domains')) {
                $domainRecord = \Illuminate\Support\Facades\DB::table('domains')
                    ->where('domain', $host)
                    ->where('is_verified', true)
                    ->first();

                if ($domainRecord) {
                    $agency = \App\Models\Agency::find($domainRecord->agency_id);
                }
            }

            // 2. Check subdomain resolution
            if (! $agency) {
                $baseDomains = ['crm-inmobiliario.test', 'inmoespana.cloud', 'localhost'];
                $subdomain = null;

                foreach ($baseDomains as $baseDomain) {
                    if (str_ends_with($host, $baseDomain) && $host !== $baseDomain) {
                        $parts = explode('.', str_replace(".{$baseDomain}", '', $host));
                        $subdomain = end($parts);
                        break;
                    }
                }

                if ($subdomain) {
                    $agency = \App\Models\Agency::where('slug', $subdomain)->first();
                }
            }

            // 3. Fallback for local development
            if (! $agency && app()->environment('local')) {
                $agency = \App\Models\Agency::first();
            }

            if ($agency) {
                $tenantManager->setAgency($agency);
                $theme = $agency->themeSetting;

                // Sincronizar con el borrador activo si viene del Live Customizer o si es el admin de la agencia
                if (\App\Models\ThemeSetting::isDraftContext($agency->id) && cache()->has("customizer_draft_{$agency->id}")) {
                    $draft = cache()->get("customizer_draft_{$agency->id}");
                    if ($theme) {
                        $theme->forceFill($draft);
                    } else {
                        $theme = new \App\Models\ThemeSetting(array_merge(['agency_id' => $agency->id], $draft));
                    }
                    if (!empty($draft['commercial_name'])) {
                        $agency->commercial_name = $draft['commercial_name'];
                    }
                    if (!empty($draft['cif_nif'])) {
                        $agency->cif_nif = $draft['cif_nif'];
                    }
                    $agency->setRelation('themeSetting', $theme);
                }

                // Allow testing presets via ?preset=... (solo fuera del personalizador)
                if (! $request->has('customizer') && $request->has('preset')) {
                    $presetParam = $request->get('preset');
                    if (in_array($presetParam, ['heritage', 'modern', 'mediterranean', 'corporate', 'urban', 'rustic'])) {
                        $presetConfigs = [
                            'heritage' => [
                                'theme_preset' => 'heritage',
                                'color_primary' => '#0F172A',
                                'color_secondary' => '#334155',
                                'color_accent' => '#C5A059',
                                'color_surface' => '#FFFFFF',
                                'color_surface_soft' => '#FBFBFA',
                                'font_heading' => 'Playfair Display',
                                'font_body' => 'Plus Jakarta Sans',
                            ],
                            'modern' => [
                                'theme_preset' => 'modern',
                                'color_primary' => '#111827',
                                'color_secondary' => '#4B5563',
                                'color_accent' => '#3B82F6',
                                'color_surface' => '#FFFFFF',
                                'color_surface_soft' => '#F3F4F6',
                                'font_heading' => 'Plus Jakarta Sans',
                                'font_body' => 'Inter',
                            ],
                            'mediterranean' => [
                                'theme_preset' => 'mediterranean',
                                'color_primary' => '#0F4C5C',
                                'color_secondary' => '#2D6A4F',
                                'color_accent' => '#E07A5F',
                                'color_surface' => '#FFFCF7',
                                'color_surface_soft' => '#F4EAD4',
                                'font_heading' => 'Outfit',
                                'font_body' => 'Outfit',
                            ],
                            'corporate' => [
                                'theme_preset' => 'corporate',
                                'color_primary' => '#0B2545',
                                'color_secondary' => '#134074',
                                'color_accent' => '#007EA7',
                                'color_surface' => '#FFFFFF',
                                'color_surface_soft' => '#EEF4F8',
                                'font_heading' => 'Space Grotesk',
                                'font_body' => 'Inter',
                            ],
                            'urban' => [
                                'theme_preset' => 'urban',
                                'color_primary' => '#1E293B',
                                'color_secondary' => '#475569',
                                'color_accent' => '#2563EB',
                                'color_surface' => '#FFFFFF',
                                'color_surface_soft' => '#F8FAFC',
                                'font_heading' => 'Plus Jakarta Sans',
                                'font_body' => 'Inter',
                            ],
                            'rustic' => [
                                'theme_preset' => 'rustic',
                                'color_primary' => '#3D2B1F',
                                'color_secondary' => '#5C4033',
                                'color_accent' => '#936639',
                                'color_surface' => '#FAF6EE',
                                'color_surface_soft' => '#F0EAD6',
                                'font_heading' => 'Cormorant Garamond',
                                'font_body' => 'Lora',
                            ],
                        ];

                        if ($theme) {
                            $theme->fill($presetConfigs[$presetParam]);
                        }
                    }
                }

                View::share('currentAgency', $agency);
                View::share('themeSetting', $theme);
            }
        }

        return $next($request);
    }
}

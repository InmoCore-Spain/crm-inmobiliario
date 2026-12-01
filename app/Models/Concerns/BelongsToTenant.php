<?php

namespace App\Models\Concerns;

use App\Models\Scopes\TenantScope;
use App\Services\TenantManager;

trait BelongsToTenant
{
    public static function bootBelongsToTenant(): void
    {
        static::addGlobalScope(new TenantScope());

        static::creating(function ($model) {
            $tenantManager = app(TenantManager::class);

            if (! $model->agency_id && $tenantManager->hasAgency()) {
                $model->agency_id = $tenantManager->agencyId();
            }
        });
    }

    public function agency()
    {
        return $this->belongsTo(\App\Models\Agency::class);
    }
}


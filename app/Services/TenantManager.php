<?php

namespace App\Services;

class TenantManager
{
    protected mixed $agency = null;

    public function setAgency(mixed $agency): void
    {
        $this->agency = $agency;
    }

    public function getAgency(): mixed
    {
        return $this->agency;
    }

    public function hasAgency(): bool
    {
        return $this->agency !== null;
    }

    public function agencyId(): ?int
    {
        return $this->agency?->id;
    }
}


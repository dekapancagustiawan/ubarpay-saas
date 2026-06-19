<?php

namespace App\Services;

use App\Models\Apotek;

class ApotekContext
{
    protected ?Apotek $activeApotek = null;

    public function setApotek(Apotek $apotek): void
    {
        $this->activeApotek = $apotek;
    }

    public function getApotek(): ?Apotek
    {
        return $this->activeApotek;
    }

    public function getApotekId(): ?int
    {
        return $this->activeApotek?->id;
    }

    public function hasApotek(): bool
    {
        return $this->activeApotek !== null;
    }
}

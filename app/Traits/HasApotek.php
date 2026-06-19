<?php

namespace App\Traits;

use App\Models\Apotek;
use App\Services\ApotekContext;
use Illuminate\Database\Eloquent\Builder;

trait HasApotek
{
    protected static function bootHasApotek()
    {
        static::creating(function ($model) {
            if (empty($model->apotek_id)) {
                $model->apotek_id = app(ApotekContext::class)->getApotekId() ?? 1;
            }
        });

        static::addGlobalScope('apotek', function (Builder $builder) {
            $context = app(ApotekContext::class);
            if ($context->hasApotek()) {
                $builder->where($builder->getQuery()->from . '.apotek_id', $context->getApotekId());
            }
        });
    }

    public function apotek()
    {
        return $this->belongsTo(Apotek::class);
    }
}

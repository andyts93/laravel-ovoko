<?php

namespace Andyts93\LaravelOvoko\Traits;

use Illuminate\Database\Eloquent\Relations\MorphOne;

trait OvokoCar
{
    public function ovokoCar(): MorphOne
    {
        return $this->morphOne(\Andyts93\LaravelOvoko\Models\OvokoCar::class, 'ovokable');
    }
}

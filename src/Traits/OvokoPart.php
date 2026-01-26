<?php

namespace Andyts93\LaravelOvoko\Traits;

use Illuminate\Database\Eloquent\Relations\MorphOne;

trait OvokoPart
{
    public function ovokoPart(): MorphOne
    {
        return $this->morphOne(\Andyts93\LaravelOvoko\Models\OvokoPart::class, 'ovokable');
    }
}

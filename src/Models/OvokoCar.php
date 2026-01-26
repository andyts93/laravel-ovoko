<?php

namespace Andyts93\LaravelOvoko\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class OvokoCar extends Model
{
    protected $guarded = [];

    public function ovokable(): MorphTo
    {
        return $this->morphTo();
    }
}

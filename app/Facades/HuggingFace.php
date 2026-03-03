<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static embedding($model, $inputs)
 */
class HuggingFace extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'huggingface';
    }
}

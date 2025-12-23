<?php

namespace Nawasara\Wago\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Nawasara\Wago\Wago
 */
class Wago extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Nawasara\Wago\Wago::class;
    }
}

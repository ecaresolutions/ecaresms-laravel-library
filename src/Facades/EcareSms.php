<?php

namespace EcareSms\Facades;

use Illuminate\Support\Facades\Facade;

class EcareSms extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'ecaresms';
    }
}

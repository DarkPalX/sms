<?php

namespace Facades\App\Helpers;

use Illuminate\Support\Facades\Facade;

/**
 * @see \App\Helpers\ListingHelper
 */
class ListingHelper extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'App\Helpers\ListingHelper';
    }
}

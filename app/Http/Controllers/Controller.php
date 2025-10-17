<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;

/**
 * Base Controller Class
 * 
 * Provides common functionality for all controllers
 */
abstract class Controller extends BaseController
{
    /**
     * Create a new controller instance
     */
    public function __construct()
    {
        //
    }
}

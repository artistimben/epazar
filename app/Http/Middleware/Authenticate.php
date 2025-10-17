<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if ($request->expectsJson()) {
            return null;
        }

        // Redirect to appropriate login based on the route
        if ($request->is('admin/*')) {
            return route('admin.login');
        }

        if ($request->is('satici/*')) {
            return route('vendor.login');
        }

        // Default to customer login
        return route('customer.login');
    }
}

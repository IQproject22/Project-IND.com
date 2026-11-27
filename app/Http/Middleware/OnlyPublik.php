<?php

namespace App\Http\Middleware;

use Closure;

class OnlyPublik
{
    public function handle($request, Closure $next)
    {
        // Since this is for public access, we just proceed
        return $next($request);
    }
}


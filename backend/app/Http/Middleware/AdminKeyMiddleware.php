<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminKeyMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $key = (string) $request->query('key', '');

        if ($key === '' || $key !== (string) config('app.admin_key')) {
            abort(403, 'Forbidden');
        }

        return $next($request);
    }
}

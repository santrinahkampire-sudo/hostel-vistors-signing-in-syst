<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Only lets users with one of the allowed roles continue.
// Used in routes/web.php like this:  RoleMiddleware::class . ':guard'
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!in_array($request->user()->role, $roles)) {
            abort(403, 'You are not allowed to open this page.');
        }

        return $next($request);
    }
}

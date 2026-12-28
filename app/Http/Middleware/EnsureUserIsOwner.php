<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsOwner
{
    /**
     * Allow only the portfolio owner to continue.
     */
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->is_owner, 403, 'Only the portfolio owner can open this page.');

        return $next($request);
    }
}

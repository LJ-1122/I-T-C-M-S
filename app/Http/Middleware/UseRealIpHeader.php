<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UseRealIpHeader
{
    /**
     * Laravel reads the client IP from X-Forwarded-For only, so copy it there
     * from X-Real-IP. This must run before TrustProxies, and is safe only
     * behind a proxy that overwrites X-Real-IP. See docs/PRODUCTION.md.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $ip = $request->headers->get('X-Real-IP');

        if (filter_var($ip, FILTER_VALIDATE_IP) !== false) {
            $request->headers->set('X-Forwarded-For', $ip);
        }

        return $next($request);
    }
}

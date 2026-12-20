<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class TrustProxies extends Middleware
{
    /**
     * Trust reverse proxies and tunnels (Docker bridge, Nginx, Cloudflare Tunnel).
     *
     * @var array<int, string>|string|null
     */
    protected $proxies = '*';

    /**
     * The headers that should be used to detect proxies.
     *
     * @var int
     */
    protected $headers =
        Request::HEADER_X_FORWARDED_FOR |
        Request::HEADER_X_FORWARDED_HOST |
        Request::HEADER_X_FORWARDED_PORT |
        Request::HEADER_X_FORWARDED_PROTO |
        Request::HEADER_X_FORWARDED_AWS_ELB;

    public function handle(Request $request, Closure $next)
    {
        $cfVisitor = (string) $request->header('CF-Visitor', '');
        if (
            str_contains($cfVisitor, '"https"') ||
            strtolower((string) $request->header('X-Forwarded-Ssl', '')) === 'on'
        ) {
            $request->headers->set('X-Forwarded-Proto', 'https');
        }

        $request::setTrustedProxies([], $this->getTrustedHeaderNames());
        $this->setTrustedProxyIpAddresses($request);

        URL::forceScheme($request->isSecure() ? 'https' : null);

        return $next($request);
    }
}

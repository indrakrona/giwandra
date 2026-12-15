<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Staging only: asks for a shared password (HTTP basic auth) on every page when
 * STAGING_AUTH_PASSWORD is set, and tells search engines not to index when
 * GIWANDRA_NOINDEX is on. Leave both unset in production.
 */
class StagingLock
{
    public function handle(Request $request, Closure $next): Response
    {
        $password = (string) config('app.staging_auth.password');
        if ($password !== '' && ! $request->is('up', 'healthcheck')) {
            $user = (string) config('app.staging_auth.user');
            if (! hash_equals($user, (string) $request->getUser()) || ! hash_equals($password, (string) $request->getPassword())) {
                return response('Giwandra Capital staging: sign in to continue.', 401, ['WWW-Authenticate' => 'Basic realm="Giwandra staging", charset="UTF-8"']);
            }
        }

        $response = $next($request);
        if (config('app.noindex')) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }
}

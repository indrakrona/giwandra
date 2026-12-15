<?php

namespace App\Http\Middleware;

use App\Models\PageView;
use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Built-in, cookieless analytics. Stores the path, referring site, UTM tags
 * and device type. Visitors are counted with a hash of IP + browser + the day
 * + the app key, which changes daily and cannot be reversed; the IP is never stored.
 */
class TrackPageView
{
    private const BOTS = '/bot|crawl|spider|slurp|facebookexternalhit|preview|headless|lighthouse|curl|wget|python|httpclient|monitor/i';

    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        try {
            if ($request->method() !== 'GET' || $response->getStatusCode() !== 200 || auth()->check()) {
                return;
            }
            $ua = (string) $request->userAgent();
            if ($ua === '' || preg_match(self::BOTS, $ua) || $request->header('Purpose') === 'prefetch' || ! Setting::get('analytics_builtin', true)) {
                return;
            }
            $ref = parse_url((string) $request->headers->get('referer'), PHP_URL_HOST);
            if ($ref === $request->getHost()) {
                $ref = null;
            }
            PageView::create([
                'path' => '/'.ltrim($request->path(), '/'),
                'referrer_host' => $ref ? preg_replace('/^www\./', '', $ref) : null,
                'utm_source' => substr((string) $request->query('utm_source'), 0, 100) ?: null,
                'utm_medium' => substr((string) $request->query('utm_medium'), 0, 100) ?: null,
                'utm_campaign' => substr((string) $request->query('utm_campaign'), 0, 100) ?: null,
                'device' => preg_match('/Mobi|Android|iPhone/i', $ua) ? 'mobile' : (preg_match('/iPad|Tablet/i', $ua) ? 'tablet' : 'desktop'),
                'visitor' => substr(hash('sha256', now()->toDateString().'|'.$request->ip().'|'.$ua.'|'.config('app.key')), 0, 32),
                'created_at' => now(),
            ]);
        } catch (\Throwable) {
            // Analytics must never break the site.
        }
    }
}

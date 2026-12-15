<?php

namespace App\Http\Middleware;

use App\Support\PageCache;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/**
 * Serves pages to visitors from cache. Any save in the CMS clears it.
 * Pages with forms (CSRF tokens), flash messages or a signed-in editor are never cached.
 */
class CachePage
{
    public function handle(Request $request, Closure $next): Response
    {
        $cacheable = $request->isMethod('GET') && ! auth()->check() && ! $request->session()->has('errors')
            && ! $request->session()->has('sent') && ! $request->session()->hasOldInput();

        if (! $cacheable) {
            return $next($request);
        }

        $key = PageCache::key($request->fullUrl());
        if ($html = Cache::get($key)) {
            return response($html, 200, ['Content-Type' => 'text/html; charset=UTF-8', 'X-Page-Cache' => 'HIT']);
        }

        $response = $next($request);
        $content = $response->getContent();
        if ($response->getStatusCode() === 200 && is_string($content) && ! str_contains($content, 'name="_token"')) {
            Cache::put($key, $content, now()->addDay());
            $response->headers->set('X-Page-Cache', 'MISS');
        }

        return $response;
    }
}

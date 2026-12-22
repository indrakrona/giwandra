@php
    $s = $site['settings'];
    $pageTitle = $fullTitle ?? (isset($title) && $title ? $title.$site['title_suffix'] : $site['name'].' · '.$site['tagline']);
    $metaDescription = ($description ?? null) ?: $site['seo_description'];
    $shareImage = media_url(($ogImage ?? null) ?: $site['og_image']);
    $canonicalUrl = $canonical ?? url()->current();
    $robots = (($noindex ?? false) || config('app.noindex') || ! ($s['allow_indexing'] ?? true)) ? 'noindex, nofollow' : 'index, follow, max-image-preview:large';

    $org = array_filter([
        '@type' => 'Organization',
        '@id' => url('/').'#organization',
        'name' => $site['name'],
        'legalName' => $site['legal_name'],
        'url' => url('/'),
        'logo' => asset('images/brand/giwandra-mark.svg'),
        'description' => $site['seo_description'],
        'email' => $site['email'],
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'The Plaza Office Tower, Level 7, Jl. M.H. Thamrin Kav. 28–30', 'addressLocality' => 'Jakarta Pusat', 'postalCode' => '10350', 'addressCountry' => 'ID'],
        'sameAs' => array_values(array_filter([$site['linkedin'], $site['instagram']], fn ($u) => $u && ! str_contains($u, '['))),
        'subOrganization' => collect($site['companies'])->map(fn ($c) => ['@type' => 'Organization', 'name' => $c['name'], 'url' => $c['url']])->all(),
    ]);
    $graph = [$org, ['@type' => 'WebSite', '@id' => url('/').'#website', 'url' => url('/'), 'name' => $site['name'], 'publisher' => ['@id' => url('/').'#organization'], 'inLanguage' => 'en']];
    if (! empty($breadcrumb)) {
        $items = array_merge([['Home', url('/')]], $breadcrumb);
        $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => collect($items)->values()->map(fn ($b, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $b[0], 'item' => $b[1]])->all()];
    }
    if (! empty($faq)) {
        $graph[] = ['@type' => 'FAQPage', 'mainEntity' => collect($faq)->map(fn ($q) => ['@type' => 'Question', 'name' => $q['question'] ?? '', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q['answer'] ?? '']])->all()];
    }
    if (! empty($schema)) {
        $graph[] = $schema;
    }

    $tags = array_filter([
        'ga4' => $s['ga4_id'] ?? null,
        'gtm' => $s['gtm_id'] ?? null,
        'clarity' => $s['clarity_id'] ?? null,
        'meta' => $s['meta_pixel_id'] ?? null,
        'linkedin' => $s['linkedin_partner_id'] ?? null,
        'tiktok' => $s['tiktok_pixel_id'] ?? null,
    ]);
    $hasCustom = filled($s['head_scripts'] ?? null) || filled($s['body_scripts'] ?? null);
    $showBanner = ($s['cookie_banner'] ?? true);
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="robots" content="{{ $robots }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta property="og:site_name" content="{{ $site['name'] }}">
    <meta property="og:type" content="{{ $ogType ?? 'website' }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    @if ($shareImage)<meta property="og:image" content="{{ $shareImage }}">@endif
    <meta property="og:locale" content="en_US">
    <meta name="twitter:card" content="summary_large_image">
    @if (!empty($s['google_verification']))<meta name="google-site-verification" content="{{ $s['google_verification'] }}">@endif
    @if (!empty($s['bing_verification']))<meta name="msvalidate.01" content="{{ $s['bing_verification'] }}">@endif
    <meta name="theme-color" content="#0E2240">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="alternate" type="text/plain" title="LLM summary" href="{{ url('llms.txt') }}">
    <link rel="sitemap" type="application/xml" href="{{ route('sitemap') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@600&family=Space+Grotesk:wght@500;600&display=swap">
    <link rel="stylesheet" href="{{ asset('css/giwandra.css') }}?v=9">
    <script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    <script>
        {{-- Google Consent Mode v2: everything denied until the visitor chooses. --}}
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('consent', 'default', {ad_storage:'denied', ad_user_data:'denied', ad_personalization:'denied', analytics_storage:'denied', wait_for_update: 500});
        window.GW_TAGS = @json($tags);
    </script>
    @if (filled($s['head_scripts'] ?? null))<template id="gw-custom-head">{!! $s['head_scripts'] !!}</template>@endif
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>

    <header class="site-header">
        <div class="container site-header__inner">
            <x-logo :size="40" />
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="Menu">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M3 7H21M3 12H21M3 17H21"/></svg>
            </button>
            <nav id="site-nav" class="nav" aria-label="Main">
                @foreach ($site['nav'] as $item)
                    <a href="{{ $item['url'] }}" @if (request()->is($item['slug'], $item['slug'].'/*')) aria-current="page" @endif>{{ $item['label'] }}</a>
                @endforeach
                <a class="btn btn--primary" href="{{ url('contact') }}">Contact</a>
            </nav>
        </div>
    </header>

    <main id="main">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="stack" style="gap: 20px">
                    <x-logo :size="48" />
                    <p class="muted" style="max-width: 360px; font-size: 15px">{{ $site['description'] }}</p>
                </div>
                <div>
                    <h2>Company</h2>
                    <ul>
                        @foreach ($site['nav'] as $item)
                            @continue($item['slug'] === 'portfolio')
                            <li><a href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>
                        @endforeach
                        @foreach ($site['footer_pages'] ?? [] as $item)
                            <li><a href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h2>Portfolio</h2>
                    <ul>
                        @foreach ($site['companies'] as $c)
                            <li><a href="{{ $c['url'] }}">{{ $c['name'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h2>Contact</h2>
                    <ul>
                        <li><a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></li>
                        <li><span class="muted" style="font-size: 15px; white-space: pre-line">{{ $site['address'] }}</span></li>
                        @if ($site['linkedin'])<li><a href="{{ $site['linkedin'] }}" rel="noopener">LinkedIn</a></li>@endif
                        @if ($site['instagram'])<li><a href="{{ $site['instagram'] }}" rel="noopener">Instagram</a></li>@endif
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} {{ $site['legal_name'] ?: $site['name'] }}. All rights reserved.</span>
                <nav class="footer-legal" aria-label="Legal">
                    <a href="{{ url('privacy-policy') }}">Privacy Policy</a>
                    <a href="{{ url('cookie-policy') }}">Cookie Policy</a>
                    <button type="button" class="link-button" data-cookie-settings>Cookie settings</button>
                </nav>
            </div>
            <p class="footer-disclaimer">Nothing on this website is an offer to sell or a solicitation to buy any security.</p>
        </div>
    </footer>

    @if ($s['cookie_banner'] ?? true)
        <div class="cookie" id="cookie-banner" role="dialog" aria-modal="false" aria-labelledby="cookie-title" hidden>
            <div class="cookie__inner">
                <div class="stack" style="gap: 8px">
                    <h2 class="cookie__title" id="cookie-title">{{ $s['cookie_title'] ?? 'Your privacy' }}</h2>
                    <p class="cookie__text">{{ $s['cookie_text'] ?? '' }} <a href="{{ url('cookie-policy') }}">Cookie Policy</a></p>
                </div>
                <form class="cookie__prefs" id="cookie-prefs" hidden>
                    <label class="cookie__opt"><input type="checkbox" checked disabled> <span><strong>Necessary</strong> Keeps the site and forms working. Always on.</span></label>
                    <label class="cookie__opt"><input type="checkbox" name="a"> <span><strong>Analytics</strong> Helps us understand which pages are useful.</span></label>
                    <label class="cookie__opt"><input type="checkbox" name="m"> <span><strong>Marketing</strong> Measures our campaigns on social networks.</span></label>
                </form>
                <div class="cookie__actions">
                    <button type="button" class="btn btn--secondary btn--sm" data-consent="reject">Reject all</button>
                    <button type="button" class="btn btn--secondary btn--sm" data-consent="customise">Choose</button>
                    <button type="button" class="btn btn--secondary btn--sm" data-consent="save" hidden>Save choices</button>
                    <button type="button" class="btn btn--primary btn--sm" data-consent="accept">Accept all</button>
                </div>
            </div>
        </div>
    @endif
    @if (filled($s['body_scripts'] ?? null))<template id="gw-custom-body">{!! $s['body_scripts'] !!}</template>@endif

    <script src="{{ asset('js/consent.js') }}?v=1" defer></script>
    <script src="{{ asset('js/site.js') }}?v=1" defer></script>
</body>
</html>

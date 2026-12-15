@php($card = \App\Support\Cards::company($company))
@extends('layouts.app', [
    'title' => $company->seo_title ?: $company->name,
    'description' => $company->seo_description ?: $company->summary,
    'ogImage' => $company->cover,
    'canonical' => route('portfolio.show', $company->slug),
    'breadcrumb' => [['Portfolio', route('portfolio.index')], [$company->name, route('portfolio.show', $company->slug)]],
    'schema' => array_filter([
        '@type' => 'Organization',
        'name' => $company->name,
        'url' => $company->website_url,
        'description' => $company->summary,
        'foundingDate' => $company->founded,
        'logo' => $company->logo ? media_url($company->logo) : null,
        'legalName' => $company->legal_name,
        'address' => $company->address ? ['@type' => 'PostalAddress', 'streetAddress' => str_replace("\n", ', ', $company->address), 'addressCountry' => 'ID'] : null,
        'parentOrganization' => ['@id' => url('/').'#organization'],
    ]),
])

@section('content')
    <x-page-hero eyebrow="Portfolio · {{ $company->sector }}" :title="$company->name" :lead="$company->summary">
        <div class="btn-row" style="margin-top: 8px">
            @if ($company->website_url)
                <a class="btn btn--primary" href="{{ $company->website_url }}" rel="noopener" target="_blank">Visit {{ $company->name }} <span aria-hidden="true">↗</span></a>
            @endif
            <a class="btn btn--secondary" href="{{ route('portfolio.index') }}">All companies</a>
        </div>
    </x-page-hero>

    @if ($company->cover)
        <div class="container" style="margin-top: clamp(40px, 6vw, 72px)">
            <div class="brand-banner reveal">
                <img class="brand-banner__img" src="{{ media_url($company->cover) }}" alt="" style="object-position: {{ $company->cover_position ?: 'center' }}">
                @if ($company->logo || $company->logo_text)
                    <div class="brand-plate brand-plate--lg"><x-brand-logo :company="$card" /></div>
                @endif
            </div>
        </div>
    @endif

    <section class="section">
        <div class="container split">
            <div class="stack reveal" style="gap: 24px">
                <dl class="stack" style="gap: 20px; margin: 0">
                    <div><dt class="eyebrow">Sector</dt><dd style="margin: 6px 0 0" class="h3">{{ $company->sector }}</dd></div>
                    @if ($company->founded)<div><dt class="eyebrow">Founded</dt><dd style="margin: 6px 0 0" class="h3">{{ $company->founded }}</dd></div>@endif
                    @if ($company->legal_name)<div><dt class="eyebrow">Company</dt><dd style="margin: 6px 0 0" class="muted">{{ $company->legal_name }}</dd></div>@endif
                    @if ($company->address)<div><dt class="eyebrow">Office</dt><dd style="margin: 6px 0 0; white-space: pre-line" class="muted">{{ $company->address }}</dd></div>@endif
                    @if ($company->role)<div><dt class="eyebrow">Role in the group</dt><dd style="margin: 6px 0 0" class="muted">{{ $company->role }}</dd></div>@endif
                </dl>
            </div>
            <div class="stack reveal" style="gap: 20px">
                @foreach ($company->paragraphs() as $p)
                    <p class="{{ $loop->first ? 'body-lg' : 'muted' }}">{{ $p }}</p>
                @endforeach
            </div>
        </div>
    </section>

    @if (count($company->gallery ?? []))
        <section class="section section--raised">
            <div class="container">
                <div class="section-head reveal"><span class="eyebrow">Selected work</span><h2 class="h2">{{ $company->name }} in action.</h2></div>
                <div class="gallery">
                    @foreach ($company->gallery as $g)
                        <figure class="reveal">
                            <div class="photo photo--plain"><img src="{{ media_url($g['src'] ?? null) }}" alt="{{ $g['caption'] ?? '' }}" loading="lazy"></div>
                            @if (!empty($g['caption']))<figcaption class="caption">{{ $g['caption'] }}</figcaption>@endif
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section">
        <div class="container">
            <div class="section-head reveal"><span class="eyebrow">More from the portfolio</span></div>
            <div class="grid grid--3">
                @foreach ($others as $other)
                    <x-company-card :company="$other" />
                @endforeach
            </div>
        </div>
    </section>
@endsection

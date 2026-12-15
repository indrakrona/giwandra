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
        'legalName' => $company->legal_name,
        'url' => $company->website_url,
        'description' => $company->summary,
        'foundingDate' => $company->founded,
        'logo' => $company->logo ? media_url($company->logo) : null,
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

    {{-- Profile: photo beside the story and the facts, so the photo never shows larger than its source. --}}
    <section class="section">
        <div class="container company-profile">
            @if ($company->cover)
                <div class="brand-banner reveal">
                    <img class="brand-banner__img" src="{{ media_url($company->cover) }}" alt="" style="object-position: {{ $company->cover_position ?: 'center' }}">
                    @if ($company->logo || $company->logo_text)
                        <div class="brand-plate brand-plate--lg"><x-brand-logo :company="$card" /></div>
                    @endif
                </div>
            @endif
            <div class="stack reveal" style="gap: 28px">
                <div class="stack" style="gap: 16px">
                    @foreach ($company->paragraphs() as $p)
                        <p class="{{ $loop->first ? 'body-lg' : 'muted' }}">{{ $p }}</p>
                    @endforeach
                </div>
                <dl class="facts">
                    <div><dt>Sector</dt><dd>{{ $company->sector }}</dd></div>
                    @if ($company->founded)<div><dt>Founded</dt><dd>{{ $company->founded }}</dd></div>@endif
                    @if ($company->legal_name)<div><dt>Company</dt><dd>{{ $company->legal_name }}</dd></div>@endif
                    @if ($company->address)<div><dt>Office</dt><dd style="white-space: pre-line">{{ $company->address }}</dd></div>@endif
                    @if ($company->role)<div class="facts__wide"><dt>Role in the group</dt><dd>{{ $company->role }}</dd></div>@endif
                </dl>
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
            <div class="section-head section-head--row reveal">
                <h2 class="h2">More from the portfolio.</h2>
                <a class="link-arrow" href="{{ route('portfolio.index') }}">All companies <span aria-hidden="true">→</span></a>
            </div>
            <div class="grid grid--3">
                @foreach ($others as $other)
                    <x-company-card :company="$other" />
                @endforeach
            </div>
        </div>
    </section>

    <x-cta title="Building something that matters?" text="We would like to hear from founders, co-investors and partners who share a long view of Indonesia." />
@endsection

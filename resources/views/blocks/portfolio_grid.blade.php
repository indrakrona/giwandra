@php
    $limit = (int) ($data['limit'] ?? 6);
    $all = \App\Models\Company::published()->get();
    $companies = ($limit > 0 ? $all->take($limit) : $all)->map(fn ($c) => \App\Support\Cards::company($c));
    $sectors = $all->pluck('sector')->filter()->reject(fn ($s) => str_starts_with($s, '['))->unique()->values();
@endphp
<section class="section">
    <div class="container">
        @if (!empty($data['title']) || !empty($data['eyebrow']))
            <div class="section-head section-head--row reveal">
                <div class="stack" style="gap: 16px; max-width: 680px">
                    @if (!empty($data['eyebrow']))<span class="eyebrow">{{ $data['eyebrow'] }}</span>@endif
                    @if (!empty($data['title']))<h2 class="h2">{{ $data['title'] }}</h2>@endif
                </div>
                @if ($limit > 0 && !empty($data['link_label']))<a class="link-arrow" href="{{ route('portfolio.index') }}">{{ $data['link_label'] }} <span aria-hidden="true">→</span></a>@endif
            </div>
        @endif
        @if ($limit === 0 && $sectors->count() > 1)
            <div class="filters" role="group" aria-label="Filter by sector">
                <button type="button" class="filter" data-filter="all" aria-pressed="true">All</button>
                @foreach ($sectors as $sector)
                    <button type="button" class="filter" data-filter="{{ $sector }}" aria-pressed="false">{{ $sector }}</button>
                @endforeach
            </div>
        @endif
        <div class="grid grid--cards-4">
            @foreach ($companies as $company)
                <x-company-card :company="$company" />
            @endforeach
            @if ($limit === 0)
                <div class="feature reveal" style="justify-content: center; background: transparent; border-style: dashed" data-sector="all-more">
                    <x-gw-icon name="ventures" />
                    <h3 class="h3">And more to come</h3>
                    <p>Further companies are in early stages or not yet public. We will add them here as they launch.</p>
                </div>
            @endif
        </div>
    </div>
</section>

@props(['company'])
<a href="{{ route('portfolio.show', $company['slug']) }}" class="company-card reveal" data-sector="{{ $company['sector'] }}">
    <div class="company-card__media">
        @if ($company['cover'])
            <img class="company-card__cover" src="{{ media_url($company['cover']) }}" alt="" loading="lazy" style="object-position: {{ $company['cover_position'] ?? 'center' }}">
            @if (! empty($company['logo']) || ! empty($company['logo_text']))
                <div class="brand-plate"><x-brand-logo :company="$company" /></div>
            @endif
        @else
            <div class="company-card__monogram">
                <img src="{{ asset('images/brand/ridgeline-tonal.svg') }}" alt="">
                <span>{{ $company['name'] }}</span>
            </div>
        @endif
    </div>
    <div class="company-card__body">
        <span class="tag">{{ $company['sector'] }}</span>
        <h3 class="h3">{{ $company['name'] }}</h3>
        <p>{{ $company['summary'] }}</p>
        <span class="link-arrow">View company <span aria-hidden="true">→</span></span>
    </div>
</a>

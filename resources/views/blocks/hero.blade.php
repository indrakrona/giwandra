<section class="hero theme-navy">
    @if (!empty($data['image']))
        <div class="hero__photo" aria-hidden="true"><img src="{{ media_url($data['image']) }}" alt="" fetchpriority="high"></div>
    @endif
    <div class="container hero__content">
        @if (!empty($data['eyebrow']))<span class="eyebrow">{{ $data['eyebrow'] }}</span>@endif
        <{{ $first ? 'h1' : 'h2' }} class="display">{{ $data['title'] ?? '' }}</{{ $first ? 'h1' : 'h2' }}>
        @if (!empty($data['lead']))<p class="lead">{{ $data['lead'] }}</p>@endif
        @if (!empty($data['primary_label']) || !empty($data['secondary_label']))
            <div class="btn-row" style="margin-top: 8px">
                @if (!empty($data['primary_label']))<a class="btn btn--primary" href="{{ $data['primary_url'] ?? '#' }}">{{ $data['primary_label'] }} <span aria-hidden="true">→</span></a>@endif
                @if (!empty($data['secondary_label']))<a class="btn btn--secondary" href="{{ $data['secondary_url'] ?? '#' }}">{{ $data['secondary_label'] }}</a>@endif
            </div>
        @endif
    </div>
    <x-ridge variant="navy" />
</section>

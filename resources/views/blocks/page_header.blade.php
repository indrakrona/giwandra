<section class="page-hero theme-navy">
    <div class="container page-hero__content">
        @if (!empty($data['eyebrow']))<span class="eyebrow">{{ $data['eyebrow'] }}</span>@endif
        <{{ $first ? 'h1' : 'h2' }} class="h1">{{ $data['title'] ?? '' }}</{{ $first ? 'h1' : 'h2' }}>
        @if (!empty($data['lead']))<p class="lead">{{ $data['lead'] }}</p>@endif
    </div>
    <x-ridge variant="navy" />
</section>

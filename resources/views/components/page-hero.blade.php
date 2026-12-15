@props(['eyebrow', 'title', 'lead' => null])
<section class="page-hero theme-navy">
    <div class="container page-hero__content">
        <span class="eyebrow">{{ $eyebrow }}</span>
        <h1 class="h1">{{ $title }}</h1>
        @if ($lead)<p class="lead">{{ $lead }}</p>@endif
        {{ $slot }}
    </div>
    <x-ridge variant="navy" />
</section>

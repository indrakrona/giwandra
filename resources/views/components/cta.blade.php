@props(['title' => 'Building something that matters?', 'text' => 'We would like to hear from founders, co-investors and partners who share a long view of Indonesia.'])
<section class="theme-navy ridge-band">
    <div class="container ridge-band__content">
        <div class="cta">
            <div class="stack" style="gap: 16px">
                <hr class="rule">
                <h2 class="h2">{{ $title }}</h2>
                <p class="lead">{{ $text }}</p>
            </div>
            <a class="btn btn--primary" href="{{ route('contact') }}">Start a conversation <span aria-hidden="true">→</span></a>
        </div>
    </div>
    <x-ridge variant="navy" />
</section>

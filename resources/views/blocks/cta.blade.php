<section class="theme-navy ridge-band">
    <div class="container ridge-band__content">
        <div class="cta">
            <div class="stack" style="gap: 16px">
                <hr class="rule">
                <h2 class="h2">{{ $data['title'] ?? '' }}</h2>
                @if (!empty($data['text']))<p class="lead">{{ $data['text'] }}</p>@endif
            </div>
            <a class="btn btn--primary" href="{{ $data['button_url'] ?? url('contact') }}">{{ $data['button_label'] ?? 'Start a conversation' }} <span aria-hidden="true">→</span></a>
        </div>
    </div>
    <x-ridge variant="navy" />
</section>

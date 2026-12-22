{{-- Spotlight: a trend or theme we are watching, with key figures in a navy panel and a link to the full page. --}}
@php($bgClass = ['raised' => 'section--raised', 'navy' => 'theme-navy'][$data['background'] ?? 'raised'] ?? '')
<section class="section {{ $bgClass }}">
    <div class="container">
        <div class="spotlight">
            <div class="spotlight__text stack reveal">
                @if (!empty($data['eyebrow']))<span class="eyebrow">{{ $data['eyebrow'] }}</span>@endif
                <h2 class="h1">{{ $data['title'] ?? '' }}</h2>
                @if (!empty($data['body']))<p class="body-lg muted">{{ $data['body'] }}</p>@endif
                <div class="btn-row">
                    @if (!empty($data['primary_label']))<a class="btn btn--primary" href="{{ $data['primary_url'] ?? '#' }}">{{ $data['primary_label'] }} <span aria-hidden="true">→</span></a>@endif
                    @if (!empty($data['secondary_label']))<a class="btn btn--secondary" href="{{ $data['secondary_url'] ?? '#' }}">{{ $data['secondary_label'] }}</a>@endif
                </div>
            </div>
            @if (!empty($data['stats']))
                <div class="spotlight__panel theme-navy reveal">
                    <dl class="spotlight__stats">
                        @foreach ($data['stats'] as $stat)
                            <div><dt>{{ $stat['label'] ?? '' }}</dt><dd>{{ $stat['figure'] ?? '' }}</dd></div>
                        @endforeach
                    </dl>
                    @if (!empty($data['note']))<p class="spotlight__note">{{ $data['note'] }}</p>@endif
                </div>
            @endif
        </div>
    </div>
</section>

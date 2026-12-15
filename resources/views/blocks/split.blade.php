@php($bgClass = ['raised' => 'section--raised', 'navy' => 'theme-navy'][$data['background'] ?? 'light'] ?? '')
<section class="section {{ $bgClass }}">
    <div class="container split split--media {{ ($data['image_side'] ?? 'left') === 'right' ? 'split--reverse' : '' }}" style="align-items: center">
        @if (!empty($data['image']))
            <div class="photo reveal" style="aspect-ratio: {{ $data['ratio'] ?? '4 / 3' }}"><img src="{{ media_url($data['image']) }}" alt="{{ $data['image_alt'] ?? '' }}" loading="lazy"></div>
        @endif
        <div class="stack reveal" style="gap: 20px">
            @if (!empty($data['eyebrow']))<span class="eyebrow">{{ $data['eyebrow'] }}</span>@endif
            @if (!empty($data['title']))<h2 class="h1">{{ $data['title'] }}</h2>@endif
            @foreach (preg_split('/\n\s*\n/', trim($data['body'] ?? '')) as $para)
                @if (trim($para) !== '')<p class="body-lg muted">{{ trim($para) }}</p>@endif
            @endforeach
            @if (!empty($data['bullets']))
                <ul class="check-list" style="margin-top: 8px">
                    @foreach (preg_split('/\r?\n/', trim($data['bullets'])) as $line)
                        @if (trim($line) !== '')<li>{{ trim($line) }}</li>@endif
                    @endforeach
                </ul>
            @endif
            @foreach ($data['items'] ?? [] as $item)
                <div class="stack" style="gap: 12px; margin-top: 8px">
                    <span class="eyebrow">{{ $item['title'] ?? '' }}</span>
                    <p class="body-lg">{{ $item['text'] ?? '' }}</p>
                </div>
            @endforeach
            @if (!empty($data['link_label']) && !empty($data['link_url']))
                <div style="margin-top: 8px"><a class="link-arrow" href="{{ $data['link_url'] }}">{{ $data['link_label'] }} <span aria-hidden="true">→</span></a></div>
            @endif
        </div>
    </div>
</section>

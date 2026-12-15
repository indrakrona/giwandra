<section class="section">
    <div class="container">
        <div class="split">
            <div class="stack reveal" style="gap: 16px">
                @if (!empty($data['eyebrow']))<span class="eyebrow">{{ $data['eyebrow'] }}</span>@endif
                <h2 class="h1">{{ $data['title'] ?? '' }}</h2>
            </div>
            <div class="stack reveal" style="gap: 48px">
                @if (!empty($data['body']))<p class="body-lg muted">{{ $data['body'] }}</p>@endif
                @if (!empty($data['stats']))
                    <div class="stats" style="grid-template-columns: repeat(2, minmax(0, 1fr))">
                        @foreach ($data['stats'] as $stat)
                            <div class="stat"><span class="stat__figure">{{ $stat['figure'] ?? '' }}</span><span class="stat__label">{{ $stat['label'] ?? '' }}</span></div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

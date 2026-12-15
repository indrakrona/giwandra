@php
    $limit = (int) ($data['limit'] ?? 3);
    $q = \App\Models\Post::published();
    $posts = ($limit > 0 ? $q->take($limit) : $q)->get()->map(fn ($p) => \App\Support\Cards::post($p));
@endphp
<section class="section {{ $limit > 0 ? 'section--raised' : '' }}">
    <div class="container">
        @if (!empty($data['title']) || !empty($data['eyebrow']))
            <div class="section-head section-head--row reveal">
                <div class="stack" style="gap: 16px">
                    @if (!empty($data['eyebrow']))<span class="eyebrow">{{ $data['eyebrow'] }}</span>@endif
                    @if (!empty($data['title']))<h2 class="h2">{{ $data['title'] }}</h2>@endif
                </div>
                @if ($limit > 0)<a class="link-arrow" href="{{ route('insights.index') }}">All insights <span aria-hidden="true">→</span></a>@endif
            </div>
        @endif
        <div class="grid grid--3">
            @foreach ($posts as $insight)
                <x-insight-card :insight="$insight" />
            @endforeach
        </div>
    </div>
</section>

@php($bgClass = ['raised' => 'section--raised', 'navy' => 'theme-navy'][$data['background'] ?? 'light'] ?? '')
<section class="section {{ $bgClass }}">
    <div class="container split" style="align-items: center">
        <div class="stack reveal" style="gap: 16px">
            @if (!empty($data['eyebrow']))<span class="eyebrow">{{ $data['eyebrow'] }}</span>@endif
            @if (!empty($data['title']))<h2 class="h2">{{ $data['title'] }}</h2>@endif
            @if (!empty($data['body']))<p class="muted">{{ $data['body'] }}</p>@endif
        </div>
        <div class="sdg-list reveal">
            @foreach ($data['items'] ?? [] as $item)
                <div class="sdg">@if (!empty($item['number']))<span class="sdg__num">{{ $item['number'] }}</span>@endif<span>{{ $item['label'] ?? '' }}</span></div>
            @endforeach
        </div>
    </div>
</section>

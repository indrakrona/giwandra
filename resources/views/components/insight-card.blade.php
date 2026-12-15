@props(['insight'])
<a href="{{ route('insights.show', $insight['slug']) }}" class="insight-card reveal">
    <div class="insight-card__media"><img src="{{ media_url($insight['image']) }}" alt="" loading="lazy"></div>
    <div class="meta"><span class="eyebrow">{{ $insight['category'] }}</span><span>{{ \Illuminate\Support\Carbon::parse($insight['date'])->format('j M Y') }}</span></div>
    <h3>{{ $insight['title'] }}</h3>
    <p class="muted" style="font-size: 15px">{{ $insight['excerpt'] }}</p>
</a>

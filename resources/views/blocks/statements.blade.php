@php($bgClass = ['raised' => 'section--raised', 'navy' => 'theme-navy'][$data['background'] ?? 'light'] ?? '')
<section class="section {{ $bgClass }}">
    <div class="container {{ count($data['items'] ?? []) > 1 ? 'split split--even' : '' }}">
        @foreach ($data['items'] ?? [] as $s)
            <div class="stack reveal" style="gap: 16px">
                <span class="eyebrow">{{ $s['label'] ?? '' }}</span>
                <p class="quote">{{ $s['text'] ?? '' }}</p>
            </div>
        @endforeach
    </div>
</section>

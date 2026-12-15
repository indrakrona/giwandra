@php($bgClass = ['raised' => 'section--raised', 'navy' => 'theme-navy'][$data['background'] ?? 'light'] ?? '')
<section class="section {{ $bgClass }}">
    <div class="container">
        @include('blocks._head')
        <div class="grid grid--{{ min(4, max(2, count($data['items'] ?? []))) }}">
            @foreach ($data['items'] ?? [] as $i => $s)
                <div class="stack reveal" style="gap: 14px">
                    <span class="step__num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 class="h3">{{ $s['title'] ?? '' }}</h3>
                    <p class="muted">{{ $s['text'] ?? '' }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

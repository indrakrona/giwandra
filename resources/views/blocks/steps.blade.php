@php($bgClass = ['raised' => 'section--raised', 'navy' => 'theme-navy'][$data['background'] ?? 'light'] ?? '')
<section class="section {{ $bgClass }}">
    <div class="container">
        @include('blocks._head')
        <ol class="steps" style="list-style: none; padding: 0; margin: 0">
            @foreach ($data['items'] ?? [] as $i => $p)
                <li class="step reveal">
                    <span class="step__num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 class="h3">{{ $p['title'] ?? '' }}</h3>
                    <p>{{ $p['text'] ?? '' }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

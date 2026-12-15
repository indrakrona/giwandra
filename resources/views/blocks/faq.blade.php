@php($bgClass = ['raised' => 'section--raised', 'navy' => 'theme-navy'][$data['background'] ?? 'light'] ?? '')
<section class="section {{ $bgClass }}">
    <div class="container split">
        <div class="stack reveal" style="gap: 16px">
            @if (!empty($data['eyebrow']))<span class="eyebrow">{{ $data['eyebrow'] }}</span>@endif
            @if (!empty($data['title']))<h2 class="h2">{{ $data['title'] }}</h2>@endif
        </div>
        <div class="faq reveal">
            @foreach ($data['items'] ?? [] as $item)
                <details class="faq__item">
                    <summary>{{ $item['question'] ?? '' }}</summary>
                    <p>{{ $item['answer'] ?? '' }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>

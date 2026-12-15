@php($bgClass = ['raised' => 'section--raised', 'navy' => 'theme-navy'][$data['background'] ?? 'light'] ?? '')
<section class="section {{ $bgClass }}">
    <div class="container split">
        <div class="stack reveal" style="gap: 16px">
            @if (!empty($data['eyebrow']))<span class="eyebrow">{{ $data['eyebrow'] }}</span>@endif
            @if (!empty($data['title']))<h2 class="h2">{{ $data['title'] }}</h2>@endif
            @if (!empty($data['body']))<p class="muted">{{ $data['body'] }}</p>@endif
        </div>
        @if (($data['style'] ?? 'stack') === 'table')
            <table class="platform-table reveal">
                <caption class="visually-hidden">{{ $data['title'] ?? '' }}</caption>
                <tbody>
                    @foreach ($data['items'] ?? [] as $row)
                        <tr><th scope="row">{{ $row['title'] ?? '' }}</th><td>{{ $row['text'] ?? '' }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="stack" style="gap: 0">
                @foreach ($data['items'] ?? [] as $m)
                    <div class="step reveal" style="padding-bottom: 28px">
                        <h3 class="h3">{{ $m['title'] ?? '' }}</h3>
                        <p>{{ $m['text'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

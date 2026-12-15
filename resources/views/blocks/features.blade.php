@php($bgClass = ['raised' => 'section--raised', 'navy' => 'theme-navy'][$data['background'] ?? 'light'] ?? '')
<section class="section {{ $bgClass }}">
    <div class="container">
        @include('blocks._head')
        <div class="grid grid--{{ (int) ($data['columns'] ?? 3) }}">
            @foreach ($data['items'] ?? [] as $item)
                <div class="feature reveal">
                    @if (!empty($item['icon']))<x-gw-icon :name="$item['icon']" />@endif
                    <h3 class="h3">{{ $item['title'] ?? '' }}</h3>
                    @if (!empty($item['text']))<p>{{ $item['text'] }}</p>@endif
                    @if (!empty($item['bullets']))
                        <ul class="check-list">
                            @foreach (preg_split('/\r?\n/', trim($item['bullets'])) as $line)
                                @if (trim($line) !== '')<li>{{ trim($line) }}</li>@endif
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endforeach
        </div>
        @include('blocks._link')
    </div>
</section>

<section class="section section--raised">
    <div class="container">
        @include('blocks._head')
        <div class="stack" style="gap: clamp(48px, 6vw, 80px)">
            @foreach ($data['people'] ?? [] as $p)
                <div class="leader reveal">
                    <div class="photo photo--plain leader__photo">
                        @if (!empty($p['photo']))<img src="{{ media_url($p['photo']) }}" alt="Portrait of {{ $p['name'] ?? '' }}" loading="lazy">@endif
                    </div>
                    <div class="stack" style="gap: 16px">
                        @if (!empty($p['role']))<span class="eyebrow">{{ $p['role'] }}</span>@endif
                        <h3 class="h1">{{ $p['name'] ?? '' }}</h3>
                        <hr class="rule">
                        @if (!empty($p['bio']))<p class="body-lg muted">{{ $p['bio'] }}</p>@endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

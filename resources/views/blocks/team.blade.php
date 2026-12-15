@php($people = $data['people'] ?? [])
<section class="section section--raised">
    <div class="container">
        @if (count($people) === 1)
            {{-- One leader: a single composed spread, heading and highlights beside the portrait --}}
            @php($p = $people[0])
            <div class="leader-feature reveal">
                <div class="photo photo--plain leader-feature__photo">
                    @if (!empty($p['photo']))<img src="{{ media_url($p['photo']) }}" alt="Portrait of {{ $p['name'] ?? '' }}" loading="lazy">@endif
                </div>
                    @if (!empty($data['eyebrow']) || !empty($data['title']))
                        <div class="stack leader-feature__head" style="gap: 12px">
                            @if (!empty($data['eyebrow']))<span class="eyebrow">{{ $data['eyebrow'] }}</span>@endif
                            @if (!empty($data['title']))<h2 class="h2">{{ $data['title'] }}</h2>@endif
                        </div>
                    @endif
                    <div class="leader-feature__person">
                        <h3 class="leader-feature__name">{{ $p['name'] ?? '' }}</h3>
                        @if (!empty($p['role']))<p class="leader-feature__role">{{ $p['role'] }}</p>@endif
                        @if (!empty($p['bio']))<p class="body-lg muted">{{ $p['bio'] }}</p>@endif
                    </div>
                    @if (!empty($p['highlights']))
                        <dl class="highlights leader-feature__facts">
                            @foreach ($p['highlights'] as $h)
                                <div><dt>{{ $h['label'] ?? '' }}</dt><dd>{{ $h['value'] ?? '' }}</dd></div>
                            @endforeach
                        </dl>
                    @endif
            </div>
        @else
            @include('blocks._head')
            <div class="people-grid">
                @foreach ($people as $p)
                    <article class="person-card reveal">
                        <div class="photo photo--plain person-card__photo">
                            @if (!empty($p['photo']))<img src="{{ media_url($p['photo']) }}" alt="Portrait of {{ $p['name'] ?? '' }}" loading="lazy">@endif
                        </div>
                        <h3 class="h3">{{ $p['name'] ?? '' }}</h3>
                        @if (!empty($p['role']))<p class="leader-feature__role">{{ $p['role'] }}</p>@endif
                        @if (!empty($p['bio']))<p class="muted">{{ $p['bio'] }}</p>@endif
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

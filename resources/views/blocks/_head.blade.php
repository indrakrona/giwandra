@if (!empty($data['eyebrow']) || !empty($data['title']) || !empty($data['lead']))
    <div class="section-head reveal">
        @if (!empty($data['eyebrow']))<span class="eyebrow">{{ $data['eyebrow'] }}</span>@endif
        @if (!empty($data['title']))<h2 class="h2">{{ $data['title'] }}</h2>@endif
        @if (!empty($data['lead']))<p class="lead">{{ $data['lead'] }}</p>@endif
    </div>
@endif

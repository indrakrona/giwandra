@props(['size' => 40, 'reverse' => false, 'href' => null])
<a href="{{ $href ?? route('home') }}" class="logo" style="--logo: {{ $size }}px" aria-label="Giwandra Capital, home">
    <img src="{{ asset($reverse ? 'images/brand/giwandra-mark-reverse.svg' : 'images/brand/giwandra-mark.svg') }}" alt="">
    <span class="logo__text" aria-hidden="true"><span class="logo__word">GIWANDRA</span><span class="logo__sub">CAPITAL</span></span>
</a>

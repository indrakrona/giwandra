@props(['name', 'size' => 40])
@php
    $file = public_path('images/icons/'.$name.'.svg');
    $svg = is_file($file) ? file_get_contents($file) : '';
    $svg = str_replace(['stroke="#0E2240"', 'stroke="#B8914A"'], ['stroke="currentColor"', 'stroke="var(--icon-accent)"'], $svg);
    $svg = preg_replace('/<svg /', '<svg aria-hidden="true" focusable="false" ', $svg, 1);
    $svg = preg_replace('/width="24" height="24"/', 'width="'.$size.'" height="'.$size.'"', $svg, 1);
@endphp
<span {{ $attributes->merge(['class' => 'icon']) }} style="width: {{ $size }}px; height: {{ $size }}px">{!! $svg !!}</span>

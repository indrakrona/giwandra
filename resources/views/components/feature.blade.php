@props(['icon', 'title'])
<div class="feature reveal">
    <x-gw-icon :name="$icon" />
    <h3 class="h3">{{ $title }}</h3>
    <p>{{ $slot }}</p>
</div>

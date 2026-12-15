@if (!empty($data['link_label']) && !empty($data['link_url']))
    <div style="margin-top: 40px"><a class="link-arrow" href="{{ $data['link_url'] }}">{{ $data['link_label'] }} <span aria-hidden="true">→</span></a></div>
@endif

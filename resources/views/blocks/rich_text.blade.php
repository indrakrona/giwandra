<section class="section">
    <div class="container">
        <div class="prose {{ ($data['width'] ?? 'narrow') === 'wide' ? 'prose--wide' : '' }}">
            @if (!empty($data['eyebrow']))<span class="eyebrow">{{ $data['eyebrow'] }}</span>@endif
            @if (!empty($data['title']))<h2 class="h2">{{ $data['title'] }}</h2>@endif
            {!! \App\Support\Html::clean(is_string($data['content'] ?? null) ? $data['content'] : \Filament\Forms\Components\RichEditor\RichContentRenderer::make($data['content'] ?? '')->toHtml()) !!}
        </div>
    </div>
</section>

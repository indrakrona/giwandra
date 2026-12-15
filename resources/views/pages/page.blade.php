@extends('layouts.app', [
    'title' => $page->slug === 'home' ? null : ($page->seo_title ?: $page->title),
    'fullTitle' => $page->slug === 'home' ? ($page->seo_title ? $page->seo_title.$site['title_suffix'] : null) : null,
    'description' => $page->seo_description,
    'ogImage' => $page->og_image,
    'noindex' => $page->noindex || ! $page->is_published,
    'canonical' => $page->url(),
    'breadcrumb' => $page->slug === 'home' ? [] : [[$page->title, $page->url()]],
    'faq' => collect($blocks)->where('type', 'faq')->flatMap(fn ($b) => $b['data']['items'] ?? [])->all(),
])

@section('content')
    @if (! $page->is_published)
        <div class="draft-bar">Draft: only signed-in editors can see this page.</div>
    @endif
    @foreach ($blocks as $i => $block)
        @includeIf('blocks.'.$block['type'], ['data' => $block['data'] ?? [], 'first' => $i === 0])
    @endforeach
@endsection

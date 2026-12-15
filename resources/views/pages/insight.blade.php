@extends('layouts.app', [
    'title' => $post->seo_title ?: $post->title,
    'description' => $post->seo_description ?: $post->excerpt,
    'ogImage' => $post->image,
    'ogType' => 'article',
    'canonical' => route('insights.show', $post->slug),
    'breadcrumb' => [['Insights', route('insights.index')], [$post->title, route('insights.show', $post->slug)]],
    'schema' => array_filter([
        '@type' => 'Article',
        'headline' => $post->title,
        'description' => $post->excerpt,
        'image' => $post->image ? media_url($post->image) : null,
        'datePublished' => optional($post->published_at)->toAtomString(),
        'dateModified' => $post->updated_at->toAtomString(),
        'author' => ['@type' => 'Organization', 'name' => $post->author ?: $site['name']],
        'publisher' => ['@id' => url('/').'#organization'],
        'mainEntityOfPage' => route('insights.show', $post->slug),
    ]),
])

@section('content')
    <article>
        <header class="section--tight" style="padding-bottom: 32px">
            <div class="container article-head">
                <div class="stack" style="gap: 18px">
                    <a class="link-arrow" href="{{ route('insights.index') }}"><span aria-hidden="true">←</span> All insights</a>
                    <div class="meta"><span class="eyebrow">{{ $post->category }}</span>@if ($post->published_at)<time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('j F Y') }}</time>@endif</div>
                    <h1 class="h1">{{ $post->title }}</h1>
                </div>
            </div>
        </header>
        @if ($post->image)
            <div class="container article-figure">
                <div class="photo" style="aspect-ratio: 16 / 9"><img src="{{ media_url($post->image) }}" alt="" style="object-position: center 70%"></div>
            </div>
        @endif
        <div class="container section--tight">
            <div class="article">
                {!! \App\Support\Html::clean($post->body) !!}
                <hr class="rule" style="margin-top: 40px">
                <p class="caption" style="margin-top: 16px">{{ $post->author ?: $site['name'] }}</p>
            </div>
        </div>
    </article>

    @if (count($more))
        <section class="section section--raised">
            <div class="container">
                <div class="section-head section-head--row reveal"><h2 class="h2">Keep reading.</h2><a class="link-arrow" href="{{ route('insights.index') }}">All insights <span aria-hidden="true">→</span></a></div>
                <div class="grid grid--2">
                    @foreach ($more as $m)<x-insight-card :insight="$m" />@endforeach
                </div>
            </div>
        </section>
    @endif

    <x-cta />
@endsection

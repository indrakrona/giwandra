@extends('layouts.app', ['title' => 'Page not found', 'noindex' => true])

@section('content')
    <x-page-hero eyebrow="Error 404" title="This page isn't here." lead="The link may be out of date, or the page may have moved. Try one of these instead.">
        <div class="error-actions">
            <a class="btn btn--primary" href="{{ url('/') }}">Go to the home page</a>
            <a class="btn btn--secondary" href="{{ route('portfolio.index') }}">See the portfolio</a>
            <a class="btn btn--secondary" href="{{ url('contact') }}">Contact us</a>
        </div>
    </x-page-hero>
@endsection

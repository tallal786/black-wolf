@extends('layouts.site')
@section('title', $post->title.' | '.$s('site_name'))
@section('description', $post->meta_description ?: ($post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->html), 150)))
@section('og')
<meta property="og:type" content="article">
@if ($post->cover_url)<meta property="og:image" content="{{ url($post->cover_url) }}">@endif
@endsection

@section('content')
<article class="article">
  <div class="wrap narrow">
    <a class="back" href="{{ route('blog.index') }}">&larr; All articles</a>
    <span class="meta">{{ $post->published_at->format('F d, Y') }} · {{ $post->reading_time }} min read</span>
    <h1>{{ $post->title }}</h1>
    @if ($post->excerpt)<p class="lead">{{ $post->excerpt }}</p>@endif
    @if ($post->cover_url)<img class="cover" src="{{ $post->cover_url }}" alt="{{ $post->title }}">@endif
    <div class="prose">{!! $post->html !!}</div>
    <div class="cta-box">
      <h3>Have a project in mind?</h3>
      <a class="btn primary" href="{{ route('home') }}#contact">Talk to us &rarr;</a>
    </div>
  </div>
</article>
@if ($related->count())
<section class="blog-list">
  <div class="wrap">
    <div class="head"><span class="eyebrow">Keep reading</span><h2>More articles.</h2></div>
    <div class="posts">@foreach ($related as $post) @include('blog._card', ['post' => $post]) @endforeach</div>
  </div>
</section>
@endif
@endsection

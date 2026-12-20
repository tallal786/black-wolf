@extends('layouts.site')
@section('title', 'Blog | '.$s('site_name'))
@section('description', 'Articles on ERP software, on-demand apps and fast, test-first development from BlackWolf Solutions.')

@section('content')
<section class="page-head">
  <div class="wrap">
    <span class="eyebrow">Blog</span>
    <h1>Insights &amp; <span class="grad">updates</span></h1>
    <p class="lead">Notes from the team on building ERP systems, on-demand apps and shipping software fast.</p>
  </div>
</section>
<section class="blog-list">
  <div class="wrap">
    @if ($posts->count())
      <div class="posts">@foreach ($posts as $post) @include('blog._card', ['post' => $post]) @endforeach</div>
      <div class="pager">
        @if ($posts->previousPageUrl())<a class="btn" href="{{ $posts->previousPageUrl() }}">&larr; Newer</a>@endif
        @if ($posts->nextPageUrl())<a class="btn" href="{{ $posts->nextPageUrl() }}">Older &rarr;</a>@endif
      </div>
    @else
      <p class="lead">No articles yet. Please check back soon.</p>
    @endif
  </div>
</section>
@endsection

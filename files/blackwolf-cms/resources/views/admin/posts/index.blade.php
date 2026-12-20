@extends('layouts.admin')
@section('title', 'Blog posts')
@section('content')
<div class="top"><div><h1>Blog posts</h1><p class="sub">Write and publish articles for the blog.</p></div><a class="btn p" href="{{ route('admin.posts.create') }}">+ New post</a></div>
<div class="card">
@if ($posts->count())
<table><tr><th></th><th>Title</th><th>Status</th><th>Date</th><th></th></tr>
@foreach ($posts as $p)
<tr>
  <td>@if($p->cover_url)<img class="thumb" src="{{ $p->cover_url }}" alt="">@endif</td>
  <td><a href="{{ route('admin.posts.edit', $p) }}"><b>{{ $p->title }}</b></a><div class="hint">/blog/{{ $p->slug }}</div></td>
  <td>@if($p->is_published && $p->published_at && $p->published_at->lte(now()))<span class="tag on">Published</span>@elseif($p->is_published)<span class="tag warn">Scheduled</span>@else<span class="tag">Draft</span>@endif</td>
  <td>{{ ($p->published_at ?? $p->created_at)->format('M d, Y') }}</td>
  <td class="actions">
    @if($p->is_published)<a class="btn s" href="{{ route('blog.show', $p) }}" target="_blank">View</a>@endif
    <a class="btn s" href="{{ route('admin.posts.edit', $p) }}">Edit</a>
    <form method="post" action="{{ route('admin.posts.destroy', $p) }}" onsubmit="return confirm('Delete this post?')">@csrf @method('DELETE')<button class="btn s d">Delete</button></form>
  </td>
</tr>
@endforeach</table>
<div style="margin-top:16px;display:flex;gap:8px">
  @if ($posts->previousPageUrl())<a class="btn s" href="{{ $posts->previousPageUrl() }}">&larr; Newer</a>@endif
  @if ($posts->nextPageUrl())<a class="btn s" href="{{ $posts->nextPageUrl() }}">Older &rarr;</a>@endif
</div>
@else<p class="sub" style="margin:0">No posts yet. Create your first one.</p>@endif
</div>
@endsection

@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<h1>Dashboard</h1><p class="sub">Welcome back. Manage your website content from here.</p>
<div class="grid">
  <div class="card stat"><b>{{ $unread }}</b><span>Unread messages</span></div>
  <div class="card stat"><b>{{ $messages }}</b><span>Total messages</span></div>
  <div class="card stat"><b>{{ $published }}/{{ $posts }}</b><span>Posts published</span></div>
  <div class="card stat"><b>{{ $products }}</b><span>Products</span></div>
  <div class="card stat"><b>{{ $services }}</b><span>Services</span></div>
</div>
<div class="top"><h2>Latest messages</h2><div style="display:flex;gap:8px"><a class="btn p" href="{{ route('admin.posts.create') }}">+ New post</a><a class="btn" href="{{ route('admin.messages.index') }}">All messages</a></div></div>
<div class="card">
@if ($latest->count())
<table><tr><th>From</th><th>Subject</th><th>Received</th></tr>
@foreach ($latest as $m)
<tr class="{{ $m->read_at ? '' : 'unread' }}"><td><a href="{{ route('admin.messages.show', $m) }}">{{ $m->name }}</a></td><td>{{ \Illuminate\Support\Str::limit($m->subject, 50) }}</td><td>{{ $m->created_at->diffForHumans() }}</td></tr>
@endforeach</table>
@else<p class="sub" style="margin:0">No messages yet.</p>@endif
</div>
@endsection

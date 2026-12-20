@extends('layouts.admin')
@section('title', 'Messages')
@section('content')
<div class="top"><div><h1>Messages</h1><p class="sub">Everything sent through the website contact form.</p></div></div>
<div class="card">
@if ($messages->count())
<table><tr><th>From</th><th>Subject</th><th>Email sent</th><th>Received</th><th></th></tr>
@foreach ($messages as $m)
<tr class="{{ $m->read_at ? '' : 'unread' }}">
  <td><a href="{{ route('admin.messages.show', $m) }}">{{ $m->name }}</a><div class="hint">{{ $m->email }}</div></td>
  <td>{{ \Illuminate\Support\Str::limit($m->subject, 50) }}</td>
  <td><span class="tag {{ $m->mail_sent ? 'on' : 'warn' }}">{{ $m->mail_sent ? 'Delivered' : 'Not sent' }}</span></td>
  <td>{{ $m->created_at->format('M d, H:i') }}</td>
  <td class="actions"><form method="post" action="{{ route('admin.messages.destroy', $m) }}" onsubmit="return confirm('Delete this message?')">@csrf @method('DELETE')<button class="btn s d">Delete</button></form></td>
</tr>
@endforeach</table>
<div style="margin-top:16px;display:flex;gap:8px">
  @if ($messages->previousPageUrl())<a class="btn s" href="{{ $messages->previousPageUrl() }}">&larr; Newer</a>@endif
  @if ($messages->nextPageUrl())<a class="btn s" href="{{ $messages->nextPageUrl() }}">Older &rarr;</a>@endif
</div>
@else<p class="sub" style="margin:0">No messages yet.</p>@endif
</div>
@endsection

@extends('layouts.admin')
@section('title', 'Message')
@section('content')
<div class="top"><div><h1>{{ $message->subject }}</h1><p class="sub">From {{ $message->name }} &lt;{{ $message->email }}&gt; · {{ $message->created_at->format('M d, Y H:i') }}</p></div>
<div class="actions"><a class="btn p" href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: '.$message->subject) }}">Reply by email</a><a class="btn" href="{{ route('admin.messages.index') }}">Back</a></div></div>
<div class="card pre">{{ $message->message }}</div>
<p class="hint" style="margin-top:10px">IP: {{ $message->ip ?: 'n/a' }} · Notification email: {{ $message->mail_sent ? 'delivered' : 'not sent (check mail settings in .env)' }}</p>
@endsection

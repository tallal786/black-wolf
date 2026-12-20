@extends('layouts.admin')
@section('title', 'Services')
@section('content')
<div class="top"><div><h1>Services</h1><p class="sub">Shown in the "What we do" section of the homepage.</p></div><a class="btn p" href="{{ route('admin.services.create') }}">+ New service</a></div>
<div class="card"><table><tr><th>Order</th><th>Service</th><th>Visible</th><th></th></tr>
@forelse ($services as $s)
<tr><td>{{ $s->sort }}</td><td>{{ $s->icon }} <b>{{ $s->title }}</b></td><td>{{ $s->is_active ? 'Yes' : 'Hidden' }}</td>
<td class="actions"><a class="btn s" href="{{ route('admin.services.edit', $s) }}">Edit</a>
<form method="post" action="{{ route('admin.services.destroy', $s) }}" onsubmit="return confirm('Delete this service?')">@csrf @method('DELETE')<button class="btn s d">Delete</button></form></td></tr>
@empty<tr><td colspan="4">No services yet.</td></tr>@endforelse
</table></div>
@endsection

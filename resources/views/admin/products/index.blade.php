@extends('layouts.admin')
@section('title', 'Products')
@section('content')
<div class="top"><div><h1>Products</h1><p class="sub">Shown in the "Our products" section of the homepage.</p></div><a class="btn p" href="{{ route('admin.products.create') }}">+ New product</a></div>
<div class="card"><table><tr><th>Order</th><th>Name</th><th>Status</th><th>Visible</th><th></th></tr>
@forelse ($products as $p)
<tr><td>{{ $p->sort }}</td><td><b>{{ $p->name }}</b><div class="hint">{{ $p->tagline }}</div></td>
<td><span class="tag {{ $p->status === 'live' ? 'on' : 'warn' }}">{{ $p->status === 'live' ? 'Live' : 'Coming soon' }}</span></td>
<td>{{ $p->is_active ? 'Yes' : 'Hidden' }}</td>
<td class="actions"><a class="btn s" href="{{ route('admin.products.edit', $p) }}">Edit</a>
<form method="post" action="{{ route('admin.products.destroy', $p) }}" onsubmit="return confirm('Delete this product?')">@csrf @method('DELETE')<button class="btn s d">Delete</button></form></td></tr>
@empty<tr><td colspan="5">No products yet.</td></tr>@endforelse
</table></div>
@endsection

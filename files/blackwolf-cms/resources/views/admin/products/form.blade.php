@extends('layouts.admin')
@section('title', $product->exists ? 'Edit product' : 'New product')
@section('content')
<div class="top"><div><h1>{{ $product->exists ? 'Edit product' : 'New product' }}</h1></div><a class="btn" href="{{ route('admin.products.index') }}">Back</a></div>
<form method="post" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" class="card">
  @csrf @if($product->exists) @method('PUT') @endif
  <div class="row">
    <div><label>Name</label><input type="text" name="name" value="{{ old('name', $product->name) }}" required></div>
    <div><label>Logo letter</label><input type="text" name="logo_letter" maxlength="2" value="{{ old('logo_letter', $product->logo_letter) }}" required></div>
  </div>
  <label>Tagline</label><input type="text" name="tagline" value="{{ old('tagline', $product->tagline) }}">
  <label>Description</label><textarea name="description">{{ old('description', $product->description) }}</textarea>
  <label>Key features (one per line)</label><textarea name="features">{{ old('features', implode("\n", $product->features ?? [])) }}</textarea>
  <div class="row">
    <div><label>Website link</label><input type="url" name="url" value="{{ old('url', $product->url) }}" placeholder="https://"></div>
    <div><label>Status</label><select name="status"><option value="live" @selected(old('status', $product->status) === 'live')>Live</option><option value="soon" @selected(old('status', $product->status) === 'soon')>Coming soon</option></select></div>
  </div>
  <div class="row">
    <div><label>Color 1</label><input type="color" name="color1" value="{{ old('color1', $product->color1) }}"></div>
    <div><label>Color 2</label><input type="color" name="color2" value="{{ old('color2', $product->color2) }}"></div>
  </div>
  <div class="row"><div><label>Display order</label><input type="number" name="sort" min="0" value="{{ old('sort', $product->sort) }}"></div></div>
  <label class="chk"><input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}> Visible on website</label>
  <div class="actions" style="margin-top:22px"><button class="btn p">Save</button></div>
</form>
@endsection

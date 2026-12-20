@extends('layouts.admin')
@section('title', $service->exists ? 'Edit service' : 'New service')
@section('content')
<div class="top"><div><h1>{{ $service->exists ? 'Edit service' : 'New service' }}</h1></div><a class="btn" href="{{ route('admin.services.index') }}">Back</a></div>
<form method="post" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" class="card">
  @csrf @if($service->exists) @method('PUT') @endif
  <div class="row">
    <div><label>Title</label><input type="text" name="title" value="{{ old('title', $service->title) }}" required></div>
    <div><label>Icon (emoji)</label><input type="text" name="icon" maxlength="16" value="{{ old('icon', $service->icon) }}" required></div>
  </div>
  <label>Description</label><textarea name="description">{{ old('description', $service->description) }}</textarea>
  <label>Tags (comma separated)</label><input type="text" name="tags" value="{{ old('tags', implode(', ', $service->tags ?? [])) }}">
  <div class="row"><div><label>Display order</label><input type="number" name="sort" min="0" value="{{ old('sort', $service->sort) }}"></div></div>
  <label class="chk"><input type="checkbox" name="is_active" value="1" {{ old('is_active', $service->is_active) ? 'checked' : '' }}> Visible on website</label>
  <div class="actions" style="margin-top:22px"><button class="btn p">Save</button></div>
</form>
@endsection

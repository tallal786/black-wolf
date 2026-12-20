@extends('layouts.admin')
@section('title', 'Site content')
@section('content')
<div class="top"><div><h1>Site content</h1><p class="sub">Edit the text shown on the homepage. Leave a field empty to use the default. In headlines, wrap a word in [[double brackets]] to highlight it.</p></div></div>
<form method="post" action="{{ route('admin.settings.update') }}">
  @csrf @method('PUT')
  @foreach ($groups as $gkey => $glabel)
  <fieldset><legend>{{ $glabel }}</legend>
    @foreach ($defs as $key => $def)
      @continue($def['group'] !== $gkey)
      <label>{{ $def['label'] }}</label>
      @php $val = old($key, \App\Models\Setting::stored()[$key] ?? ''); @endphp
      @if ($def['type'] === 'textarea')
        <textarea name="{{ $key }}" placeholder="{{ $def['default'] }}">{{ $val }}</textarea>
      @else
        <input type="text" name="{{ $key }}" value="{{ $val }}" placeholder="{{ $def['default'] }}">
      @endif
    @endforeach
  </fieldset>
  @endforeach
  <div class="actions"><button class="btn p">Save changes</button></div>
</form>
@endsection
